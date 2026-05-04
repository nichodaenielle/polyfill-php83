# RECAP — Comprehensive Consistency & Flow Audit Plan

## Status Legend
- [ ] Not started
- [~] In progress
- [x] Done

---

## Audit Scope

Full scan of all routes, controllers, views, models, middleware, and sidebar navigation
for correctness, RBAC consistency, flow integrity, naming consistency, and UI/UX coherence.

---

## Issues Found

---

### SECTION 1 — Route & RBAC Inconsistencies

#### 1.1 — `users` resource route conflict with `/users/invite`
**Severity:** High — Bug
- `Route::resource('users', ...)` registers `GET /users/{user}` which will swallow
  `GET /users/invite` because Laravel matches `{user}` = "invite" before the explicit route.
- `/users/invite` must be registered BEFORE `Route::resource('users', ...)`.
- **Fix:** Move invite routes above the resource declaration in `web.php`.

#### 1.2 — `attendance.create` route conflict with `attendance` resource
**Severity:** High — Potential Bug
- `Route::resource('attendance', ...)` under `role:admin,staff,teacher` registers
  `GET /attendance/create` as `attendance.create`.
- A second `GET /attendance/create` is registered under `role:staff,teacher,admin`.
- Laravel uses the first match — staff/teacher hit the resource route (admin,staff,teacher) which
  is correct, but the duplicate registration is confusing and could cause issues if middleware order changes.
- **Fix:** Remove the duplicate `attendance.create` / `attendance.store` group — the resource
  route already covers it under `role:admin,staff,teacher`.

#### 1.3 — `reports.create` accessible to teacher but teacher cannot generate reports
**Severity:** Medium — RBAC gap
- `Route::resource('reports', ...)` under `role:admin,staff,teacher` includes `reports.create`
  and `reports.store`.
- Per the authority matrix, only admin/staff should generate reports; teachers should only view.
- The `reports/index.blade.php` shows "Generate Report" button to all roles with no guard.
- **Fix:** Move `reports` resource to `role:admin,staff` only; keep `reports.index` and
  `reports.show` in the shared read-only group (already there). Add role check to the
  "Generate Report" button in the view.

#### 1.4 — `events.create` / `events.edit` accessible to staff and teacher
**Severity:** Medium — RBAC gap
- Per the authority matrix, only admin should create/edit/delete events.
- Staff and teacher should only view events.
- Currently `Route::resource('events', ...)` is under `role:admin,staff,teacher`.
- The `events/index.blade.php` already guards the Create/Edit buttons with `in_array('admin', ...)`,
  but the routes themselves are still accessible to staff/teacher directly.
- **Fix:** Move `events` resource to `role:admin` only; keep `GET /events` in the shared group.

#### 1.5 — `records` CRUD accessible to teacher (create/edit/delete)
**Severity:** Medium — RBAC gap
- Per the authority matrix, teachers should only view records, not create/edit/delete.
- Currently `Route::resource('records', ...)` is under `role:admin,staff,teacher`.
- **Fix:** Move `records` resource to `role:admin,staff`; keep `GET /records` and
  `GET /records/{record}` accessible to teacher via the shared group or a separate read-only group.

#### 1.6 — `attendance` edit/delete accessible to staff and teacher
**Severity:** Low — RBAC gap
- `attendance/index.blade.php` already guards the Edit button with `in_array('admin', ...)`.
- But `attendance.edit`, `attendance.update`, `attendance.destroy` routes are accessible to
  staff and teacher directly.
- **Fix:** Split attendance resource — keep create/store under `role:admin,staff,teacher`;
  move edit/update/destroy to `role:admin` only.

#### 1.7 — Invite join routes inside `guest` middleware — logged-in users get redirected
**Severity:** Medium — UX Bug
- `/join/{token}` is inside the `guest` middleware group.
- If an admin generates an invite and is still logged in while testing the link, they get
  redirected to dashboard instead of seeing the join page.
- **Fix:** Move invite join routes outside both `guest` and `auth` groups — make them fully public.

