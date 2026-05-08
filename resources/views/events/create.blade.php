@extends('layouts.app')
@section('title', 'Create Event')
@push('page-hint')
<x-page-hint icon="📅" dismiss-key="events-create">
    Fill in the event name, type, and date range. Choose <strong>Single scan</strong> for simple check-in, or <strong>Time In / Time Out</strong> if you need to track both entry and exit.
    Optionally link a department and subject to auto-populate expected attendees from enrolled students.
</x-page-hint>
@endpush
@section('content')

<div style="max-width:680px;margin:0 auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <div>
            <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Create Event</h1>
            <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">Schedule a new event for attendance tracking</p>
        </div>
        <a href="{{ route('events.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>

    <div class="card" style="padding:20px;">
        @if($errors->any())
        <div style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.25);border-radius:8px;padding:10px 14px;margin-bottom:16px;">
            <ul style="margin:0;padding-left:16px;font-size:0.8rem;color:var(--danger);">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('events.store') }}">
            @csrf
            <div style="display:flex;flex-direction:column;gap:12px;">

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div>
                        <label class="lbl">Event Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="inp" placeholder="e.g. Morning Assembly">
                    </div>
                    <div>
                        <label class="lbl">Event Type *</label>
                        <input type="text" name="type" value="{{ old('type') }}" required class="inp" placeholder="e.g. class, meeting">
                    </div>
                    <div>
                        <label class="lbl">Start Date & Time *</label>
                        <input type="datetime-local" name="start_date" value="{{ old('start_date') }}" required class="inp">
                    </div>
                    <div>
                        <label class="lbl">End Date & Time *</label>
                        <input type="datetime-local" name="end_date" value="{{ old('end_date') }}" required class="inp">
                    </div>
                    <div>
                        <label class="lbl">Status *</label>
                        <select name="status" required class="inp">
                            <option value="upcoming" {{ old('status') === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                            <option value="active"   {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div>
                        <label class="lbl">Attendance Mode *</label>
                        <select name="attendance_mode" required class="inp">
                            <option value="single"      {{ old('attendance_mode', $defaultMode ?? 'single') === 'single'      ? 'selected' : '' }}>Single scan</option>
                            <option value="time_in_out" {{ old('attendance_mode', $defaultMode ?? 'single') === 'time_in_out' ? 'selected' : '' }}>Time In / Time Out</option>
                        </select>
                        <div style="font-size:0.7rem;color:var(--text-muted);margin-top:3px;">Single: one scan marks present. Time In/Out: two scans.</div>
                    </div>
                    <div>
                        <label class="lbl">Visibility *</label>
                        <select name="visibility" required class="inp">
                            <option value="public"   {{ old('visibility') === 'public'   ? 'selected' : '' }}>🌐 Public — visible to all students</option>
                            <option value="enrolled" {{ old('visibility', 'enrolled') === 'enrolled' ? 'selected' : '' }}>🔒 Enrolled — only expected attendees</option>
                        </select>
                        <div style="font-size:0.7rem;color:var(--text-muted);margin-top:3px;">Enrolled requires expected attendees to be set.</div>
                    </div>
                </div>

                <div>
                    <label class="lbl">Description</label>
                    <textarea name="description" rows="2" class="inp" style="resize:vertical;" placeholder="Optional">{{ old('description') }}</textarea>
                </div>

                @if(isset($departments) && $departments->count() > 0)
                <div style="border:1px solid var(--border);border-radius:8px;padding:14px;">
                    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-secondary);margin-bottom:10px;">Academic Hierarchy (Optional)</div>
                    <div style="display:grid;grid-template-columns:1fr 1.5fr 1fr;gap:10px;">
                        <div style="min-width:0;">
                            <label class="lbl">Department</label>
                            <select name="department_id" id="dept_select" class="inp">
                                <option value="">None</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="min-width:0;">
                            <label class="lbl">Subject</label>
                            <select name="subject_id" id="subject_select" class="inp">
                                <option value="">None</option>
                            </select>
                        </div>
                        <div style="min-width:0;">
                            <label class="lbl">Instructor</label>
                            @if(isset($isInstructor) && $isInstructor)
                                <input type="hidden" name="instructor_id" value="{{ auth()->id() }}">
                                <input type="text" value="{{ auth()->user()->name }}" disabled class="inp" style="background:var(--background);color:var(--text-muted);">
                            @else
                                <select name="instructor_id" id="instructor_select" class="inp">
                                    <option value="">None</option>
                                    @foreach($instructors as $instructor)
                                        <option value="{{ $instructor->id }}" {{ old('instructor_id') == $instructor->id ? 'selected' : '' }}>{{ $instructor->name }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>
                    </div>

                    <div id="expected-attendees-section" style="display:none;margin-top:12px;">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                            <label class="lbl" style="margin:0;">Expected Attendees</label>
                            <button type="button" id="load-enrolled-btn" class="btn btn-sm btn-secondary" style="font-size:0.72rem;padding:4px 10px;">Load enrolled students</button>
                        </div>
                        <div id="enrolled-list" style="max-height:160px;overflow-y:auto;border:1px solid var(--border);border-radius:7px;padding:8px;display:none;font-size:0.78rem;"></div>
                        <div id="enrolled-count" style="font-size:0.72rem;color:var(--text-secondary);margin-top:3px;"></div>
                        <div id="expected-attendees-inputs"></div>
                    </div>
                </div>
                @endif

                <div style="display:flex;gap:8px;padding-top:8px;border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary btn-sm">Create Event</button>
                    <a href="{{ route('events.index') }}" class="btn btn-secondary btn-sm">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
.lbl { font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px; }
.inp { width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.82rem;font-family:inherit;background:var(--surface);color:var(--text-primary);transition:border-color 0.15s;overflow:hidden;text-overflow:ellipsis; }
.inp:focus { outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
</style>

@push('select2')
<script>
$(function(){
    $('#dept_select').select2({ placeholder:'None', allowClear:true, width:'100%' });
    $('#subject_select').select2({ placeholder:'None', allowClear:true, width:'100%' });
    @if(!isset($isInstructor) || !$isInstructor)
    $('#instructor_select').select2({ placeholder:'None', allowClear:true, width:'100%' });
    @endif

    $('#dept_select').on('change', function(){
        const deptId = $(this).val();
        $('#subject_select').empty().append('<option value="">None</option>');
        $('#subject_select').select2('destroy');
        if (!deptId) { $('#subject_select').select2({ placeholder:'None', allowClear:true, width:'100%' }); return; }
        $.get('/subjects?department_id=' + deptId + '&format=json', function(data){
            if (Array.isArray(data)) data.forEach(s => $('#subject_select').append('<option value="'+s.id+'">'+s.code+' — '+s.name+'</option>'));
            $('#subject_select').select2({ placeholder:'None', allowClear:true, width:'100%' });
        });
    });

    $('#subject_select').on('change', function() {
        $(this).val() ? $('#expected-attendees-section').show() : ($('#expected-attendees-section').hide(), clearEnrolled());
    });

    $('#load-enrolled-btn').on('click', function() {
        const subjectId = $('#subject_select').val();
        if (!subjectId) return;
        $(this).text('Loading…').prop('disabled', true);
        $.get('/subjects/' + subjectId + '/enrolled-records', function(data) {
            $('#enrolled-list').empty().show();
            $('#expected-attendees-inputs').empty();
            if (!data.length) {
                $('#enrolled-list').html('<p style="color:var(--text-muted);padding:4px;">No enrolled students found.</p>');
                $('#enrolled-count').text('0 students');
            } else {
                data.forEach(r => {
                    $('#enrolled-list').append('<div style="padding:3px 0;border-bottom:1px solid var(--border);">'+r.name+' <span style="color:var(--text-muted);">('+( r.qr_code||'—')+')</span></div>');
                    $('#expected-attendees-inputs').append('<input type="hidden" name="expected_attendees[]" value="'+r.id+'">');
                });
                $('#enrolled-count').text(data.length + ' student(s) set as expected attendees.');
            }
            $('#load-enrolled-btn').text('Reload').prop('disabled', false);
        }).fail(() => { $('#enrolled-count').text('Failed to load.'); $('#load-enrolled-btn').text('Load enrolled students').prop('disabled', false); });
    });

    function clearEnrolled() {
        $('#enrolled-list').empty().hide();
        $('#expected-attendees-inputs').empty();
        $('#enrolled-count').text('');
    }
});
</script>
@endpush
@endsection
