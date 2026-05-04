# RECAP - Development Guidelines

## Code Quality Standards

- Follow PSR-12 coding style (enforced via Laravel Pint: `./vendor/bin/pint`)
- Use anonymous migration classes (`return new class extends Migration`) — all 21 migrations use this pattern
- All models must declare `$fillable` explicitly; never use `$guarded = []`
- Cast JSON columns via `$casts` array (not `$casts` property in older style); use `protected $casts = [...]` or `protected function casts(): array`
- Boolean and array casts must be declared: `'roles' => 'array'`, `'required' => 'boolean'`, `'options' => 'array'`

## Tenant Isolation (Critical)

Every controller action on tenant-scoped data MUST:
1. Retrieve `$tenantId = Auth::user()->tenant_id`
2. Scope all queries with `->where('tenant_id', $tenantId)`
3. Verify ownership before show/edit/update/destroy:
```php
if ($model->tenant_id !== Auth::user()->tenant_id) {
    abort(403);
}
```
Never skip the ownership check on route-model-bound resources.

## Audit Logging Pattern

Every controller that mutates data must include a private `logAudit()` method and call it after every create/update/delete:

```php
private function logAudit($action, $table, $recordId, $oldValues, $newValues)
{
    \App\Models\AuditLog::create([
        'tenant_id'  => Auth::user()->tenant_id,
        'user_id'    => Auth::id(),
        'action'     => $action,        // 'create' | 'update' | 'delete'
        'table_name' => $table,
        'record_id'  => $recordId,
        'old_values' => $oldValues,     // null on create
        'new_values' => $newValues,     // null on delete
        'ip_address' => request()->ip(),
    ]);
}
```

Capture `$oldValues = $model->toArray()` BEFORE calling `update()` or `delete()`.

## Controller Conventions

- Use `Auth::user()->tenant_id` (not `auth()->user()->tenant_id`) — both work but `Auth::` facade is the project standard
- Use `Auth::id()` for the current user's ID
- Use `compact()` to pass variables to views: `return view('view.name', compact('records'))`
- Use `redirect()->route('name')->with('success', 'Message.')` for success redirects
- Use `redirect()->back()->withErrors([...])` for validation failures not caught by `$request->validate()`
- Wrap multi-step DB operations in `try/catch` and return `redirect()->back()->with('error', ...)` on failure
- JSON-returning endpoints (scanner, config) return `response()->json(['success' => bool, 'message' => '...'])` with appropriate HTTP status codes

## Validation Rules

- Always call `$request->validate([...])` at the top of store/update methods
- QR/barcode fields: `'nullable|string|max:255|regex:/^[A-Za-z0-9\-_]+$/'`
- Status fields use enum validation: `'required|in:present,absent,late'`
- Dynamic field types: `'required|in:text,email,number,date,select,checkbox,textarea,file'`
- Dynamic field categories: `'required|in:student,staff,general'`

## Model Scopes

Use Eloquent local scopes for reusable tenant/category/status filters:

```php
public function scopeForTenant($query, $tenantId)
{
    return $query->where('tenant_id', $tenantId);
}

public function scopeForCategory($query, $category)
{
    return $query->where('category', $category);
}

public function scopeActive($query)
{
    return $query->where('active', true);
}

public function scopeOrdered($query)
{
    return $query->orderBy('sort_order')->orderBy('name');
}
```

Chain scopes: `DynamicField::forTenant($id)->active()->ordered()->get()`

## RBAC & Route Protection

- Roles are stored as a JSON array on `users.roles`
- Middleware alias: `role` → `App\Http\Middleware\RoleMiddleware`
- Apply as: `Route::middleware('role:admin')` or `Route::middleware('role:staff,teacher,admin')`
- The middleware checks `array_intersect($roles, $userRoles)` — user needs ANY one of the listed roles
- Always wrap admin-only routes in `Route::middleware('role:admin')->group(...)`
- CSRF protection is active on all web routes via `VerifyCsrfToken` middleware

## Database & Query Patterns

- Use Eloquent models with `->with(['relation'])` eager loading to avoid N+1 queries
- Use `->paginate(20)` for list views (records use 12, attendance/reports use 20)
- Use `DB::table()` for read-only dashboard queries and complex joins (avoids model overhead)
- Use `DB::beginTransaction()` / `DB::commit()` / `DB::rollback()` for multi-row writes (e.g., scanner config batch save)
- Use `updateOrCreate()` for upsert patterns (scanner configs, dynamic fields)
- Composite indexes exist on `(tenant_id, event_id, record_id)`, `(tenant_id, status)`, `(tenant_id, email)` — write queries to use these

## QR/Barcode Synchronization

QR code and barcode are always kept in sync — they store the same ID number:

```php
if ($request->qr_code || $request->barcode) {
    $idNumber = $request->qr_code ?: $request->barcode;
    $recordData['qr_code'] = $idNumber;
    $recordData['barcode'] = $idNumber;
}
```

## Dynamic Fields (EAV Pattern)

- `DynamicField` defines the field schema per tenant/category
- `RecordFieldValue` stores values: `{record_id, dynamic_field_id, value}`
- On record update, delete all existing field values then re-insert (replace strategy):
```php
RecordFieldValue::where('record_id', $record->id)->delete();
// then re-create each field value
```
- Array values are JSON-encoded before storage: `is_array($fieldValue) ? json_encode($fieldValue) : $fieldValue`

## JSON API Response Shape

All JSON endpoints return a consistent shape:

```php
// Success
return response()->json(['success' => true, 'message' => '...', 'data' => $data]);

// Failure
return response()->json(['success' => false, 'message' => '...'], 4xx|5xx);
```

## AuditLog Special Behavior

- `AuditLog` has `const UPDATED_AT = null` — only `created_at` is tracked
- `old_values` and `new_values` are cast to `array` and stored as JSON
- Pass `null` for `old_values` on create, `null` for `new_values` on delete

## Naming Conventions

- Controllers: `PascalCase` + `Controller` suffix, one per resource
- Models: singular `PascalCase` (e.g., `AuditLog`, `DynamicField`, `RecordFieldValue`)
- Views: `snake_case` or `kebab-case` blade files under `resources/views/`
- Routes: named with dot notation — `records.index`, `attendance.show`, `admin.config.scanner`
- Migration files: `YYYY_MM_DD_NNNNNN_verb_description.php`

## Error Handling

- Use `abort(403)` for authorization failures (not exceptions)
- Use `abort(404)` implicitly via `findOrFail()` or route model binding
- Wrap DB operations in `try/catch (\Exception $e)` in controllers; log with `\Log::error()` in service-layer code
- Return user-friendly messages via session flash (`with('error', ...)`) for web routes, JSON body for API routes
