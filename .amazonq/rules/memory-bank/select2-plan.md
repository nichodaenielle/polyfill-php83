# RECAP — Select2 Implementation Plan

## Overview

Select2 replaces native `<select>` elements with a searchable, keyboard-navigable dropdown
wherever the option count can grow large (records, users, events, subjects, students).
Small fixed-option selects (status, role, type enums) stay as native selects — no benefit
from Select2 on a 3-item list.

**Library:** Select2 v4.1.0-rc.0 (CDN — no npm/webpack needed)
**CSS:** Select2 default theme, overridden to match the app's CSS variables
**Integration point:** A shared `@stack('select2')` block in `layouts/app.blade.php`
so each view only pushes its own init script.

---

## Status Legend
- [ ] Not started
- [~] In progress
- [x] Done

---

## PART 1 — AUDIT: Every Dropdown in the App

### 1.1 — Dropdowns that NEED Select2 (large/unbounded option sets)

| # | View | Select ID / Name | Data Source | Max Options | Priority |
|---|------|-----------------|-------------|-------------|----------|
| S1 | `attendance/create.blade.php` | `#record_id` | All records for tenant | Hundreds | High |
| S2 | `attendance/create.blade.php` | `#event_id` | Active/upcoming events | Dozens–hundreds | Medium |
| S3 | `attendance/edit.blade.php` | `#record_id` | All records for tenant | Hundreds | High |
| S4 | `attendance/edit.blade.php` | `#event_id` | Non-inactive events | Dozens–hundreds | Medium |
| S5 | `reports/create.blade.php` | `#event_id` (attendance filter) | All events | Dozens–hundreds | Medium |
| S6 | `scanner.blade.php` | `#eventSelect` | Active events | Dozens | Medium |
| S7 | `events/create.blade.php` | `[name=teacher_id]` | All teachers in tenant | Dozens–hundreds | Medium |
| S8 | `events/create.blade.php` | `[name=department_id]` | All departments | Dozens | Low |
| S9 | `events/create.blade.php` | `[name=subject_id]` (dynamic) | Subjects per dept (AJAX) | Dozens–hundreds | Medium |
| S10 | `events/edit.blade.php` | `[name=teacher_id]` | All teachers | Dozens–hundreds | Medium |
| S11 | `events/edit.blade.php` | `[name=subject_id]` | All subjects | Dozens–hundreds | Medium |
| S12 | `enrollments/create.blade.php` | `[name=student_record_id]` | All student records | Hundreds | High |
| S13 | `enrollments/create.blade.php` | `[name=subject_id]` | All subjects | Dozens–hundreds | Medium |
| S14 | `enrollments/create.blade.php` | `[name=teacher_id]` (dynamic) | Teachers per subject | Dozens | Low |

---

### 1.2 — Dropdowns that do NOT need Select2 (small fixed sets)

| View | Select | Options | Reason |
|------|--------|---------|--------|
| `attendance/create.blade.php` | `#status` | 3 (present/late/absent) | Fixed enum |
| `attendance/edit.blade.php` | `#status` | 3 | Fixed enum |
| `events/create.blade.php` | `#status` | 4 | Fixed enum |
| `events/create.blade.php` | `#attendance_mode` | 2 | Fixed enum |
| `events/edit.blade.php` | `#status` | 4 | Fixed enum |
| `events/edit.blade.php` | `#attendance_mode` | 2 | Fixed enum |
| `reports/create.blade.php` | `#type` | 3 | Fixed enum |
| `reports/create.blade.php` | `#status` (attendance filter) | 3 | Fixed enum |
| `reports/create.blade.php` | `#event_status` | 4 | Fixed enum |
| `reports/create.blade.php` | `#record_type` | Dynamic but small | Record types (usually < 10) |
| `scanner.blade.php` | `#statusSelect` | 3 | Fixed enum |
| `users/invite.blade.php` | `[name=role]` | 4 | Fixed enum |
| `enrollments/create.blade.php` | `[name=status]` | 3 | Fixed enum |
| All filter selects in index pages | per_page, status, role | < 10 | Fixed enum |

