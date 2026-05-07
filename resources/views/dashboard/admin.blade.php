@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

@php
$todayTotal = $attendance_today['present'] + $attendance_today['late'] + $attendance_today['absent'];
@endphp

{{-- Page header --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Dashboard</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">{{ now()->format('l, F j, Y') }}</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('scanner') }}" class="btn btn-secondary btn-sm">📷 Scanner</a>
        <a href="{{ route('records.create') }}" class="btn btn-primary btn-sm">+ New Record</a>
    </div>
</div>

{{-- KPI strip --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px;">
    @foreach([
        ['📋', $counts['records'],       'Total Records',       'var(--accent)'],
        ['📅', $counts['active_events'], 'Active Events',       'var(--success)'],
        ['📅', $counts['total_events'],  'Total Events',        'var(--text-secondary)'],
        ['👥', $counts['users'],         'System Users',        'var(--warning)'],
    ] as [$icon, $val, $label, $color])
    <div class="stat-card" style="padding:16px;margin-bottom:0;">
        <div style="font-size:1rem;margin-bottom:6px;">{{ $icon }}</div>
        <div style="font-size:1.5rem;font-weight:700;line-height:1;color:{{ $color }};">{{ $val }}</div>
        <div style="font-size:0.72rem;color:var(--text-secondary);margin-top:4px;">{{ $label }}</div>
    </div>
    @endforeach
</div>

{{-- Today's attendance + Upcoming events --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">

    {{-- Today's attendance breakdown --}}
    <div class="card" style="padding:16px;margin-bottom:0;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <span style="font-size:0.8rem;font-weight:700;color:var(--text-primary);">Today's Attendance</span>
            <a href="{{ route('attendance.index') }}" style="font-size:0.75rem;color:var(--accent);text-decoration:none;">View all →</a>
        </div>
        @if($todayTotal === 0)
            <div style="text-align:center;padding:20px 0;color:var(--text-muted);font-size:0.8rem;">No attendance marked today.</div>
        @else
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-bottom:12px;">
            @foreach([
                ['present', 'Present', 'var(--success)',  'rgba(16,185,129,0.08)'],
                ['late',    'Late',    'var(--warning)',   'rgba(245,158,11,0.08)'],
                ['absent',  'Absent',  'var(--danger)',    'rgba(239,68,68,0.08)'],
            ] as [$key, $label, $color, $bg])
            <div style="background:{{ $bg }};border-radius:8px;padding:10px;text-align:center;">
                <div style="font-size:1.4rem;font-weight:700;color:{{ $color }};line-height:1;">{{ $attendance_today[$key] }}</div>
                <div style="font-size:0.7rem;color:var(--text-secondary);margin-top:2px;">{{ $label }}</div>
                <div style="font-size:0.65rem;color:{{ $color }};margin-top:1px;">{{ round(($attendance_today[$key] / $todayTotal) * 100) }}%</div>
            </div>
            @endforeach
        </div>
        {{-- Progress bar --}}
        <div style="height:6px;border-radius:4px;background:var(--border);overflow:hidden;display:flex;">
            @if($attendance_today['present']) <div style="width:{{ round(($attendance_today['present']/$todayTotal)*100) }}%;background:var(--success);"></div> @endif
            @if($attendance_today['late'])    <div style="width:{{ round(($attendance_today['late']/$todayTotal)*100) }}%;background:var(--warning);"></div> @endif
            @if($attendance_today['absent'])  <div style="width:{{ round(($attendance_today['absent']/$todayTotal)*100) }}%;background:var(--danger);"></div> @endif
        </div>
        <div style="font-size:0.68rem;color:var(--text-muted);margin-top:5px;">{{ $todayTotal }} total entries today</div>
        @endif
    </div>

    {{-- Upcoming events --}}
    <div class="card" style="padding:16px;margin-bottom:0;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <span style="font-size:0.8rem;font-weight:700;color:var(--text-primary);">Upcoming Events</span>
            <a href="{{ route('events.index') }}" style="font-size:0.75rem;color:var(--accent);text-decoration:none;">View all →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px;">
            @forelse($upcoming_events as $event)
            <a href="{{ route('events.show', $event->id) }}" style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;background:var(--background);border-radius:8px;border:1px solid var(--border);text-decoration:none;color:inherit;transition:border-color 0.15s;" onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'">
                <div style="min-width:0;">
                    <div style="font-size:0.8rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $event->name }}</div>
                    <div style="font-size:0.7rem;color:var(--text-muted);">{{ \Carbon\Carbon::parse($event->start_date)->format('M d · h:i A') }}</div>
                </div>
                <span class="badge {{ $event->status === 'active' ? 'badge-success' : 'badge-primary' }}" style="margin-left:8px;flex-shrink:0;font-size:0.62rem;">{{ ucfirst($event->status) }}</span>
            </a>
            @empty
            <div style="text-align:center;padding:20px 0;color:var(--text-muted);font-size:0.8rem;">No upcoming events.</div>
            @endforelse
        </div>
    </div>
</div>

{{-- Recent activity --}}
<div class="card" style="padding:16px;margin-bottom:0;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
        <span style="font-size:0.8rem;font-weight:700;color:var(--text-primary);">Recent Activity</span>
        <a href="{{ route('audit-logs') }}" style="font-size:0.75rem;color:var(--accent);text-decoration:none;">View audit log →</a>
    </div>
    <div style="display:flex;flex-direction:column;gap:5px;">
        @forelse($recent_audits as $audit)
        @php
            $badgeClass = ['create' => 'badge-success', 'update' => 'badge-warning', 'delete' => 'badge-danger'][$audit->action] ?? 'badge-primary';
            $tableLabel = ucfirst(str_replace('_', ' ', rtrim($audit->table_name, 's')));
        @endphp
        <div style="display:flex;align-items:center;gap:10px;padding:8px 10px;background:var(--background);border-radius:8px;border:1px solid var(--border);">
            <span class="badge {{ $badgeClass }}" style="min-width:52px;text-align:center;font-size:0.62rem;flex-shrink:0;">{{ ucfirst($audit->action) }}</span>
            <div style="flex:1;min-width:0;">
                <div style="font-size:0.8rem;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ $tableLabel }}@if($audit->subject_name) — {{ $audit->subject_name }}@else <span style="color:var(--text-muted);">#{{ $audit->record_id }}</span>@endif
                </div>
                <div style="font-size:0.7rem;color:var(--text-muted);">{{ $audit->user_name ?? 'Unknown' }} · {{ \Carbon\Carbon::parse($audit->created_at)->diffForHumans() }}</div>
            </div>
        </div>
        @empty
        <div style="text-align:center;padding:20px 0;color:var(--text-muted);font-size:0.8rem;">No recent activity.</div>
        @endforelse
    </div>
</div>

@endsection
