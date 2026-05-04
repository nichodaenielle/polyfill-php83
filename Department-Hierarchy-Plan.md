# Comprehensive Plan: University Department Hierarchy Implementation

## Current Architecture Analysis

### Existing Structure (RECAP Laravel Multi-Tenant Attendance System)
```
Tenant (University)
├── Users (JSON roles: ['admin','staff','teacher','student'])
│   ├── teachers: role='teacher' (Users table)
│   └── admins/staff: role='admin'/'staff'
├── Records (flexible entities)
│   └── students: type='student' (JSON data fields via DynamicFields)
└── Events (classes/sessions) → Attendance → Records (students)
```

**Key Observations:**
- **Teachers**: `Users` with `roles` containing `'teacher'`
- **Students**: `Records` with `type='student'`, dynamic fields (email, etc.)
- **No explicit hierarchy**: Departments/Subjects handled loosely (DynamicField 'department' sample exists)
- **Events**: `expected_attendees` JSON array of student `record_id`s
- **RBAC**: JSON `roles` array, middleware `role:admin,staff,...`
- **Dashboards**: Role-specific (teacher/student views query via roles/type)

### User Logic Correction/Enhancement
Your logic is **solid foundation** (1:M chains), enhanced for RECAP:

```
Tenant (University) 1 → * Departments
├── Department 1 → * Teachers (Users role='teacher' via department_id)
│   └── Teacher * ↔ * Subjects (stub codes)  [pivot: teacher_subjects]
│       └── Subject * ↔ * Students [pivot: student_subject_assignments with teacher_id]
└── Resources/Events scheduled per dept/subject/teacher
```

**Why this approach?**
- **Minimal disruption**: Leverage existing Users/Records, add FKs/pivots
- **Flexibility**: Many-to-many for:
  | Relation | Why M:M? |
  |----------|----------|
  | Teacher ↔ Subject | Teacher teaches multiple subjects |
  | Subject ↔ Student | Student enrolls multiple subjects |
  | Teacher ↔ Student (per subject) | Student has different teachers per subject |
  | Subject/Event ↔ Resources | Reusable resources across classes |
- **Scheduling**: Events with `department_id`, `subject_id`, `teacher_id` filters

## Detailed Implementation Plan

### Phase 1: Database Schema (Migrations)
```
1. departments
   - id, tenant_id, name, code, description
   - timestamps

2. Add to users: department_id (nullable, FK→departments)

3. subjects (stub codes)
   - id, tenant_id, department_id, code (unique/tenant), name, credits, semester
   - timestamps

4. teacher_subjects (pivot)
   - teacher_id (FK→users), subject_id
   - unique(teacher_id, subject_id)

5. student_subject_assignments (enrollments)
   - id, student_record_id (FK→records), subject_id, teacher_id, status ('enrolled','completed')
   - timestamps
   - unique(student_record_id, subject_id, teacher_id)  // one teacher per subject

6. Add to events:
   - department_id, subject_id, teacher_id (all nullable FKs)

7. resources (optional, or use Record type='resource')
   - Similar to subjects, with subject_events pivot
```

**Migration Order & Safety:**
```
php artisan make:migration add_department_id_to_users
php artisan make:migration create_departments_table
php artisan make:migration create_subjects_table
php artisan make:migration create_pivots_tables  // combined
php artisan make:migration add_hierarchy_fields_to_events
```

### Phase 2: Eloquent Models & Relationships
```
Department.php
```
```php
belongsTo(Tenant)
hasMany(Users::where('roles→teacher'))  // scopeTeachers()
hasMany(Subjects)
hasMany(Events)
```

```
User.php (extend)
```
```php
belongsTo(Department)  // $user->department
hasManyThrough(Subject::class, TeacherSubject::class)  // teacher's subjects
```

```
Subject.php
```
```php
belongsTo(Department), Tenant
belongsToMany(User::class, 'teacher_subjects', 'teacher_id')  // teachers
hasMany(StudentSubjectAssignment)
hasMany(Events)
```

```
Record.php (Student scope)
```
```php
scopeStudents()  // where type='student'
hasMany(StudentSubjectAssignment, 'student_record_id')
```

**New Pivot Models** (optional, for extra fields like enrollment_date):
```
StudentSubjectAssignment.php  // with teacher_id
```

### Phase 3: Controllers & Forms (CRUD Hierarchy)
```
1. DepartmentsController: CRUD → list/select for other forms
2. SubjectsController: CRUD, filter by department
3. Update UserController::create/edit → department dropdown (teachers only?)
4. EnrollmentController: assign students to subject+teacher
5. Update EventController: select dept→subject→teacher, auto-fill expected_attendees from assignments
```

**Filters/Scopes:**
```
- Teacher dashboard: filter events/students by $user->department/subjects
- Student dashboard: my_subjects → upcoming events
- Admin: hierarchy tree view (departments → teachers → subjects → students)
```

### Phase 4: Views & UI
```
1. Hierarchy dashboard tree
2. Forms: cascading selects (dept→subjects→teachers)
3. Teacher: \"My Classes\" (subjects list with enrollments)
4. Student: \"My Timetable\" (subjects/events)
5. Reports: per dept/subject/teacher attendance
```

### Phase 5: Business Logic Enhancements
```
- Event creation: validate teacher teaches subject
- Attendance: auto-suggest expected from assignments
- QR Codes: encode student_subject (for class-specific)
- Scheduling conflicts: teacher time overlap check
```

**Resources & Events/Classes:**
```
- Resources: Record type='resource' + subject_resources pivot
- OR dedicated Resource model + subject_events_resources pivot
- Events: already perfect, just add FK filters
```

### Phase 6: Seeders & Samples
```
php artisan make:seeder DepartmentSeeder
// Computer Science → Prof. Smith → Algorithms → 50 students enrolled
// Mathematics → Prof. Jones → Calculus → 40 students
```

### Phase 7: Permissions Update
```
- Admin: manage departments/subjects/assignments
- Teacher: view own dept/subjects/students
- Student: view own assignments/events
Update RoleMiddleware with granular checks
```

## Migration/Implementation Steps
```
1. Backup DB
2. Phase 1: Migrations → php artisan migrate
3. Phase 2: Models
4. Phase 3: Controllers (test each)
5. Phase 4: Views
6. Phase 5: Seeders → php artisan db:seed --class=DepartmentSeeder
7. Phase 6: Test full flow: create dept→teacher→subject→students→event→attendance
8. Phase 7: Permissions
9. Update DynamicFields: add dept/subject selectors
```

## Potential Challenges & Solutions
| Issue | Solution |
|-------|----------|
| Existing data | Migration: assign existing teachers/students to default 'General' dept |
| Performance | Indexes on all FKs, query scopes |
| Role conflicts | Teachers can have 'staff' too → dept_id shared |
| Student Records | Link via pivot, keep flexible data |

## Success Metrics
- ✅ Teacher sees only their dept/subjects/students/events
- ✅ Student sees assigned timetable
- ✅ Event auto-populates expected attendees
- ✅ Reports filterable by hierarchy level
- ✅ Full CRUD permissions respected

**Estimated Effort:** 2-3 days (with testing)

**Next:** Confirm plan → create TODO.md → implement Phase 1 migrations
