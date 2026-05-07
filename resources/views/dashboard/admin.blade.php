@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

@php
$todayTotal = $attendance_stats['present_today'] + $attendance_stats['absent_today'] + $attendance_stats['late_today'];
@endphp
{{-- Header --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Dashboard</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">{{ now()->format('l, M d, Y') }}</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('scanner') }}" class="btn btn-secondary btn-sm">📷 Scanner</a>
        <a href="{{ route('records.create') }}" class="btn btn-primary btn-sm">+ New Record</a>
    </div>
</div>

{{-- Stats strip --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px;">
    @php
    $stats = [
        ['icon'=>'👥','val'=>$counts['users'],'label'=>'Users'],
        ['icon'=>'📋','val'=>$counts['records'],'label'=>'Records'],
        ['icon'=>'📅','val'=>$counts['active_events'].' / '.$counts['events'],'label'=>'Active / Total Events'],
        ['icon'=>'🏛️','val'=>$counts['departments'],'label'=>'Departments'],
    ];
    @endphp
    @foreach($stats as $s)
    <div class="stat-card" style="padding:16px;margin-bottom:0;">
        <div style="font-size:1.1rem;margin-bottom:6px;">{{ $s['icon'] }}</div>
        <div style="font-size:1.4rem;font-weight:700;line-height:1;color:var(--text-primary);">{{ $s['val'] }}</div>
        <div style="font-size:0.72rem;color:var(--text-secondary);margin-top:3px;">{{ $s['label'] }}</div>
    </div>
    @endforeach
</div>

{{-- Today + Upcoming --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">

    {{-- Today's attendance --}}
    <div class="card" style="padding:16px;margin-bottom:0;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <span style="font-size:0.8rem;font-weight:700;color:var(--text-primary);">Today's Attendance</span>
            <a href="{{ route('attendance.index') }}" style="font-size:0.75rem;color:var(--accent);">View all →</a>
        </div>
        @if($todayTotal === 0)
            <p style="font-size:0.8rem;color:var(--text-muted);text-align:center;padding:12px 0;">No attendance marked today.</p>
        @else
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;">
            @foreach([['present_today','Present','var(--success)','rgba(16,185,129,0.08)'],['absent_today','Absent','var(--danger)','rgba(239,68,68,0.08)'],['late_today','Late','var(--warning)','rgba(245,158,11,0.08)']] as [$key,$label,$color,$bg])
            <div style="background:{{ $bg }};border-radius:8px;padding:10px;text-align:center;">
                <div style="font-size:1.3rem;font-weight:700;color:{{ $color }};line-height:1;">{{ $attendance_stats[$key] }}</div>
                <div style="font-size:0.7rem;color:var(--text-secondary);margin-top:2px;">{{ $label }}</div>
                @if($todayTotal > 0)<div style="font-size:0.68rem;color:{{ $color }};margin-top:1px;">{{ round(($attendance_stats[$key]/$todayTotal)*100) }}%</div>@endif
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Upcoming events --}}
    <div class="card" style="padding:16px;margin-bottom:0;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <span style="font-size:0.8rem;font-weight:700;color:var(--text-primary);">Upcoming Events</span>
            <a href="{{ route('events.index') }}" style="font-size:0.75rem;color:var(--accent);">View all →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px;">
            @forelse($upcoming_events as $event)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;background:var(--background);border-radius:8px;border:1px solid var(--border);">
                <div style="min-width:0;">
                    <div style="font-size:0.8rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $event->name }}</div>
                    <div style="font-size:0.7rem;color:var(--text-muted);">{{ \Carbon\Carbon::parse($event->start_date)->format('M d · h:i A') }}</div>
                </div>
                <span class="badge {{ $event->status==='active'?'badge-success':'badge-primary' }}" style="margin-left:8px;flex-shrink:0;">{{ ucfirst($event->status) }}</span>
            </div>
            @empty
            <p style="font-size:0.8rem;color:var(--text-muted);text-align:center;padding:12px 0;">No upcoming events.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Quick actions + Recent activity --}}
<div style="display:grid;grid-template-columns:220px 1fr;gap:16px;">

    {{-- Quick actions --}}
    <div class="card" style="padding:16px;margin-bottom:0;">
        <div style="font-size:0.8rem;font-weight:700;color:var(--text-primary);margin-bottom:12px;">Quick Actions</div>
        <div style="display:flex;flex-direction:column;gap:6px;">
            @foreach([
                [route('scanner'),'📷','Scanner'],
                [route('records.create'),'👤','Add Record'],
                [route('events.create'),'📅','Create Event'],
                [route('attendance.create'),'✓','Mark Attendance'],
                [route('reports.create'),'📊','Generate Report'],
            ] as [$url,$icon,$label])
            <a href="{{ $url }}" style="display:flex;align-items:center;gap:10px;padding:9px 12px;background:var(--background);border:1px solid var(--border);border-radius:8px;text-decoration:none;color:var(--text-primary);font-size:0.8rem;font-weight:500;transition:all 0.15s;" onmouseover="this.style.borderColor='var(--accent)';this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-primary)'">
                <span>{{ $icon }}</span><span>{{ $label }}</span>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Recent activity --}}
    <div class="card" style="padding:16px;margin-bottom:0;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <span style="font-size:0.8rem;font-weight:700;color:var(--text-primary);">Recent Activity</span>
            <a href="{{ route('audit-logs') }}" style="font-size:0.75rem;color:var(--accent);">View all →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:5px;">
            @forelse($recent_audits as $audit)
            @php
                $ac = ['create'=>'badge-success','update'=>'badge-warning','delete'=>'badge-danger'];
                $ai = ['create'=>'✦','update'=>'✎','delete'=>'✕'];
                $tl = ucfirst(str_replace('_',' ',rtrim($audit->table_name,'s')));
            @endphp
            <div style="display:flex;align-items:center;gap:10px;padding:8px 10px;background:var(--background);border-radius:8px;border:1px solid var(--border);">
                <span class="badge {{ $ac[$audit->action]??'badge-primary' }}" style="min-width:52px;text-align:center;font-size:0.65rem;">{{ $ai[$audit->action]??'' }} {{ ucfirst($audit->action) }}</span>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:0.8rem;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $tl }}@if($audit->subject_name) — {{ $audit->subject_name }}@else <span style="color:var(--text-muted);">#{{ $audit->record_id }}</span>@endif
                    </div>
                    <div style="font-size:0.7rem;color:var(--text-muted);">{{ $audit->user_name ?? 'Unknown' }} · {{ \Carbon\Carbon::parse($audit->created_at)->diffForHumans() }}</div>
                </div>
                @if($audit->table_name==='records' && $audit->action!=='delete')
                <a href="{{ route('records.show',$audit->record_id) }}" style="font-size:0.7rem;color:var(--accent);white-space:nowrap;flex-shrink:0;">View →</a>
                @endif
            </div>
            @empty
            <p style="font-size:0.8rem;color:var(--text-muted);text-align:center;padding:12px 0;">No recent activity.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection
