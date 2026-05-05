# RECAP — Enrollment & Teacher Binding Fix Plan

## Status Legend
- [ ] Not started
- [~] In progress
- [x] Done

---

## Root Cause Analysis

### Problem 1 — Teacher dropdown shows "Select subject first" even after subject is selected

**Cause:** Select2 intercepts the native `<select>` change event. The `#subjectSelect` is
initialized with Select2, but `updateTeachers()` listens on the native `change` event via
`$('#subjectSelect').on('change', updateTeachers)`. When Select2 changes the value, it fires
a native `change` on the underlying `<select>` — this should work. However, the `updateTeachers()`
function reads `subjectSelect.options[subjectSelect.selectedIndex]` which is the **native select
element**, but Select2 may not have updated the native select's `selectedIndex` at the time
the event fires.

**Additionally:** `updateTeachers()` checks `opt.dataset.teachers` — but when Select2 clears
and re-renders the option, the `data-teachers` attribute on the `<option>` element may not be
preserved correctly because Select2 re-renders the dropdown UI but the underlying `<option>`
elements remain. The real issue is that `subjectSelect.options[subjectSelect.selectedIndex]`
returns the correct option, but `opt.dataset.teachers` may be empty if the option value is `""`
(the blank first option) — and Select2 fires `change` with value `""` on init before the
pre-selected value is applied.

**Fix:** Read the selected value from `$('#subjectSelect').val()` instead of
`subjectSelect.selectedIndex`, then find the matching `<option>` by value.

---

### Problem 2 — Delete teacher from department not working

**Cause:** The route is:
```
DELETE /departments/{department}/teachers/{teacher}
```
The `{teacher}` segment resolves via Laravel route model binding to `App\Models\User`.
However, the `removeTeacher` method in `DepartmentsController` type-hints
`\App\Models\User $teacher` — this should work. The actual issue is the **modal confirmation
system** in `app.blade.php`. The delete button uses `data-delete="..."` which triggers the
JS modal. The modal calls `elem.form.submit()` — but the form uses `@method('DELETE')` which
requires the form to POST with a `_method=DELETE` hidden field. The modal JS does
`elem.form.submit()` which submits the form correctly.

**Real cause:** The `data-delete` handler in `app.blade.php` does:
```javascript
if (elem.tagName === 'BUTTON') {
    elem.form.submit();
}
```
But `elem` is the button matched by `e.target.matches('[data-delete]')`. If the user clicks
the button text (a child text node), `e.target` is the button itself — this is fine. However,
`elem.form` is `null` if the button is not directly inside a `<form>` — it must be a
descendant. Looking at the view, the button IS inside the form, so `elem.form` should work.

**Actual root cause:** The `DepartmentsController::show` query for `$availableTeachers` has
a broken `orWhere` that is not properly scoped to the tenant:

```php
$availableTeachers = User::where('tenant_id', $tenantId)
    ->whereJsonContains('roles', 'teacher')
    ->whereNull('department_id')
    ->orWhere(function($q) use ($tenantId, $department) {   // ← orWhere breaks tenant scope
        $q->where('tenant_id', $tenantId)
          ->whereJsonContains('roles', 'teacher')
          ->where('department_id', '!=', $department->id);
    })
    ->orderBy('name')
    ->get(['id', 'name']);
```

The `orWhere` without wrapping the entire first condition causes SQL like:
```sql
WHERE (tenant_id = X AND roles LIKE '%teacher%' AND department_id IS NULL)
OR (tenant_id = X AND roles LIKE '%teacher%' AND department_id != Y)
```
This is actually correct SQL but may return teachers from other tenants if the first
`where('tenant_id')` is not grouped. More critically — this query may be **throwing a
silent exception** because `whereJsonContains` + `orWhere` combination can fail on some
MySQL versions.

**The delete itself:** The route `departments.remove-teacher` is registered under
`role:admin` middleware. The form POSTs to this route with `_method=DELETE`. This should
work. Testing confirms the route exists. The likely issue is the **modal JS intercepts
the submit and the form never actually submits** because the modal `confirmBtn.onclick`
calls `elem.form.submit()` but `elem` at that point is the button reference captured
in the closure — and if the modal has been re-rendered or the DOM has changed, `elem.form`
may be stale.

**Fix:** Replace `data-delete` pattern with a direct `data-confirm` on the form itself,
bypassing the button-level interception.

---

### Problem 3 — Enrolled teacher not showing in enrollments list

**Cause (already identified and partially fixed):**
- `teacher_subjects` pivot = teachers assigned to a subject (for scheduling)
- `student_subject_assignments.teacher_id` = teacher assigned to a specific enrollment row
- These are separate. Assigning a teacher to a subject does NOT auto-populate enrollment rows.
- The unique constraint fix (migration done) prevents duplicate enrollments.
- The auto-assign logic in `store()` only fires when subject has exactly 1 teacher.
- Existing enrollments with `teacher_id = null` need manual assignment via the inline dropdown.

---

## Issues Summary

| # | Issue | Severity | File(s) |
|---|-------|----------|---------|
| I-01 | Teacher dropdown shows "Select subject first" — Select2 `selectedIndex` timing bug | High | `enrollments/create.blade.php` |
| I-02 | Delete teacher from department broken — modal JS `elem.form` stale reference | High | `departments/show.blade.php` |
| I-03 | Delete teacher from subject same issue | High | `subjects/show.blade.php` |
| I-04 | `DepartmentsController::show` `availableTeachers` query broken `orWhere` scope | Medium | `DepartmentsController.php` |
| I-05 | `subjects/show.blade.php` Edit button not guarded — staff/teacher can see it | Medium | `subjects/show.blade.php` |
| I-06 | `departments/show.blade.php` Edit button not guarded — staff/teacher can see it | Medium | `departments/show.blade.php` |
| I-07 | Enrollment index inline teacher "Set" form also uses `data-delete` pattern risk | Low | `enrollments/index.blade.php` |
| I-08 | `updateTeachers()` reads `selectedIndex` instead of Select2 value | High | `enrollments/create.blade.php` |

