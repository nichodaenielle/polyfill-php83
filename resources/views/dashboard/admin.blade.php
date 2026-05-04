@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

{{-- Stats Row --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon success">👥</div></div>
        <div class="stat-value">{{ $counts['users'] }}</div>
        <div class="stat-label">Users</div>
    </div>
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon warning">📋</div></div>
        <div class="stat-value">{{ $counts['records'] }}</div>
        <div class="stat-label">Records</div>
    </div>
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon primary">📅</div></div>
        <div class="stat-value">{{ $counts['active_events'] }} <span style="font-size:1rem;color:var(--text-secondary);">/ {{ $counts['events'] }}</span></div>
        <div class="stat-label">Active / Total Events</div>
    </div>
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon success">✓</div></div>
        <div class="stat-value">{{ $counts['attendance'] }}</div>
        <div class="stat-label">Total Attendance</div>
    </div>
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon primary">📊</div></div>
        <div class="stat-value">{{ $counts['reports'] }}</div>
        <div class="stat-label">Reports</div>
    </div>
    @if($week_rate !== null)
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon {{ $week_rate >= 75 ? 'success' : ($week_rate >= 50 ? 'warning' : 'danger') }}">📈</div></div>
        <div class="stat-value" style="color:{{ $week_rate >= 75 ? 'var(--success)' : ($week_rate >= 50 ? 'var(--warning)' : 'var(--danger)') }};">{{ $week_rate }}%</div>
        <div class="stat-label">This Week's Attendance Rate</div>
    </div>
    @endif
</div>

{{-- Today's Attendance --}}
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Today's Attendance</h3>
            <p class="card-subtitle">{{ now()->format('l, M d, Y') }}</p>
        </div>
        <a href="{{ route('attendance.index') }}" class="btn btn-ghost btn-sm">View All →</a>
    </div>
    @php $todayTotal = $attendance_stats['present_today'] + $attendance_stats['absent_today'] + $attendance_stats['late_today']; @endphp
    <div class="grid grid-cols-3" style="gap:24px;text-align:center;">
        <div style="padding:20px;background:rgba(16,185,129,0.08);border-radius:12px;">
            <div class="stat-value" style="color:var(--success);">{{ $attendance_stats['present_today'] }}</div>
            <div class="stat-label">Present</div>
            @if($todayTotal > 0)<div style="font-size:0.75rem;color:var(--success);margin-top:4px;">{{ round(($attendance_stats['present_today']/$todayTotal)*100) }}%</div>@endif
        </div>
        <div style="padding:20px;background:rgba(239,68,68,0.08);border-radius:12px;">
            <div class="stat-value" style="color:var(--danger);">{{ $attendance_stats['absent_today'] }}</div>
            <div class="stat-label">Absent</div>
            @if($todayTotal > 0)<div style="font-size:0.75rem;color:var(--danger);margin-top:4px;">{{ round(($attendance_stats['absent_today']/$todayTotal)*100) }}%</div>@endif
        </div>
        <div style="padding:20px;background:rgba(245,158,11,0.08);border-radius:12px;">
            <div class="stat-value" style="color:var(--warning);">{{ $attendance_stats['late_today'] }}</div>
            <div class="stat-label">Late</div>
            @if($todayTotal > 0)<div style="font-size:0.75rem;color:var(--warning);margin-top:4px;">{{ round(($attendance_stats['late_today']/$todayTotal)*100) }}%</div>@endif
        </div>
    </div>
    @if($todayTotal === 0)
        <p style="text-align:center;color:var(--text-secondary);font-size:0.875rem;margin-top:16px;">No attendance marked today yet.</p>
    @endif
</div>

{{-- Quick Actions + Upcoming Events --}}
<div class="grid grid-cols-2">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Quick Actions</h3></div>
        <div style="display:flex;flex-direction:column;gap:12px;">
            <a href="{{ route('scanner') }}" class="link-card">
                <div class="link-card-icon">📷</div>
                <div class="link-card-content">
                    <div class="link-card-title">Open Scanner</div>
                    <div class="link-card-description">Scan QR or barcode for quick check-in</div>
                </div>
                <div class="link-card-arrow">→</div>
            </a>
            <a href="{{ route('records.create') }}" class="link-card">
                <div class="link-card-icon">👤</div>
                <div class="link-card-content">
                    <div class="link-card-title">Add Record</div>
                    <div class="link-card-description">Create a new student or staff record</div>
                </div>
                <div class="link-card-arrow">→</div>
            </a>
            <a href="{{ route('events.create') }}" class="link-card">
                <div class="link-card-icon">📅</div>
                <div class="link-card-content">
                    <div class="link-card-title">Create Event</div>
                    <div class="link-card-description">Schedule a new event or class</div>
                </div>
                <div class="link-card-arrow">→</div>
            </a>
            <a href="{{ route('reports.create') }}" class="link-card">
                <div class="link-card-icon">📊</div>
                <div class="link-card-content">
                    <div class="link-card-title">Generate Report</div>
                    <div class="link-card-description">Export attendance data</div>
                </div>
                <div class="link-card-arrow">→</div>
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Upcoming Events</h3>
                <p class="card-subtitle">Next scheduled activities</p>
            </div>
            <a href="{{ route('events.index') }}" class="btn btn-ghost btn-sm">View All →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;">
            @forelse($upcoming_events as $event)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 16px;background:var(--background);border-radius:10px;border:1px solid var(--border);">
                    <div>
                        <div style="font-weight:600;font-size:0.875rem;">{{ $event->name }}</div>
                        <div style="font-size:0.75rem;color:var(--text-secondary);">{{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y · h:i A') }}</div>
                    </div>
                    <span class="badge {{ $event->status === 'active' ? 'badge-success' : 'badge-primary' }}">{{ ucfirst($event->status) }}</span>
                </div>
            @empty
                <div class="empty-state" style="padding:24px;">
                    <div class="empty-state-icon">📅</div>
                    <div class="empty-state-title">No upcoming events</div>
                    <div class="empty-state-description">Schedule events to see them here</div>
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Recent Activity --}}
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Recent Activity</h3>
            <p class="card-subtitle">Latest system actions and changes</p>
        </div>
        <a href="{{ route('audit-logs') }}" class="btn btn-ghost btn-sm">View All →</a>
    </div>
    <div style="display:flex;flex-direction:column;gap:8px;">
        @forelse($recent_audits as $audit)
        @php
            $tableLabel   = ucfirst(str_replace('_', ' ', rtrim($audit->table_name, 's')));
            $actionColors = ['create' => 'badge-success', 'update' => 'badge-warning', 'delete' => 'badge-danger'];
            $actionIcons  = ['create' => '✦', 'update' => '✎', 'delete' => '✕'];
        @endphp
            <div style="display:flex;align-items:center;gap:12px;padding:12px 16px;background:var(--background);border-radius:10px;border:1px solid var(--border);">
                <span class="badge {{ $actionColors[$audit->action] ?? 'badge-primary' }}" style="min-width:58px;text-align:center;">
                    {{ $actionIcons[$audit->action] ?? '' }} {{ ucfirst($audit->action) }}
                </span>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:0.875rem;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $tableLabel }}
                        @if($audit->subject_name)
                            — <span style="color:var(--text-primary);">{{ $audit->subject_name }}</span>
                        @else
                            <span style="color:var(--text-secondary);">#{{ $audit->record_id }}</span>
                        @endif
                    </div>
                    <div style="font-size:0.75rem;color:var(--text-secondary);margin-top:2px;">
                        by <strong>{{ $audit->user_name ?? 'Unknown' }}</strong>
                        · {{ \Carbon\Carbon::parse($audit->created_at)->diffForHumans() }}
                        @if($audit->ip_address)· {{ $audit->ip_address }}@endif
                    </div>
                </div>
                @if($audit->table_name === 'records' && $audit->action !== 'delete')
                    <a href="{{ route('records.show', $audit->record_id) }}" style="font-size:0.75rem;color:var(--accent);white-space:nowrap;">View →</a>
                @endif
            </div>
        @empty
            <div class="empty-state" style="padding:24px;">
                <div class="empty-state-icon">🔍</div>
                <div class="empty-state-title">No recent activity</div>
            </div>
        @endforelse
    </div>
</div>

@endsection
