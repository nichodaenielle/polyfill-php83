@extends('layouts.app')
@section('title', 'Edit Subject')
@section('content')
<div style="max-width:700px;margin:0 auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h1 style="font-size:1.75rem;font-weight:700;">Edit Subject</h1>
            <p style="color:var(--text-secondary);margin-top:4px;">{{ $subject->name }}</p>
        </div>
        <a href="{{ route('subjects.index') }}" class="btn btn-secondary">← Back</a>
    </div>
    <div class="card">
        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <form method="POST" action="{{ route('subjects.update', $subject) }}">
            @csrf @method('PUT')
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <label class="form-label">Department *</label>
                        <select name="department_id" class="form-input" required data-select2 data-placeholder="Select department">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id', $subject->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <label class="form-label">Subject Code *</label>
                        <input type="text" name="code" class="form-input" value="{{ old('code', $subject->code) }}" required maxlength="20">
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px;grid-column:span 2;">
                        <label class="form-label">Subject Name *</label>
                        <input type="text" name="name" class="form-input" value="{{ old('name', $subject->name) }}" required>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <label class="form-label">Credits</label>
                        <input type="number" name="credits" class="form-input" value="{{ old('credits', $subject->credits) }}" min="0" max="10" step="0.5">
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <label class="form-label">Semester</label>
                        <select name="semester" class="form-input" data-select2 data-placeholder="Select semester" data-allow-clear="true">
                            <option value="">Select semester</option>
                            @foreach(['1st Semester', '2nd Semester', 'Summer'] as $sem)
                                <option value="{{ $sem }}" {{ old('semester', $subject->semester) == $sem ? 'selected' : '' }}>{{ $sem }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <label class="form-label">Assign Instructors</label>
                    <select name="instructor_ids[]" multiple class="form-input" data-select2 data-placeholder="Select instructors..." data-allow-clear="true">
                        @foreach($instructors as $instructor)
                            <option value="{{ $instructor->id }}" {{ in_array($instructor->id, old('instructor_ids', $assignedInstructorIds)) ? 'selected' : '' }}>{{ $instructor->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<style>
.form-input { padding:10px 14px; border:1px solid var(--border); border-radius:8px; font-size:0.875rem; font-family:inherit; background:var(--surface); width:100%; }
.form-input:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
.form-label { font-size:0.875rem; font-weight:500; color:var(--text-primary); }
</style>
@endsection
