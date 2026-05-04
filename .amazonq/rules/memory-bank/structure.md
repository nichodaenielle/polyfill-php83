# RECAP - Project Structure

## Directory Layout

```
RECAP/
├── app/
│   ├── Console/Commands/       # Artisan custom commands
│   ├── Exceptions/Handler.php  # Global exception handling
│   ├── Http/
│   │   ├── Controllers/        # Request handlers (one per resource)
│   │   ├── Middleware/         # RoleMiddleware (RBAC enforcement)
│   │   └── Kernel.php          # Middleware registration
│   ├── Models/                 # Eloquent models
│   └── Providers/              # Service providers
├── config/                     # Laravel config files
├── database/
│   ├── migrations/             # Ordered schema migrations (21 total)
│   └── seeders/                # Sample data and dynamic field seeders
├── public/                     # Web root (index.php, .htaccess)
├── resources/views/            # Blade templates
│   ├── admin/                  # Admin-only views
│   ├── attendance/             # Attendance CRUD views
│   ├── auth/                   # Login views
│   ├── dashboard/              # Role-specific dashboards (admin/teacher/staff/student/default)
│   ├── layouts/                # Shared layout templates
│   ├── records/                # Record CRUD views
│   └── reports/                # Report views
├── routes/
│   ├── web.php                 # All web routes with role middleware groups
│   ├── api.php                 # API routes
│   └── console.php             # Artisan schedule definitions
└── storage/                    # Logs, cached views, sessions
```

## Core Models & Relationships

| Model | Key Fields | Relationships |
|---|---|---|
| `Tenant` | name, domain, database, settings (JSON) | hasMany: users, records, events, attendance, reports, auditLogs |
| `User` | tenant_id, name, email, password, roles (JSON array) | belongsTo: tenant; hasMany: auditLogs |
| `Record` | tenant_id, type, name, data (JSON), qr_code, barcode | belongsTo: tenant; hasMany: attendance, fieldValues |
| `Event` | tenant_id, name, start_date, end_date, status | belongsTo: tenant |
| `Attendance` | tenant_id, record_id, event_id, time_in, time_out, status, marked_by | belongsTo: tenant, record, event |
| `Report` | tenant_id, name, type, filters, data (JSON), created_by | belongsTo: tenant |
| `AuditLog` | tenant_id, user_id, action, table_name, record_id, old_values (JSON), new_values (JSON), ip_address | belongsTo: tenant, user |
| `DynamicField` | tenant_id, category, name, type, options, order | — |
| `RecordFieldValue` | record_id, dynamic_field_id, value | belongsTo: record, dynamicField |
| `ScannerConfig` | tenant_id, key, value | — |

## Controllers

| Controller | Responsibility |
|---|---|
| `AuthController` | Login/logout |
| `DashboardController` | Role-branched dashboard views |
| `RecordController` | Record CRUD + dynamic field values |
| `AttendanceController` | Attendance CRUD |
| `EventController` | Event CRUD |
| `ReportController` | Report generation + CSV export |
| `ScannerController` | QR/barcode scan + attendance marking (JSON API) |
| `ConfigurationController` | Admin scanner config + dynamic field management |

## Middleware Stack

- Global: TrustProxies, HandleCors, ValidatePostSize, TrimStrings, ConvertEmptyStringsToNull
- Web group: EncryptCookies, StartSession, ShareErrorsFromSession, VerifyCsrfToken, SubstituteBindings
- Route-level: `auth`, `guest`, `role:admin|teacher|staff|student`

## Architectural Patterns

- **Multi-tenancy**: Soft tenant isolation via `tenant_id` column on every data table; no separate databases per tenant.
- **RBAC**: `roles` stored as JSON array on `User`; `RoleMiddleware` checks intersection of user roles vs. required roles.
- **Audit Trail**: Every controller duplicates a `logAudit()` private method that writes to `audit_logs` with old/new values.
- **Role-branched Dashboard**: `DashboardController` dispatches to private methods per role, each returning a different view.
- **Dynamic Fields**: Admin defines fields per category; `RecordFieldValue` stores EAV-style values linked to records.
- **Scanner API**: `ScannerController` returns JSON responses; frontend handles scan flow via JavaScript.
