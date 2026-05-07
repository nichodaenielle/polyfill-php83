@extends('layouts.app')

@section('title', 'Edit Event')

@section('content')
<div style="max-width:700px;margin:0 auto;">
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Edit Event</h3>
                <p class="card-subtitle">{{ $event->name }}</p>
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

        <form method="POST" action="{{ route('events.update', $event->id) }}" style="display:flex;flex-direction:column;gap:20px;">
            @csrf
            @method('PUT')

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="name">Event Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $event->name) }}" required
                           style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="type">Event Type *</label>
                    <input type="text" id="type" name="type" value="{{ old('type', $event->type) }}" required
                           style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="start_date">Start Date & Time *</label>
                    <input type="datetime-local" id="start_date" name="start_date" required
                           value="{{ old('start_date', \Carbon\Carbon::parse($event->start_date)->setTimezone(config('app.timezone'))->format('Y-m-d\TH:i')) }}"
                           style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="end_date">End Date & Time *</label>
                    <input type="datetime-local" id="end_date" name="end_date" required
                           value="{{ old('end_date', \Carbon\Carbon::parse($event->end_date)->setTimezone(config('app.timezone'))->format('Y-m-d\TH:i')) }}"
                           style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="status">Status *</label>
                    <select id="status" name="status" required
                            style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                        <option value="upcoming"  {{ old('status', $event->status) === 'upcoming'  ? 'selected' : '' }}>Upcoming</option>
                        <option value="active"    {{ old('status', $event->status) === 'active'    ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ old('status', $event->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="inactive"  {{ old('status', $event->status) === 'inactive'  ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="attendance_mode">Attendance Mode *</label>
                    <select id="attendance_mode" name="attendance_mode" required
                            style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                        <option value="single"      {{ old('attendance_mode', $event->attendance_mode ?? 'single') === 'single'      ? 'selected' : '' }}>Single scan (mark present)</option>
                        <option value="time_in_out" {{ old('attendance_mode', $event->attendance_mode ?? 'single') === 'time_in_out' ? 'selected' : '' }}>Time In / Time Out</option>
                    </select>
                    <small style="color:var(--text-secondary);font-size:0.75rem;">Single: one scan marks attendance. Time In/Out: first scan = time in, second scan = time out.</small>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="visibility">Visibility *</label>
                    <select id="visibility" name="visibility" required
                            style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                        <option value="public"   {{ old('visibility', $event->visibility ?? 'public') === 'public'   ? 'selected' : '' }}>🌐 Public — visible to all students</option>
                        <option value="enrolled" {{ old('visibility', $event->visibility ?? 'public') === 'enrolled' ? 'selected' : '' }}>🔒 Enrolled — only expected attendees</option>
                    </select>
                    <small style="color:var(--text-secondary);font-size:0.75rem;">Enrolled requires expected attendees to be set on this event.</small>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:6px;">
                <label class="form-label" for="description">Description</label>
                <textarea id="description" name="description" rows="3"
                          style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;resize:vertical;">{{ old('description', $event->description) }}</textarea>
            </div>

            {{-- Academic Hierarchy --}}
            @if(isset($departments) && $departments->count() > 0)
            <div style="border:1px solid var(--border);border-radius:8px;padding:16px;">
                <div style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:12px;">Academic Hierarchy (Optional)</div>
                <div style="display:grid;grid-template-columns:1fr 1.5fr 1fr;gap:12px;">
                    <div style="display:flex;flex-direction:column;gap:6px;min-width:0;">
                        <label class="form-label">Department</label>
                        <select name="department_id" id="dept_select" style="overflow:hidden;text-overflow:ellipsis;">
                            <option value="">None</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id', $event->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px;min-width:0;">
                        <label class="form-label">Subject</label>
                        <select name="subject_id" id="subject_select" style="overflow:hidden;text-overflow:ellipsis;">
                            <option value="">None</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ old('subject_id', $event->subject_id) == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px;min-width:0;">
                        <label class="form-label">Instructor</label>
                        @if(isset($isTeacher) && $isTeacher)
                            <input type="hidden" name="instructor_id" value="{{ auth()->id() }}">
                            <input type="text" value="{{ auth()->user()->name }}" disabled style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;background:var(--background);color:var(--text-muted);overflow:hidden;text-overflow:ellipsis;">
                        @else
                            <select name="instructor_id" id="instructor_select" style="overflow:hidden;text-overflow:ellipsis;">
                                <option value="">None</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}" {{ old('instructor_id', $event->instructor_id) == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                </div>

                <!-- Expected Attendees from Subject -->
                <div id="expected-attendees-section" style="margin-top:12px;{{ $event->subject_id ? '' : 'display:none;' }}">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                        <label class="form-label" style="margin:0;">Expected Attendees</label>
                        <button type="button" id="load-enrolled-btn" class="btn btn-sm btn-secondary">Load enrolled students</button>
                    </div>
                    <div id="enrolled-list" style="max-height:200px;overflow-y:auto;border:1px solid var(--border);border-radius:8px;padding:8px;{{ !empty($event->expected_attendees) ? '' : 'display:none;' }}">
                        @if(!empty($event->expected_attendees))
                            @foreach(\App\Models\Record::whereIn('id', $event->expected_attendees)->get(['id','name','qr_code']) as $r)
                                <div style="padding:4px 0;font-size:0.8rem;border-bottom:1px solid var(--border);">{{ $r->name }} <span style="color:var(--text-muted);">( {{ $r->qr_code ?? '—' }} )</span></div>
                            @endforeach
                        @endif
                    </div>
                    <div id="enrolled-count" style="font-size:0.75rem;color:var(--text-secondary);margin-top:4px;">
                        @if(!empty($event->expected_attendees))
                            {{ count($event->expected_attendees) }} student(s) currently set as expected attendees.
                        @endif
                    </div>
                    <div id="expected-attendees-inputs">
                        @foreach($event->expected_attendees ?? [] as $eid)
                            <input type="hidden" name="expected_attendees[]" value="{{ $eid }}">
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <div style="display:flex;gap:12px;padding-top:8px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">Update Event</button>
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
    @if(!isset($isTeacher) || !$isTeacher)
    if ($('#instructor_select').length) $('#instructor_select').select2({ placeholder:'None', allowClear:true, width:'100%' });
    @endif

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
});
</script>
@endpush
