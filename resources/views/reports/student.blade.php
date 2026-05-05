@extends('layouts.app')

@section('title', 'My Attendance Report')

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.75rem;font-weight:700;">My Attendance Report</h1>
        <p style="color:var(--text-secondary);margin-top:4px;">Your personal attendance history</p>
    </div>
    @if($studentRecord)
        <a href="{{ route('reports.student.export') }}" class="btn btn-success">⬇ Export CSV</a>
    @endif
</div>

@if(!$studentRecord)
    <div class="card">
        <div class="empty-state">
            <div class="empty-state-icon">⚠️</div>
            <div class="empty-state-title">No student record linked</div>
            <div class="empty-state-description">Contact your administrator to link your account to a student record before attendance can be tracked.</div>
        </div>
    </div>
@else

    {{-- Summary stats --}}
    @if($stats)
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:24px;">
        <div class="card" style="margin-bottom:0;text-align:center;padding:20px;">
            <div style="font-size:1.75rem;font-weight:800;color:var(--text-primary);">{{ $stats['total'] }}</div>
            <div style="font-size:0.875rem;color:var(--text-secondary);margin-top:4px;">Total Sessions</div>
        </div>
        <div class="card" style="margin-bottom:0;text-align:center;padding:20px;">
            <div style="font-size:1.75rem;font-weight:800;color:var(--success);">{{ $stats['present'] }}</div>
            <div style="font-size:0.875rem;color:var(--text-secondary);margin-top:4px;">Present</div>
        </div>
        <div class="card" style="margin-bottom:0;text-align:center;padding:20px;">
            <div style="font-size:1.75rem;font-weight:800;color:var(--warning);">{{ $stats['late'] }}</div>
            <div style="font-size:0.875rem;color:var(--text-secondary);margin-top:4px;">Late</div>
        </div>
        <div class="card" style="margin-bottom:0;text-align:center;padding:20px;">
            <div style="font-size:1.75rem;font-weight:800;color:var(--danger);">{{ $stats['absent'] }}</div>
            <div style="font-size:0.875rem;color:var(--text-secondary);margin-top:4px;">Absent</div>
        </div>
        <div class="card" style="margin-bottom:0;text-align:center;padding:20px;">
            @php $rateColor = ($stats['rate'] ?? 0) >= 75 ? 'var(--success)' : (($stats['rate'] ?? 0) >= 50 ? 'var(--warning)' : 'var(--danger)'); @endphp
            <div style="font-size:1.75rem;font-weight:800;color:{{ $rateColor }};">
                {{ $stats['rate'] !== null ? $stats['rate'] . '%' : 'N/A' }}
            </div>
            <div style="font-size:0.875rem;color:var(--text-secondary);margin-top:4px;">Attendance Rate</div>
        </div>
    </div>
    @endif

    {{-- Full attendance table --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Attendance History</h3>
                <p class="card-subtitle">{{ $byEvent->count() }} total records</p>
            </div>
        </div>

        @if($byEvent->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">✓</div>
                <div class="empty-state-title">No attendance records yet</div>
                <div class="empty-state-description">Your attendance will appear here once it has been recorded.</div>
            </div>
        @else
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($byEvent as $row)
                        <tr>
                            <td style="font-weight:500;">{{ $row->event_name ?? '(No Event)' }}</td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);">
                                {{ \Carbon\Carbon::parse($row->created_at)->format('M d, Y') }}
                            </td>
                            <td>
                                <span class="badge {{ $row->status === 'present' ? 'badge-success' : ($row->status === 'late' ? 'badge-warning' : 'badge-danger') }}">
                                    {{ ucfirst($row->status) }}
                                </span>
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);">
                                {{ $row->time_in ? \Carbon\Carbon::parse($row->time_in)->format('h:i A') : '—' }}
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);">
                                {{ $row->time_out ? \Carbon\Carbon::parse($row->time_out)->format('h:i A') : '—' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top:16px;display:flex;justify-content:flex-end;">
                <a href="{{ route('reports.student.export') }}" class="btn btn-success">⬇ Export Full CSV</a>
            </div>
        @endif
    </div>
@endif

@endsection
