# Teacher → Instructor Replacement Summary

## Completed Changes

### 1. Database & Migrations
- ✅ Created migration: `2026_05_07_000001_rename_teacher_to_instructor_comprehensive.php`
  - Renames `teacher_subjects` table to `instructor_subjects`

### 2. Models
- ✅ Created new model: `app/Models/InstructorSubject.php`
  - Replaces `TeacherSubject` model
  - References `instructor_subjects` table
- ✅ Updated `app/Models/User.php`
  - Changed `subjects()` relationship to use `instructor_subjects` table

### 3. Views
- ✅ Created `resources/views/dashboard/instructor.blade.php`
  - Renamed from `dashboard/teacher.blade.php`
- ✅ Updated `resources/views/departments/show.blade.php`
  - Changed "Teachers" section to "Instructors"
  - Updated form labels and route names
- ✅ Updated `resources/views/subjects/show.blade.php`
  - Changed "Teachers" section to "Instructors"
  - Updated form labels and route names
- ✅ Updated `resources/views/enrollments/create.blade.php`
  - Changed "Teacher" label to "Instructor"
  - Updated error messages
- ✅ Updated `resources/views/events/create.blade.php`
  - Changed "Teacher" label to "Instructor"
  - Updated form field names and IDs
- ✅ Updated `resources/views/events/edit.blade.php`
  - Changed "Teacher" label to "Instructor"
  - Updated form field names and IDs

### 4. Controllers
- ✅ Updated `app/Http/Controllers/DepartmentsController.php`
  - Renamed `assignTeacher()` → `assignInstructor()`
  - Renamed `removeTeacher()` → `removeInstructor()`
  - Updated method parameters and messages
- ✅ Updated `app/Http/Controllers/SubjectsController.php`
  - Renamed `assignInstructor()` method (already correct)
  - Renamed `removeInstructor()` method (already correct)
- ✅ Updated `app/Http/Controllers/DashboardController.php`
  - Changed view reference from `dashboard.teacher` to `dashboard.instructor`

### 5. Routes
- ✅ Updated `routes/web.php`
  - Changed route names:
    - `departments.assign-teacher` → `departments.assign-instructor`
    - `departments.remove-teacher` → `departments.remove-instructor`
    - `subjects.assign-teacher` → `subjects.assign-instructor`
    - `subjects.remove-teacher` → `subjects.remove-instructor`
  - Updated middleware group names from `role:admin,staff,teacher` to `role:admin,staff,instructor`
  - Updated route name `records.fields.teacher` → `records.fields.instructor`
  - Updated shared group from `role:student,staff,teacher,admin` to `role:student,staff,instructor,admin`

### 6. Sidebar Navigation
- ✅ Updated `resources/views/layouts/app.blade.php`
  - Changed `@if(in_array('teacher', ...))` to `@if(in_array('instructor', ...))`
  - Updated multi-role check from `['admin', 'teacher']` to `['admin', 'instructor']`

## Files Modified
1. `database/migrations/2026_05_07_000001_rename_teacher_to_instructor_comprehensive.php` (created)
2. `app/Models/InstructorSubject.php` (created)
3. `app/Models/User.php`
4. `app/Models/Event.php` (already uses `instructor_id`)
5. `app/Http/Controllers/DashboardController.php`
6. `app/Http/Controllers/DepartmentsController.php`
7. `app/Http/Controllers/SubjectsController.php`
8. `app/Http/Controllers/EnrollmentController.php` (already uses `instructorsForSubject`)
9. `routes/web.php`
10. `resources/views/dashboard/instructor.blade.php` (created)
11. `resources/views/departments/show.blade.php`
12. `resources/views/subjects/show.blade.php`
13. `resources/views/enrollments/create.blade.php`
14. `resources/views/events/create.blade.php`
15. `resources/views/events/edit.blade.php`
16. `resources/views/layouts/app.blade.php`

## Next Steps
1. Run migration: `php artisan migrate`
2. Clear caches: `php artisan view:clear && php artisan cache:clear`
3. Test all instructor-related flows:
   - Department instructor assignment
   - Subject instructor assignment
   - Event creation/editing with instructor selection
   - Student enrollment with instructor assignment
   - Sidebar navigation for instructor role

## Notes
- The old `TeacherSubject` model file can be deleted after migration
- The old `dashboard/teacher.blade.php` view file can be deleted after migration
- All role checks now use `'instructor'` instead of `'teacher'`
- Database column `instructor_id` in events table was already in place
- All relationships and foreign keys have been updated
