@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

{{-- Header --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Dashboard</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">{{ now()->format('l, M d, Y') }}</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('scanner') }}" class="btn btn-secondary btn-sm">📷 Scanner</a>
        <a href="{{ route('attendance.create') }}" class="btn btn-primary btn-sm">+ Mark Attendance</a>
    </div>
</div>

{{-- Stats strip --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px;">
    @foreach([
        ['📅',$counts['active_events'],'Active Events','primary'],
        ['👥',$counts['students'],'Students','success'],
        ['✓',$counts['today'],"Today's Attendance",'warning'],
    ] as [$icon,$val,$label,$color])
    <div class="stat-card" style="padding:16px;margin-bottom:0;">
        <div style="font-size:1.1rem;margin-bottom:6px;">{{ $icon }}</div>
        <div style="font-size:1.4rem;font-weight:700;line-height:1;color:var(--text-primary);">{{ $val }}</div>
        <div style="font-size:0.72rem;color:var(--text-secondary);margin-top:3px;">{{ $label }}</div>
    </div>
    @endforeach
</div>

{{-- Quick actions + two panels --}}
<div style="display:grid;grid-template-columns:220px 1fr 1fr;gap:16px;">

    <div class="card" style="padding:16px;margin-bottom:0;">
        <div style="font-size:0.8rem;font-weight:700;color:var(--text-primary);margin-bottom:12px;">Quick Actions</div>
        <div style="display:flex;flex-direction:column;gap:6px;">
            @foreach([
                [route('attendance.create'),'✓','Mark Attendance'],
                [route('scanner'),'📷','Scanner'],
                [route('events.create'),'📅','Schedule Class'],
                [route('records.index'),'👤','View Students'],
                [route('reports.index'),'📊','Reports'],
            ] as [$url,$icon,$label])
            <a href="{{ $url }}" style="display:flex;align-items:center;gap:10px;padding:9px 12px;background:var(--background);border:1px solid var(--border);border-radius:8px;text-decoration:none;color:var(--text-primary);font-size:0.8rem;font-weight:500;transition:all 0.15s;" onmouseover="this.style.borderColor='var(--accent)';this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-primary)'">
                <span>{{ $icon }}</span><span>{{ $label }}</span>
            </a>
            @endforeach
        </div>
    </div>

    <div class="card" style="padding:16px;margin-bottom:0;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <span style="font-size:0.8rem;font-weight:700;color:var(--text-primary);">Recent Attendance</span>
            <a href="{{ route('attendance.index') }}" style="font-size:0.75rem;color:var(--accent);">View all →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px;">
            @forelse($recent_attendance as $att)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;background:var(--background);border-radius:8px;border:1px solid var(--border);">
                <div style="min-width:0;">
                    <div style="font-size:0.8rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $att->record_name }}</div>
                    <div style="font-size:0.7rem;color:var(--text-muted);">{{ $att->event_title ?? 'No event' }} · {{ \Carbon\Carbon::parse($att->created_at)->format('M d, h:i A') }}</div>
                </div>
                <span class="badge {{ $att->status==='present'?'badge-success':($att->status==='absent'?'badge-danger':'badge-warning') }}" style="margin-left:8px;flex-shrink:0;">{{ ucfirst($att->status) }}</span>
            </div>
            @empty
            <p style="font-size:0.8rem;color:var(--text-muted);text-align:center;padding:12px 0;">No attendance records yet.</p>
            @endforelse
        </div>
    </div>

    <div class="card" style="padding:16px;margin-bottom:0;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <span style="font-size:0.8rem;font-weight:700;color:var(--text-primary);">My Classes</span>
            <a href="{{ route('events.index') }}" style="font-size:0.75rem;color:var(--accent);">View all →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px;">
            @forelse($my_events as $event)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;background:var(--background);border-radius:8px;border:1px solid var(--border);">
                <div style="min-width:0;">
                    <div style="font-size:0.8rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $event->name }}</div>
                    <div style="font-size:0.7rem;color:var(--text-muted);">{{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y · h:i A') }}</div>
                </div>
                <span class="badge {{ $event->status==='active'?'badge-success':'badge-primary' }}" style="margin-left:8px;flex-shrink:0;">{{ ucfirst($event->status) }}</span>
            </div>
            @empty
            <p style="font-size:0.8rem;color:var(--text-muted);text-align:center;padding:12px 0;">No classes scheduled.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection
