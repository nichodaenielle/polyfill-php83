@extends('layouts.app')

@section('title', 'Attendance Details')

@section('content')
<div style="max-width:700px;margin:0 auto;">
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Attendance #{{ $attendance->id }}</h3>
                <p class="card-subtitle">
                    <span class="badge {{ $attendance->status === 'present' ? 'badge-success' : ($attendance->status === 'late' ? 'badge-warning' : 'badge-danger') }}">
                        {{ ucfirst($attendance->status) }}
                    </span>
                </p>
            </div>
            <div class="flex gap-2">
                @if(in_array('admin', auth()->user()->roles ?? []))
                    <a href="{{ route('attendance.edit', $attendance->id) }}" class="btn btn-warning">Edit</a>
                @endif
                <a href="{{ route('attendance.index') }}" class="btn btn-secondary">← Back</a>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Person / Record</div>
                <div style="font-size:1rem;font-weight:500;">{{ $attendance->record->name ?? ($attendance->record->type ?? 'N/A') }}</div>
                @if($attendance->record && $attendance->record->qr_code)
                    <div style="font-size:0.75rem;color:var(--text-muted);font-family:monospace;margin-top:2px;">{{ $attendance->record->qr_code }}</div>
                @endif
            </div>
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Event</div>
                <div style="font-size:1rem;font-weight:500;">{{ $attendance->event->name ?? 'N/A' }}</div>
                @if($attendance->event)
                    <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px;">
                        {{ \Illuminate\Support\Carbon::parse($attendance->event->start_date)->format('M d, Y') }}
                    </div>
                @endif
            </div>
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Status</div>
                <span class="badge {{ $attendance->status === 'present' ? 'badge-success' : ($attendance->status === 'late' ? 'badge-warning' : 'badge-danger') }}">
                    {{ ucfirst($attendance->status) }}
                </span>
            </div>
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Marked By</div>
                <div style="font-size:1rem;font-weight:500;">{{ $attendance->markedBy->name ?? 'N/A' }}</div>
            </div>
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Time In</div>
                <div style="font-size:1rem;font-weight:500;">
                    {{ $attendance->time_in ? \Illuminate\Support\Carbon::parse($attendance->time_in)->format('M d, Y H:i') : '—' }}
                </div>
            </div>
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Recorded At</div>
                <div style="font-size:1rem;font-weight:500;">{{ \Illuminate\Support\Carbon::parse($attendance->created_at)->format('M d, Y H:i:s') }}</div>
            </div>
        </div>

        @if(in_array('admin', auth()->user()->roles ?? []))
        <div style="display:flex;gap:12px;padding-top:20px;border-top:1px solid var(--border);">
            <a href="{{ route('attendance.edit', $attendance->id) }}" class="btn btn-warning">Edit</a>
            <form method="POST" action="{{ route('attendance.destroy', $attendance->id) }}" style="display:inline;"
                  data-confirm="Are you sure you want to delete this attendance record?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
