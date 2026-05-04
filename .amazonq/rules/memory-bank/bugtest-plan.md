# RECAP — Comprehensive Bugtest, Flow Audit & Missing Features Plan

## Status Legend
- [ ] Not tested / not built
- [~] In progress
- [x] Done / verified

---

## PART 1 — MANUAL BUGTEST CHECKLIST

Run through every flow below in a browser at `http://127.0.0.1:8000`.
Use the credentials: `admin@local.test` / `password`

---

### 1.1 — Registration & Verification Flow

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| R-01 | `GET /register` | Form loads with org name, name, email, password, confirm, notes, ToS checkbox | [ ] |
| R-02 | Submit with empty fields | Validation errors shown per field | [ ] |
| R-03 | Submit without checking ToS | "You must accept the terms" error | [ ] |
| R-04 | Submit with mismatched passwords | "Passwords do not match" shown inline | [ ] |
| R-05 | Submit valid form | Redirects to `/register/pending` with email shown | [ ] |
| R-06 | Check DB: `tenants.status` = `pending_verification`, `is_active` = 0 | Correct | [ ] |
| R-07 | Check DB: `users.is_active` = 0 | Correct | [ ] |
| R-08 | Try to login with new account | Blocked: "Please verify your email" + resend link | [ ] |
| R-09 | Visit `/verify-email/{token}` (copy from DB) | In `auto` mode: logs in. In `approval` mode: shows verification-success page | [ ] |
| R-10 | Visit expired token (set `created_at` to 3 days ago in DB) | Shows verification-invalid with "expired" reason and resend form | [ ] |
| R-11 | Visit already-used token | Shows verification-invalid with "already used" reason | [ ] |
| R-12 | `GET /resend-verification` | Form loads | [ ] |
| R-13 | Submit resend with unknown email | Redirects to pending page (no error — no email enumeration) | [ ] |
| R-14 | Submit resend with valid pending email | New token generated, redirects to pending page | [ ] |
| R-15 | Submit resend for already-active account | Redirects to login with "try logging in" message | [ ] |
| R-16 | Brute-force `/verify-email/{token}` 11 times | 429 Too Many Requests | [ ] |
| R-17 | Brute-force `POST /resend-verification` 6 times | 429 Too Many Requests | [ ] |

---

### 1.2 — Superadmin Approval Flow (REGISTRATION_MODE=approval)

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| A-01 | After email verification, `tenants.status` = `pending_approval` | Correct | [ ] |
| A-02 | Superadmin receives email notification | Email sent to all `is_superadmin=true` users | [ ] |
| A-03 | Login as superadmin | Redirects to `/superadmin` | [ ] |
| A-04 | Dashboard shows pending count badge in sidebar | Yellow badge with count | [ ] |
| A-05 | Dashboard shows "Pending Approval" card | Org name, admin email, verified date, approve/reject buttons | [ ] |
| A-06 | `/superadmin/approvals` page loads | All pending orgs listed oldest-first | [ ] |
| A-07 | Click "Approve" | Tenant status → active, user is_active → true, approval email sent | [ ] |
| A-08 | Approved tenant admin can now log in | Login succeeds, redirects to dashboard | [ ] |
| A-09 | Click "Reject" with reason | Tenant status → rejected, rejection email sent with reason | [ ] |
| A-10 | Rejected tenant admin tries to login | Blocked: "registration was not approved" | [ ] |
| A-11 | Superadmin clicks "Reconsider & Approve" on rejected tenant | Tenant activated, email sent | [ ] |

---

### 1.3 — Login & Session Security

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| L-01 | Login with wrong password | "Credentials do not match" error | [ ] |
| L-02 | Login with `pending_verification` account | Blocked with resend link | [ ] |
| L-03 | Login with `pending_approval` account | Blocked with pending message | [ ] |
| L-04 | Login with `rejected` account | Blocked with not approved message | [ ] |
| L-05 | Login with `suspended` tenant account | Blocked with suspended message | [ ] |
| L-06 | Login with `is_active=false` user | Blocked with deactivated message | [ ] |
| L-07 | Login with valid admin account | Redirects to `/dashboard` | [ ] |
| L-08 | Brute-force login 11 times | 429 Too Many Requests | [ ] |
| L-09 | Admin deactivates user mid-session (set `is_active=0` in DB) | Next request logs user out | [ ] |
| L-10 | Tenant suspended mid-session | Next request logs user out | [ ] |
| L-11 | Logout | Session cleared, redirects to login | [ ] |
| L-12 | Access `/dashboard` after logout | Redirects to login | [ ] |

