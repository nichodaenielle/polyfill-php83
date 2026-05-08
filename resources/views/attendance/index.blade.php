@extends('layouts.app')
@section('title', 'Attendance')
@push('page-hint')
<x-page-hint icon="✅" dismiss-key="attendance-index">
    Attendance records show who was marked present, late, or absent at each event.
    Use the <strong>Scanner</strong> for fast QR/barcode check-in, or click <strong>+ Mark Attendance</strong> to record manually.
    Filter by event or status to narrow results.
</x-page-hint>
@endpush
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">{{ isset($isStudentOnly) && $isStudentOnly ? 'My Attendance' : 'Attendance' }}</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">{{ $attendances->total() }} {{ $attendances->total() === 1 ? 'entry' : 'entries' }}</p>
    </div>
    <div style="display:flex;gap:8px;">
        @if(isset($isStudentOnly) && $isStudentOnly)
            <div class="dropdown" style="position:relative;">
                <button class="btn btn-success btn-sm" id="exportBtnAttendance" style="display:flex;align-items:center;gap:4px;">
                    ⬇ Export
                    <span style="font-size:0.6rem;">▼</span>
                </button>
                <div id="exportMenuAttendance" style="display:none;position:absolute;top:100%;right:0;margin-top:4px;background:var(--surface);border:1px solid var(--border);border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.1);min-width:120px;z-index:1000;">
                    <a href="{{ route('reports.student.export', ['format' => 'csv']) }}" class="export-option" style="display:block;padding:8px 12px;font-size:0.75rem;color:var(--text-primary);text-decoration:none;border-bottom:1px solid var(--border);">
                        📄 CSV
                    </a>
                    <a href="{{ route('reports.student.export', ['format' => 'excel']) }}" class="export-option" style="display:block;padding:8px 12px;font-size:0.75rem;color:var(--text-primary);text-decoration:none;border-bottom:1px solid var(--border);">
                        📊 Excel
                    </a>
                    <a href="{{ route('reports.student.export', ['format' => 'pdf']) }}" class="export-option" style="display:block;padding:8px 12px;font-size:0.75rem;color:var(--text-primary);text-decoration:none;" target="_blank">
                        📑 PDF
                    </a>
                </div>
            </div>
        @else
            @if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []) || in_array('teacher', auth()->user()->roles ?? []))
                <a href="{{ route('scanner') }}" class="btn btn-secondary btn-sm">📷 Scanner</a>
                <a href="{{ route('attendance.create') }}" class="btn btn-primary btn-sm">+ Mark Attendance</a>
            @endif
        @endif
    </div>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    {{-- Toolbar --}}
    <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--border);flex-wrap:wrap;">
        @if(!isset($isStudentOnly) || !$isStudentOnly)
        <form method="GET" action="{{ route('attendance.index') }}" style="display:flex;gap:8px;flex:1;min-width:200px;flex-wrap:wrap;">
            @foreach(request()->except(['search','event_id','status','page']) as $k => $v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endforeach
            <div style="position:relative;flex:1;min-width:140px;">
                <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;pointer-events:none;">🔍</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or ID…"
                       style="width:100%;padding:7px 12px 7px 30px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                       onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
            </div>
            <select name="event_id" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;min-width:140px;">
                <option value="">All events</option>
                @foreach($events as $event)
                    <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>{{ $event->name }}</option>
                @endforeach
            </select>
            <select name="status" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;">
                <option value="">All statuses</option>
                <option value="present" {{ request('status') === 'present' ? 'selected' : '' }}>Present</option>
                <option value="late"    {{ request('status') === 'late'    ? 'selected' : '' }}>Late</option>
                <option value="absent"  {{ request('status') === 'absent'  ? 'selected' : '' }}>Absent</option>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            @if(request('search') || request('event_id') || request('status'))
                <a href="{{ route('attendance.index') }}" class="btn btn-ghost btn-sm">✕ Clear</a>
            @endif
        </form>
        @endif
        <div style="display:flex;align-items:center;gap:8px;margin-left:auto;">
            @include('layouts.per-page', ['perPage' => $perPage])
            @if(isset($tableSlug) && isset($categories))
            <div class="col-toggle-wrap">
                <button class="btn btn-sm btn-secondary col-toggle-btn" data-table="{{ $tableSlug }}" aria-expanded="false">⚙ Columns</button>
                <div class="col-toggle-dropdown" data-table="{{ $tableSlug }}"></div>
            </div>
            @endif
        </div>
    </div>

    @if($attendances->isEmpty())
        <div class="empty-state" style="padding:48px 24px;">
            <div class="empty-state-icon">✓</div>
            <div class="empty-state-title">No attendance records found</div>
            <div class="empty-state-description">Try adjusting your filters or mark attendance to get started.</div>
        </div>
    @else
        <script>
        (function(){
            var defaults=['person','event','status','time_in','time_out','actions'];
            var lsOk=false;
            try{localStorage.setItem('__t','1');localStorage.removeItem('__t');lsOk=true;}catch(e){}
            var saved={};
            if(lsOk){try{saved=JSON.parse(localStorage.getItem('REC_{{ auth()->user()->tenant_id ?? 0 }}_attendance_cols')||'{}');}catch(e){}}
            var allCols=['id','person','event','status','time_in','time_out','actions'];
            @foreach($dynamicFields ?? [] as $field) allCols.push('{{ $field->name }}'); @endforeach
            var hidden=allCols.filter(function(n){var v=(n in saved)?!!saved[n]:(defaults.indexOf(n)!==-1);return !v;});
            if(hidden.length){var s=document.createElement('style');s.id='tbl-flash';s.textContent=hidden.map(function(n){return '[data-col="'+n+'"],[data-dyn-field="'+n+'"]{display:none}';}).join('');document.head.appendChild(s);}
        })();
        </script>
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th data-col="id">ID</th>
                        <th data-col="person">Person</th>
                        <th data-col="event">Event</th>
                        <th data-col="status">Status</th>
                        <th data-col="time_in">Time In</th>
                        <th data-col="time_out">Time Out</th>
                        @foreach($dynamicFields ?? [] as $field)
                            <th data-dyn-field="{{ $field->name }}" style="color:var(--accent);font-size:0.7rem;">{{ $field->label }}</th>
                        @endforeach
                        <th data-col="actions"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attendances as $attendance)
                    <tr>
                        <td data-col="id" style="color:var(--text-muted);font-size:0.75rem;">#{{ $attendance->id }}</td>
                        <td data-col="person" style="font-weight:600;font-size:0.82rem;">
                            {{ $attendance->record->name ?? 'N/A' }}
                            @if($attendance->record && $attendance->record->qr_code)
                                <div style="font-size:0.7rem;color:var(--text-muted);font-family:monospace;">{{ $attendance->record->qr_code }}</div>
                            @endif
                        </td>
                        <td data-col="event" style="font-size:0.8rem;">{{ $attendance->event->name ?? '—' }}</td>
                        <td data-col="status">
                            <span class="badge {{ $attendance->status === 'present' ? 'badge-success' : ($attendance->status === 'late' ? 'badge-warning' : 'badge-danger') }}" style="font-size:0.65rem;">
                                {{ ucfirst($attendance->status) }}
                            </span>
                        </td>
                        <td data-col="time_in" style="font-size:0.78rem;color:var(--text-muted);">{{ $attendance->time_in ? \Carbon\Carbon::parse($attendance->time_in)->format('M d, Y H:i') : '—' }}</td>
                        <td data-col="time_out" style="font-size:0.78rem;color:var(--text-muted);">{{ $attendance->time_out ? \Carbon\Carbon::parse($attendance->time_out)->format('H:i') : '—' }}</td>
                        @foreach($dynamicFields ?? [] as $field)
                            @php $dv = $attendance->dynamicValues->firstWhere('dynamic_field_id', $field->id); @endphp
                            <td data-dyn-field="{{ $field->name }}" style="font-size:0.8rem;color:var(--text-secondary);">{{ $dv->value ?? '—' }}</td>
                        @endforeach
                        <td style="white-space:nowrap;">
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                <a href="{{ route('attendance.show', $attendance->id) }}" class="btn btn-sm btn-ghost" style="padding:4px 10px;font-size:0.75rem;">View</a>
                                @if(in_array('admin', auth()->user()->roles ?? []))
                                    <a href="{{ route('attendance.edit', $attendance->id) }}" class="btn btn-sm btn-secondary" style="padding:4px 10px;font-size:0.75rem;">Edit</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:flex-end;padding:12px 16px;border-top:1px solid var(--border);">
            {{ $attendances->links() }}
        </div>
    @endif
</div>

<style>
.table th { padding:9px 12px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-secondary);background:var(--background);border-bottom:1px solid var(--border); }
.table td { padding:9px 12px;border-bottom:1px solid var(--border);vertical-align:middle; }
.table tr:last-child td { border-bottom:none; }
.table tr:hover td { background:var(--background); }
</style>

@push('scripts')
<script>
// Export dropdown toggle for attendance page
(function() {
    const exportBtn = document.getElementById('exportBtnAttendance');
    const exportMenu = document.getElementById('exportMenuAttendance');
    
    if (exportBtn && exportMenu) {
        exportBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            exportMenu.style.display = exportMenu.style.display === 'none' ? 'block' : 'none';
        });
        
        document.addEventListener('click', function() {
            exportMenu.style.display = 'none';
        });
        
        exportMenu.addEventListener('click', function(e) {
            e.stopPropagation();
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
    }
})();
</script>
@if(isset($tableSlug) && isset($categories))
<script>
document.addEventListener('DOMContentLoaded', function() {
    window.initDynamicColumns(@json($tableSlug), @json($categories)).then(function(){
        var s=document.getElementById('tbl-flash');if(s)s.parentNode.removeChild(s);
    });
});
</script>
@endif
@endpush
@endsection
