@extends('layouts.app')

@section('title', 'My Attendance Report')

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.75rem;font-weight:700;">My Attendance Report</h1>
        <p style="color:var(--text-secondary);margin-top:4px;">Your personal attendance history</p>
    </div>
    @if($studentRecord)
        <div class="dropdown" style="position:relative;">
            <button class="btn btn-success" id="exportBtn" style="display:flex;align-items:center;gap:4px;">
                ⬇ Export
                <span style="font-size:0.7rem;">▼</span>
            </button>
            <div id="exportMenu" style="display:none;position:absolute;top:100%;right:0;margin-top:4px;background:var(--surface);border:1px solid var(--border);border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.1);min-width:140px;z-index:1000;">
                <a href="{{ route('reports.student.export', ['format' => 'csv']) }}" class="export-option" style="display:block;padding:8px 12px;font-size:0.8rem;color:var(--text-primary);text-decoration:none;border-bottom:1px solid var(--border);">
                    📄 CSV
                </a>
                <a href="{{ route('reports.student.export', ['format' => 'excel']) }}" class="export-option" style="display:block;padding:8px 12px;font-size:0.8rem;color:var(--text-primary);text-decoration:none;border-bottom:1px solid var(--border);">
                    📊 Excel
                </a>
                <a href="{{ route('reports.student.export', ['format' => 'pdf']) }}" class="export-option" style="display:block;padding:8px 12px;font-size:0.8rem;color:var(--text-primary);text-decoration:none;" target="_blank">
                    📑 PDF
                </a>
            </div>
        </div>
    @endif
</div>

@if(!$studentRecord)
    <div class="card">
        <div class="empty-state">
            <div class="empty-state-icon">⚠️</div>
            <div class="empty-state-title">No student record linked</div>
            <div class="empty-state-description">Contact your administrator to link your account to a student record before attendance can be tracked.</div>
        </div>
    </div>
@else

    {{-- Summary stats --}}
    @if($stats)
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:24px;">
        <div class="card" style="margin-bottom:0;text-align:center;padding:20px;">
            <div style="font-size:1.75rem;font-weight:800;color:var(--text-primary);">{{ $stats['total'] }}</div>
            <div style="font-size:0.875rem;color:var(--text-secondary);margin-top:4px;">Total Sessions</div>
        </div>
        <div class="card" style="margin-bottom:0;text-align:center;padding:20px;">
            <div style="font-size:1.75rem;font-weight:800;color:var(--success);">{{ $stats['present'] }}</div>
            <div style="font-size:0.875rem;color:var(--text-secondary);margin-top:4px;">Present</div>
        </div>
        <div class="card" style="margin-bottom:0;text-align:center;padding:20px;">
            <div style="font-size:1.75rem;font-weight:800;color:var(--warning);">{{ $stats['late'] }}</div>
            <div style="font-size:0.875rem;color:var(--text-secondary);margin-top:4px;">Late</div>
        </div>
        <div class="card" style="margin-bottom:0;text-align:center;padding:20px;">
            <div style="font-size:1.75rem;font-weight:800;color:var(--danger);">{{ $stats['absent'] }}</div>
            <div style="font-size:0.875rem;color:var(--text-secondary);margin-top:4px;">Absent</div>
        </div>
        <div class="card" style="margin-bottom:0;text-align:center;padding:20px;">
            @php $rateColor = ($stats['rate'] ?? 0) >= 75 ? 'var(--success)' : (($stats['rate'] ?? 0) >= 50 ? 'var(--warning)' : 'var(--danger)'); @endphp
            <div style="font-size:1.75rem;font-weight:800;color:{{ $rateColor }};">
                {{ $stats['rate'] !== null ? $stats['rate'] . '%' : 'N/A' }}
            </div>
            <div style="font-size:0.875rem;color:var(--text-secondary);margin-top:4px;">Attendance Rate</div>
        </div>
    </div>
    @endif

    {{-- Full attendance table --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Attendance History</h3>
                <p class="card-subtitle">{{ $byEvent->count() }} total records</p>
            </div>
        </div>

        @if($byEvent->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">✓</div>
                <div class="empty-state-title">No attendance records yet</div>
                <div class="empty-state-description">Your attendance will appear here once it has been recorded.</div>
            </div>
        @else
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($byEvent as $row)
                        <tr>
                            <td style="font-weight:500;">{{ $row->event_name ?? '(No Event)' }}</td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);">
                                {{ \Carbon\Carbon::parse($row->created_at)->format('M d, Y') }}
                            </td>
                            <td>
                                <span class="badge {{ $row->status === 'present' ? 'badge-success' : ($row->status === 'late' ? 'badge-warning' : 'badge-danger') }}">
                                    {{ ucfirst($row->status) }}
                                </span>
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);">
                                {{ $row->time_in ? \Carbon\Carbon::parse($row->time_in)->format('h:i A') : '—' }}
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);">
                                {{ $row->time_out ? \Carbon\Carbon::parse($row->time_out)->format('h:i A') : '—' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top:16px;display:flex;justify-content:flex-end;">
                <div class="dropdown" style="position:relative;">
                    <button class="btn btn-success" id="exportBtn2" style="display:flex;align-items:center;gap:4px;">
                        ⬇ Export Full Report
                        <span style="font-size:0.7rem;">▼</span>
                    </button>
                    <div id="exportMenu2" style="display:none;position:absolute;top:100%;right:0;margin-top:4px;background:var(--surface);border:1px solid var(--border);border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.1);min-width:140px;z-index:1000;">
                        <a href="{{ route('reports.student.export', ['format' => 'csv']) }}" class="export-option" style="display:block;padding:8px 12px;font-size:0.8rem;color:var(--text-primary);text-decoration:none;border-bottom:1px solid var(--border);">
                            📄 CSV
                        </a>
                        <a href="{{ route('reports.student.export', ['format' => 'excel']) }}" class="export-option" style="display:block;padding:8px 12px;font-size:0.8rem;color:var(--text-primary);text-decoration:none;border-bottom:1px solid var(--border);">
                            📊 Excel
                        </a>
                        <a href="{{ route('reports.student.export', ['format' => 'pdf']) }}" class="export-option" style="display:block;padding:8px 12px;font-size:0.8rem;color:var(--text-primary);text-decoration:none;" target="_blank">
                            📑 PDF
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endif

@push('scripts')
<script>
// Export dropdown toggle
(function() {
    const exportBtn = document.getElementById('exportBtn');
    const exportMenu = document.getElementById('exportMenu');
    const exportBtn2 = document.getElementById('exportBtn2');
    const exportMenu2 = document.getElementById('exportMenu2');
    
    function setupDropdown(btn, menu) {
        if (btn && menu) {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
                // Close other menu
                if (menu === exportMenu && exportMenu2) exportMenu2.style.display = 'none';
                if (menu === exportMenu2 && exportMenu) exportMenu.style.display = 'none';
            });
            
            menu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
    }
    
    setupDropdown(exportBtn, exportMenu);
    setupDropdown(exportBtn2, exportMenu2);
    
    document.addEventListener('click', function() {
        if (exportMenu) exportMenu.style.display = 'none';
        if (exportMenu2) exportMenu2.style.display = 'none';
    });
    
    // Hover effects
    document.querySelectorAll('.export-option').forEach(function(opt) {
        opt.addEventListener('mouseenter', function() {
            this.style.background = 'var(--background)';
        });
        opt.addEventListener('mouseleave', function() {
            this.style.background = '';
        });
    });
})();
</script>
@endpush

@endsection
