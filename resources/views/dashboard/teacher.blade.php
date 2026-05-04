@extends('layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon primary">📅</div></div>
        <div class="stat-value">{{ $counts['active_events'] }}</div>
        <div class="stat-label">Active Events</div>
    </div>
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon success">👥</div></div>
        <div class="stat-value">{{ $counts['students'] }}</div>
        <div class="stat-label">Students</div>
    </div>
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon warning">✓</div></div>
        <div class="stat-value">{{ $counts['today'] }}</div>
        <div class="stat-label">Today's Attendance</div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Quick Actions</h3>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;">
        <a href="{{ route('attendance.create') }}" class="link-card">
            <div class="link-card-icon">✓</div>
            <div class="link-card-content">
                <div class="link-card-title">Mark Attendance</div>
                <div class="link-card-description">Record attendance for events</div>
            </div>
            <div class="link-card-arrow">→</div>
        </a>
        <a href="{{ route('scanner') }}" class="link-card">
            <div class="link-card-icon">📷</div>
            <div class="link-card-content">
                <div class="link-card-title">Scanner</div>
                <div class="link-card-description">Quick QR/barcode check-in</div>
            </div>
            <div class="link-card-arrow">→</div>
        </a>
        <a href="{{ route('records.index') }}" class="link-card">
            <div class="link-card-icon">👤</div>
            <div class="link-card-content">
                <div class="link-card-title">View Students</div>
                <div class="link-card-description">Browse student records</div>
            </div>
            <div class="link-card-arrow">→</div>
        </a>
        <a href="{{ route('reports.index') }}" class="link-card">
            <div class="link-card-icon">📊</div>
            <div class="link-card-content">
                <div class="link-card-title">View Reports</div>
                <div class="link-card-description">Access attendance reports</div>
            </div>
            <div class="link-card-arrow">→</div>
        </a>
    </div>
</div>

{{-- Recent Attendance + My Classes --}}
<div class="grid grid-cols-2">
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Recent Attendance</h3>
                <p class="card-subtitle">Latest records</p>
            </div>
            <a href="{{ route('attendance.index') }}" class="btn btn-ghost btn-sm">View All →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            @forelse($recent_attendance as $att)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 16px;background:var(--background);border-radius:10px;border:1px solid var(--border);">
                    <div>
                        <div style="font-weight:600;font-size:0.875rem;">{{ $att->record_name }}</div>
                        <div style="font-size:0.75rem;color:var(--text-secondary);">{{ $att->event_title ?? 'No event' }} · {{ \Illuminate\Support\Carbon::parse($att->created_at)->format('M d, h:i A') }}</div>
                    </div>
                    <span class="badge {{ $att->status === 'present' ? 'badge-success' : ($att->status === 'absent' ? 'badge-danger' : 'badge-warning') }}">
                        {{ ucfirst($att->status) }}
                    </span>
                </div>
            @empty
                <div class="empty-state" style="padding:24px;">
                    <div class="empty-state-icon">✓</div>
                    <div class="empty-state-title">No attendance records</div>
                    <div class="empty-state-description">Start marking attendance to see records here</div>
                </div>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">My Classes</h3>
                <p class="card-subtitle">Your scheduled events</p>
            </div>
            <a href="{{ route('events.index') }}" class="btn btn-ghost btn-sm">View All →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            @forelse($my_events as $event)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 16px;background:var(--background);border-radius:10px;border:1px solid var(--border);">
                    <div>
                        <div style="font-weight:600;font-size:0.875rem;">{{ $event->name }}</div>
                        <div style="font-size:0.75rem;color:var(--text-secondary);">{{ \Illuminate\Support\Carbon::parse($event->start_date)->format('M d, Y · h:i A') }}</div>
                    </div>
                    <span class="badge {{ $event->status === 'active' ? 'badge-success' : 'badge-primary' }}">{{ ucfirst($event->status) }}</span>
                </div>
            @empty
                <div class="empty-state" style="padding:24px;">
                    <div class="empty-state-icon">📅</div>
                    <div class="empty-state-title">No classes scheduled</div>
                    <div class="empty-state-description">Create events to see them here</div>
                </div>
            @endforelse
        </div>
    </div>
</div>

@endsection
