@extends('layouts.app')
@section('title', 'Mark Attendance')
@push('page-hint')
<x-page-hint icon="✏️" dismiss-key="attendance-create">
    Select the <strong>event</strong> and the <strong>person</strong> to mark. Status defaults to <em>Present</em> — change it if needed.
    For faster check-in with many people, use the <a href="{{ route('scanner') }}">Scanner</a> instead.
</x-page-hint>
@endpush
@section('content')

<div style="max-width:560px;margin:0 auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <div>
            <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Mark Attendance</h1>
            <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">Record attendance for a person at an event</p>
        </div>
        <a href="{{ route('attendance.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>

    <div class="card" style="padding:20px;">
        @if($errors->any())
        <div style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.25);border-radius:8px;padding:10px 14px;margin-bottom:16px;">
            <ul style="margin:0;padding-left:16px;font-size:0.8rem;color:var(--danger);">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('attendance.store') }}">
            @csrf
            <div style="display:flex;flex-direction:column;gap:12px;">

                <div>
                    <label class="lbl">Event *</label>
                    @if($events->isEmpty())
                        <p style="font-size:0.8rem;color:var(--danger);">No active events. <a href="{{ route('events.create') }}">Create one first.</a></p>
                        <input type="hidden" name="event_id" value="">
                    @else
                        <select id="event_id" name="event_id" required class="inp">
                            <option value="">Select event</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->name }} — {{ \Carbon\Carbon::parse($event->start_date)->setTimezone(config('app.timezone'))->format('M d, Y') }} ({{ ucfirst($event->status) }})
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <div>
                    <label class="lbl">Person / Record *</label>
                    @if($records->isEmpty())
                        <p style="font-size:0.8rem;color:var(--danger);">No records found. <a href="{{ route('records.create') }}">Create a record first.</a></p>
                        <input type="hidden" name="record_id" value="">
                    @else
                        <select id="record_id" name="record_id" required class="inp">
                            <option value="">Select person</option>
                            @foreach($records as $record)
                                <option value="{{ $record->id }}" {{ old('record_id') == $record->id ? 'selected' : '' }}>
                                    {{ $record->name }} ({{ ucfirst($record->type) }}{{ $record->qr_code ? ' · ' . $record->qr_code : '' }})
                                </option>
                            @endforeach
                        </select>
                        <div style="font-size:0.7rem;color:var(--text-muted);margin-top:3px;">
                            Can't find the person? Use the <a href="{{ route('scanner') }}">scanner</a> or <a href="{{ route('records.create') }}">create a record</a>.
                        </div>
                    @endif
                </div>

                <div>
                    <label class="lbl">Status *</label>
                    <select id="status" name="status" required class="inp">
                        <option value="present" {{ old('status', 'present') === 'present' ? 'selected' : '' }}>✓ Present</option>
                        <option value="late"    {{ old('status') === 'late'    ? 'selected' : '' }}>⏰ Late</option>
                        <option value="absent"  {{ old('status') === 'absent'  ? 'selected' : '' }}>✗ Absent</option>
                    </select>
                </div>

                <div style="display:flex;gap:8px;padding-top:8px;border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary btn-sm">Mark Attendance</button>
                    <a href="{{ route('attendance.index') }}" class="btn btn-secondary btn-sm">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
.lbl { font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px; }
.inp { width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.82rem;font-family:inherit;background:var(--surface);color:var(--text-primary);transition:border-color 0.15s; }
.inp:focus { outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
</style>

@push('select2')
<script>
$(function(){
    $('#record_id').select2({ placeholder:'Search by name or ID number...', allowClear:true, width:'100%' });
    $('#event_id').select2({ placeholder:'Select event', allowClear:true, width:'100%' });
});
</script>
@endpush
@endsection
