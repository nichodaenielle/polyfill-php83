@extends('layouts.app')
@section('title', 'Reports')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Reports</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">{{ $reports->total() }} {{ $reports->total() === 1 ? 'report' : 'reports' }}</p>
    </div>
    @if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []))
    <a href="{{ route('reports.create') }}" class="btn btn-primary btn-sm">+ Generate Report</a>
    @endif
</div>

<div class="card" style="padding:0;overflow:hidden;">
    <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--border);flex-wrap:wrap;">
        <div style="margin-left:auto;display:flex;align-items:center;gap:8px;">
            @include('layouts.per-page', ['perPage' => $perPage])
            @if(isset($tableSlug) && isset($categories))
            <div class="col-toggle-wrap">
                <button class="btn btn-sm btn-secondary col-toggle-btn" data-table="{{ $tableSlug }}" aria-expanded="false">⚙ Columns</button>
                <div class="col-toggle-dropdown" data-table="{{ $tableSlug }}"></div>
            </div>
            @endif
        </div>
    </div>

    @if($reports->isEmpty())
        <div class="empty-state" style="padding:48px 24px;">
            <div class="empty-state-icon">📊</div>
            <div class="empty-state-title">No reports yet</div>
            <div class="empty-state-description">Generated reports will appear here for review and export.</div>
        </div>
    @else
        <script>
        (function(){
            var defaults=['name','type','rows','created','actions'];
            var lsOk=false;
            try{localStorage.setItem('__t','1');localStorage.removeItem('__t');lsOk=true;}catch(e){}
            var saved={};
            if(lsOk){try{saved=JSON.parse(localStorage.getItem('REC_{{ auth()->user()->tenant_id ?? 0 }}_reports_cols')||'{}');}catch(e){}}
            var allCols=['id','name','type','rows','created','actions'];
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
                        <th data-col="name">Name</th>
                        <th data-col="type">Type</th>
                        <th data-col="rows">Rows</th>
                        <th data-col="created">Created</th>
                        @foreach($dynamicFields ?? [] as $field)
                            <th data-dyn-field="{{ $field->name }}" style="color:var(--accent);font-size:0.7rem;">{{ $field->label }}</th>
                        @endforeach
                        <th data-col="actions"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $report)
                    @php $rowCount = is_array($report->data) ? count($report->data) : count(json_decode($report->data ?? '[]', true)); @endphp
                    <tr>
                        <td data-col="id" style="color:var(--text-muted);font-size:0.75rem;">{{ $report->id }}</td>
                        <td data-col="name" style="font-weight:600;font-size:0.82rem;">{{ $report->name }}</td>
                        <td data-col="type"><span class="badge badge-primary" style="font-size:0.65rem;">{{ ucfirst($report->type) }}</span></td>
                        <td data-col="rows" style="font-size:0.8rem;">{{ $rowCount }}</td>
                        <td data-col="created" style="font-size:0.78rem;color:var(--text-muted);">{{ \Carbon\Carbon::parse($report->created_at)->format('M d, Y H:i') }}</td>
                        @foreach($dynamicFields ?? [] as $field)
                            @php $dv = $report->dynamicValues->firstWhere('dynamic_field_id', $field->id); @endphp
                            <td data-dyn-field="{{ $field->name }}" style="font-size:0.8rem;color:var(--text-secondary);">{{ $dv->value ?? '—' }}</td>
                        @endforeach
                        <td style="white-space:nowrap;">
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                <a href="{{ route('reports.show', $report->id) }}" class="btn btn-sm btn-ghost" style="padding:4px 10px;font-size:0.75rem;">View</a>
                                <a href="{{ route('reports.export', $report->id) }}" class="btn btn-sm btn-success" style="padding:4px 10px;font-size:0.75rem;">CSV</a>
                                <form method="POST" action="{{ route('reports.destroy', $report->id) }}" style="display:inline;"
                                      data-confirm="Delete '{{ addslashes($report->name) }}'? This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" style="padding:4px 10px;font-size:0.75rem;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:flex-end;padding:12px 16px;border-top:1px solid var(--border);">
            {{ $reports->links() }}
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
