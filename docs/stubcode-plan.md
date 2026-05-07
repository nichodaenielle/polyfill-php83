# RECAP — Stub Code Plan
## Student Grouping via Subject Codes + Event Expected Attendees

## Status Legend
- [ ] Not started
- [~] In progress
- [x] Done

---

## Overview

A **stub code** is simply the existing `subjects.code` field (e.g., `CS101`, `MATH201`).
Staff bind students to a subject code via the existing enrollment system
(`student_subject_assignments`). Teachers then create an event and select a subject code
as the source of expected attendees — the system resolves all enrolled students for that
subject and stores their `record_id` list in `events.expected_attendees`.

No new tables are needed. The work is:
1. Restrict enrollment creation to staff (already done in routes — admin only; needs staff added)
2. Add a "populate from subject" button on the event create/edit form
3. Resolve enrolled students → record IDs when saving the event
4. Show expected vs actual attendance on the event show page

---

## Current State (What Already Exists)

| Thing | Status |
|-------|--------|
| `subjects` table with `code` column | ✅ exists |
| `student_subject_assignments` table | ✅ exists |
| `events.expected_attendees` JSON column | ✅ exists, cast to array |
| `events.subject_id` FK | ✅ exists |
| `EnrollmentController` store/index | ✅ exists |
| Enrollment create restricted to admin only | ⚠️ needs staff added |
| Event create form has subject dropdown | ✅ exists |
| Event create populates `expected_attendees` | ❌ not implemented |
| Event show displays expected vs actual | ❌ not implemented |

---

## PART 1 — RBAC: Allow Staff to Create Enrollments

Per the authority matrix update: staff should be able to bind students to subject codes.

**File:** `routes/web.php`

Current:
```php
Route::resource('enrollments', EnrollmentController::class)->except(['edit', 'show']);
// inside role:admin only
```

Required: move `enrollments.create` and `enrollments.store` to `role:admin,staff`:

```php
// role:admin only — keep destroy here
Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])->name('enrollments.destroy');
Route::put('/enrollments/{enrollment}', [EnrollmentController::class, 'update'])->name('enrollments.update');
Route::get('/enrollments/create', [EnrollmentController::class, 'create'])->name('enrollments.create');
Route::post('/enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
// move create/store to role:admin,staff group
```

Simpler approach — split the resource:
```php
// In role:admin group:
Route::resource('enrollments', EnrollmentController::class)->only(['destroy', 'update']);

// In role:admin,staff group (alongside attendance.create):
Route::resource('enrollments', EnrollmentController::class)->only(['create', 'store']);
```

**Also update:** `enrollments/index.blade.php` — "+ Enroll Student" button guard:
Change from `@if(in_array('admin', ...))` to `@if(in_array('admin', ...) || in_array('staff', ...))`

---

## PART 2 — Event Form: Populate Expected Attendees from Subject

When a teacher selects a subject on the event create/edit form, a "Use enrolled students"
button appears. Clicking it fetches enrolled student record IDs for that subject via AJAX
and populates a hidden multi-select (or visible checklist) as `expected_attendees[]`.

### 2.1 — New JSON Endpoint

**Controller:** `EnrollmentController` — add method `enrolledRecordsForSubject`

```php
public function enrolledRecordsForSubject(Subject $subject)
{
    if ($subject->tenant_id !== Auth::user()->tenant_id) abort(403);

    $records = StudentSubjectAssignment::with('studentRecord:id,name,qr_code')
        ->where('subject_id', $subject->id)
        ->where('status', 'enrolled')
        ->get()
        ->map(fn($a) => [
            'id'      => $a->studentRecord->id,
            'name'    => $a->studentRecord->name,
            'qr_code' => $a->studentRecord->qr_code,
        ]);

    return response()->json($records);
}
```

**Route:** add to `role:admin,staff,teacher` group in `web.php`:
```php
Route::get('/subjects/{subject}/enrolled-records', [EnrollmentController::class, 'enrolledRecordsForSubject'])
    ->name('subjects.enrolled-records');
```

