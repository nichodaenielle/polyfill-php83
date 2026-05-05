@extends('layouts.app')

@section('title', 'Attendance')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">{{ isset($isStudentOnly) && $isStudentOnly ? 'My Attendance' : 'Attendance Records' }}</h3>
            <p class="card-subtitle">{{ $attendances->total() }} total entries</p>
        </div>
        @if(isset($isStudentOnly) && $isStudentOnly)
            <a href="{{ route('reports.student.export') }}" class="btn btn-success">⬇ Export CSV</a>
        @else
            @if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []) || in_array('teacher', auth()->user()->roles ?? []))
                <div class="flex gap-2">
                    <a href="{{ route('scanner') }}" class="btn btn-secondary">📷 Scanner</a>
                    <a href="{{ route('attendance.create') }}" class="btn btn-primary">+ Mark Attendance</a>
                </div>
            @endif
        @endif
    </div>

    {{-- Filters (hidden for students — they only see their own) --}}
    @if(!isset($isStudentOnly) || !$isStudentOnly)
    <form method="GET" action="{{ route('attendance.index') }}" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;align-items:flex-end;">
        <div style="flex:1;min-width:180px;">
            <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or ID number…"
                   style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
        </div>
        <div style="min-width:180px;">
            <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Event</label>
            <select name="event_id" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                <option value="">All events</option>
                @foreach($events as $event)
                    <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>{{ $event->name }}</option>
                @endforeach
            </select>
        </div>
        <div style="min-width:130px;">
            <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Status</label>
            <select name="status" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                <option value="">All statuses</option>
                <option value="present" {{ request('status') === 'present' ? 'selected' : '' }}>Present</option>
                <option value="late"    {{ request('status') === 'late'    ? 'selected' : '' }}>Late</option>
                <option value="absent"  {{ request('status') === 'absent'  ? 'selected' : '' }}>Absent</option>
            </select>
        </div>
        <div style="display:flex;gap:8px;align-items:flex-end;">
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if(request('search') || request('event_id') || request('status'))
                <a href="{{ route('attendance.index') }}" class="btn btn-ghost">Clear</a>
            @endif
        </div>
    </form>

    @endif

    @if ($attendances->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">✓</div>
            <div class="empty-state-title">No attendance records found</div>
            <div class="empty-state-description">Try adjusting your filters or mark attendance to get started.</div>
        </div>
    @else
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Person / Record</th>
                        <th>Event</th>
                        <th>Status</th>
                        <th>Time In</th>
                        <th>Time Out</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($attendances as $attendance)
                        <tr>
                            <td style="color:var(--text-muted);font-size:0.8rem;">#{{ $attendance->id }}</td>
                            <td style="font-weight:500;">
                                {{ $attendance->record->name ?? 'N/A' }}
                                @if($attendance->record && $attendance->record->qr_code)
                                    <div style="font-size:0.75rem;color:var(--text-muted);font-family:monospace;">{{ $attendance->record->qr_code }}</div>
                                @endif
                            </td>
                            <td>{{ $attendance->event->name ?? '—' }}</td>
                            <td>
                                <span class="badge {{ $attendance->status === 'present' ? 'badge-success' : ($attendance->status === 'late' ? 'badge-warning' : 'badge-danger') }}">
                                    {{ ucfirst($attendance->status) }}
                                </span>
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);">
                                {{ $attendance->time_in ? \Carbon\Carbon::parse($attendance->time_in)->format('M d, Y H:i') : '—' }}
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);">
                                {{ $attendance->time_out ? \Carbon\Carbon::parse($attendance->time_out)->format('H:i') : '—' }}
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('attendance.show', $attendance->id) }}" class="btn btn-sm btn-secondary">View</a>
                                    @if(in_array('admin', auth()->user()->roles ?? []))
                                        <a href="{{ route('attendance.edit', $attendance->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:12px;">
            @include('layouts.per-page', ['perPage' => $perPage])
            {{ $attendances->links() }}
        </div>
    @endif
</div>
@endsection
