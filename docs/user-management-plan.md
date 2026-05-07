# RECAP — User Management & Profile Editing Plan

## Status Legend
- [ ] Not started
- [~] In progress
- [x] Done

---

## Answered Design Questions

### Q1: Who creates/registers users per tenant?
- `/register` is for **new tenant onboarding only** — creates Tenant + first Admin in one step
- Once inside, **Admin is the sole user manager** within their tenant
- Admin creates teachers, staff, and students from `/users` panel
- Students may self-register via a tenant invite link (role defaults to `student`, requires admin activation)
- Self-registration must NOT create a new tenant — it must join an existing one via invite token

### Q2: Should a superadmin exist?
Yes. Superadmin is required for SaaS multi-tenant operation.
- `is_superadmin = true` on the users table (boolean flag, not a role string)
- `tenant_id = null` — not scoped to any tenant
- Bypasses all role middleware checks
- Has a completely separate panel at `/superadmin`
- Cannot be assigned by any tenant admin — only seeded or set directly in DB

### Q3: Who manages/registers tenants?
- **Superadmin only** via `/superadmin/tenants`
- Public `/register` also creates a tenant (self-service SaaS signup flow)
- Tenant admins cannot create or manage other tenants

---

## Authority Matrix

| Action                          | Superadmin | Admin | Staff | Teacher | Student |
|---------------------------------|:----------:|:-----:|:-----:|:-------:|:-------:|
| Create / delete tenants         | ✅         | ❌    | ❌    | ❌      | ❌      |
| Suspend / reactivate tenants    | ✅         | ❌    | ❌    | ❌      | ❌      |
| Impersonate tenant admin        | ✅         | ❌    | ❌    | ❌      | ❌      |
| Create users in own tenant      | ❌         | ✅    | ❌    | ❌      | ❌      |
| Edit any user in own tenant     | ❌         | ✅    | ❌    | ❌      | ❌      |
| Deactivate users                | ❌         | ✅    | ❌    | ❌      | ❌      |
| Assign / change user roles      | ❌         | ✅    | ❌    | ❌      | ❌      |
| Edit own profile                | ✅         | ✅    | ✅    | ✅      | ✅      |
| Change own password             | ✅         | ✅    | ✅    | ✅      | ✅      |
| Edit tenant org settings        | ❌         | ✅    | ❌    | ❌      | ❌      |
| Access configuration page       | ❌         | ✅    | ❌    | ❌      | ❌      |
| Manage records / events         | ❌         | ✅    | ✅    | ✅      | ❌      |
| View audit logs                 | ❌         | ✅    | ✅    | ❌      | ❌      |

---

## Profile Edit Fields Per Role

| Field            | Admin | Staff | Teacher | Student |
|------------------|:-----:|:-----:|:-------:|:-------:|
| Name             | ✅    | ✅    | ✅      | ✅      |
| Email            | ✅    | ✅    | ✅      | ✅      |
| Password         | ✅    | ✅    | ✅      | ✅      |
| Own roles        | ❌    | ❌    | ❌      | ❌      |
| Tenant settings  | ✅    | ❌    | ❌      | ❌      |

- Email change requires current password confirmation
- Password change requires current password + new password + confirmation
- All profile updates are audit logged

---

## Build Phases

---

### Phase 1 — Database Migrations
**Status:** [x]

#### Migration A: `add_is_active_and_superadmin_to_users`
```php
$table->boolean('is_active')->default(true)->after('roles');
$table->boolean('is_superadmin')->default(false)->after('is_active');
```

#### Migration B: `add_is_active_to_tenants`
```php
$table->boolean('is_active')->default(true)->after('settings');
```

**Files to create:**
- `database/migrations/XXXX_add_is_active_superadmin_to_users.php`
- `database/migrations/XXXX_add_is_active_to_tenants.php`

**Model updates:**
- `User::$fillable` — add `is_active`, `is_superadmin`
- `User::casts()` — add `'is_active' => 'boolean'`, `'is_superadmin' => 'boolean'`
- `Tenant::$fillable` — add `is_active`
- `Tenant::casts` — add `'is_active' => 'boolean'`

---

### Phase 2 — Middleware Updates
**Status:** [x]

#### 2a. Update `RoleMiddleware`
- Add superadmin bypass at the top:
```php
if (Auth::user()->is_superadmin) {
    return $next($request);
}
```

#### 2b. Create `SuperadminMiddleware`
- File: `app/Http/Middleware/SuperadminMiddleware.php`
- Allows only `is_superadmin = true`; aborts 403 for everyone else

#### 2c. Create `CheckTenantActive` middleware
- File: `app/Http/Middleware/CheckTenantActive.php`
- Applied to all `auth` routes
- If `auth()->user()->tenant_id` is set and tenant `is_active = false`, redirect to login with error message
- Superadmin bypasses this check

#### 2d. Register middleware aliases in `bootstrap/app.php`
```php
'superadmin'          => SuperadminMiddleware::class,
'tenant.active'       => CheckTenantActive::class,
```

---

### Phase 3 — Profile Editing (All roles)
**Status:** [x]

#### Routes (added to `web.php` under `auth` middleware)
```
GET  /profile        ProfileController@show
GET  /profile/edit   ProfileController@edit
PUT  /profile        ProfileController@update
PUT  /profile/password  ProfileController@updatePassword
```

#### Controller: `app/Http/Controllers/ProfileController.php`
Methods:
- `show()` — returns `profile.show` view with `auth()->user()`
- `edit()` — returns `profile.edit` view
- `update(Request $request)` — validates name, email (unique except self); requires password confirmation for email change; audit logs
- `updatePassword(Request $request)` — validates current_password, password, password_confirmation; audit logs

#### Views:
- `resources/views/profile/show.blade.php` — displays name, email, role badges, joined date
- `resources/views/profile/edit.blade.php` — form with name, email fields + separate password section

#### Sidebar update (`layouts/app.blade.php`):
- Header user menu: add "Edit Profile" link pointing to `route('profile.edit')`

---

### Phase 4 — User Management (Admin only)
**Status:** [x]

#### Routes (added under `role:admin` middleware group)
```
GET    /users              users.index    UserController@index
GET    /users/create       users.create   UserController@create
POST   /users              users.store    UserController@store
GET    /users/{user}/edit  users.edit     UserController@edit
PUT    /users/{user}       users.update   UserController@update
DELETE /users/{user}       users.destroy  UserController@destroy
```

#### Controller: `app/Http/Controllers/UserController.php`
Rules:
- All queries scoped to `Auth::user()->tenant_id`
- Cannot edit/delete self (redirect with error)
- Cannot assign `superadmin` role
- `is_active` toggle available on edit
- Password set on create (required), optional on edit (blank = no change)
- Audit logged on store, update, destroy

#### Views:
- `resources/views/users/index.blade.php` — table with name, email, roles, status badge, actions
- `resources/views/users/create.blade.php` — form: name, email, password, role checkboxes
- `resources/views/users/edit.blade.php` — same form + is_active toggle, password optional

#### Sidebar update:
- Admin "Management" section: add "Users" link → `route('users.index')`

---

### Phase 5 — Superadmin Panel
**Status:** [x]

#### Routes (under `superadmin` middleware, prefix `/superadmin`)
```
GET    /superadmin                          superadmin.dashboard
GET    /superadmin/tenants                  superadmin.tenants.index
GET    /superadmin/tenants/create           superadmin.tenants.create
POST   /superadmin/tenants                  superadmin.tenants.store
GET    /superadmin/tenants/{id}/edit        superadmin.tenants.edit
PUT    /superadmin/tenants/{id}             superadmin.tenants.update
DELETE /superadmin/tenants/{id}             superadmin.tenants.destroy
POST   /superadmin/tenants/{id}/toggle      superadmin.tenants.toggle   (activate/suspend)
POST   /superadmin/tenants/{id}/impersonate superadmin.impersonate
```

