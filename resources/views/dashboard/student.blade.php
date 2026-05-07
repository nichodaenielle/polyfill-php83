@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

{{-- Page header --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">My Dashboard</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">{{ now()->format('l, F j, Y') }}</p>
    </div>
    <a href="{{ route('reports.student.export') }}" class="btn btn-secondary btn-sm">⬇ Export CSV</a>
</div>

{{-- No record warning --}}
@if(!isset($student_record) || !$student_record)
<div style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.3);border-radius:10px;padding:14px 16px;margin-bottom:16px;display:flex;align-items:center;gap:12px;">
    <span style="font-size:1.2rem;">⚠️</span>
    <div>
        <div style="font-size:0.82rem;font-weight:600;color:var(--warning);">Student record not linked</div>
        <div style="font-size:0.75rem;color:var(--text-secondary);margin-top:2px;">Contact your administrator to link your profile so attendance can be tracked.</div>
    </div>
</div>
@endif

@if(isset($attendance_stats))
@php
    $rate     = $attendance_stats['rate'] ?? 0;
    $total    = $attendance_stats['total'] ?? 0;
    $rateColor = $rate >= 75 ? 'var(--success)' : ($rate >= 50 ? 'var(--warning)' : 'var(--danger)');
    $radius   = 38;
    $circ     = round(2 * M_PI * $radius, 2);
    $dash     = $total > 0 ? round(($rate / 100) * $circ, 2) : 0;
@endphp

{{-- Stats strip: ring + 3 counters --}}
<div style="display:grid;grid-template-columns:auto 1fr 1fr 1fr;gap:12px;margin-bottom:16px;align-items:stretch;">

    {{-- Attendance rate ring --}}
    <div class="stat-card" style="padding:16px;margin-bottom:0;display:flex;flex-direction:column;align-items:center;justify-content:center;min-width:110px;">
        <div style="position:relative;width:88px;height:88px;">
            <svg width="88" height="88" style="transform:rotate(-90deg);">
                <circle cx="44" cy="44" r="{{ $radius }}" fill="none" stroke="var(--border)" stroke-width="7"/>
                <circle cx="44" cy="44" r="{{ $radius }}" fill="none" stroke="{{ $rateColor }}" stroke-width="7"
                    stroke-dasharray="{{ $dash }} {{ $circ }}" stroke-linecap="round"/>
            </svg>
            <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                @if($attendance_stats['rate'] !== null)
                    <span style="font-size:1rem;font-weight:800;color:{{ $rateColor }};line-height:1;">{{ $rate }}%</span>
                @else
                    <span style="font-size:0.75rem;color:var(--text-muted);">N/A</span>
                @endif
            </div>
        </div>
        <div style="font-size:0.7rem;font-weight:600;color:var(--text-secondary);margin-top:6px;text-align:center;">Attendance Rate</div>
        <div style="font-size:0.65rem;color:var(--text-muted);">{{ $total }} sessions</div>
    </div>

    @foreach([
        ['✓',  $attendance_stats['present'], 'Present', 'var(--success)', 'rgba(16,185,129,0.08)'],
        ['⏰', $attendance_stats['late'],    'Late',    'var(--warning)', 'rgba(245,158,11,0.08)'],
        ['✗',  $attendance_stats['absent'],  'Absent',  'var(--danger)',  'rgba(239,68,68,0.08)'],
    ] as [$icon, $val, $label, $color, $bg])
    <div class="stat-card" style="padding:16px;margin-bottom:0;text-align:center;background:{{ $bg }};border-color:transparent;">
        <div style="font-size:1rem;margin-bottom:4px;">{{ $icon }}</div>
        <div style="font-size:1.5rem;font-weight:800;color:{{ $color }};line-height:1;">{{ $val }}</div>
        <div style="font-size:0.72rem;color:var(--text-secondary);margin-top:3px;">{{ $label }}</div>
        @if($total > 0)<div style="font-size:0.65rem;color:{{ $color }};margin-top:2px;">{{ round(($val / $total) * 100) }}%</div>@endif
    </div>
    @endforeach
</div>
@endif

{{-- Monthly trend + Recent attendance --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">

    @if(isset($monthly_stats))
    <div class="card" style="padding:16px;margin-bottom:0;">
        <div style="font-size:0.8rem;font-weight:700;color:var(--text-primary);margin-bottom:12px;">Monthly Trend (Last 6 months)</div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            @foreach($monthly_stats as $month)
            @php $bc = $month['rate'] !== null ? ($month['rate'] >= 75 ? 'var(--success)' : ($month['rate'] >= 50 ? 'var(--warning)' : 'var(--danger)')) : 'var(--border)'; @endphp
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:28px;font-size:0.72rem;font-weight:600;color:var(--text-secondary);text-align:right;flex-shrink:0;">{{ $month['label'] }}</div>
                <div style="flex:1;background:var(--border);border-radius:5px;height:18px;overflow:hidden;">
                    @if($month['rate'] !== null)
                    <div style="height:100%;width:{{ $month['rate'] }}%;background:{{ $bc }};border-radius:5px;display:flex;align-items:center;padding-left:6px;">
                        <span style="font-size:0.65rem;font-weight:700;color:white;white-space:nowrap;">{{ $month['rate'] }}%</span>
                    </div>
                    @else
                    <div style="height:100%;display:flex;align-items:center;padding-left:6px;"><span style="font-size:0.65rem;color:var(--text-muted);">No data</span></div>
                    @endif
                </div>
                <div style="width:28px;font-size:0.65rem;color:var(--text-muted);flex-shrink:0;text-align:right;">{{ $month['total'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="card" style="padding:16px;margin-bottom:0;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <span style="font-size:0.8rem;font-weight:700;color:var(--text-primary);">Recent Attendance</span>
            <a href="{{ route('attendance.index') }}" style="font-size:0.75rem;color:var(--accent);text-decoration:none;">View all →</a>
        </div>
        @if(isset($my_attendance) && $my_attendance->isNotEmpty())
        <div style="display:flex;flex-direction:column;gap:6px;">
            @foreach($my_attendance->take(6) as $att)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;background:var(--background);border-radius:8px;border:1px solid var(--border);">
                <div style="min-width:0;">
                    <div style="font-size:0.8rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $att->event_name ?? 'General Attendance' }}</div>
                    <div style="font-size:0.7rem;color:var(--text-muted);">{{ \Carbon\Carbon::parse($att->created_at)->format('M d, Y') }}@if($att->time_in) · {{ \Carbon\Carbon::parse($att->time_in)->format('h:i A') }}@endif</div>
                </div>
                <span class="badge {{ $att->status === 'present' ? 'badge-success' : ($att->status === 'late' ? 'badge-warning' : 'badge-danger') }}" style="margin-left:8px;flex-shrink:0;font-size:0.62rem;">{{ ucfirst($att->status) }}</span>
            </div>
            @endforeach
        </div>
        @else
        <div style="text-align:center;padding:20px 0;color:var(--text-muted);font-size:0.8rem;">No attendance records yet.</div>
        @endif
    </div>
</div>

{{-- Upcoming events --}}
<div class="card" style="padding:16px;margin-bottom:0;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
        <span style="font-size:0.8rem;font-weight:700;color:var(--text-primary);">Upcoming Events</span>
        <a href="{{ route('events.index') }}" style="font-size:0.75rem;color:var(--accent);text-decoration:none;">View all →</a>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:8px;">
        @forelse($upcoming_events as $event)
        @php $ms = $marked_events[$event->id] ?? null; @endphp
        <div style="padding:10px 12px;background:var(--background);border-radius:8px;border:1px solid var(--border);">
            <div style="font-size:0.8rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-bottom:3px;">{{ $event->name }}</div>
            <div style="font-size:0.7rem;color:var(--text-muted);margin-bottom:6px;">{{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y · h:i A') }}</div>
            <div style="display:flex;gap:4px;flex-wrap:wrap;">
                <span class="badge badge-primary" style="font-size:0.6rem;">{{ ucfirst($event->status) }}</span>
                @if($ms)
                    <span class="badge {{ $ms === 'present' ? 'badge-success' : ($ms === 'late' ? 'badge-warning' : 'badge-danger') }}" style="font-size:0.6rem;">{{ ucfirst($ms) }}</span>
                @else
                    <span style="font-size:0.65rem;color:var(--text-muted);">Not marked</span>
                @endif
            </div>
        </div>
        @empty
        <div style="grid-column:1/-1;text-align:center;padding:20px 0;color:var(--text-muted);font-size:0.8rem;">No upcoming events.</div>
        @endforelse
    </div>
</div>

@endsection
