@extends('layouts.app')

@section('title', 'Edit Attendance')
@push('page-hint')
<x-page-hint icon="✏️" dismiss-key="attendance-edit">
    You are editing an existing attendance record. Only <strong>admins</strong> can modify attendance entries.
    Changes are audit-logged automatically.
</x-page-hint>
@endpush
@section('content')
<div style="max-width:680px;margin:0 auto;">
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Edit Attendance #{{ $attendance->id }}</h3>
                <p class="card-subtitle">Update the attendance details below.</p>
            </div>
            <a href="{{ route('attendance.show', $attendance->id) }}" class="btn btn-secondary">← Back</a>
        </div>

        @if ($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('attendance.update', $attendance->id) }}" style="display:flex;flex-direction:column;gap:20px;">
            @csrf
            @method('PUT')

            {{-- Event --}}
            <div style="display:flex;flex-direction:column;gap:6px;">
                <label class="form-label" for="event_id">Event *</label>
                <select id="event_id" name="event_id" required>
                    <option value="">Select event</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}" {{ old('event_id', $attendance->event_id) == $event->id ? 'selected' : '' }}>
                            {{ $event->name }} — {{ \Illuminate\Support\Carbon::parse($event->start_date)->setTimezone(config('app.timezone'))->format('M d, Y') }}
                            ({{ ucfirst($event->status) }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Record --}}
            <div style="display:flex;flex-direction:column;gap:6px;">
                <label class="form-label" for="record_id">Person / Record *</label>
                <select id="record_id" name="record_id" required>
                    <option value="">Select person</option>
                    @foreach ($records as $record)
                        <option value="{{ $record->id }}" {{ old('record_id', $attendance->record_id) == $record->id ? 'selected' : '' }}>
                            {{ $record->name }} ({{ ucfirst($record->type) }}{{ $record->qr_code ? ' · ' . $record->qr_code : '' }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div style="display:flex;flex-direction:column;gap:6px;">
                <label class="form-label" for="status">Status *</label>
                <select id="status" name="status" required
                        style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;background:var(--surface);">
                    <option value="present" {{ old('status', $attendance->status) === 'present' ? 'selected' : '' }}>✓ Present</option>
                    <option value="late"    {{ old('status', $attendance->status) === 'late'    ? 'selected' : '' }}>⏰ Late</option>
                    <option value="absent"  {{ old('status', $attendance->status) === 'absent'  ? 'selected' : '' }}>✗ Absent</option>
                </select>
            </div>

            <div style="display:flex;gap:12px;padding-top:8px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">Update Attendance</button>
                <a href="{{ route('attendance.show', $attendance->id) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('select2')
<script>
$(function(){
    $('#record_id').select2({ placeholder:'Search by name or ID number...', allowClear:true, width:'100%' });
    $('#event_id').select2({ placeholder:'Select event', allowClear:true, width:'100%' });
});
</script>
@endpush