---

### 1.4 — Invite Flow

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| I-01 | Admin visits `/users/invite` | Form + recent invites list | [ ] |
| I-02 | Generate invite for existing user email | Error: "already has an account" | [ ] |
| I-03 | Generate valid invite | Success flash + invite URL shown | [ ] |
| I-04 | Visit `/join/{token}` | Join form pre-filled with email (read-only), role shown | [ ] |
| I-05 | Submit join form with mismatched passwords | Validation error | [ ] |
| I-06 | Submit valid join form | Account created, logged in, redirects to dashboard | [ ] |
| I-07 | Visit expired token (`expires_at` in past) | Shows invite-invalid page | [ ] |
| I-08 | Visit used token (`used_at` not null) | Shows invite-invalid page | [ ] |
| I-09 | Generate second invite for same email (unused) | Old invite deleted, new one created | [ ] |
| I-10 | Logged-in admin visits `/join/{token}` | Should still work (route is public) | [ ] |
| I-11 | Brute-force `POST /join/{token}` 11 times | 429 Too Many Requests | [ ] |

---

### 1.5 — Records

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| RC-01 | Admin visits `/records` | List with search, pagination, per-page | [ ] |
| RC-02 | Teacher visits `/records` | List visible (read-only) | [ ] |
| RC-03 | Teacher visits `/records/create` | 403 Forbidden | [ ] |
| RC-04 | Teacher sees "Create Record" button on index | Should NOT be visible | [ ] |
| RC-05 | Admin creates record with duplicate ID number | Validation error: unique per tenant | [ ] |
| RC-06 | Admin creates record with dynamic fields | Fields saved in `record_field_values` | [ ] |
| RC-07 | Admin edits record | Dynamic fields pre-populated | [ ] |
| RC-08 | Admin deletes record | Redirects to index, audit log created | [ ] |
| RC-09 | Teacher sees Edit/Delete on `/records/{id}` | Should NOT be visible | [ ] |
| RC-10 | Staff can create/edit records | Allowed | [ ] |
| RC-11 | Student visits `/records` | 403 Forbidden (not in role group) | [ ] |

---

### 1.6 — Events

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| EV-01 | All roles visit `/events` | List visible | [ ] |
| EV-02 | Staff visits `/events/create` | 403 Forbidden | [ ] |
| EV-03 | Admin creates event | Redirects to events.index | [ ] |
| EV-04 | Admin edits event | Form pre-populated | [ ] |
| EV-05 | Admin deletes event | Redirects to events.index | [ ] |
| EV-06 | Event `end_date` before `start_date` | Validation error | [ ] |

---

### 1.7 — Attendance

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| AT-01 | Admin/staff/teacher visit `/attendance/create` | Form with event + record dropdowns | [ ] |
| AT-02 | Mark attendance for same person+event twice | Error: "already recorded" | [ ] |
| AT-03 | Admin edits attendance | Allowed | [ ] |
| AT-04 | Staff visits `/attendance/{id}/edit` | 403 Forbidden | [ ] |
| AT-05 | Teacher visits `/attendance/{id}/edit` | 403 Forbidden | [ ] |
| AT-06 | Admin deletes attendance | Redirects to index | [ ] |

---

### 1.8 — Scanner

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| SC-01 | Visit `/scanner` | Page loads with event dropdown | [ ] |
| SC-02 | Scan valid QR code | Record found, confirm dialog shown | [ ] |
| SC-03 | Scan unknown code | "No record found" error | [ ] |
| SC-04 | Scan same code twice (single mode) | "Already timed in" message | [ ] |
| SC-05 | Scan same code twice (time_in_out mode) | Second scan records time_out | [ ] |
| SC-06 | Scan without selecting event | Works (event_id nullable) | [ ] |
| SC-07 | `/scanner/debug/{code}` as non-admin | 403 Forbidden | [ ] |

