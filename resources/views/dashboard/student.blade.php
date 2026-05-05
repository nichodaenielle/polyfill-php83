@extends('layouts.app')

@section('title', 'My Dashboard')

@section('content')

{{-- No record linked warning --}}
@if(!isset($student_record) || !$student_record)
<div style="background:#fef3c7;border:1px solid #fcd34d;border-radius:12px;padding:20px 24px;margin-bottom:24px;display:flex;align-items:center;gap:16px;">
    <span style="font-size:1.5rem;">⚠️</span>
    <div>
        <div style="font-weight:600;color:#92400e;margin-bottom:2px;">Student record not linked</div>
        <div style="font-size:0.875rem;color:#b45309;">Your account is not linked to a student record. Contact your administrator to link your profile so your attendance can be tracked.</div>
    </div>
</div>
@endif

{{-- Top stats row --}}
@if(isset($attendance_stats))
@php
    $rate = $attendance_stats['rate'] ?? 0;
    $rateColor = $rate >= 75 ? 'var(--success)' : ($rate >= 50 ? 'var(--warning)' : 'var(--danger)');
    $total = $attendance_stats['total'] ?? 0;
    // SVG circle math
    $radius = 54; $circ = round(2 * M_PI * $radius, 2);
    $dash = $total > 0 ? round(($rate / 100) * $circ, 2) : 0;
@endphp
<div style="display:grid;grid-template-columns:auto 1fr 1fr 1fr;gap:20px;margin-bottom:24px;align-items:stretch;">

    {{-- Attendance rate ring --}}
    <div class="card" style="margin-bottom:0;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:28px 32px;min-width:180px;">
        <div style="position:relative;width:128px;height:128px;">
            <svg width="128" height="128" style="transform:rotate(-90deg);">
                <circle cx="64" cy="64" r="{{ $radius }}" fill="none" stroke="var(--border)" stroke-width="10"/>
                <circle cx="64" cy="64" r="{{ $radius }}" fill="none" stroke="{{ $rateColor }}" stroke-width="10"
                    stroke-dasharray="{{ $dash }} {{ $circ }}"
                    stroke-linecap="round"
                    style="transition:stroke-dasharray 1s ease;"/>
            </svg>
            <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                @if($attendance_stats['rate'] !== null)
                    <span style="font-size:1.6rem;font-weight:800;color:{{ $rateColor }};line-height:1;">{{ $rate }}%</span>
                    <span style="font-size:0.65rem;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Rate</span>
                @else
                    <span style="font-size:1rem;font-weight:600;color:var(--text-muted);">N/A</span>
                @endif
            </div>
        </div>
        <div style="font-size:0.8rem;font-weight:600;color:var(--text-secondary);margin-top:10px;">Attendance Rate</div>
        <div style="font-size:0.75rem;color:var(--text-muted);">{{ $total }} total sessions</div>
    </div>

    {{-- Present --}}
    <div class="card" style="margin-bottom:0;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:28px 16px;">
        <div style="width:48px;height:48px;border-radius:12px;background:rgba(16,185,129,0.1);display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:12px;">✓</div>
        <div style="font-size:2rem;font-weight:800;color:var(--success);line-height:1;">{{ $attendance_stats['present'] }}</div>
        <div style="font-size:0.875rem;color:var(--text-secondary);margin-top:4px;">Present</div>
        @if($total > 0)
        <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px;">{{ round(($attendance_stats['present']/$total)*100) }}% of sessions</div>
        @endif
    </div>

    {{-- Late --}}
    <div class="card" style="margin-bottom:0;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:28px 16px;">
        <div style="width:48px;height:48px;border-radius:12px;background:rgba(245,158,11,0.1);display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:12px;">⏰</div>
        <div style="font-size:2rem;font-weight:800;color:var(--warning);line-height:1;">{{ $attendance_stats['late'] }}</div>
        <div style="font-size:0.875rem;color:var(--text-secondary);margin-top:4px;">Late</div>
        @if($total > 0)
        <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px;">{{ round(($attendance_stats['late']/$total)*100) }}% of sessions</div>
        @endif
    </div>

    {{-- Absent --}}
    <div class="card" style="margin-bottom:0;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:28px 16px;">
        <div style="width:48px;height:48px;border-radius:12px;background:rgba(239,68,68,0.1);display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:12px;">✗</div>
        <div style="font-size:2rem;font-weight:800;color:var(--danger);line-height:1;">{{ $attendance_stats['absent'] }}</div>
        <div style="font-size:0.875rem;color:var(--text-secondary);margin-top:4px;">Absent</div>
        @if($total > 0)
        <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px;">{{ round(($attendance_stats['absent']/$total)*100) }}% of sessions</div>
        @endif
    </div>
