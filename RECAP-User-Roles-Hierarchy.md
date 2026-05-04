# RECAP User Account Hierarchy, Roles, Relations & Access

## Overview
RECAP uses **multi-tenant Role-Based Access Control (RBAC)**:

- **Superadmins**: Global platform administrators (`is_superadmin=true`, no `tenant_id`)
- **Tenant-scoped Users**: Belong to one Tenant with JSON `roles` array: `['admin', 'staff', 'teacher', 'student']`
- **Multi-role support**: Users can have multiple roles (e.g., `['admin', 'teacher']`)

## Database Structure

**`users` table** (`database/migrations/2026_05_02_000002_create_users_table.php`):
```
id (PK)
├── tenant_id (FK → tenants, cascade delete)
├── name, email (unique), password
├── roles (JSON array)
├── is_superadmin (boolean, default: false)
├── is_active (boolean)
└── timestamps
```

**User Model Relations** (`app/Models/User.php`):
```
tenant() → belongsTo(Tenant::class)
auditLogs() → hasMany(AuditLog::class)
```

## Role Hierarchy Tree

```
SUPERADMIN (is_superadmin=true)
├── Bypass ALL tenant scopes & middleware
├── Global tenant/user management
└── Can impersonate tenant admins

TENANT ADMIN (roles: ['admin'])
├── Full CRUD: users/events/records/attendance/reports/config
├── User invites (any role)
├── Audit logs access
└── Inherits Staff+ privileges

TENANT STAFF (roles: ['staff'])
├── Records/Reports CRUD & export
├── Full Attendance CRUD
└── Scanner access

TENANT TEACHER (roles: ['teacher'])
├── Read: records/events/reports/attendance
├── Attendance: create/store only
└── Scanner access

TENANT STUDENT (roles: ['student'])
├── Read-only: events/attendance/records/reports
└── Personal attendance dashboard
```

## Permissions Matrix

| Feature          | Superadmin | Admin     | Staff     | Teacher   | Student   |
|------------------|------------|-----------|-----------|-----------|-----------|
| **Users**        | Global     | CRUD      | -         | -         | -         |
| **Events**       | Global     | CRUD      | Read      | Read      | Read      |
| **Records**      | Global     | CRUD      | CRUD      | Read      | Read      |
| **Attendance**   | Global     | Full CRUD | Full CRUD | Create    | Read      |
| **Reports**      | Global     | CRUD/Exp  | CRUD/Exp  | Read      | Read      |
| **Scanner**      | ✅         | ✅         | ✅         | ✅         | ?         |
| **Config**       | Global     | Full      | -         | -         | -         |
| **Audit Logs**   | Global     | View      | -         | -         | -         |

## Access Control Implementation

### Middleware (`app/Http/Kernel.php`)
```
'role:admin,staff,...' → RoleMiddleware
'superadmin' → SuperadminMiddleware  
'tenant.active' → CheckTenantActive
```

### RoleMiddleware Logic
```php
if ($user->is_superadmin) return $next($request);

$userRoles = $user->roles ?? [];
$hasRole = array_intersect($roles, $userRoles); // Multi-role check
```

### Route Protection (`routes/web.php`)
Strict nested groups:
```php
// Admin-only
Route::middleware('role:admin') → users/events/attendance.edit/audit/config

// Admin+Staff  
Route::middleware('role:admin,staff') → records/reports

// Admin+Staff+Teacher
Route::middleware('role:admin,staff,teacher') → attendance.create/store

// All roles read-only
Route::middleware('role:student,staff,teacher,admin') → indexes/shows
```

## Special Features

**Superadmin**:
- `/superadmin/*` routes
- Tenant creation (auto-creates tenant admin)
- Impersonation: `session(['impersonating_as' => admin_id])`

**Valid Roles** (`InviteController::VALID_ROLES`):
```
['admin', 'staff', 'teacher', 'student']
```

**Dynamic Fields**: Categorized `['student', 'staff', 'general']`

**Dashboards**: Role-specific views:
- `dashboard.admin` / `teacher` / `staff` / `student`

## Key Relations
```
Tenant 1 ↔ * Users
Superadmin * → impersonates → Tenant Admin
User * → auditLogs
roles JSON → RBAC gates
```

---

**Generated from code analysis**: migrations, User.php, routes/web.php, middleware, controllers.

Test: Login as different roles → observe route access/dashboard differences.