### 2.2 — Event Create/Edit Form Changes

**File:** `resources/views/events/create.blade.php` and `events/edit.blade.php`

Add below the subject dropdown in the Academic Hierarchy section:

```html
<!-- Expected Attendees from Subject -->
<div id="expected-attendees-section" style="display:none;margin-top:12px;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
        <label class="form-label" style="margin:0;">Expected Attendees</label>
        <button type="button" id="load-enrolled-btn" class="btn btn-sm btn-secondary">
            Load enrolled students
        </button>
    </div>
    <div id="enrolled-list" style="max-height:200px;overflow-y:auto;border:1px solid var(--border);border-radius:8px;padding:8px;display:none;"></div>
    <div id="enrolled-count" style="font-size:0.75rem;color:var(--text-secondary);margin-top:4px;"></div>
    <!-- Hidden inputs for expected_attendees[] -->
    <div id="expected-attendees-inputs"></div>
</div>
```

**JS logic (in @push('select2')):**

```javascript
// Show expected attendees section when subject is selected
$('#subject_select').on('change', function() {
    const subjectId = $(this).val();
    if (subjectId) {
        $('#expected-attendees-section').show();
    } else {
        $('#expected-attendees-section').hide();
        clearEnrolled();
    }
});

$('#load-enrolled-btn').on('click', function() {
    const subjectId = $('#subject_select').val();
    if (!subjectId) return;

    $(this).text('Loading...').prop('disabled', true);

    $.get('/subjects/' + subjectId + '/enrolled-records', function(data) {
        $('#enrolled-list').empty().show();
        $('#expected-attendees-inputs').empty();

        if (!data.length) {
            $('#enrolled-list').html('<p style="color:var(--text-muted);font-size:0.8rem;padding:4px;">No enrolled students found.</p>');
            $('#enrolled-count').text('0 students');
        } else {
            data.forEach(function(r) {
                $('#enrolled-list').append(
                    '<div style="padding:4px 0;font-size:0.8rem;border-bottom:1px solid var(--border);">' +
                    r.name + ' <span style="color:var(--text-muted);">(' + (r.qr_code || '—') + ')</span></div>'
                );
                $('#expected-attendees-inputs').append(
                    '<input type="hidden" name="expected_attendees[]" value="' + r.id + '">'
                );
            });
            $('#enrolled-count').text(data.length + ' student(s) will be set as expected attendees.');
        }

        $('#load-enrolled-btn').text('Reload').prop('disabled', false);
    }).fail(function() {
        $('#enrolled-count').text('Failed to load. Try again.');
        $('#load-enrolled-btn').text('Load enrolled students').prop('disabled', false);
    });
});

function clearEnrolled() {
    $('#enrolled-list').empty().hide();
    $('#expected-attendees-inputs').empty();
    $('#enrolled-count').text('');
}
```

**For edit form:** pre-populate the enrolled list display if `$event->expected_attendees` is set,
and show the section if `$event->subject_id` is set.

### 2.3 — EventController Store/Update Changes

**File:** `app/Http/Controllers/EventController.php`

Add to validation:
```php
'expected_attendees'   => 'nullable|array',
'expected_attendees.*' => 'integer|exists:records,id',
```

Add to `Event::create(...)` and `$event->update(...)`:
```php
'expected_attendees' => $request->expected_attendees ?? [],
```

---

## PART 3 — Event Show: Expected vs Actual Attendance

**File:** `resources/views/events/show.blade.php`

Add a section that shows:
- Total expected: count of `expected_attendees` array
- Total attended: count of attendance records for this event
- Absent (expected but not attended): diff between the two sets
- A table listing each expected student with their attendance status

**Controller:** `EventController::show` — pass additional data:

