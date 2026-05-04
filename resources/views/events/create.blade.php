@extends('layouts.app')

@section('title', 'Create Event')

@section('content')
<div style="max-width:700px;margin:0 auto;">
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Create Event</h3>
                <p class="card-subtitle">Schedule a new event for attendance tracking.</p>
            </div>
            <a href="{{ route('events.index') }}" class="btn btn-secondary">← Back</a>
        </div>

        @if ($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('events.store') }}" style="display:flex;flex-direction:column;gap:20px;">
            @csrf

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="name">Event Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                           style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;"
                           placeholder="e.g., Morning Assembly">
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="type">Event Type *</label>
                    <input type="text" id="type" name="type" value="{{ old('type') }}" required
                           style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;"
                           placeholder="e.g., class, meeting, assembly">
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="start_date">Start Date & Time *</label>
                    <input type="datetime-local" id="start_date" name="start_date" value="{{ old('start_date') }}" required
                           style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="end_date">End Date & Time *</label>
                    <input type="datetime-local" id="end_date" name="end_date" value="{{ old('end_date') }}" required
                           style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="status">Status *</label>
                    <select id="status" name="status" required
                            style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                        <option value="upcoming" {{ old('status') === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="active"   {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="attendance_mode">Attendance Mode *</label>
                    <select id="attendance_mode" name="attendance_mode" required
                            style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                        <option value="single"      {{ old('attendance_mode', $defaultMode ?? 'single') === 'single'      ? 'selected' : '' }}>Single scan (mark present)</option>
                        <option value="time_in_out" {{ old('attendance_mode', $defaultMode ?? 'single') === 'time_in_out' ? 'selected' : '' }}>Time In / Time Out</option>
                    </select>
                    <small style="color:var(--text-secondary);font-size:0.75rem;">Single: one scan marks attendance. Time In/Out: first scan = time in, second scan = time out.</small>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:6px;">
                <label class="form-label" for="description">Description</label>
                <textarea id="description" name="description" rows="3"
                          style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;resize:vertical;"
                          placeholder="Optional event description">{{ old('description') }}</textarea>
            </div>

            {{-- Optional hierarchy fields --}}
            @if(isset($departments) && $departments->count() > 0)
            <div style="border:1px solid var(--border);border-radius:8px;padding:16px;">
                <div style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:12px;">Academic Hierarchy (Optional)</div>
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <label class="form-label">Department</label>
                        <select name="department_id" id="dept_select">
                            <option value="">None</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <label class="form-label">Subject</label>
                        <select name="subject_id" id="subject_select">
                            <option value="">None</option>
                        </select>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <label class="form-label">Teacher</label>
                        <select name="teacher_id" id="teacher_select">
                            <option value="">None</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            @endif

            <div style="display:flex;gap:12px;padding-top:8px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">Create Event</button>
                <a href="{{ route('events.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('select2')
<script>
$(function(){
    $('#dept_select').select2({ placeholder:'None', allowClear:true, width:'100%' });
    $('#subject_select').select2({ placeholder:'None', allowClear:true, width:'100%' });
    $('#teacher_select').select2({ placeholder:'None', allowClear:true, width:'100%' });

    // When department changes, reload subjects via AJAX and re-init Select2
    $('#dept_select').on('change', function(){
        const deptId = $(this).val();
        $('#subject_select').empty().append('<option value="">None</option>');
        $('#subject_select').select2('destroy');
        if (!deptId) {
            $('#subject_select').select2({ placeholder:'None', allowClear:true, width:'100%' });
            return;
        }
        $.get('/subjects?department_id=' + deptId + '&format=json', function(data){
            if (Array.isArray(data)) {
                data.forEach(function(s){
                    $('#subject_select').append('<option value="'+s.id+'">'+s.code+' — '+s.name+'</option>');
                });
            }
            $('#subject_select').select2({ placeholder:'None', allowClear:true, width:'100%' });
        });
    });
});
</script>
@endpush