</div>
@endif

{{-- Monthly chart + Streak --}}
@if(isset($monthly_stats))
<div style="display:grid;grid-template-columns:1fr auto;gap:20px;margin-bottom:24px;align-items:stretch;">

    {{-- Monthly bar chart --}}
    <div class="card" style="margin-bottom:0;">
        <div class="card-header" style="margin-bottom:16px;">
            <div>
                <h3 class="card-title">Monthly Attendance</h3>
                <p class="card-subtitle">Last 6 months attendance rate</p>
            </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;">
            @foreach($monthly_stats as $month)
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:32px;font-size:0.75rem;font-weight:600;color:var(--text-secondary);text-align:right;flex-shrink:0;">{{ $month['label'] }}</div>
                <div style="flex:1;background:var(--border);border-radius:6px;height:22px;overflow:hidden;position:relative;">
                    @if($month['rate'] !== null)
                    @php $barColor = $month['rate'] >= 75 ? 'var(--success)' : ($month['rate'] >= 50 ? 'var(--warning)' : 'var(--danger)'); @endphp
                    <div style="height:100%;width:{{ $month['rate'] }}%;background:{{ $barColor }};border-radius:6px;transition:width 0.8s ease;display:flex;align-items:center;padding-left:8px;">
                        <span style="font-size:0.7rem;font-weight:700;color:white;white-space:nowrap;">{{ $month['rate'] }}%</span>
                    </div>
                    @else
                    <div style="height:100%;display:flex;align-items:center;padding-left:8px;">
                        <span style="font-size:0.7rem;color:var(--text-muted);">No data</span>
                    </div>
                    @endif
                </div>
                <div style="width:40px;font-size:0.75rem;color:var(--text-muted);flex-shrink:0;">{{ $month['total'] }} sess.</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Streak + Export --}}
    <div style="display:flex;flex-direction:column;gap:20px;min-width:200px;">
        {{-- Streak card --}}
        <div class="card" style="margin-bottom:0;text-align:center;padding:24px 20px;">
            <div style="font-size:2.5rem;margin-bottom:8px;">🔥</div>
            <div style="font-size:2.5rem;font-weight:800;color:var(--accent);line-height:1;">{{ $streak ?? 0 }}</div>
            <div style="font-size:0.875rem;font-weight:600;color:var(--text-secondary);margin-top:6px;">Current Streak</div>
            <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px;">consecutive sessions</div>
        </div>

        {{-- Export card --}}
        <div class="card" style="margin-bottom:0;text-align:center;padding:24px 20px;">
            <div style="font-size:2rem;margin-bottom:8px;">📥</div>
            <div style="font-size:0.875rem;font-weight:600;margin-bottom:8px;">Export My Attendance</div>
            <div style="font-size:0.75rem;color:var(--text-secondary);margin-bottom:16px;">Download your full attendance history as CSV</div>
            <a href="{{ route('reports.student.export') }}" class="btn btn-success btn-sm" style="width:100%;">Download CSV</a>
        </div>
    </div>
</div>
@endif