```php
public function show(Event $event)
{
    if ($event->tenant_id !== Auth::user()->tenant_id) abort(403);

    $expectedIds = $event->expected_attendees ?? [];
    $expectedRecords = [];
    $attendedRecordIds = [];

    if (!empty($expectedIds)) {
        $expectedRecords = \App\Models\Record::whereIn('id', $expectedIds)
            ->get(['id', 'name', 'qr_code']);

        $attendedRecordIds = \App\Models\Attendance::where('event_id', $event->id)
            ->pluck('record_id')
            ->toArray();
    }

    return view('events.show', compact('event', 'expectedRecords', 'attendedRecordIds'));
}
```

**View section:**
```blade
@if(!empty($expectedRecords) && $expectedRecords->count() > 0)
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Expected Attendees ({{ $expectedRecords->count() }})</h3>
        <div style="font-size:0.8rem;color:var(--text-secondary);">
            {{ count($attendedRecordIds) }} attended ·
            {{ $expectedRecords->count() - count($attendedRecordIds) }} absent
        </div>
    </div>
    <table class="table">
        <thead>
            <tr><th>Name</th><th>ID / QR</th><th>Status</th></tr>
        </thead>
        <tbody>
            @foreach($expectedRecords as $record)
            <tr>
                <td>{{ $record->name }}</td>
                <td style="color:var(--text-muted);">{{ $record->qr_code ?? '—' }}</td>
                <td>
                    @if(in_array($record->id, $attendedRecordIds))
                        <span class="badge badge-success">Present</span>
                    @else
                        <span class="badge badge-danger">Absent</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
```

---

## PART 4 — Teacher Event Creation (RBAC)

Currently events can only be created by admin. Per the product vision, teachers should be
able to schedule their own class events.

**Authority matrix update:**

| Action | Admin | Staff | Teacher |
|--------|:-----:|:-----:|:-------:|
| Create/edit/delete own events | ✅ | ❌ | ✅ |
| Create/edit/delete any event | ✅ | ❌ | ❌ |

**Implementation:**

### 4.1 — Route change

Move `events` resource from `role:admin` only to `role:admin,teacher` for create/store/edit/update/destroy:

```php
// In role:admin,teacher group (new):
Route::resource('events', EventController::class)->except(['index', 'show']);
```

Remove from `role:admin` only group.

### 4.2 — Ownership enforcement in EventController

Teachers can only edit/delete events they own (`teacher_id = Auth::id()`).
Admins can edit/delete any event.

```php
private function authorizeEventMutation(Event $event): void
{
    $user = Auth::user();
    if (in_array('admin', $user->roles ?? [])) return; // admin can do anything
    // teacher can only touch their own events
    if ($event->teacher_id !== $user->id) abort(403);
}
```

Call `$this->authorizeEventMutation($event)` at the top of `edit`, `update`, `destroy`.

### 4.3 — Teacher pre-fill on create

