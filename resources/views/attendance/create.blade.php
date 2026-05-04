@extends('layouts.app')

@section('title', 'Mark Attendance')

@section('content')
<div style="max-width:680px;margin:0 auto;">
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Mark Attendance</h3>
                <p class="card-subtitle">Record attendance for a person at an event.</p>
            </div>
            <a href="{{ route('attendance.index') }}" class="btn btn-secondary">← Back</a>
        </div>

        @if ($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('attendance.store') }}" style="display:flex;flex-direction:column;gap:20px;">
            @csrf

            {{-- Event --}}
            <div style="display:flex;flex-direction:column;gap:6px;">
                <label class="form-label" for="event_id">Event *</label>
                @if($events->isEmpty())
                    <p style="font-size:0.875rem;color:var(--danger);">No active or upcoming events found. <a href="{{ route('events.create') }}">Create one first.</a></p>
                    <input type="hidden" name="event_id" value="">
                @else
                    <select id="event_id" name="event_id" required>
                        <option value="">Select event</option>
                        @foreach ($events as $event)
                            <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                {{ $event->name }} — {{ \Illuminate\Support\Carbon::parse($event->start_date)->format('M d, Y') }}
                                ({{ ucfirst($event->status) }})
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>

            {{-- Record --}}
            <div style="display:flex;flex-direction:column;gap:6px;">
                <label class="form-label" for="record_id">Person / Record *</label>
                @if($records->isEmpty())
                    <p style="font-size:0.875rem;color:var(--danger);">No records found. <a href="{{ route('records.create') }}">Create a record first.</a></p>
                    <input type="hidden" name="record_id" value="">
                @else
                    <select id="record_id" name="record_id" required>
                        <option value="">Select person</option>
                        @foreach ($records as $record)
                            <option value="{{ $record->id }}" {{ old('record_id') == $record->id ? 'selected' : '' }}>
                                {{ $record->name }} ({{ ucfirst($record->type) }}{{ $record->qr_code ? ' · ' . $record->qr_code : '' }})
                            </option>
                        @endforeach
                    </select>
                @endif
                <small style="font-size:0.75rem;color:var(--text-secondary);">
                    Can't find the person? Use the <a href="{{ route('scanner') }}">scanner</a> or <a href="{{ route('records.create') }}">create a record</a>.
                </small>
            </div>

            {{-- Status --}}
            <div style="display:flex;flex-direction:column;gap:6px;">
                <label class="form-label" for="status">Status *</label>
                <select id="status" name="status" required
                        style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;background:var(--surface);">
                    <option value="present" {{ old('status', 'present') === 'present' ? 'selected' : '' }}>✓ Present</option>
                    <option value="late"    {{ old('status') === 'late'    ? 'selected' : '' }}>⏰ Late</option>
                    <option value="absent"  {{ old('status') === 'absent'  ? 'selected' : '' }}>✗ Absent</option>
                </select>
            </div>

            <div style="display:flex;gap:12px;padding-top:8px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">Mark Attendance</button>
                <a href="{{ route('attendance.index') }}" class="btn btn-secondary">Cancel</a>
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