---

## PART 2 — IMPLEMENTATION PLAN

### Phase 1 — Shared Infrastructure
**Files:** `layouts/app.blade.php`

1. Add Select2 CSS CDN link in `<head>`
2. Add Select2 JS CDN script before `</body>`
3. Add `@stack('select2')` just before `</body>` for per-view init scripts
4. Add shared `.select2-recap` CSS overrides to match app design variables

**Select2 CDN links:**
```html
<!-- CSS in <head> -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">

<!-- JS before </body> -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
```

**CSS overrides (in app.blade.php `<style>`):**
```css
/* Select2 theme overrides to match app design */
.select2-container--default .select2-selection--single {
    height: 44px;
    border: 1.5px solid var(--border);
    border-radius: 8px;
    background: var(--surface);
    display: flex;
    align-items: center;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 44px;
    padding-left: 14px;
    font-size: 0.875rem;
    color: var(--text-primary);
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 44px;
    right: 10px;
}
.select2-container--default.select2-container--focus .select2-selection--single,
.select2-container--default.select2-container--open .select2-selection--single {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
    outline: none;
}
.select2-dropdown {
    border: 1.5px solid var(--border);
    border-radius: 8px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    font-size: 0.875rem;
}
.select2-container--default .select2-search--dropdown .select2-search__field {
    border: 1px solid var(--border);
    border-radius: 6px;
    padding: 8px 12px;
    font-size: 0.875rem;
    font-family: inherit;
}
.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: var(--accent);
}
.select2-container--default .select2-results__option[aria-selected=true] {
    background-color: rgba(59,130,246,0.08);
    color: var(--text-primary);
}
.select2-results__option {
    padding: 9px 14px;
}
/* Make Select2 container full width */
.select2-container {
    width: 100% !important;
}
```

---

### Phase 2 — attendance/create.blade.php
**Selects:** `#record_id`, `#event_id`
**Changes:**
- Remove inline `style="padding:..."` from both selects (Select2 replaces the element)
- Add `class="select2-search"` to both selects
- Push init script via `@push('select2')`

**Init script:**
```javascript
$('#record_id').select2({
    placeholder: 'Search by name or ID number...',
    allowClear: true,
    width: '100%',
});
$('#event_id').select2({
    placeholder: 'Select event',
    allowClear: true,
    width: '100%',
});
```

---

### Phase 3 — attendance/edit.blade.php
**Selects:** `#record_id`, `#event_id`
**Same changes as Phase 2.**
**Note:** Must pre-select the current `$attendance->record_id` and `$attendance->event_id` values.
Select2 respects the `selected` attribute on `<option>` elements — no extra JS needed.

---

### Phase 4 — reports/create.blade.php
**Select:** `#event_id` (inside `#filter-attendance` div, shown/hidden by JS)
**Note:** Select2 on hidden elements requires calling `.trigger('change')` after show.
**Changes:**
- Add `class="select2-search"` to `#event_id`
- Update `showFilters()` JS to call `$('#event_id').trigger('change.select2')` after showing

**Init script:**
```javascript
$('#event_id').select2({
    placeholder: '— All events —',
    allowClear: true,
    width: '100%',
    dropdownParent: $('#filter-attendance'),
});
```

---

### Phase 5 — scanner.blade.php
**Select:** `#eventSelect`
**Note:** Scanner page has its own JS class (`ScannerApp`). The event change listener
must be preserved. Select2 fires a `change` event on the underlying `<select>` so
the existing `eventSelect.addEventListener('change', ...)` will still work.
**Changes:**
- Add `class="select2-search"` to `#eventSelect`
- Remove inline `style="max-width:360px"` (Select2 handles width)
- Init Select2 inside `DOMContentLoaded` before `new ScannerApp()`

