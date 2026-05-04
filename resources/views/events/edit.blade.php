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
            <a href="{{ route('events.show', $event->id) }}" class="btn btn-secondary">← Back</a>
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
                           value="{{ old('start_date', \Illuminate\Support\Carbon::parse($event->start_date)->format('Y-m-d\TH:i')) }}"
                           style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="end_date">End Date & Time *</label>
                    <input type="datetime-local" id="end_date" name="end_date" required
                           value="{{ old('end_date', \Illuminate\Support\Carbon::parse($event->end_date)->format('Y-m-d\TH:i')) }}"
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
            </div>

            <div style="display:flex;flex-direction:column;gap:6px;">
                <label class="form-label" for="description">Description</label>
                <textarea id="description" name="description" rows="3"
                          style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;resize:vertical;">{{ old('description', $event->description) }}</textarea>
            </div>

            <div style="display:flex;gap:12px;padding-top:8px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">Update Event</button>
                <a href="{{ route('events.show', $event->id) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('select2')
<script>
$(function(){
    // Only init if the selects exist (hierarchy fields may not be rendered)
    if ($('[name=teacher_id]').length) {
        $('[name=teacher_id]').attr('id','teacher_select_edit');
        $('#teacher_select_edit').select2({ placeholder:'None', allowClear:true, width:'100%' });
    }
    if ($('[name=subject_id]').length) {
        $('[name=subject_id]').attr('id','subject_select_edit');
        $('#subject_select_edit').select2({ placeholder:'None', allowClear:true, width:'100%' });
    }
});
</script>
@endpush