{{-- Recent attendance + Upcoming events --}}
<div class="grid grid-cols-2" style="margin-bottom:24px;">

    {{-- Recent attendance table --}}
    <div class="card" style="margin-bottom:0;">
        <div class="card-header">
            <div>
                <h3 class="card-title">Recent Attendance</h3>
                <p class="card-subtitle">Your latest session records</p>
            </div>
            <a href="{{ route('attendance.index') }}" class="btn btn-ghost btn-sm">View All →</a>
        </div>
        @if(isset($my_attendance) && $my_attendance->isNotEmpty())
        <div style="display:flex;flex-direction:column;gap:8px;">
            @foreach($my_attendance as $att)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--background);border-radius:10px;border:1px solid var(--border);">
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:600;font-size:0.875rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $att->event_name ?? 'General Attendance' }}</div>
                    <div style="font-size:0.75rem;color:var(--text-secondary);">{{ \Carbon\Carbon::parse($att->created_at)->format('M d, Y') }}
                        @if($att->time_in) · In: {{ \Carbon\Carbon::parse($att->time_in)->format('h:i A') }}@endif
                        @if($att->time_out) · Out: {{ \Carbon\Carbon::parse($att->time_out)->format('h:i A') }}@endif
                    </div>
                </div>
                <span class="badge {{ $att->status === 'present' ? 'badge-success' : ($att->status === 'late' ? 'badge-warning' : 'badge-danger') }}" style="margin-left:12px;flex-shrink:0;">
                    {{ ucfirst($att->status) }}
                </span>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state" style="padding:24px;">
            <div class="empty-state-icon">✓</div>
            <div class="empty-state-title">No attendance records yet</div>
            <div class="empty-state-description">Your attendance history will appear here once recorded.</div>
        </div>
        @endif
    </div>

    {{-- Upcoming events --}}
    <div class="card" style="margin-bottom:0;">
        <div class="card-header">
            <div>
                <h3 class="card-title">Upcoming Events</h3>
                <p class="card-subtitle">Your next scheduled activities</p>
            </div>
            <a href="{{ route('events.index') }}" class="btn btn-ghost btn-sm">View All →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            @forelse($upcoming_events as $event)
            @php $markedStatus = $marked_events[$event->id] ?? null; @endphp
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--background);border-radius:10px;border:1px solid var(--border);">
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:600;font-size:0.875rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $event->name }}</div>
                    <div style="font-size:0.75rem;color:var(--text-secondary);">{{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y · h:i A') }}</div>
                </div>
                <div style="display:flex;flex-direction:column;align-items:flex-end;gap:4px;margin-left:12px;flex-shrink:0;">
                    <span class="badge badge-primary">{{ ucfirst($event->status) }}</span>
                    @if($markedStatus)
                        <span class="badge {{ $markedStatus === 'present' ? 'badge-success' : ($markedStatus === 'late' ? 'badge-warning' : 'badge-danger') }}" style="font-size:0.6rem;">
                            {{ ucfirst($markedStatus) }}
                        </span>
                    @else
                        <span style="font-size:0.65rem;color:var(--text-muted);">Not marked</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="empty-state" style="padding:24px;">
                <div class="empty-state-icon">📅</div>
                <div class="empty-state-title">No upcoming events</div>
                <div class="empty-state-description">Check back later for scheduled events.</div>
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Profile / record info --}}
@if(isset($student_record) && $student_record)
<div class="card">
    <div class="card-header">
        <h3 class="card-title">My Student Profile</h3>
        <a href="{{ route('profile.edit') }}" class="btn btn-ghost btn-sm">Edit Profile →</a>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;">
        <div style="padding:14px 16px;background:var(--background);border-radius:10px;border:1px solid var(--border);">
            <div style="font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Name</div>
            <div style="font-weight:600;">{{ $student_record->name }}</div>
        </div>
        <div style="padding:14px 16px;background:var(--background);border-radius:10px;border:1px solid var(--border);">
            <div style="font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">ID / QR Code</div>
            <div style="font-weight:600;font-family:monospace;">{{ $student_record->qr_code ?? '—' }}</div>
        </div>
        <div style="padding:14px 16px;background:var(--background);border-radius:10px;border:1px solid var(--border);">
            <div style="font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Type</div>
            <div style="font-weight:600;">{{ ucfirst($student_record->type ?? '—') }}</div>
        </div>
        <div style="padding:14px 16px;background:var(--background);border-radius:10px;border:1px solid var(--border);">
            <div style="font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Enrolled Since</div>
            <div style="font-weight:600;">{{ \Carbon\Carbon::parse($student_record->created_at)->format('M d, Y') }}</div>
        </div>
    </div>
</div>
@endif

@endsection
