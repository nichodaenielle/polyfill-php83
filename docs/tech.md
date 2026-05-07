# RECAP - Technology Stack

## Core Stack

| Layer | Technology | Version |
|---|---|---|
| Language | PHP | ^8.2 |
| Framework | Laravel | ^12.0 |
| Database | MySQL (default) | 5.7+ / 8.0+ |
| REPL/Tinker | laravel/tinker | ^2.9 |

## Dev Dependencies

| Package | Purpose |
|---|---|
| fakerphp/faker ^1.23 | Test data generation |
| laravel/pint ^1.13 | PHP code style fixer (PSR-12) |
| laravel/sail ^1.26 | Docker dev environment |
| mockery/mockery ^1.6 | Mocking in tests |
| nunomaduro/collision ^8.0 | Better CLI error output |
| phpunit/phpunit ^11.0.1 | Unit/feature testing |

## Environment Configuration (.env)

| Key | Default | Notes |
|---|---|---|
| DB_CONNECTION | mysql | MySQL used in dev/prod |
| DB_DATABASE | recap | Single database, tenant_id scoping |
| CACHE_DRIVER | file | No Redis required by default |
| SESSION_DRIVER | file | File-based sessions |
| QUEUE_CONNECTION | sync | No queue worker needed by default |
| BROADCAST_DRIVER | log | No real-time push by default |

## Database Schema Notes

- 21 migrations, all prefixed `2026_05_02_000XXX_`
- All tenant-scoped tables have composite indexes on `(tenant_id, ...)` for query performance
- Key indexes: `attendance(tenant_id, event_id, record_id)`, `users(tenant_id, email)`, `audit_logs(tenant_id, table_name)`
- JSON columns: `tenants.settings`, `users.roles`, `records.data`, `audit_logs.old_values`, `audit_logs.new_values`, `reports.filters`, `reports.data`
- `AuditLog` uses `created_at` only (`UPDATED_AT = null`)

## Development Commands

```bash
# Install dependencies
composer install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database
php artisan migrate
php artisan db:seed --class=SampleDataSeeder
php artisan db:seed --class=DynamicFieldsSeeder

# Development server
php artisan serve

# Code style (Laravel Pint / PSR-12)
./vendor/bin/pint

# Tests
php artisan test
./vendor/bin/phpunit

# Tinker REPL
php artisan tinker

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## Autoloading (PSR-4)

| Namespace | Path |
|---|---|
| `App\` | `app/` |
| `Database\Factories\` | `database/factories/` |
| `Database\Seeders\` | `database/seeders/` |
| `Tests\` | `tests/` |

## Deployment Notes

- Runs on XAMPP (Windows dev) at `c:\xampp\www\RECAP`
- Web root: `public/` — configure virtual host to point here
- `composer-setup.php` and `composer.phar` present in root (local Composer install)
- No asset build pipeline (no npm/webpack/vite) — pure Blade + inline CSS/JS