#### 1.8 — `EventController::store` redirects to `route('events')` (named route)
**Severity:** Low — Consistency
- `EventController` uses `redirect()->route('events')` but the correct resource index name
  is `events.index`. The named route `events` is registered in the shared group and works,
  but is inconsistent with the rest of the codebase which uses resource names.
- Same issue in `EventController::destroy`.
- **Fix:** Change to `redirect()->route('events.index')` in EventController.

#### 1.9 — `ReportController::destroy` redirects to `route('reports')`
**Severity:** Low — Consistency
- Same issue as 1.8 — should be `reports.index`.

---

### SECTION 2 — Controller Inconsistencies

#### 2.1 — `logAudit()` duplicated in every controller
**Severity:** Low — Maintainability
- Every controller (RecordController, AttendanceController, EventController, ReportController,
  ProfileController, UserController) has an identical private `logAudit()` method.
- **Fix:** Extract to a `LogsAudit` trait in `app/Traits/LogsAudit.php` and use it in all controllers.

#### 2.2 — `applyTenantTimezone()` duplicated in ScannerController and ReportController
**Severity:** Low — Maintainability
- **Fix:** Move to the same `LogsAudit` trait or a separate `AppliesTenantTimezone` trait.

#### 2.3 — `ConfigurationController::getDynamicFields` returns 422 for superadmin (tenant_id = null)
**Severity:** High — Bug
- Superadmin has `tenant_id = null`. If superadmin visits any page that calls
  `/records/fields/{category}`, the controller returns `{'error': 'Tenant ID not found'}`.
- **Fix:** Add a guard — if `is_superadmin`, return empty array or skip the tenant check.

#### 2.4 — `ScannerController` uses raw `DB::table` inserts instead of Eloquent
**Severity:** Low — Consistency
- All other controllers use Eloquent models. Scanner uses `DB::table('attendance')->insertGetId(...)`.
- **Fix:** Replace with `Attendance::create(...)` for consistency and to trigger model events.

#### 2.5 — `UserController::authorizeUser` uses `abort(403)` with a message for self-edit
**Severity:** Low — UX
- When admin tries to edit themselves via `/users/{id}/edit`, they get a raw 403 page.
- **Fix:** Redirect to `profile.edit` with an info message instead of aborting.

---

### SECTION 3 — View Inconsistencies

#### 3.1 — `reports/index.blade.php` shows "Generate Report" to all roles
**Severity:** Medium — RBAC gap in UI
- The Generate Report button has no role guard — students and teachers see it.
- **Fix:** Wrap in `@if(in_array('admin', ...) || in_array('staff', ...))`.

#### 3.2 — `events/index.blade.php` Create Event button only guards for `admin`
**Severity:** Low — Consistent with fix 1.4 above
- Already correct in the view, but needs route fix (1.4) to match.

#### 3.3 — `attendance/index.blade.php` Edit button only guards for `admin`
**Severity:** Low — Consistent with fix 1.6 above
- Already correct in the view, but needs route fix (1.6) to match.

#### 3.4 — `records.blade.php` has no role guard on "Create Record" button
**Severity:** Medium — RBAC gap in UI
- The Create Record button is shown to all roles that can view the records list (teacher, staff, admin).
- Teachers should not see the Create Record button.
- **Fix:** Wrap in `@if(in_array('admin', ...) || in_array('staff', ...))`.

#### 3.5 — `records/show.blade.php` shows Edit and Delete buttons to all roles
**Severity:** Medium — RBAC gap in UI
- Teachers can view records but should not see Edit/Delete buttons.
- **Fix:** Wrap Edit/Delete in `@if(in_array('admin', ...) || in_array('staff', ...))`.

#### 3.6 — `dashboard/teacher.blade.php` "View Students" links to `records.index`
**Severity:** Low — Correct but verify after fix 1.5
- After restricting records resource to admin/staff, teacher still needs `GET /records` access.
- Must ensure a read-only records route exists for teacher.

#### 3.7 — Inconsistent view file locations — flat vs nested
**Severity:** Low — Maintainability
- `attendance.blade.php`, `events.blade.php`, `records.blade.php`, `reports.blade.php`,
  `scanner.blade.php`, `audit-logs.blade.php`, `dashboard.blade.php` are in the root views folder.
