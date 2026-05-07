@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

{{-- Page header --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Dashboard</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">{{ now()->format('l, F j, Y') }}</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('scanner') }}" class="btn btn-secondary btn-sm">📷 Scanner</a>
        <a href="{{ route('attendance.create') }}" class="btn btn-primary btn-sm">+ Mark Attendance</a>
    </div>
</div>

{{-- KPI strip --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px;">
    @foreach([
        ['📅', $counts['my_events'],     'My Events',       'var(--accent)'],
        ['✅', $counts['active_events'], 'Active Now',      'var(--success)'],
        ['✓',  $counts['marked_today'],  'Marked Today',    'var(--warning)'],
    ] as [$icon, $val, $label, $color])
    <div class="stat-card" style="padding:16px;margin-bottom:0;">
        <div style="font-size:1rem;margin-bottom:6px;">{{ $icon }}</div>
        <div style="font-size:1.5rem;font-weight:700;line-height:1;color:{{ $color }};">{{ $val }}</div>
        <div style="font-size:0.72rem;color:var(--text-secondary);margin-top:4px;">{{ $label }}</div>
    </div>
    @endforeach
</div>

{{-- My classes + Recent attendance --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

    <div class="card" style="padding:16px;margin-bottom:0;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <span style="font-size:0.8rem;font-weight:700;color:var(--text-primary);">My Classes</span>
            <a href="{{ route('events.index') }}" style="font-size:0.75rem;color:var(--accent);text-decoration:none;">View all →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px;">
            @forelse($my_events as $event)
            <a href="{{ route('events.show', $event->id) }}" style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;background:var(--background);border-radius:8px;border:1px solid var(--border);text-decoration:none;color:inherit;transition:border-color 0.15s;" onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'">
                <div style="min-width:0;">
                    <div style="font-size:0.8rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $event->name }}</div>
                    <div style="font-size:0.7rem;color:var(--text-muted);">{{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y · h:i A') }}</div>
                </div>
                <span class="badge {{ $event->status === 'active' ? 'badge-success' : 'badge-primary' }}" style="margin-left:8px;flex-shrink:0;font-size:0.62rem;">{{ ucfirst($event->status) }}</span>
            </a>
            @empty
            <div style="text-align:center;padding:20px 0;color:var(--text-muted);font-size:0.8rem;">No classes scheduled yet.<br><a href="{{ route('events.create') }}" style="color:var(--accent);">Schedule one →</a></div>
            @endforelse
        </div>
    </div>

    <div class="card" style="padding:16px;margin-bottom:0;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <span style="font-size:0.8rem;font-weight:700;color:var(--text-primary);">Recent Attendance</span>
            <a href="{{ route('attendance.index') }}" style="font-size:0.75rem;color:var(--accent);text-decoration:none;">View all →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px;">
            @forelse($recent_attendance as $att)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;background:var(--background);border-radius:8px;border:1px solid var(--border);">
                <div style="min-width:0;">
                    <div style="font-size:0.8rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $att->record_name }}</div>
                    <div style="font-size:0.7rem;color:var(--text-muted);">{{ $att->event_title ?? '—' }} · {{ \Carbon\Carbon::parse($att->created_at)->format('M d, h:i A') }}</div>
                </div>
                <span class="badge {{ $att->status === 'present' ? 'badge-success' : ($att->status === 'absent' ? 'badge-danger' : 'badge-warning') }}" style="margin-left:8px;flex-shrink:0;font-size:0.62rem;">{{ ucfirst($att->status) }}</span>
            </div>
            @empty
            <div style="text-align:center;padding:20px 0;color:var(--text-muted);font-size:0.8rem;">No attendance records yet.</div>
            @endforelse
        </div>
    </div>
</div>

@endsection
