# DYNAMIC COLUMN TOGGLES IMPLEMENTATION PLAN

## Overview
Implement per-table dynamic column visibility toggles using existing DynamicField system.
Progress: [19/19] steps complete

## Step-by-Step Implementation

### Phase 1: Database & Models [3/3]
- [x] 1. Create `app/Models/DynamicEntityValue.php` (polymorphic model)
- [x] 2. Create migration `database/migrations/2026_05_08_000001_create_dynamic_entity_values_table.php`
- [x] 3. Create data migration `database/migrations/2026_05_08_000002_migrate_record_field_values_to_dynamic_entity_values.php`

### Phase 2: Relationships & API [3/3]
- [x] 4. Add `dynamicValues()` relationship to Record/Attendance/Event/Report/AuditLog models
- [x] 5. Add `apiDynamicFields(Request $request)` to ConfigurationController.php
- [x] 6. Add routes/api.php entry for `/api/dynamic-fields` → ConfigurationController@apiDynamicFields

### Phase 3: Backend Data Prep [5/5]
- [x] 7. RecordController::index() - eager load dynamicValues, pass $tableSlug='records', $categories=['student','staff','general']
- [x] 8. AttendanceController::index() - ^ ($tableSlug='attendance', $categories=['general'])
- [x] 9. EventController::index() - ^ ($tableSlug='events', $categories=['general'])
- [x] 10. ReportController::index() - ^ ($tableSlug='reports', $categories=['general'])
- [x] 11. AuditLogController::index() - ^ ($tableSlug='audit-logs', $categories=['general']) — fixed double-query bug, added AuditLog import

### Phase 4: Frontend [6/6]
- [x] 12. layouts/app.blade.php - Add global CSS + columnToggleJS() function — fixed orphaned duplicate code block (caused SyntaxError + initDynamicColumns not a function)
- [x] 13. resources/views/records.blade.php - thead toggle col + tbody dynamic <td>s + JS init('records')
- [x] 14. attendance/index.blade.php - ^ init('attendance') — moved to @push('scripts'), window. prefix
- [x] 15. events/index.blade.php - ^ init('events') — added dynamic cols + @push('scripts') init
- [x] 16. reports/index.blade.php - ^ init('reports') — moved to @push('scripts'), window. prefix
- [x] 17. audit-logs.blade.php - ^ init('audit-logs') — moved to @push('scripts'), window. prefix

### Phase 5: Deployment & Test [2/2]
- [x] 18. Run `php artisan migrate`
- [x] 19. Test: Add field in config → verify toggles/values in all tables