- All other resources use subdirectories (`attendance/`, `events/`, `records/`, `reports/`).
- The flat files are the `index` views for those resources but named differently.
- **Fix:** Move flat files into their subdirectories as `index.blade.php` and update controller
  `return view()` calls. This is a larger refactor — schedule as a separate cleanup task.

#### 3.8 — `profile/edit.blade.php` current password field always hidden via JS
**Severity:** Low — UX
- The current password field uses `style="display:none"` set in HTML but the JS only shows it
  on email change. On validation failure (server-side), the field is hidden again even if there
  was an error on it.
- **Fix:** Show the field by default if `$errors->has('current_password')`.

#### 3.9 — `users/invite.blade.php` success message URL extraction uses regex in Blade
**Severity:** Low — Fragile
- The invite URL is extracted from the flash message using `preg_match` in a `@php` block.
- **Fix:** Pass the URL separately via session flash: `->with('invite_url', $joinUrl)`.

---

### SECTION 4 — Model Inconsistencies

#### 4.1 — `Attendance` model missing `marked_by` relationship
**Severity:** Low — Completeness
- `marked_by` stores a `user_id` but there is no `markedBy()` relationship defined.
- `AttendanceController::show` manually calls `User::find($attendance->marked_by)`.
- **Fix:** Add `public function markedBy() { return $this->belongsTo(User::class, 'marked_by'); }`

#### 4.2 — `Event` model casts `expected_attendees` as array but column may not exist
**Severity:** Low — Defensive
- `expected_attendees` is cast to `array` in the Event model but it's not clear this column
  exists in all migrations.
- **Fix:** Verify migration has this column; if not, remove the cast.

#### 4.3 — `Tenant` model missing `userInvites` relationship
**Severity:** Low — Completeness
- `UserInvite` belongs to `Tenant` but `Tenant` has no `invites()` relationship.
- **Fix:** Add `public function invites() { return $this->hasMany(UserInvite::class); }`

#### 4.4 — `User` model missing `invites` relationship
**Severity:** Low — Completeness
- No relationship from User to UserInvite (for tracking who was invited).

---

### SECTION 5 — Sidebar & Navigation Inconsistencies

#### 5.1 — Staff sidebar shows `attendance*` wildcard active state conflict (partially fixed)
**Severity:** Low — Already partially fixed
- The fix applied `!request()->routeIs('attendance.create')` only on the staff Attendance link.
- The admin and teacher Attendance links still use the plain `attendance*` wildcard.
- When on `attendance.create`, both the Attendance and (if shown) Mark Attendance links highlight.
- **Fix:** Apply the same `!request()->routeIs('attendance.create')` guard to admin and teacher
  Attendance nav links.

#### 5.2 — Teacher sidebar has no "Create Attendance" quick link
**Severity:** Low — UX
- Teachers can create attendance but have no direct sidebar link to `attendance.create`.
- They must go to Attendance list first, then click "+ Mark Attendance".
- **Fix:** Add a "Mark Attendance" link to the teacher Tools section.

#### 5.3 — `app.blade.php` sidebar does not handle `is_active = false` users gracefully
**Severity:** Medium — UX
- If a user's account is deactivated mid-session (is_active set to false), they can still
  navigate until their session expires. `CheckTenantActive` only checks tenant status, not
  user `is_active`.
- **Fix:** Add user `is_active` check to `CheckTenantActive` middleware (or a new middleware).

#### 5.4 — Superadmin visiting tenant routes sees both tenant nav and superadmin nav
**Severity:** Low — UX
- When superadmin impersonates a tenant admin, they use `app.blade.php` layout which shows
  the superadmin nav block at the bottom. This is intentional but the superadmin block
  should only show when `!session('impersonating_as')` to avoid confusion.

#### 5.5 — No active state on `profile*` routes in the sidebar
**Severity:** Low — UX
- The Profile button in the header has no active/highlighted state when on profile pages.

---

### SECTION 6 — Auth & Security

