# RECAP

RECAP is a SaaS web application designed for educational institutions and organizations to manage detailed records, attendance tracking via QR/barcode scanning, and calendar-based event planning with attendance reporting. The system supports multi-unit/multi-school environments with role-based access control (RBAC), CSRF protection, and other security measures. Built with PHP Laravel for scalability and mobile-friendliness.

## Features

- **Record Management**: Full CRUD operations for detailed records with advanced search and filtering.
- **Attendance System**: QR and barcode scanning for time-in and time-out.
- **Calendar and Event Management**: Event creation with attendee assignment and reporting.
- **Reporting**: PDF and Excel export for attendance reports.
- **Audit Logging**: Detailed logging of all actions for compliance.
- **Multi-Tenant**: Support for multiple organizations/units.

---

## Environment

- **PHP**: `c:\xampp\apps\php\php.exe` (PHP 8.5.4)
- **Project root**: `c:\xampp\www\RECAP`
- **Database**: MySQL via XAMPP — database name `recap`, user `root`, no password
- **Web**: `http://127.0.0.1:8000`
- **Default admin login**: `admin@local.test` / `password`

---

## Starting the Dev Server

Open a terminal in `c:\xampp\www\RECAP` and run:

```
c:\xampp\apps\php\php.exe artisan serve --host=127.0.0.1 --port=8000
```

Then open **http://127.0.0.1:8000** in your browser.

> Keep this terminal open while testing. Open a second terminal for other commands.

---

## First-Time Setup

Run these once after cloning or resetting the database:

```
c:\xampp\apps\php\php.exe composer.phar install
c:\xampp\apps\php\php.exe artisan key:generate
c:\xampp\apps\php\php.exe artisan migrate
c:\xampp\apps\php\php.exe artisan db:seed --class=SampleDataSeeder
c:\xampp\apps\php\php.exe artisan db:seed --class=DynamicFieldsSeeder
```

---

## Common Commands

```
# Start server
c:\xampp\apps\php\php.exe artisan serve --host=127.0.0.1 --port=8000

# Run all pending migrations
c:\xampp\apps\php\php.exe artisan migrate

# Roll back last migration batch
c:\xampp\apps\php\php.exe artisan migrate:rollback

# Check migration status
c:\xampp\apps\php\php.exe artisan migrate:status

# Clear all caches (run after any code change if page doesn't update)
c:\xampp\apps\php\php.exe artisan view:clear
c:\xampp\apps\php\php.exe artisan cache:clear
c:\xampp\apps\php\php.exe artisan config:clear
c:\xampp\apps\php\php.exe artisan route:clear

# List all registered routes
c:\xampp\apps\php\php.exe artisan route:list

# Open interactive REPL (Tinker) for testing queries
c:\xampp\apps\php\php.exe artisan tinker

# Run code style fixer (PSR-12)
c:\xampp\apps\php\php.exe vendor\bin\pint

# Run tests
c:\xampp\apps\php\php.exe artisan test
```

---

## Useful Tinker Snippets

Open Tinker with `c:\xampp\apps\php\php.exe artisan tinker`, then paste:

```php
// Count records per model
App\Models\Record::count();
App\Models\Attendance::count();
App\Models\Event::count();
App\Models\DynamicField::count();

// List all dynamic fields
App\Models\DynamicField::all(['id','name','label','category','active']);

// List all users
App\Models\User::all(['id','name','email','roles']);

// Check tenant
App\Models\Tenant::first();

// Test dynamic fields API query for a category
App\Models\DynamicField::where('tenant_id',1)->where('active',true)->where('category','student')->get();
```

---

## Test Pages & What to Check

| URL | What to test |
|-----|-------------|
| `/login` | Login with `admin@local.test` / `password` |
| `/dashboard` | Stats load, no errors |
| `/records` | List, search, pagination |
| `/records/create` | ID Number field, dynamic fields appear after selecting type, form submits |
| `/records/{id}/edit` | Dynamic fields load with saved values |
| `/attendance` | List with correct columns and status badges |
| `/attendance/create` | Event and record dropdowns populated |
| `/events` | List with status badges |
| `/events/create` | Form submits, redirects to show |
| `/reports` | List, generate, export CSV |
| `/scanner` | Scan button calls real API |
| `/admin/configuration` | Scanner save, add/edit/delete dynamic fields, modals work |
| `/audit-logs` | Actions logged after create/update/delete |

---

## Troubleshooting

| Problem | Fix |
|---------|-----|
| Page not updating after code change | Run `artisan view:clear && artisan cache:clear` |
| `Table 'recap.attendances' not found` | `Attendance` model needs `protected $table = 'attendance'` |
| Route not found | Run `artisan route:list` to verify; check `web.php` |
| 403 on dynamic fields fetch | Endpoint must be accessible to current user's role |
| 500 error | Check `storage\logs\laravel.log` for the full stack trace |
| Migration fails | Check `artisan migrate:status`; ensure `recap` DB exists in phpMyAdmin |

---

## Requirements

- PHP 8.2+
- Composer
- MySQL 5.7+ / 8.0+

## License

MIT