**Init script:**
```javascript
$('#eventSelect').select2({
    placeholder: '— Lookup only (no attendance) —',
    allowClear: true,
    width: '100%',
});
// Select2 fires native 'change' so ScannerApp listener still works
```

---

### Phase 6 — events/create.blade.php
**Selects:** `[name=teacher_id]`, `[name=department_id]`, `[name=subject_id]` (dynamic)
**Note:** `subject_id` is populated via AJAX when department changes — must re-init
Select2 after the AJAX response populates the options.
**Changes:**
- Add `id="teacher_select"`, `id="dept_select"` (already has `id="dept_select"`),
  `id="subject_select"` (already has `id="subject_select"`) to the selects
- Init Select2 on all three
- After AJAX populates `#subject_select`, call `$('#subject_select').trigger('change')`

**Init script:**
```javascript
$('#dept_select').select2({ placeholder: 'None', allowClear: true, width: '100%' });
$('#subject_select').select2({ placeholder: 'None', allowClear: true, width: '100%' });
$('[name=teacher_id]').select2({ placeholder: 'None', allowClear: true, width: '100%' });
```

---

### Phase 7 — events/edit.blade.php
**Selects:** `[name=teacher_id]`, `[name=subject_id]`
**Same as Phase 6 but for edit form.**
**Note:** Pre-selected values must be preserved — Select2 respects `selected` attribute.

---

### Phase 8 — enrollments/create.blade.php
**Selects:** `[name=student_record_id]`, `[name=subject_id]`, `[name=teacher_id]` (dynamic)
**Note:** `teacher_id` is populated dynamically via JS when subject changes.
Must re-init Select2 on `#teacherSelect` after the teacher options are rebuilt.
**Changes:**
- Update `updateTeachers()` JS function to call `$('#teacherSelect').select2({...})` after
  rebuilding options (destroy first with `.select2('destroy')` then re-init)

**Init script:**
```javascript
$('[name=student_record_id]').select2({
    placeholder: 'Search by name or ID number...',
    allowClear: true,
    width: '100%',
});
$('#subjectSelect').select2({
    placeholder: 'Select subject',
    allowClear: true,
    width: '100%',
});
// teacherSelect is re-inited inside updateTeachers()
```

**Updated `updateTeachers()` pattern:**
```javascript
function updateTeachers() {
    $('#teacherSelect').select2('destroy'); // destroy before rebuilding
    // ... rebuild options ...
    $('#teacherSelect').select2({
        placeholder: 'Select teacher',
        allowClear: true,
        width: '100%',
    });
}
```

---

## PART 3 — EDGE CASES & GOTCHAS

### 3.1 — Select2 on hidden elements
**Problem:** Select2 calculates dropdown width when initialized. If the element is hidden
(`display:none`), the width calculation returns 0.
**Affected:** `reports/create.blade.php` — `#event_id` is inside a hidden div.
**Fix:** Use `dropdownParent` option pointing to the nearest visible container, OR
initialize Select2 after the element is shown. The `showFilters()` function already
controls visibility — call `$('#event_id').select2({...})` inside `showFilters()` on
first show, or use `dropdownParent: $('body')`.

### 3.2 — Dynamic options (subject/teacher cascades)
**Problem:** When options are rebuilt via JS, Select2 doesn't know about the new options.
**Fix:** Call `$('#select').select2('destroy')` before rebuilding, then re-init after.
Alternatively, use `$('#select').trigger('change')` if only the selected value changes.

### 3.3 — Form validation with Select2
**Problem:** Select2 hides the native `<select>`, so browser native validation (`required`)
doesn't show a tooltip. The form will still block submission (the hidden select is still
in the DOM and still required), but no visual tooltip appears.
**Fix:** Add server-side validation error display (already done via `$errors`) — this is
sufficient. No client-side tooltip needed.

### 3.4 — Select2 and old() repopulation
**Problem:** After a failed form submission, Laravel's `old()` helper sets the `selected`
attribute on the correct `<option>`. Select2 reads this on init and pre-selects correctly.
**No action needed** — this works automatically.

