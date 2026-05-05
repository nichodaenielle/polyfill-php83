# RECAP — RBAC Consistency & Route Access Plan

## Status Legend
- [ ] Not fixed
- [x] Fixed / correct

---

## PART 1 — AUTHORITY MATRIX (Source of Truth)

| Resource / Action | Admin | Staff | Teacher | Student |
|---|:---:|:---:|:---:|:---:|
| **Dashboard** | ✅ | ✅ | ✅ | ✅ |
| **Profile** view/edit/password | ✅ | ✅ | ✅ | ✅ |
| **Scanner** use | ✅ | ✅ | ✅ | ❌ |
| **Records** index/show | ✅ | ✅ | ✅ | ❌ |
| **Records** create/edit/delete | ✅ | ✅ | ❌ | ❌ |
| **Events** index/show | ✅ | ✅ | ✅ | ✅ |
| **Events** create/edit/delete | ✅ | ❌ | ❌ | ❌ |
| **Attendance** index/show | ✅ | ✅ | ✅ | ✅ |
| **Attendance** create/store | ✅ | ✅ | ✅ | ❌ |
| **Attendance** edit/update/delete | ✅ | ❌ | ❌ | ❌ |
| **Reports** index/show | ✅ | ✅ | ✅ | ✅ |
| **Reports** create/store/delete/export | ✅ | ✅ | ❌ | ❌ |
| **Audit Logs** index | ✅ | ✅ | ❌ | ❌ |
| **Departments** index/show | ✅ | ✅ | ✅ | ❌ |
| **Departments** create/edit/delete | ✅ | ❌ | ❌ | ❌ |
| **Subjects** index/show | ✅ | ✅ | ✅ | ❌ |
| **Subjects** create/edit/delete | ✅ | ❌ | ❌ | ❌ |
| **Enrollments** index | ✅ | ✅ | ✅ | ❌ |
| **Enrollments** create/delete | ✅ | ❌ | ❌ | ❌ |
| **Users** all CRUD | ✅ | ❌ | ❌ | ❌ |
| **Invite** create/store | ✅ | ❌ | ❌ | ❌ |
| **Configuration** all | ✅ | ❌ | ❌ | ❌ |
| **Scanner debug** | ✅ | ❌ | ❌ | ❌ |

---

## PART 2 — CURRENT ROUTE STATE vs REQUIRED STATE

### 2.1 — Issues Found

| # | Route | Current Group | Required Group | Status |
|---|-------|--------------|----------------|--------|
| R-01 | `GET /departments` | `role:admin,staff` | `role:admin,staff,teacher` | [x] |
| R-02 | `GET /departments/{id}` | `role:admin,staff` | `role:admin,staff,teacher` | [x] |
| R-03 | `GET /departments/create` | `role:admin` | `role:admin` | [x] correct |
| R-04 | `POST /departments` | `role:admin` | `role:admin` | [x] correct |
| R-05 | `GET /departments/{id}/edit` | `role:admin` | `role:admin` | [x] correct |
| R-06 | `PUT /departments/{id}` | `role:admin` | `role:admin` | [x] correct |
| R-07 | `DELETE /departments/{id}` | `role:admin` | `role:admin` | [x] correct |
| R-08 | `GET /subjects` | `role:admin,staff` | `role:admin,staff,teacher` | [x] |
| R-09 | `GET /subjects/{id}` | `role:admin,staff` | `role:admin,staff,teacher` | [x] |
| R-10 | `GET /subjects/create` | `role:admin` | `role:admin` | [x] correct |
| R-11 | `GET /enrollments` | `role:admin` (resource) | `role:admin,staff,teacher` | [x] |
| R-12 | `GET /enrollments/create` | `role:admin` | `role:admin` | [x] correct |
| R-13 | `POST /enrollments` | `role:admin` | `role:admin` | [x] correct |
| R-14 | `DELETE /enrollments/{id}` | `role:admin` | `role:admin` | [x] correct |
| R-15 | `GET /subjects/{subject}/teachers` | `role:admin` | `role:admin,staff,teacher` | [x] |

### 2.2 — Sidebar links that point to inaccessible routes

| Role | Sidebar Link | Route | Current Access | Issue |
|------|-------------|-------|----------------|-------|
| Staff | Departments | `departments.index` | ✅ accessible | — |
| Staff | (no enrollment link) | `enrollments.index` | ❌ 403 | Staff has no enrollment link — OK |
| Teacher | Departments | No sidebar link | ❌ 403 if visited | R-01 fix needed |
| Teacher | Subjects | No sidebar link | ❌ 403 if visited | R-08 fix needed |

### 2.3 — Root cause of `/departments/create` 403 for staff

Staff visits `/departments` (now accessible via `role:admin,staff`).
The departments index page shows a "Create Department" button to all users who can see the page.
Staff clicks it → hits `GET /departments/create` which is inside `role:admin` only → 403.

**Fix:** Guard the "Create Department" button in the view with `@if(in_array('admin', auth()->user()->roles ?? []))`.

---

## PART 3 — COMPLETE FIX PLAN

### Fix 1 — Move department/subject/enrollment read-only routes to `role:admin,staff,teacher`