---

### 1.9 — Reports

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| RP-01 | Admin/staff visit `/reports/create` | Form loads | [ ] |
| RP-02 | Teacher visits `/reports/create` | 403 Forbidden | [ ] |
| RP-03 | Generate attendance report | Data populated, redirects to show | [ ] |
| RP-04 | Export report as CSV | File downloads | [ ] |
| RP-05 | Delete report | Redirects to index | [ ] |
| RP-06 | Teacher sees "Generate Report" button | Should NOT be visible | [ ] |

---

### 1.10 — Users (Admin)

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| US-01 | Admin visits `/users` | List with search, role filter | [ ] |
| US-02 | Admin creates user | Redirects to index | [ ] |
| US-03 | Admin tries to edit self via `/users/{id}/edit` | Redirects to profile.edit with warning | [ ] |
| US-04 | Admin deactivates user | `is_active` = false | [ ] |
| US-05 | Admin deletes user | Removed from list | [ ] |
| US-06 | Non-admin visits `/users` | 403 Forbidden | [ ] |
| US-07 | Admin assigns `superadmin` role | Not possible (not in ASSIGNABLE_ROLES) | [ ] |

---

### 1.11 — Profile

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| PR-01 | All roles visit `/profile/edit` | Form loads in correct layout | [ ] |
| PR-02 | Superadmin visits `/profile/edit` | Superadmin layout (purple sidebar) | [ ] |
| PR-03 | Change name only | Saved, no password required | [ ] |
| PR-04 | Change email without current password | Error: current password required | [ ] |
| PR-05 | Change email with wrong current password | Error: incorrect password | [ ] |
| PR-06 | Change email with correct current password | Email updated | [ ] |
| PR-07 | Change password with wrong current password | Error | [ ] |
| PR-08 | Change password with mismatched new passwords | Validation error | [ ] |
| PR-09 | Change password successfully | Redirects to profile.show | [ ] |

---

### 1.12 — Configuration (Admin)

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| CF-01 | Admin visits `/admin/configuration` | Page loads | [ ] |
| CF-02 | Save scanner config | Saved, success toast | [ ] |
| CF-03 | Add dynamic field | Field appears in list | [ ] |
| CF-04 | Edit dynamic field | Changes saved | [ ] |
| CF-05 | Delete dynamic field | Removed from list | [ ] |
| CF-06 | Reorder dynamic fields | Order persisted | [ ] |
| CF-07 | Superadmin visits `/admin/configuration` | Should not 422 on getDynamicFields | [ ] |
| CF-08 | Non-admin visits `/admin/configuration` | 403 Forbidden | [ ] |

---

### 1.13 — Audit Logs

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| AL-01 | Admin visits `/audit-logs` | List with filters | [ ] |
| AL-02 | Create a record, check audit log | Entry appears with correct old/new values | [ ] |
| AL-03 | Update a record, check audit log | old_values and new_values both populated | [ ] |
| AL-04 | Delete a record, check audit log | new_values is null | [ ] |
| AL-05 | Staff visits `/audit-logs` | Allowed | [ ] |
| AL-06 | Teacher visits `/audit-logs` | 403 Forbidden | [ ] |

---

### 1.14 — Superadmin Panel

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| SA-01 | Login as superadmin | Redirects to `/superadmin` | [ ] |
| SA-02 | Dashboard stats correct | Total tenants, active, pending, users | [ ] |
| SA-03 | Create tenant manually | Tenant + admin user created, status=active | [ ] |
| SA-04 | Edit tenant name | Name updated in settings JSON | [ ] |
| SA-05 | Suspend tenant | `is_active` = false | [ ] |
| SA-06 | Impersonate tenant admin | Logged in as admin, impersonating bar shown | [ ] |
| SA-07 | Stop impersonating | Back as superadmin | [ ] |
| SA-08 | Delete tenant with users | Error: "cannot delete tenant with users" | [ ] |
| SA-09 | Delete tenant with no users | Deleted | [ ] |
| SA-10 | Superadmin visits `/profile/edit` | Superadmin layout shown | [ ] |
| SA-11 | Non-superadmin visits `/superadmin` | 403 Forbidden | [ ] |