#### 6.1 — `/register` creates a new tenant with no rate limiting
**Severity:** Medium — Security
- The public `/register` endpoint has no throttle middleware.
- A bot could create thousands of tenants.
- **Fix:** Add `throttle:5,1` (5 attempts per minute) to the register route.

#### 6.2 — Invite tokens are not rate-limited
**Severity:** Low — Security
- `POST /join/{token}` has no throttle — brute-force token guessing is possible.
- **Fix:** Add `throttle:10,1` to the invite register route.

#### 6.3 — `scanner/debug/{code}` route is open to all authenticated users
**Severity:** Medium — Security
- The debug route exposes all records with QR/barcode data for the tenant.
- Should be restricted to admin only or removed in production.
- **Fix:** Wrap in `role:admin` middleware or add an env check (`APP_DEBUG` only).

#### 6.4 — Password not re-hashed check in `UserController::update`
**Severity:** Low — Correctness
- `User` model has `'password' => 'hashed'` cast, so assigning a plain string auto-hashes it.
- This is correct — just needs verification that the cast is working as expected.

---

### SECTION 7 — Missing Features / Incomplete Flows

#### 7.1 — No `records.index` read-only route for teacher after resource restriction (fix 1.5)
**Severity:** High — Must fix alongside 1.5
- After moving records resource to `role:admin,staff`, teacher needs explicit read-only routes:
  `GET /records` and `GET /records/{record}`.
- **Fix:** Add teacher to a read-only records group.

#### 7.2 — No pagination on `users/index` per-page selector
**Severity:** Low — UX
- Users index paginates at 20 but has no per-page selector like other list views.
- **Fix:** Add `@include('layouts.per-page', ['perPage' => $perPage])`.

#### 7.3 — `audit-logs` route is a closure in `web.php` — should be a controller method
**Severity:** Low — Maintainability
- The audit logs route is a large closure inline in `web.php`.
- **Fix:** Move to `AuditLogController@index`.

#### 7.4 — No 404 / error views defined
**Severity:** Low — UX
- No custom `404.blade.php` or `403.blade.php` in `resources/views/errors/`.
- Laravel shows default error pages which don't match the app's design.
- **Fix:** Create `resources/views/errors/404.blade.php` and `403.blade.php`.

#### 7.5 — `DashboardController` has no superadmin-specific dashboard data
**Severity:** Low — UX
- Superadmin is redirected to `/superadmin` from dashboard, which is correct.
- But if superadmin is impersonating and visits `/dashboard`, they get redirected away.
- During impersonation, `is_superadmin` is still true on the original user but Auth is the
  tenant admin — this is fine since `Auth::user()` returns the impersonated user.
- No action needed — just documented for clarity.

---

## Build Phases

---

### Phase A — Critical Route & RBAC Fixes
**Status:** [x]
**Priority:** High — fixes broken access and security gaps

Fixes: 1.1, 1.2, 1.3, 1.4, 1.5, 1.6, 1.7, 7.1

Files:
- `routes/web.php` — reorder invite routes, split resource groups by role
- `resources/views/records.blade.php` — guard Create button
- `resources/views/records/show.blade.php` — guard Edit/Delete buttons
- `resources/views/reports/index.blade.php` — guard Generate Report button

---

### Phase B — Controller Cleanup
**Status:** [x]
**Priority:** Medium — maintainability and correctness

Fixes: 1.8, 1.9, 2.1, 2.2, 2.3, 2.4, 2.5

Files:
- `app/Traits/LogsAudit.php` — new trait
- `app/Traits/AppliesTenantTimezone.php` — new trait
- All controllers — use traits, fix redirect route names
- `app/Http/Controllers/ConfigurationController.php` — superadmin guard

---

### Phase C — View & UX Fixes
**Status:** [x]
**Priority:** Medium — UX consistency

Fixes: 3.8, 3.9, 5.1, 5.2, 5.3, 5.4, 7.2

Files:
- `resources/views/profile/edit.blade.php` — show password field on error
- `resources/views/users/invite.blade.php` — pass URL via session separately
- `resources/views/layouts/app.blade.php` — fix active states, add teacher mark attendance link
- `app/Http/Middleware/CheckTenantActive.php` — add user is_active check
- `resources/views/users/index.blade.php` — add per-page selector