**File:** `routes/web.php`

Move these from `role:admin,staff` to a new `role:admin,staff,teacher` group:
- `GET /departments` → `departments.index`
- `GET /departments/{department}` → `departments.show`
- `GET /subjects` → `subjects.index`
- `GET /subjects/{subject}` → `subjects.show`
- `GET /enrollments` → `enrollments.index` (currently missing entirely for non-admin)
- `GET /subjects/{subject}/teachers` → `subjects.teachers` (used by enrollment form AJAX)

### Fix 2 — Guard "Create/Edit/Delete" buttons in department/subject/enrollment views

**Files:** `resources/views/departments/index.blade.php`, `subjects/index.blade.php`, `enrollments/index.blade.php`

Wrap all mutating action buttons with:
```blade
@if(in_array('admin', auth()->user()->roles ?? []))
    <!-- Create / Edit / Delete buttons -->
@endif
```

### Fix 3 — Add Departments/Subjects sidebar link for teacher

**File:** `resources/views/layouts/app.blade.php`

Teacher sidebar currently has no link to Departments or Subjects even though teachers
need to see them when creating events (department/subject cascade dropdowns).
Add a read-only "Departments" link to the teacher Teaching section.

### Fix 4 — Enrollment index accessible to staff and teacher (read-only)

Staff and teacher need to see enrollment lists to understand which students are in which
subjects. Currently `enrollments.index` is only accessible to admin.

---

## PART 4 — COMPLETE ROUTE ACCESS TABLE (After Fixes)

```
role:admin only
├── GET    /users
├── GET    /users/create
├── POST   /users
├── GET    /users/{id}/edit
├── PUT    /users/{id}
├── DELETE /users/{id}
├── GET    /users/invite
├── POST   /users/invite
├── GET    /departments/create
├── POST   /departments
├── GET    /departments/{id}/edit
├── PUT    /departments/{id}
├── DELETE /departments/{id}
├── GET    /subjects/create
├── POST   /subjects
├── GET    /subjects/{id}/edit
├── PUT    /subjects/{id}
├── DELETE /subjects/{id}
├── GET    /enrollments/create
├── POST   /enrollments
├── DELETE /enrollments/{id}
├── GET    /events/create
├── POST   /events
├── GET    /events/{id}/edit
├── PUT    /events/{id}
├── DELETE /events/{id}
├── GET    /attendance/{id}/edit
├── PUT    /attendance/{id}
├── DELETE /attendance/{id}
├── GET    /admin/configuration
├── POST   /admin/config/*
└── GET    /scanner/debug/{code}

role:admin,staff
├── GET    /audit-logs
├── GET    /records/create
├── POST   /records
├── GET    /records/{id}/edit
├── PUT    /records/{id}
├── DELETE /records/{id}
├── GET    /records/fields/{category}
├── GET    /reports/create
├── POST   /reports
├── DELETE /reports/{id}
└── GET    /reports/{id}/export

role:admin,staff,teacher  ← FIXES APPLIED HERE
├── GET    /departments
├── GET    /departments/{id}
├── GET    /subjects
├── GET    /subjects/{id}
├── GET    /enrollments
├── GET    /subjects/{subject}/teachers
├── GET    /attendance/create
└── POST   /attendance

role:admin,staff,teacher,student  (all authenticated)
├── GET    /dashboard
├── GET    /profile
├── GET    /profile/edit
├── PUT    /profile
├── PUT    /profile/password
├── GET    /events
├── GET    /events/{id}
├── GET    /records
├── GET    /records/{id}
├── GET    /attendance
├── GET    /attendance/{id}
├── GET    /reports
└── GET    /reports/{id}

role:admin,staff,teacher  (scanner)
├── GET    /scanner
├── POST   /scanner/scan
└── POST   /scanner/attendance
```

---

## PART 5 — VIEW BUTTON GUARDS NEEDED

| View | Button | Current Guard | Required Guard |
|------|--------|--------------|----------------|
| `departments/index.blade.php` | Create Department | None | `role:admin` |
| `departments/show.blade.php` | Edit / Delete | None | `role:admin` |
| `subjects/index.blade.php` | Create Subject | None | `role:admin` |
| `subjects/show.blade.php` | Edit / Delete | None | `role:admin` |
| `enrollments/index.blade.php` | Enroll Student / Delete | None | `role:admin` |

---

## PART 6 — BUILD ORDER

| Step | Fix | File(s) |
|------|-----|---------|
| 1 | Move dept/subject/enrollment read-only to `role:admin,staff,teacher` | `routes/web.php` | [x]
| 2 | Guard Create/Edit/Delete buttons in departments views | `departments/index.blade.php`, `departments/show.blade.php` | [x]
| 3 | Guard Create/Edit/Delete buttons in subjects views | `subjects/index.blade.php`, `subjects/show.blade.php` | [x]
| 4 | Guard Create/Delete buttons in enrollments view | `enrollments/index.blade.php` | [x]
| 5 | Add Departments link to teacher sidebar | `layouts/app.blade.php` | [x]

---

*Last updated: auto-generated by Amazon Q*
*Project: RECAP — `c:\xampp\www\RECAP`*