---

### 1.15 — Error Pages

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| ER-01 | Visit non-existent route | Custom 404 page | [ ] |
| ER-02 | Access forbidden resource | Custom 403 page | [ ] |
| ER-03 | Trigger rate limit | Custom 429 page | [ ] |

---

### 1.16 — Static / Legal Pages

| Step | Action | Expected | Status |
|------|--------|----------|--------|
| SP-01 | Visit `/terms` | Terms of Service page loads | [ ] |
| SP-02 | Visit `/privacy` | Privacy Policy page loads | [ ] |
| SP-03 | ToS link on register page points to `/terms` | Correct | [ ] |
| SP-04 | Privacy link on register page points to `/privacy` | Correct | [ ] |
| SP-05 | Visit `/about` | About/landing page loads | [ ] |

---

## PART 2 — IDENTIFIED BUGS & MISSING ITEMS

---

### BUG-01 — ToS/Privacy links on register page are `href="#"` (dead links)
**Severity:** Medium
**Status:** ✅ FIXED — links now point to `route('terms')` and `route('privacy')` with `target="_blank"`

---

### BUG-02 — `records.blade.php` (index) is a flat file, not `records/index.blade.php`
**Severity:** Low — Maintainability
**Status:** ⏸ DEFERRED — works correctly, scheduled as separate refactor

---

### BUG-03 — `events.blade.php`, `attendance.blade.php`, `reports.blade.php`, `scanner.blade.php`, `audit-logs.blade.php`, `dashboard.blade.php` are flat files
**Severity:** Low
**Status:** ⏸ DEFERRED — same as BUG-02

---

### BUG-04 — `UserController::index` missing `perPage` variable passed to view
**Severity:** Low
**Status:** ✅ FIXED — `compact('users', 'perPage')` now in `UserController::index`

---

### BUG-05 — `AttendanceController::store` sets `time_in = now()` but no `time_out`
**Severity:** Low
**Status:** ✅ NOT A BUG — migration confirms `time_out` is `nullable()`, so omitting it is correct

---

### BUG-06 — `ReportController` has no `edit` or `update` method but resource route excludes them
**Severity:** None
**Status:** ✅ NOT A BUG — correctly excluded via `->except(['edit', 'update'])`

---

### BUG-07 — `ScannerController::scan` returns raw `stdClass` from `DB::selectOne`
**Severity:** Low
**Status:** ⚠️ STILL OPEN — `ScannerController::scan` still uses `DB::selectOne`. `markAttendance` was fixed to use Eloquent but `scan` was not. The `$record->data` is decoded inline as a workaround. Functional but inconsistent.
**Remaining fix:** Replace `DB::selectOne` in `scan()` with `Record::where(...)->first()`

---

### BUG-08 — `DashboardController` student dashboard uses raw JSON_EXTRACT
**Severity:** Low — MySQL-specific
**Status:** ⏸ DOCUMENTED KNOWN LIMITATION — MySQL-only, acceptable for current deployment target

---

### BUG-09 — `ConfigurationController::getDynamicFields` returns 422 for superadmin
**Severity:** High
**Status:** ✅ FIXED — guard added: `if (!$tenantId) return response()->json([])`

---

### BUG-10 — No `about` / landing page
**Severity:** Low
**Status:** ⏸ DEFERRED — root `/` redirects to login, acceptable for SaaS

---

### BUG-11 — `users/index.blade.php` missing per-page selector
**Severity:** Low
**Status:** ✅ FIXED — `$perPage` now passed from controller (BUG-04 fix covers this)

---

### BUG-12 — `EventController::store` validates `end_date` as `after:start_date`
**Severity:** Low
**Status:** ✅ ACCEPTABLE — works correctly, timezone edge cases documented as known limitation