When a teacher creates an event, auto-set `teacher_id` to `Auth::id()` and hide the
teacher dropdown (teachers shouldn't assign events to other teachers):

In `EventController::create`:
```php
$isTeacher = in_array('teacher', Auth::user()->roles ?? []);
return view('events.create', compact('defaultMode', 'departments', 'teachers', 'isTeacher'));
```

In `events/create.blade.php`:
```blade
@if($isTeacher)
    <input type="hidden" name="teacher_id" value="{{ auth()->id() }}">
@else
    <select name="teacher_id" id="teacher_select">...</select>
@endif
```

### 4.4 — Sidebar: teacher can see "Create Event"

Already handled — teacher sidebar has "My Classes" → `events.index`.
Add "Schedule Class" link to teacher Tools section in `layouts/app.blade.php`:

```blade
<a href="{{ route('events.create') }}" class="nav-link {{ request()->routeIs('events.create') ? 'active' : '' }}">
    <span class="nav-icon">➕</span>
    <span>Schedule Class</span>
</a>
```

---

## PART 5 — Enrollment View: Staff Can See "+ Enroll Student"

Update the button guard in `enrollments/index.blade.php`:

```blade
@if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []))
    <a href="{{ route('enrollments.create') }}" class="btn btn-primary">+ Enroll Student</a>
@endif
```

Same guard for the "+ Enroll" button in `subjects/show.blade.php`.

---

## PART 6 — Summary of All File Changes

| File | Change |
|------|--------|
| `routes/web.php` | Move `enrollments.create/store` to `role:admin,staff`; move `events` CRUD to `role:admin,teacher`; add `subjects.enrolled-records` route |
| `app/Http/Controllers/EnrollmentController.php` | Add `enrolledRecordsForSubject()` method |
| `app/Http/Controllers/EventController.php` | Add `expected_attendees` to store/update; add `authorizeEventMutation()`; pass `$isTeacher` to create view; pass `$expectedRecords` + `$attendedRecordIds` to show |
| `resources/views/events/create.blade.php` | Add expected attendees section + JS; conditionally hide teacher dropdown for teachers |
| `resources/views/events/edit.blade.php` | Same as create + pre-populate existing expected_attendees |
| `resources/views/events/show.blade.php` | Add expected vs actual attendance table |
| `resources/views/enrollments/index.blade.php` | Update "+ Enroll Student" guard to include staff |
| `resources/views/subjects/show.blade.php` | Update "+ Enroll" guard to include staff |
| `resources/views/layouts/app.blade.php` | Add "Schedule Class" link to teacher Tools section |

---

## PART 7 — Build Order

| Step | Task | File(s) | Status |
|------|------|---------|--------|
| 1 | Add `enrolledRecordsForSubject()` to EnrollmentController | `EnrollmentController.php` | [x] |
| 2 | Add route for `subjects.enrolled-records` | `routes/web.php` | [x] |
| 3 | Move `enrollments.create/store` to `role:admin,staff` | `routes/web.php` | [x] |
| 4 | Move `events` CRUD to `role:admin,teacher` | `routes/web.php` | [x] |
| 5 | Add `authorizeEventMutation()` + `$isTeacher` to EventController | `EventController.php` | [x] |
| 6 | Add `expected_attendees` validation + save to EventController store/update | `EventController.php` | [x] |
| 7 | Pass `$expectedRecords` + `$attendedRecordIds` to EventController show | `EventController.php` | [x] |
| 8 | Update events/create.blade.php — attendees section + teacher hide | `events/create.blade.php` | [x] |
| 9 | Update events/edit.blade.php — attendees section + pre-populate | `events/edit.blade.php` | [x] |
| 10 | Update events/show.blade.php — expected vs actual table | `events/show.blade.php` | [x] |
| 11 | Update enrollment button guards for staff | `enrollments/index.blade.php`, `subjects/show.blade.php` | [x] |
| 12 | Add "Schedule Class" link to teacher sidebar | `layouts/app.blade.php` | [x] |

---

## PART 8 — Edge Cases

| Case | Handling |
|------|---------|
| Subject has no enrolled students | Show "No enrolled students found" message, no hidden inputs added |
| Teacher selects a different subject after loading | "Reload" button clears and re-fetches |
| Event saved without loading enrolled students | `expected_attendees` stays empty — no error |
| Student dropped from subject after event created | Their record_id stays in `expected_attendees` — stale but acceptable; admin can re-load |
| Teacher edits event they don't own | `authorizeEventMutation()` aborts 403 |
| Admin edits any event | Always allowed |
| `expected_attendees` record IDs from another tenant | Validation `exists:records,id` doesn't scope by tenant — **must add tenant scope check in store/update** |

### Tenant-safe expected_attendees validation

In `EventController::store` and `update`, after `$request->validate()`:

```php
if ($request->filled('expected_attendees')) {
    $tenantId = Auth::user()->tenant_id;
    $validIds = \App\Models\Record::where('tenant_id', $tenantId)
        ->whereIn('id', $request->expected_attendees)
        ->pluck('id')
        ->toArray();
    // Only keep IDs that belong to this tenant
    $expectedAttendees = $validIds;
} else {
    $expectedAttendees = [];
}
```

---

*Last updated: auto-generated by Amazon Q*
*Project: RECAP — `c:\xampp\www\RECAP`*
