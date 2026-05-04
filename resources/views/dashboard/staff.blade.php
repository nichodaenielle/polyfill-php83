@extends('layouts.app')

@section('title', 'Staff Dashboard')

@section('content')

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon primary">📅</div></div>
        <div class="stat-value">{{ $recent_events->count() }}</div>
        <div class="stat-label">Active Events</div>
    </div>
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon success">✓</div></div>
        <div class="stat-value">{{ $attendance_summary['today_marked'] }}</div>
        <div class="stat-label">Marked Today</div>
    </div>
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon warning">📋</div></div>
        <div class="stat-value">{{ $attendance_summary['total_marked'] }}</div>
        <div class="stat-label">Total Marked</div>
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
        <a href="{{ route('events.index') }}" class="link-card">
            <div class="link-card-icon">📅</div>
            <div class="link-card-content">
                <div class="link-card-title">View Events</div>
                <div class="link-card-description">See all scheduled events</div>
            </div>
            <div class="link-card-arrow">→</div>
        </a>
        <a href="{{ route('reports.index') }}" class="link-card">
            <div class="link-card-icon">📊</div>
            <div class="link-card-content">
                <div class="link-card-title">View Reports</div>
                <div class="link-card-description">Access generated reports</div>
            </div>
            <div class="link-card-arrow">→</div>
        </a>
    </div>
</div>

{{-- Recent Events --}}
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Recent Events</h3>
            <p class="card-subtitle">Latest scheduled activities</p>
        </div>
        <a href="{{ route('events.index') }}" class="btn btn-ghost btn-sm">View All →</a>
    </div>
    <div style="display:flex;flex-direction:column;gap:8px;">
        @forelse($recent_events as $event)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 16px;background:var(--background);border-radius:10px;border:1px solid var(--border);">
                <div>
                    <div style="font-weight:600;font-size:0.875rem;">{{ $event->name }}</div>
                    <div style="font-size:0.75rem;color:var(--text-secondary);">{{ \Illuminate\Support\Carbon::parse($event->start_date)->format('M d, Y · h:i A') }}</div>
                    @if($event->description)
                        <div style="font-size:0.75rem;color:var(--text-muted);font-style:italic;margin-top:2px;">{{ mb_strimwidth($event->description, 0, 60, '…') }}</div>
                    @endif
                </div>
                <span class="badge {{ $event->status === 'active' ? 'badge-success' : ($event->status === 'upcoming' ? 'badge-primary' : 'badge-warning') }}">
                    {{ ucfirst($event->status) }}
                </span>
            </div>
        @empty
            <div class="empty-state" style="padding:24px;">
                <div class="empty-state-icon">📅</div>
                <div class="empty-state-title">No events scheduled</div>
                <div class="empty-state-description">Events will appear here once created</div>
            </div>
        @endforelse
    </div>
</div>

@endsection