#### Controller: `app/Http/Controllers/SuperadminController.php`
- `dashboard()` — stats: total tenants, total users, active tenants
- `tenants()` — paginated list of all tenants with user counts
- `storeTenant()` — creates tenant + initial admin user for that tenant
- `updateTenant()` — edit name, domain, settings, is_active
- `destroyTenant()` — soft check: refuse if tenant has users
- `toggle()` — flip `is_active` on tenant
- `impersonate()` — store original superadmin ID in session, login as tenant's first admin; `/superadmin/stop-impersonating` to revert

#### Views:
- `resources/views/superadmin/dashboard.blade.php`
- `resources/views/superadmin/tenants/index.blade.php`
- `resources/views/superadmin/tenants/create.blade.php`
- `resources/views/superadmin/tenants/edit.blade.php`

#### Sidebar:
- Superadmin sees a completely different sidebar (no tenant nav sections)
- Links: Dashboard, Tenants, (Stop Impersonating if active)

---

### Phase 6 — Register Flow Hardening
**Status:** [x]

- `/register` remains public but creates a new tenant + admin (existing behavior is correct)
- Add a separate `/join/{token}` route for users joining an existing tenant via invite
- Admin can generate invite tokens from `/users/invite` (simple signed URL with role + tenant_id + expiry)
- Invited user lands on a registration form pre-filled with tenant context, role locked to what admin specified
- Token is single-use and expires in 48 hours

**Files:**
- `app/Http/Controllers/InviteController.php`
- `resources/views/auth/join.blade.php`
- Migration: `create_user_invites_table` (id, tenant_id, email, role, token, expires_at, used_at)

---

## File Checklist

### Migrations
- [ ] `XXXX_add_is_active_superadmin_to_users.php`
- [ ] `XXXX_add_is_active_to_tenants.php`
- [ ] `XXXX_create_user_invites_table.php` *(Phase 6)*

### Models
- [ ] `User.php` — add fillable, casts
- [ ] `Tenant.php` — add fillable, casts
- [ ] `UserInvite.php` *(Phase 6)*

### Middleware
- [ ] `RoleMiddleware.php` — superadmin bypass
- [ ] `SuperadminMiddleware.php`
- [ ] `CheckTenantActive.php`
- [ ] `bootstrap/app.php` — register aliases

### Controllers
- [ ] `ProfileController.php`
- [ ] `UserController.php`
- [ ] `SuperadminController.php`
- [ ] `InviteController.php` *(Phase 6)*

### Views
- [ ] `profile/show.blade.php`
- [ ] `profile/edit.blade.php`
- [ ] `users/index.blade.php`
- [ ] `users/create.blade.php`
- [ ] `users/edit.blade.php`
- [ ] `superadmin/dashboard.blade.php`
- [ ] `superadmin/tenants/index.blade.php`
- [ ] `superadmin/tenants/create.blade.php`
- [ ] `superadmin/tenants/edit.blade.php`
- [ ] `auth/join.blade.php` *(Phase 6)*

### Routes
- [ ] `web.php` — profile routes
- [ ] `web.php` — user management routes
- [ ] `web.php` — superadmin routes
- [ ] `web.php` — invite/join routes *(Phase 6)*

### Layout
- [ ] `layouts/app.blade.php` — profile link in header
- [ ] `layouts/app.blade.php` — Users link in admin sidebar
- [ ] `layouts/app.blade.php` — superadmin sidebar block

---

## Build Order
1. Phase 1 — Migrations + Model updates
2. Phase 2 — Middleware
3. Phase 3 — Profile (highest value, all users)
4. Phase 4 — User Management (admin)
5. Phase 5 — Superadmin panel
6. Phase 6 — Invite flow
