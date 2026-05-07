@extends('layouts.app')
@section('title', 'Records')
@push('page-hint')
<x-page-hint icon="👥" dismiss-key="records-index">
    Records represent people or entities tracked in the system (students, staff, etc.).
    Each record has a unique ID number used for QR/barcode scanning.
    @if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []))
        Click <strong>+ New Record</strong> to add someone, or use the search to find existing records.
    @else
        Use the search to find a record. Contact an admin or staff member to add new records.
    @endif
</x-page-hint>
@endpush
@section('content')

@php $isAdminOrStaff = in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []); @endphp

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Records</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">{{ $records->total() }} {{ $records->total() === 1 ? 'record' : 'records' }}</p>
    </div>
    @if($isAdminOrStaff)
    <a href="{{ route('records.create') }}" class="btn btn-primary btn-sm">+ New Record</a>
    @endif
</div>

<div class="card" style="padding:0;overflow:hidden;">
    {{-- Toolbar --}}
    <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--border);flex-wrap:wrap;">
        <form method="GET" action="{{ route('records.index') }}" style="display:flex;gap:8px;flex:1;min-width:200px;flex-wrap:wrap;">
            @foreach(request()->except(['search','page']) as $k => $v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endforeach
            <div style="position:relative;flex:1;min-width:160px;">
                <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;pointer-events:none;">🔍</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, type, ID…"
                       style="width:100%;padding:7px 12px 7px 30px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                       onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
            </div>
            <button type="submit" class="btn btn-secondary btn-sm">Search</button>
            @if(request('search'))
                <a href="{{ route('records.index') }}" class="btn btn-ghost btn-sm">✕ Clear</a>
            @endif
        </form>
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

    @if($records->isEmpty())
        <div class="empty-state" style="padding:48px 24px;">
            <div class="empty-state-icon">📋</div>
            <div class="empty-state-title">No records found</div>
            <div class="empty-state-description">
                @if(request('search'))
                    No results for "<strong>{{ request('search') }}</strong>". <a href="{{ route('records.index') }}">Clear search</a>
                @else
                    Records will appear here once added.
                @endif
            </div>
        </div>
    @else
        {{-- Synchronous flash-prevention: runs inline as browser parses, before any paint --}}
        <script>
        (function(){
            var defaults = ['name','type','id_number','created','actions'];
            var lsOk = false;
            try { localStorage.setItem('__t','1'); localStorage.removeItem('__t'); lsOk = true; } catch(e) {}
            var saved = {};
            if (lsOk) {
                try { saved = JSON.parse(localStorage.getItem('REC_{{ auth()->user()->tenant_id ?? 0 }}_records_cols') || '{}'); } catch(e) {}
            }
            // Inject a <style> with display:none for hidden cols — removed by initDynamicColumns after it applies inline styles
            var hidden = [];
            // Determine which cols should be hidden
            var allCols = ['id','name','type','id_number','created','actions'];
            @foreach($dynamicFields ?? [] as $field)
            allCols.push('{{ $field->name }}');
            @endforeach
            allCols.forEach(function(n) {
                var isDyn = defaults.indexOf(n) === -1 && ['id','name','type','id_number','created','actions'].indexOf(n) === -1;
                var defaultVis = defaults.indexOf(n) !== -1;
                var vis = (n in saved) ? !!saved[n] : defaultVis;
                if (!vis) hidden.push(n);
            });
            if (hidden.length) {
                var css = hidden.map(function(n) {
                    return '[data-col="'+n+'"],[data-dyn-field="'+n+'"]{display:none}';
                }).join('');
                var s = document.createElement('style');
                s.id = 'tbl-flash';
                s.textContent = css;
                document.head.appendChild(s);
            }
        })();
        </script>

        <div style="overflow-x:auto;">
            <table class="table" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th data-col="id">ID</th>
                        <th data-col="name">Name</th>
                        <th data-col="type">Type</th>
                        <th data-col="id_number">ID Number</th>
                        <th data-col="created">Created</th>
                        @foreach($dynamicFields ?? [] as $field)
                            <th data-dyn-field="{{ $field->name }}" style="color:var(--accent);font-size:0.7rem;">{{ $field->label }}</th>
                        @endforeach
                        <th data-col="actions"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $record)
                    <tr>
                        <td data-col="id" style="color:var(--text-muted);font-size:0.75rem;">#{{ $record->id }}</td>
                        <td data-col="name" style="font-weight:600;font-size:0.82rem;">
                            <a href="{{ route('records.show', $record->id) }}" style="color:var(--text-primary);text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-primary)'">{{ $record->name }}</a>
                        </td>
                        <td data-col="type"><span class="badge badge-primary" style="font-size:0.65rem;">{{ ucfirst($record->type) }}</span></td>
                        <td data-col="id_number">
                            @if($record->qr_code)
                                <code style="background:var(--background);border:1px solid var(--border);border-radius:4px;padding:2px 7px;font-size:0.78rem;color:var(--text-primary);">{{ $record->qr_code }}</code>
                            @else
                                <span style="color:var(--text-muted);font-size:0.78rem;">—</span>
                            @endif
                        </td>
                        <td data-col="created" style="font-size:0.78rem;color:var(--text-muted);">{{ \Carbon\Carbon::parse($record->created_at)->format('M d, Y') }}</td>
                        @foreach($dynamicFields ?? [] as $field)
                            @php $dv = $record->fieldValues->firstWhere('dynamic_field_id', $field->id); @endphp
                            <td data-dyn-field="{{ $field->name }}" style="font-size:0.8rem;color:var(--text-secondary);">{{ $dv->value ?? '—' }}</td>
                        @endforeach
                        <td data-col="actions" style="white-space:nowrap;">
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                <a href="{{ route('records.show', $record->id) }}" class="btn btn-sm btn-ghost" style="padding:4px 10px;font-size:0.75rem;">View</a>
                                @if($isAdminOrStaff)
                                <a href="{{ route('records.edit', $record->id) }}" class="btn btn-sm btn-secondary" style="padding:4px 10px;font-size:0.75rem;">Edit</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:flex-end;padding:12px 16px;border-top:1px solid var(--border);">
            {{ $records->links() }}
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
    window.initDynamicColumns(@json($tableSlug), @json($categories), {
        maxDynamic: 5,
        defaultCols: ['name', 'type', 'id_number', 'created', 'actions']
    }).then(function() {
        // Remove flash style after initDynamicColumns has applied all inline styles
        var s = document.getElementById('tbl-flash');
        if (s) s.parentNode.removeChild(s);
    });
});
</script>
@endif
@endpush
@endsection