---

### BUG-13 — No CSRF token meta tag in standalone auth pages
**Severity:** Low
**Status:** ✅ NOT A BUG — forms use `@csrf` directive which is correct

---

### BUG-14 — `CheckTenantActive` middleware not registered on `auth` routes
**Severity:** High
**Status:** ✅ FIXED — `CheckTenantActive` is in the `web` middleware group in `Kernel.php`, runs on every web request including all auth routes

---

### BUG-15 — `VerificationController::resend` resets `created_at`
**Severity:** Medium
**Status:** ✅ FIXED — new `email_verification_sent_at` column added via migration; `VerificationController` now uses it for expiry; `AuthController::register` sets it on initial registration

---

### BUG-16 — No `records/index.blade.php`
**Severity:** Low
**Status:** ⏸ DEFERRED — part of BUG-02 refactor

---

### BUG-17 — `InviteController::register` calls `Auth::login($user)` without session regeneration
**Severity:** Medium
**Status:** ✅ FIXED — `request()->session()->regenerate()` added after `Auth::login($user)`

---

### BUG-18 — No `favicon` in error pages (403, 404, 429, 500)
**Severity:** Low
**Status:** ✅ FIXED — favicon tags added to all four error views

---

### BUG-19 — `SuperadminController::approveTenant` activates ALL users
**Severity:** Medium
**Status:** ✅ FIXED — now only activates users with `admin` role: `whereJsonContains('roles', 'admin')->update(['is_active' => true])`

---

### BUG-20 — `UserController::store` uses wrong Rule::unique syntax
**Severity:** Medium
**Status:** ✅ FIXED — both `store` and `update` now use closure syntax: `Rule::unique('users')->where(fn($q) => $q->where('tenant_id', ...))`

---

## PART 3 — MISSING PAGES & ENDPOINTS

### 3.1 — Terms of Service (`/terms`)
- **Status:** ✅ DONE — `GET /terms` route + `resources/views/legal/terms.blade.php` created

### 3.2 — Privacy Policy (`/privacy`)
- **Status:** ✅ DONE — `GET /privacy` route + `resources/views/legal/privacy.blade.php` created

### 3.3 — Favicon in error pages
- **Status:** ✅ DONE — favicon tags added to 403, 404, 429, 500

### 3.4 — `email_verification_sent_at` column on tenants
- **Status:** ✅ DONE — migration `2026_05_05_000002_add_email_verification_sent_at_to_tenants.php` created; `VerificationController` and `AuthController` updated; `Tenant` model fillable + casts updated

### 3.5 — Session regeneration in `InviteController::register`
- **Status:** ✅ DONE — one line added

### 3.6 — `CheckTenantActive` middleware registration
- **Status:** ✅ VERIFIED — present in `web` middleware group in `Kernel.php`

### 3.7 — `UserController::index` missing `$perPage` in compact
- **Status:** ✅ DONE — fixed

### 3.8 — `UserController` email unique Rule closure syntax
- **Status:** ✅ DONE — fixed in both `store` and `update`

### 3.9 — SP-05: `/about` landing page
- **Status:** ⏸ DEFERRED — root redirects to login; acceptable for SaaS

---

## PART 4 — REMAINING OPEN ITEMS

### OPEN-01 — BUG-07: `ScannerController::scan` still uses `DB::selectOne`
**Severity:** Low
**Status:** ✅ FIXED — replaced with `Record::where(...)->first()`, `DB` import removed

### OPEN-02 — BUG-02/03/16: Flat view files
**Severity:** Low
**Files:** `records.blade.php`, `events.blade.php`, `attendance.blade.php`, `reports.blade.php`, `scanner.blade.php`, `audit-logs.blade.php`, `dashboard.blade.php`
**Fix:** Move to subdirectories as `index.blade.php` and update controller `return view()` calls
**Impact:** Maintainability only — all views function correctly

### OPEN-03 — BUG-08: MySQL-specific JSON_EXTRACT in student dashboard
**Severity:** Low
**File:** `app/Http/Controllers/DashboardController.php`
**Fix:** Use `whereJsonPath` or add dedicated `email` column to records
**Impact:** Breaks on SQLite tests only; MySQL production is unaffected

