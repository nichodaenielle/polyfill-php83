@extends('layouts.app')
@section('title', 'Report')

@push('head')
<script>
(function(){
    var lsOk=false;
    try{localStorage.setItem('__t','1');localStorage.removeItem('__t');lsOk=true;}catch(e){}
    if(!lsOk)return;
    var key='REC_{{ auth()->user()->tenant_id ?? 0 }}_report_{{ $report->id }}_cols';
    var saved;
    try{saved=JSON.parse(localStorage.getItem(key)||'null');}catch(e){saved=null;}
    if(!saved)return;
    var css='';
    Object.keys(saved).forEach(function(n){
        if(saved[n]===false||saved[n]===0||saved[n]==='false'){
            css+='[data-col="'+n+'"]{display:none!important}';
        }
    });
    // always hide id by default if not in saved state
    if(!('id' in saved))css+='[data-col="id"]{display:none!important}';
    if(css){var s=document.createElement('style');s.id='rpt-col-flash';s.textContent=css;document.head.appendChild(s);}
})();
</script>
@endpush
@section('content')

@php
    $data    = is_array($report->data) ? $report->data : (json_decode($report->data, true) ?? []);
    $filters = $report->filters ? (is_array($report->filters) ? $report->filters : (json_decode($report->filters, true) ?? [])) : [];
    $isAdminOrStaff = in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []);
    $cols = !empty($data) ? array_keys((array)$data[0]) : [];
@endphp

