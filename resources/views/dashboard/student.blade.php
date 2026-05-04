@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')

{{-- Attendance Summary --}}
@if(isset($attendance_stats))
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">My Attendance Summary</h3>
            <p class="card-subtitle">Your overall attendance record</p>
        </div>
    </div>
    <div class="grid grid-cols-3" style="gap:24px;text-align:center;">
        <div style="padding:20px;background:rgba(16,185,129,0.08);border-radius:12px;">
            <div class="stat-value" style="color:var(--success);">{{ $attendance_stats['present'] }}</div>
            <div class="stat-label">Present</div>
        </div>
        <div style="padding:20px;background:rgba(239,68,68,0.08);border-radius:12px;">
            <div class="stat-value" style="color:var(--danger);">{{ $attendance_stats['absent'] }}</div>
            <div class="stat-label">Absent</div>
        </div>
        <div style="padding:20px;background:rgba(245,158,11,0.08);border-radius:12px;">
            <div class="stat-value" style="color:var(--warning);">{{ $attendance_stats['late'] }}</div>
            <div class="stat-label">Late</div>
        </div>
    </div>
    @if(isset($attendance_stats['rate']))
    <div style="margin-top:16px;padding:12px 16px;background:var(--background);border-radius:10px;border:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
        <span style="font-size:0.875rem;color:var(--text-secondary);">Overall Attendance Rate</span>
        <span style="font-size:1.25rem;font-weight:700;color:{{ $attendance_stats['rate'] >= 75 ? 'var(--success)' : ($attendance_stats['rate'] >= 50 ? 'var(--warning)' : 'var(--danger)') }};">
            {{ $attendance_stats['rate'] }}%
        </span>
    </div>
    @endif
</div>
@endif

{{-- Upcoming Events + Recent Attendance --}}
<div class="grid grid-cols-2">
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Upcoming Events</h3>
                <p class="card-subtitle">Your next scheduled activities</p>
            </div>
            <a href="{{ route('events.index') }}" class="btn btn-ghost btn-sm">View All →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            @forelse($upcoming_events as $event)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 16px;background:var(--background);border-radius:10px;border:1px solid var(--border);">
                    <div>
                        <div style="font-weight:600;font-size:0.875rem;">{{ $event->name }}</div>
                        <div style="font-size:0.75rem;color:var(--text-secondary);">{{ \Illuminate\Support\Carbon::parse($event->start_date)->format('M d, Y · h:i A') }}</div>
                        @if($event->description)
                            <div style="font-size:0.75rem;color:var(--text-muted);font-style:italic;margin-top:2px;">{{ mb_strimwidth($event->description, 0, 50, '…') }}</div>
                        @endif
                    </div>
                    <span class="badge badge-primary">{{ ucfirst($event->status) }}</span>
                </div>
            @empty
                <div class="empty-state" style="padding:24px;">
                    <div class="empty-state-icon">📅</div>
                    <div class="empty-state-title">No upcoming events</div>
                    <div class="empty-state-description">Check back later for scheduled events</div>
                </div>
            @endforelse
        </div>
    </div>

    @if(isset($my_attendance))
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">My Recent Attendance</h3>
                <p class="card-subtitle">Your latest check-ins</p>
            </div>
            <a href="{{ route('attendance.index') }}" class="btn btn-ghost btn-sm">View All →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            @forelse($my_attendance as $att)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 16px;background:var(--background);border-radius:10px;border:1px solid var(--border);">
                    <div>
                        <div style="font-weight:600;font-size:0.875rem;">{{ $att->event_name ?? 'General Attendance' }}</div>
                        <div style="font-size:0.75rem;color:var(--text-secondary);">{{ \Illuminate\Support\Carbon::parse($att->created_at)->format('M d, Y · h:i A') }}</div>
                        @if($att->time_in)
                            <div style="font-size:0.7rem;color:var(--text-muted);">Time in: {{ \Illuminate\Support\Carbon::parse($att->time_in)->format('h:i A') }}</div>
                        @endif
                    </div>
                    <span class="badge {{ $att->status === 'present' ? 'badge-success' : ($att->status === 'absent' ? 'badge-danger' : 'badge-warning') }}">
                        {{ ucfirst($att->status) }}
                    </span>
                </div>
            @empty
                <div class="empty-state" style="padding:24px;">
                    <div class="empty-state-icon">✓</div>
                    <div class="empty-state-title">No attendance records</div>
                    <div class="empty-state-description">Your attendance history will appear here</div>
                </div>
            @endforelse
        </div>
    </div>
    @endif
</div>

{{-- Quick Links --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Quick Links</h3>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;">
        <a href="{{ route('events.index') }}" class="link-card">
            <div class="link-card-icon">📅</div>
            <div class="link-card-content">
                <div class="link-card-title">View Events</div>
                <div class="link-card-description">See all scheduled events and classes</div>
            </div>
            <div class="link-card-arrow">→</div>
        </a>
        <a href="{{ route('attendance.index') }}" class="link-card">
            <div class="link-card-icon">📊</div>
            <div class="link-card-content">
                <div class="link-card-title">Attendance History</div>
                <div class="link-card-description">View your complete attendance record</div>
            </div>
            <div class="link-card-arrow">→</div>
        </a>
        <a href="{{ route('reports.index') }}" class="link-card">
            <div class="link-card-icon">📄</div>
            <div class="link-card-content">
                <div class="link-card-title">Reports</div>
                <div class="link-card-description">Download attendance reports</div>
            </div>
            <div class="link-card-arrow">→</div>
        </a>
    </div>
</div>

@endsection