### 3.5 — Scanner page — ScannerApp event listener
**Problem:** `ScannerApp` uses `addEventListener('change', ...)` on the native select.
Select2 fires a native `change` event on the underlying `<select>` when the user picks
an option, so the existing listener continues to work without modification.
**No action needed.**

### 3.6 — jQuery dependency
Select2 requires jQuery. The app currently has no jQuery. jQuery 3.7.1 slim (~30KB gzipped)
will be added to `layouts/app.blade.php` only. The superadmin layout does NOT need Select2
(no large dropdowns there) so jQuery is not added there.

### 3.7 — Select2 placeholder requires a blank `<option value="">`
All affected selects already have a blank first option (e.g., `<option value="">Select person</option>`).
The `placeholder` option in Select2 config requires this blank option to exist.
**No changes needed to option markup.**

---

## PART 4 — BUILD ORDER

| Step | Phase | File | Selects |
|------|-------|------|---------|
| 1 | Phase 1 | `layouts/app.blade.php` | Infrastructure (CDN + CSS overrides + @stack) |
| 2 | Phase 2 | `attendance/create.blade.php` | `#record_id`, `#event_id` |
| 3 | Phase 3 | `attendance/edit.blade.php` | `#record_id`, `#event_id` |
| 4 | Phase 4 | `reports/create.blade.php` | `#event_id` |
| 5 | Phase 5 | `scanner.blade.php` | `#eventSelect` |
| 6 | Phase 6 | `events/create.blade.php` | `#dept_select`, `#subject_select`, `[name=teacher_id]` |
| 7 | Phase 7 | `events/edit.blade.php` | `[name=teacher_id]`, `[name=subject_id]` |
| 8 | Phase 8 | `enrollments/create.blade.php` | `[name=student_record_id]`, `#subjectSelect`, `#teacherSelect` |

---

## PART 5 — TESTING CHECKLIST

After implementation, verify each of the following:

| Test | Expected |
|------|----------|
| Open `attendance/create` | Both record and event dropdowns show Select2 UI |
| Type in record search box | Options filter in real time |
| Select a record, submit form | Correct `record_id` posted |
| Submit with no record selected | Form blocked (required validation) |
| Submit with validation error | `old()` value pre-selected in Select2 on reload |
| Open `attendance/edit` | Current record and event pre-selected in Select2 |
| Open `reports/create`, select "Attendance" type | Event dropdown appears with Select2 |
| Open `scanner`, select event | `ScannerApp` session switches correctly |
| Open `events/create`, select department | Subject dropdown populates, Select2 re-inits |
| Open `enrollments/create` | Student dropdown searchable with hundreds of records |
| Select subject in enrollment | Teacher dropdown populates with Select2 |
| Tab through form | Select2 dropdowns are keyboard-navigable |
| Mobile viewport | Select2 dropdowns are full-width and usable |

---

## PART 6 — FILES TO MODIFY

| File | Change Type |
|------|-------------|
| `resources/views/layouts/app.blade.php` | Add CDN links, CSS overrides, `@stack('select2')` |
| `resources/views/attendance/create.blade.php` | Add Select2 init |
| `resources/views/attendance/edit.blade.php` | Add Select2 init |
| `resources/views/reports/create.blade.php` | Add Select2 init, update `showFilters()` |
| `resources/views/scanner.blade.php` | Add Select2 init for `#eventSelect` |
| `resources/views/events/create.blade.php` | Add Select2 init for hierarchy selects |
| `resources/views/events/edit.blade.php` | Add Select2 init for hierarchy selects |
| `resources/views/enrollments/create.blade.php` | Add Select2 init, update `updateTeachers()` |

**No controller changes needed** — all data is already passed to views as collections.
**No route changes needed.**
**No migration needed.**

---

*Last updated: auto-generated by Amazon Q*
*Project: RECAP — `c:\xampp\www\RECAP`*