### OPEN-04 — SP-05: No `/about` landing page
**Severity:** Low
**Fix:** Create a simple marketing/landing page at `/about`
**Impact:** UX only — root `/` redirects to login which is acceptable

---

## PART 4 — BUILD ORDER FOR FIXES

### Batch 1 — Critical (breaks flows)
1. Verify `CheckTenantActive` is registered on `auth` group — `bootstrap/app.php`
2. Fix `InviteController::register` session regeneration — `InviteController.php`
3. Fix `SuperadminController::approveTenant` — only activate admin user
4. Fix `ConfigurationController::getDynamicFields` superadmin guard (BUG-09)

### Batch 2 — Medium (UX / correctness)
5. Add `email_verification_sent_at` migration + update `VerificationController`
6. Fix `UserController` email unique Rule syntax (store + update)
7. Fix `UserController::index` missing `$perPage`
8. Create `/terms` and `/privacy` routes + views
9. Update register page ToS/Privacy links

### Batch 3 — Low (polish)
10. Add favicon to error pages (403, 404, 429, 500)
11. Fix `ScannerController::scan` to use Eloquent `Record::` instead of `DB::selectOne`
12. Document BUG-08 (MySQL-specific JSON_EXTRACT) as known limitation

---

## PART 5 — TEST ENVIRONMENT SETUP

```bash
# Start server
c:\xampp\apps\php\php.exe artisan serve --host=127.0.0.1 --port=8000

# Reset to clean state
c:\xampp\apps\php\php.exe artisan migrate:fresh
c:\xampp\apps\php\php.exe artisan db:seed --class=SampleDataSeeder
c:\xampp\apps\php\php.exe artisan db:seed --class=DynamicFieldsSeeder

# Clear all caches before testing
c:\xampp\apps\php\php.exe artisan view:clear
c:\xampp\apps\php\php.exe artisan cache:clear
c:\xampp\apps\php\php.exe artisan config:clear
c:\xampp\apps\php\php.exe artisan route:clear

# Check all routes are registered
c:\xampp\apps\php\php.exe artisan route:list

# Open Tinker for DB inspection
c:\xampp\apps\php\php.exe artisan tinker
```

### Test Accounts (after seeding)
| Email | Password | Role |
|-------|----------|------|
| `admin@local.test` | `password` | Admin |
| `teacher@local.test` | `password` | Teacher |
| `staff@local.test` | `password` | Staff |
| `student@local.test` | `password` | Student |

### Create Superadmin via Tinker
```php
App\Models\User::where('email', 'admin@local.test')->update(['is_superadmin' => true, 'tenant_id' => null]);
```

### Simulate Pending Tenant via Tinker
```php
$t = App\Models\Tenant::first();
$t->update(['status' => 'pending_verification', 'is_active' => false, 'email_verification_token' => 'testtoken123']);
App\Models\User::where('tenant_id', $t->id)->update(['is_active' => false]);
// Then visit: http://127.0.0.1:8000/verify-email/testtoken123
```

---

## PART 6 — BRANDING CONFIG VERIFICATION

Check `config/branding.php` exists and has:
- `app_name`
- `tagline`
- `accent` (hex color)
- `logo_url` (nullable)
- `logo_white_url` (nullable)
- `website_url` (nullable)
- `support_url` (nullable)
- `registration_mode` (`auto` or `approval`)

```bash
c:\xampp\apps\php\php.exe artisan tinker
>>> config('branding')
```

---

## PART 7 — EMAIL TESTING

Since no real SMTP is configured in dev, use Laravel's `log` mail driver:

```env
MAIL_MAILER=log
```

Then check `storage/logs/laravel.log` after triggering:
- Registration → verification email
- Email verification → approval notification to superadmin
- Approval → tenant-approved email
- Rejection → tenant-rejected email
- Invite generation → check invite URL in log

---

*Last updated: auto-generated by Amazon Q*
*Project: RECAP — `c:\xampp\www\RECAP`*