{{-- Header --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">{{ $report->name }}</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">
            Generated {{ \Carbon\Carbon::parse($report->created_at)->format('M d, Y \a\t h:i A') }}
        </p>
    </div>
    <div style="display:flex;gap:8px;align-items:center;">
        <div class="dropdown" style="position:relative;">
            <button class="btn btn-success btn-sm" id="exportBtn" style="display:flex;align-items:center;gap:4px;">
                ⬇ Export
                <span style="font-size:0.7rem;">▼</span>
            </button>
            <div id="exportMenu" style="display:none;position:absolute;top:100%;right:0;margin-top:4px;background:var(--surface);border:1px solid var(--border);border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.1);min-width:140px;z-index:1000;">
                <a href="{{ route('reports.export', ['report' => $report->id, 'format' => 'csv']) }}" class="export-option" style="display:block;padding:8px 12px;font-size:0.8rem;color:var(--text-primary);text-decoration:none;border-bottom:1px solid var(--border);">
                    📄 CSV
                </a>
                <a href="{{ route('reports.export', ['report' => $report->id, 'format' => 'excel']) }}" class="export-option" style="display:block;padding:8px 12px;font-size:0.8rem;color:var(--text-primary);text-decoration:none;border-bottom:1px solid var(--border);">
                    📊 Excel
                </a>
                <a href="{{ route('reports.export', ['report' => $report->id, 'format' => 'pdf']) }}" class="export-option" style="display:block;padding:8px 12px;font-size:0.8rem;color:var(--text-primary);text-decoration:none;" target="_blank">
                    📑 PDF
                </a>
            </div>
        </div>
        @if($isAdminOrStaff)
        <form method="POST" action="{{ route('reports.destroy', $report->id) }}"
              data-confirm="Delete this report? This cannot be undone.">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
        </form>
        @endif
        <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>
</div>

{{-- Meta strip --}}
<div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px;align-items:center;">
    <span class="badge badge-primary" style="font-size:0.72rem;">{{ ucfirst($report->type) }} Report</span>
    <span id="rpt-count" style="font-size:0.78rem;color:var(--text-secondary);">{{ count($data) }} {{ count($data) === 1 ? 'row' : 'rows' }}</span>
    @if(!empty($filters))
        <span style="font-size:0.72rem;color:var(--text-muted);">·</span>
        @foreach($filters as $key => $value)
            @if($value)
            <span style="background:var(--background);border:1px solid var(--border);border-radius:5px;padding:3px 8px;font-size:0.72rem;color:var(--text-secondary);">
                {{ ucfirst(str_replace('_', ' ', $key)) }}: <strong style="color:var(--text-primary);">{{ $value }}</strong>
            </span>
            @endif
        @endforeach
    @endif
</div>

{{-- Data table --}}
@if(!empty($data))
<div class="card" style="padding:0;overflow:hidden;">

    {{-- Toolbar --}}
    <div style="display:flex;align-items:center;gap:10px;padding:12px 16px;border-bottom:1px solid var(--border);flex-wrap:wrap;">
        {{-- Search --}}
        <div style="position:relative;flex:1;min-width:180px;">
            <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;pointer-events:none;">🔍</span>
            <input type="text" id="rpt-search" placeholder="Search rows…"
                   style="width:100%;padding:7px 12px 7px 30px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                   onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
        </div>

        <div style="display:flex;align-items:center;gap:8px;margin-left:auto;">
            {{-- Page length --}}
            <div style="display:flex;align-items:center;gap:6px;font-size:0.8rem;color:var(--text-secondary);">
                <label for="rpt-perpage" style="white-space:nowrap;">Rows</label>
                <select id="rpt-perpage" style="padding:6px 10px;border:1px solid var(--border);border-radius:6px;font-size:0.8rem;background:var(--surface);outline:none;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50" selected>50</option>
                    <option value="100">100</option>
                    <option value="0">All</option>
                </select>
            </div>

            {{-- Column toggle --}}
            <div class="col-toggle-wrap" id="rpt-col-wrap">
                <button class="btn btn-sm btn-secondary" id="rpt-col-btn" aria-expanded="false">⚙ Columns</button>
                <div id="rpt-col-dropdown" style="display:none;position:fixed;background:var(--surface);border:1px solid var(--border);border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,0.12);min-width:180px;max-height:400px;overflow-y:auto;z-index:99999;padding:8px 0;"></div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div style="overflow-x:auto;">
        <table id="rpt-table" class="table" style="width:100%;border-collapse:collapse;">
            <thead>
                <tr>
                    @foreach($cols as $col)
                        <th data-col="{{ $col }}">{{ ucfirst(str_replace('_', ' ', $col)) }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr>
                    @foreach((array)$row as $col => $value)
                    <td data-col="{{ $col }}">
                        @if($col === 'status')
                            @php $sc = ['present'=>'badge-success','late'=>'badge-warning','absent'=>'badge-danger','active'=>'badge-success','upcoming'=>'badge-primary','completed'=>'badge-warning','inactive'=>'badge-danger']; @endphp
                            <span class="badge {{ $sc[$value] ?? 'badge-primary' }}" style="font-size:0.65rem;">{{ ucfirst($value ?? '') }}</span>
                        @elseif($col === 'attendance_mode')
                            <span style="font-size:0.78rem;">{{ $value === 'time_in_out' ? 'Time In/Out' : 'Single' }}</span>
                        @elseif(in_array($col, ['time_in','time_out','created_at','start_date','end_date']) && $value)
                            <span style="font-size:0.78rem;color:var(--text-muted);">{{ \Carbon\Carbon::parse($value)->format('M d, Y H:i') }}</span>
                        @elseif(!$value && $value !== 0)
                            <span style="color:var(--text-muted);font-size:0.78rem;">—</span>
                        @else
                            <span style="font-size:0.8rem;">{{ is_array($value) ? json_encode($value) : $value }}</span>
                        @endif
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination footer --}}
    <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 16px;border-top:1px solid var(--border);font-size:0.78rem;color:var(--text-secondary);flex-wrap:wrap;gap:8px;">
        <span id="rpt-info"></span>
        <div style="display:flex;gap:6px;" id="rpt-pages"></div>
    </div>
</div>
@else
<div class="card" style="padding:32px 24px;">
    <div class="empty-state">
        <div class="empty-state-icon">📊</div>
        <div class="empty-state-title">No data in this report</div>
        <div class="empty-state-description">The filters returned no matching records.</div>
    </div>
</div>
@endif

<style>
.table th { padding:9px 12px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-secondary);background:var(--background);border-bottom:1px solid var(--border); }
.table td { padding:9px 12px;border-bottom:1px solid var(--border);vertical-align:middle; }
.table tr:last-child td { border-bottom:none; }
.table tr:hover td { background:var(--background); }
.rpt-hidden { display:none !important; }
.rpt-page-btn { padding:4px 10px;border:1px solid var(--border);border-radius:6px;background:var(--surface);font-size:0.75rem;cursor:pointer;color:var(--text-primary); }
.rpt-page-btn.active { background:var(--accent);color:#fff;border-color:var(--accent); }
.rpt-page-btn:hover:not(.active) { background:var(--background); }
</style>

@push('scripts')
<script>
// Export dropdown toggle
(function() {
    const exportBtn = document.getElementById('exportBtn');
    const exportMenu = document.getElementById('exportMenu');
    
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

(function(){
    const allRows   = Array.from(document.querySelectorAll('#rpt-table tbody tr'));
    const searchEl  = document.getElementById('rpt-search');
    const perPageEl = document.getElementById('rpt-perpage');
    const infoEl    = document.getElementById('rpt-info');
    const pagesEl   = document.getElementById('rpt-pages');
    const countEl   = document.getElementById('rpt-count');
    const colBtn    = document.getElementById('rpt-col-btn');
    const colDrop   = document.getElementById('rpt-col-dropdown');

    let currentPage = 1;
    let hiddenCols  = new Set();

    // ── localStorage ──────────────────────────────────────────────────────
    var lsOk = false;
    try { localStorage.setItem('__t','1'); localStorage.removeItem('__t'); lsOk = true; } catch(e) {}
    var storageKey = 'REC_{{ auth()->user()->tenant_id ?? 0 }}_report_{{ $report->id }}_cols';
    var savedCols  = {};
    if (lsOk) { try { savedCols = JSON.parse(localStorage.getItem(storageKey) || '{}'); } catch(e) {} }

    function saveCols() {
        if (lsOk) localStorage.setItem(storageKey, JSON.stringify(savedCols));
    }

    // ── Column toggle ──────────────────────────────────────────────────────
    const headers = Array.from(document.querySelectorAll('#rpt-table thead th'));
    headers.forEach(function(th) {
        var col   = th.dataset.col;
        var label = th.textContent.trim();
        // saved state takes priority; fall back to default (hide 'id')
        var defaultVisible = (col !== 'id');
        var visible = (col in savedCols) ? savedCols[col] : defaultVisible;
        if (!visible) hiddenCols.add(col);
        var row   = document.createElement('label');
        row.className = 'col-toggle-row';
        var cb = document.createElement('input');
        cb.type = 'checkbox';
        cb.checked = visible;
        cb.style.cssText = 'accent-color:var(--accent);width:14px;height:14px;cursor:pointer;flex-shrink:0;';
        cb.addEventListener('change', function() {
            if (!this.checked) {
                hiddenCols.add(col);
            } else {
                hiddenCols.delete(col);
            }
            savedCols[col] = this.checked;
            saveCols();
            applyColVisibility();
        });
        row.appendChild(cb);
        row.appendChild(document.createTextNode(' ' + label));
        colDrop.appendChild(row);
    });

    function applyColVisibility() {
        document.querySelectorAll('#rpt-table [data-col]').forEach(function(el) {
            el.style.display = hiddenCols.has(el.dataset.col) ? 'none' : '';
        });
    }
    applyColVisibility(); // apply saved/default state on load

    // Remove flash-prevention style now that JS has applied saved state
    var flashEl = document.getElementById('rpt-col-flash');
    if (flashEl) flashEl.parentNode.removeChild(flashEl);

    // Position and toggle dropdown
    colBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        var open = colDrop.style.display === 'none';
        colDrop.style.display = open ? 'block' : 'none';
        colBtn.setAttribute('aria-expanded', open);
        if (open) {
            var r = colBtn.getBoundingClientRect();
            colDrop.style.position = 'fixed';
            colDrop.style.top  = (r.bottom + 6) + 'px';
            colDrop.style.left = 'auto';
            colDrop.style.right = (window.innerWidth - r.right) + 'px';
        }
    });
    document.addEventListener('click', function() {
        colDrop.style.display = 'none';
        colBtn.setAttribute('aria-expanded', 'false');
    });
    colDrop.addEventListener('click', function(e) { e.stopPropagation(); });

    // ── Search + pagination ────────────────────────────────────────────────
    function getFiltered() {
        var q = searchEl.value.trim().toLowerCase();
        if (!q) return allRows;
        return allRows.filter(function(tr) {
            return tr.textContent.toLowerCase().includes(q);
        });
    }

    function render() {
        var filtered  = getFiltered();
        var perPage   = parseInt(perPageEl.value) || 0;
        var total     = filtered.length;
        var totalPages = perPage > 0 ? Math.ceil(total / perPage) : 1;
        if (currentPage > totalPages) currentPage = 1;

        var start = perPage > 0 ? (currentPage - 1) * perPage : 0;
        var end   = perPage > 0 ? start + perPage : total;
        var visible = new Set(filtered.slice(start, end));

        allRows.forEach(function(tr) {
            tr.style.display = visible.has(tr) ? '' : 'none';
        });

        // Info
        var showing = Math.min(end, total) - start;
        infoEl.textContent = total === 0
            ? 'No rows match'
            : (perPage > 0
                ? 'Showing ' + (start + 1) + '–' + Math.min(end, total) + ' of ' + total + ' rows'
                : total + ' rows');

        countEl.textContent = total + (total === 1 ? ' row' : ' rows');

        // Pages
        pagesEl.innerHTML = '';
        if (perPage > 0 && totalPages > 1) {
            var maxBtns = 7;
            var pages = [];
            if (totalPages <= maxBtns) {
                for (var i = 1; i <= totalPages; i++) pages.push(i);
            } else {
                pages = [1];
                if (currentPage > 3) pages.push('…');
                for (var i = Math.max(2, currentPage-1); i <= Math.min(totalPages-1, currentPage+1); i++) pages.push(i);
                if (currentPage < totalPages - 2) pages.push('…');
                pages.push(totalPages);
            }
            pages.forEach(function(p) {
                var btn = document.createElement('button');
                btn.className = 'rpt-page-btn' + (p === currentPage ? ' active' : '');
                btn.textContent = p;
                btn.disabled = p === '…';
                if (p !== '…') {
                    btn.addEventListener('click', function() { currentPage = p; render(); });
                }
                pagesEl.appendChild(btn);
            });
        }
    }

    searchEl.addEventListener('input', function() { currentPage = 1; render(); });
    perPageEl.addEventListener('change', function() { currentPage = 1; render(); });

    render();
})();
</script>
@endpush
@endsection