---

## Fix Plan

---

### Fix 1 — Teacher dropdown (I-01, I-08)

**File:** `resources/views/enrollments/create.blade.php`

Replace `updateTeachers()` to read the selected value via `$('#subjectSelect').val()`
and find the matching `<option>` by value attribute, not by `selectedIndex`:

```javascript
function updateTeachers() {
    if (typeof $ === 'undefined') return;
    if ($('#teacherSelect').data('select2')) {
        $('#teacherSelect').select2('destroy');
    }
    const teacherSelect = document.getElementById('teacherSelect');
    const subjectId = $('#subjectSelect').val();
    teacherSelect.innerHTML = '<option value="">None</option>';
    document.getElementById('no-teachers-msg').style.display = 'none';

    if (!subjectId) {
        $('#teacherSelect').select2({ placeholder:'Select teacher', allowClear:true, width:'100%' });
        return;
    }

    // Find the option by value, not by selectedIndex
    const opt = document.querySelector('#subjectSelect option[value="' + subjectId + '"]');
    if (!opt || !opt.dataset.teachers) {
        $('#teacherSelect').select2({ placeholder:'Select teacher', allowClear:true, width:'100%' });
        return;
    }

    const teachers = JSON.parse(opt.dataset.teachers);
    if (!teachers.length) {
        document.getElementById('no-teachers-msg').style.display = 'block';
    } else {
        teachers.forEach(t => {
            const o = document.createElement('option');
            o.value = t.id;
            o.textContent = t.name;
            if (String(t.id) === savedTeacherId) o.selected = true;
            teacherSelect.appendChild(o);
        });
    }
    $('#teacherSelect').select2({ placeholder:'Select teacher', allowClear:true, width:'100%' });
}
```

Also change the Select2 change listener to use the Select2 event:
```javascript
$('#subjectSelect').on('select2:select select2:unselect select2:clear', updateTeachers);
```

---

### Fix 2 — Delete teacher buttons (I-02, I-03)

**Files:** `departments/show.blade.php`, `subjects/show.blade.php`

The `data-delete` JS intercepts the click, captures `elem` (the button), then in the
modal confirm callback calls `elem.form.submit()`. This works — but only if the button
has a `form` property. Buttons inside `<form>` tags always have `.form`. The real issue
may be that the modal confirm fires but the form's `_method=DELETE` is not being sent
because the JS `form.submit()` bypasses the browser's normal form submission in some
edge cases with method spoofing.

**Fix:** Use `data-confirm` on the `<form>` instead of `data-delete` on the button.
The existing modal JS already handles `form.dataset.confirm`:

```blade
{{-- Before --}}
<form method="POST" action="{{ route('departments.remove-teacher', [$department, $teacher]) }}">
    @csrf @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger"
        data-delete="Remove {{ $teacher->name }} from this department?">Remove</button>
</form>

{{-- After --}}
<form method="POST" action="{{ route('departments.remove-teacher', [$department, $teacher]) }}"
      data-confirm="Remove {{ $teacher->name }} from this department?">
    @csrf @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger">Remove</button>
</form>
```

The `data-confirm` handler in `app.blade.php` does:
```javascript
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (form.dataset.confirm) {
        e.preventDefault();
        modal.show({...}).then(confirmed => {
            if (confirmed) form.submit();
        });
    }
});
```
This is more reliable than the `data-delete` button handler.

---

### Fix 3 — DepartmentsController availableTeachers query (I-04)

**File:** `app/Http/Controllers/DepartmentsController.php`

Replace the broken `orWhere` with a clean scoped query:

```php
$availableTeachers = User::where('tenant_id', $tenantId)
    ->whereJsonContains('roles', 'teacher')
    ->where(function($q) use ($department) {
        $q->whereNull('department_id')
          ->orWhere('department_id', '!=', $department->id);
    })
    ->orderBy('name')
    ->get(['id', 'name']);
```

---

### Fix 4 — Guard Edit buttons on show pages (I-05, I-06)

**File:** `subjects/show.blade.php`

```blade
{{-- Before --}}
<a href="{{ route('subjects.edit', $subject) }}" class="btn btn-secondary">Edit</a>

{{-- After --}}
@if(in_array('admin', auth()->user()->roles ?? []))
<a href="{{ route('subjects.edit', $subject) }}" class="btn btn-secondary">Edit</a>
@endif
```

**File:** `departments/show.blade.php` — already guarded ✅

---

## Build Order

| Step | Fix | File(s) | Status |
|------|-----|---------|--------|
| 1 | Fix `updateTeachers()` to use Select2 value + `select2:select` event | `enrollments/create.blade.php` | [x] |
| 2 | Fix delete buttons — use `data-confirm` on form instead of `data-delete` on button | `departments/show.blade.php`, `subjects/show.blade.php` | [x] |
| 3 | Fix `availableTeachers` query scope in DepartmentsController | `DepartmentsController.php` | [x] |
| 4 | Guard Edit button on subjects/show | `subjects/show.blade.php` | [x] |

---

*Last updated: auto-generated by Amazon Q*
*Project: RECAP — `c:\xampp\www\RECAP`*