---

### Phase D — Model Completeness
**Status:** [x]
**Priority:** Low — completeness

Fixes: 4.1, 4.2, 4.3, 4.4

Files:
- `app/Models/Attendance.php` — add markedBy() relationship
- `app/Models/Event.php` — verify expected_attendees column
- `app/Models/Tenant.php` — add invites() relationship
- `app/Models/User.php` — add invites() relationship

---

### Phase E — Security Hardening
**Status:** [x]
**Priority:** Medium — security

Fixes: 6.1, 6.2, 6.3

Files:
- `routes/web.php` — add throttle to register and invite routes, restrict debug route

---

### Phase F — Structural Cleanup
**Status:** [x]
**Priority:** Low — long-term maintainability

Fixes: 2.1 (if not done in B), 7.3, 7.4, 3.7 (optional large refactor)

Files:
- `app/Http/Controllers/AuditLogController.php` — new controller
- `resources/views/errors/404.blade.php` — new
- `resources/views/errors/403.blade.php` — new
- `routes/web.php` — replace audit log closure with controller

---

## Summary Table

| ID  | Issue                                          | Severity | Phase |
|-----|------------------------------------------------|----------|-------|
| 1.1 | Invite route swallowed by users resource       | High     | A     |
| 1.2 | Duplicate attendance.create route              | High     | A     |
| 1.3 | Teacher can generate reports                   | Medium   | A     |
| 1.4 | Staff/teacher can create/edit/delete events    | Medium   | A     |
| 1.5 | Teacher can create/edit/delete records         | Medium   | A     |
| 1.6 | Staff/teacher can edit/delete attendance       | Low      | A     |
| 1.7 | Invite join blocked for logged-in users        | Medium   | A     |
| 1.8 | EventController uses wrong redirect route name | Low      | B     |
| 1.9 | ReportController uses wrong redirect route name| Low      | B     |
| 2.1 | logAudit() duplicated in every controller      | Low      | B     |
| 2.2 | applyTenantTimezone() duplicated               | Low      | B     |
| 2.3 | getDynamicFields 422 for superadmin            | High     | B     |
| 2.4 | Scanner uses raw DB instead of Eloquent        | Low      | B     |
| 2.5 | Self-edit shows raw 403 page                   | Low      | B     |
| 3.1 | Generate Report shown to all roles             | Medium   | A     |
| 3.4 | Create Record shown to teacher                 | Medium   | A     |
| 3.5 | Edit/Delete Record shown to teacher            | Medium   | A     |
| 3.8 | Password field hidden on validation error      | Low      | C     |
| 3.9 | Invite URL extracted via regex in Blade        | Low      | C     |
| 4.1 | Attendance missing markedBy() relationship     | Low      | D     |
| 4.2 | Event casts non-existent column                | Low      | D     |
| 4.3 | Tenant missing invites() relationship          | Low      | D     |
| 5.1 | attendance* active state conflict (admin/teacher)| Low    | C     |
| 5.2 | Teacher has no Mark Attendance sidebar link    | Low      | C     |
| 5.3 | Inactive user not logged out mid-session       | Medium   | C     |
| 5.4 | Superadmin nav shown during impersonation      | Low      | C     |
| 6.1 | /register has no rate limiting                 | Medium   | E     |
| 6.2 | Invite join has no rate limiting               | Low      | E     |
| 6.3 | Debug route open to all authenticated users    | Medium   | E     |
| 7.1 | No read-only records route for teacher         | High     | A     |
| 7.2 | Users index missing per-page selector          | Low      | C     |
| 7.3 | Audit log is a closure in web.php              | Low      | F     |
| 7.4 | No custom 404/403 error views                  | Low      | F     |

---

## Build Order
1. Phase A — Critical Route & RBAC Fixes (do first, unblocks correct behavior)
2. Phase B — Controller Cleanup
3. Phase C — View & UX Fixes
4. Phase D — Model Completeness
5. Phase E — Security Hardening
6. Phase F — Structural Cleanup
