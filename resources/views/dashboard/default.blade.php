@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Dashboard</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">{{ now()->format('l, F j, Y') }}</p>
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-bottom:16px;">
    @foreach([
        ['📅', $basic_stats['events'],     'Active Events',    'var(--accent)'],
        ['✓',  $basic_stats['attendance'], "Today's Activity", 'var(--success)'],
    ] as [$icon, $val, $label, $color])
    <div class="stat-card" style="padding:16px;margin-bottom:0;">
        <div style="font-size:1rem;margin-bottom:6px;">{{ $icon }}</div>
        <div style="font-size:1.5rem;font-weight:700;line-height:1;color:{{ $color }};">{{ $val }}</div>
        <div style="font-size:0.72rem;color:var(--text-secondary);margin-top:4px;">{{ $label }}</div>
    </div>
    @endforeach
</div>

<div class="card" style="padding:16px;margin-bottom:0;">
    <div style="font-size:0.8rem;font-weight:700;color:var(--text-primary);margin-bottom:12px;">Quick Links</div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:8px;">
        @foreach([
            [route('events.index'),     '📅', 'Events',     'View scheduled events'],
            [route('attendance.index'), '✓',  'Attendance', 'View attendance records'],
            [route('reports.index'),    '📊', 'Reports',    'Access generated reports'],
        ] as [$url, $icon, $title, $desc])
        <a href="{{ $url }}" style="display:flex;flex-direction:column;gap:4px;padding:12px;background:var(--background);border:1px solid var(--border);border-radius:8px;text-decoration:none;color:inherit;transition:border-color 0.15s;" onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'">
            <span style="font-size:1.1rem;">{{ $icon }}</span>
            <span style="font-size:0.82rem;font-weight:600;color:var(--text-primary);">{{ $title }}</span>
            <span style="font-size:0.72rem;color:var(--text-secondary);">{{ $desc }}</span>
        </a>
        @endforeach
    </div>
</div>

@endsection
