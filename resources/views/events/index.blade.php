@extends('layouts.app')
@section('title', 'Events')
@push('page-hint')
<x-page-hint icon="📅" dismiss-key="events-index">
    Events are sessions or activities that attendance is tracked against.
    @if(in_array('admin', auth()->user()->roles ?? []) || in_array('instructor', auth()->user()->roles ?? []))
        Click <strong>+ Create Event</strong> to schedule a new one. Set the attendance mode to <em>Time In/Out</em> if you need entry and exit times.
    @else
        Contact an admin or instructor to create events.
    @endif
</x-page-hint>
@endpush
@section('content')

@php $canManage = in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []); @endphp

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Events</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">{{ $events->total() }} {{ $events->total() === 1 ? 'event' : 'events' }}</p>
    </div>
    <div style="display:flex;gap:8px;align-items:center;">
        @if($canManage)
        <div id="bulkActionsContainer" style="display:none;">
            <select id="bulkActionSelect" class="btn btn-secondary btn-sm" style="padding:6px 10px;">
                <option value="">Bulk Actions</option>
                <option value="delete">Delete Selected</option>
                <option value="export">Export Selected</option>
                <option value="status">Change Status</option>
            </select>
            <select id="statusSelect" style="display:none;padding:6px 10px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;">
                <option value="active">Active</option>
                <option value="upcoming">Upcoming</option>
                <option value="completed">Completed</option>
                <option value="inactive">Inactive</option>
            </select>
            <button type="button" id="applyBulkAction" class="btn btn-primary btn-sm">Apply</button>
        </div>
        @endif
        @if(in_array('admin', auth()->user()->roles ?? []) || in_array('instructor', auth()->user()->roles ?? []))
        <a href="{{ route('events.create') }}" class="btn btn-primary btn-sm">+ Create Event</a>
        @endif
    </div>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    {{-- Toolbar --}}
    <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--border);flex-wrap:wrap;">
        <form method="GET" action="{{ route('events.index') }}" style="display:flex;gap:8px;flex:1;min-width:200px;flex-wrap:wrap;">
            @foreach(request()->except(['search','status','page']) as $k => $v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endforeach
            <div style="position:relative;flex:1;min-width:160px;">
                <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;pointer-events:none;">🔍</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search events…"
                       style="width:100%;padding:7px 12px 7px 30px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                       onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
            </div>
            <select name="status" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;">
                <option value="">All statuses</option>
                @foreach(['active','upcoming','completed','inactive'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            @if(request('search') || request('status'))
                <a href="{{ route('events.index') }}" class="btn btn-ghost btn-sm">✕ Clear</a>
            @endif
        </form>
        {{-- Instructor scope toggle --}}
        @if(isset($isInstructor) && $isInstructor)
        <div style="display:flex;gap:4px;background:var(--background);border:1px solid var(--border);border-radius:7px;padding:3px;flex-shrink:0;">
            <a href="{{ route('events.index', array_merge(request()->except('scope','page'), ['scope'=>'mine'])) }}"
               class="btn btn-sm" style="padding:4px 12px;font-size:0.75rem;{{ !isset($myEventsOnly) || $myEventsOnly ? 'background:var(--surface);box-shadow:0 1px 3px rgba(0,0,0,0.1);font-weight:600;color:var(--text-primary);' : 'background:transparent;color:var(--text-secondary);' }}">
                My Events
            </a>
            <a href="{{ route('events.index', array_merge(request()->except('scope','page'), ['scope'=>'all'])) }}"
               class="btn btn-sm" style="padding:4px 12px;font-size:0.75rem;{{ isset($myEventsOnly) && !$myEventsOnly ? 'background:var(--surface);box-shadow:0 1px 3px rgba(0,0,0,0.1);font-weight:600;color:var(--text-primary);' : 'background:transparent;color:var(--text-secondary);' }}">
                All Events
            </a>
        </div>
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

    @if($events->isEmpty())
        <div class="empty-state" style="padding:48px 24px;">
            <div class="empty-state-icon">📅</div>
            <div class="empty-state-title">No events found</div>
            <div class="empty-state-description">Try adjusting your filters or create a new event.</div>
        </div>
    @else
        <script>
        (function(){
            var defaults=['name','type','status','start','end','actions'];
            var lsOk=false;
            try{localStorage.setItem('__t','1');localStorage.removeItem('__t');lsOk=true;}catch(e){}
            var saved={};
            if(lsOk){try{saved=JSON.parse(localStorage.getItem('REC_{{ auth()->user()->tenant_id ?? 0 }}_events_cols')||'{}');}catch(e){}}
            var allCols=['id','name','type','mode','status','start','end','actions'];
            @foreach($dynamicFields ?? [] as $field) allCols.push('{{ $field->name }}'); @endforeach
            var hidden=allCols.filter(function(n){var v=(n in saved)?!!saved[n]:(defaults.indexOf(n)!==-1);return !v;});
            if(hidden.length){var s=document.createElement('style');s.id='tbl-flash';s.textContent=hidden.map(function(n){return '[data-col="'+n+'"],[data-dyn-field="'+n+'"]{display:none}';}).join('');document.head.appendChild(s);}
        })();
        </script>
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        @if($canManage)
                        <th style="width:40px;">
                            <input type="checkbox" id="selectAll" style="cursor:pointer;">
                        </th>
                        @endif
                        <th data-col="id">ID</th>
                        <th data-col="name">Name</th>
                        <th data-col="type">Type</th>
                        <th data-col="mode">Mode</th>
                        <th data-col="visibility">Visibility</th>
                        <th data-col="status">Status</th>
                        <th data-col="start">Start</th>
                        <th data-col="end">End</th>
                        @foreach($dynamicFields ?? [] as $field)
                            <th data-dyn-field="{{ $field->name }}" style="color:var(--accent);font-size:0.7rem;">{{ $field->label }}</th>
                        @endforeach
                        <th data-col="actions"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event)
                    <tr>
                        @if($canManage)
                        <td>
                            <input type="checkbox" class="event-checkbox" value="{{ $event->id }}" style="cursor:pointer;">
                        </td>
                        @endif
                        <td data-col="id" style="color:var(--text-muted);font-size:0.75rem;">#{{ $event->id }}</td>
                        <td data-col="name" style="font-weight:600;font-size:0.82rem;">
                            <a href="{{ route('events.show', $event->id) }}" style="color:var(--text-primary);text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-primary)'">{{ $event->name }}</a>
                        </td>
                        <td data-col="type" style="font-size:0.8rem;color:var(--text-secondary);">{{ ucfirst($event->type) }}</td>
                        <td data-col="mode">
                            <span class="badge" style="font-size:0.65rem;{{ ($event->attendance_mode ?? 'single') === 'time_in_out' ? '' : 'background:rgba(100,116,139,0.1);color:var(--text-secondary);' }}">
                                {{ ($event->attendance_mode ?? 'single') === 'time_in_out' ? 'Time In/Out' : 'Single' }}
                            </span>
                        </td>
                        <td data-col="visibility">
                            @if(($event->visibility ?? 'public') === 'enrolled')
                                <span class="badge badge-warning" style="font-size:0.65rem;">🔒 Enrolled</span>
                            @else
                                <span class="badge badge-success" style="font-size:0.65rem;">🌐 Public</span>
                            @endif
                        </td>
                        <td data-col="status">
                            <span class="badge {{ $event->status === 'active' ? 'badge-success' : ($event->status === 'upcoming' ? 'badge-primary' : 'badge-warning') }}" style="font-size:0.65rem;">
                                {{ ucfirst($event->status) }}
                            </span>
                        </td>
                        <td data-col="start" style="font-size:0.78rem;color:var(--text-muted);">{{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y H:i') }}</td>
                        <td data-col="end"   style="font-size:0.78rem;color:var(--text-muted);">{{ \Carbon\Carbon::parse($event->end_date)->format('M d, Y H:i') }}</td>
                        @foreach($dynamicFields ?? [] as $field)
                            @php $dv = $event->dynamicValues->firstWhere('dynamic_field_id', $field->id); @endphp
                            <td data-dyn-field="{{ $field->name }}" style="font-size:0.8rem;color:var(--text-secondary);">{{ $dv->value ?? '—' }}</td>
                        @endforeach
                        <td style="white-space:nowrap;">
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                <a href="{{ route('events.show', $event->id) }}" class="btn btn-sm btn-ghost" style="padding:4px 10px;font-size:0.75rem;">View</a>
                                @if(in_array('admin', auth()->user()->roles ?? []) || (in_array('instructor', auth()->user()->roles ?? []) && $event->instructor_id === auth()->id()))
                                    <a href="{{ route('events.edit', $event->id) }}" class="btn btn-sm btn-secondary" style="padding:4px 10px;font-size:0.75rem;">Edit</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:flex-end;padding:12px 16px;border-top:1px solid var(--border);">
            {{ $events->links() }}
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
// Bulk actions
(function() {
    const selectAll = document.getElementById('selectAll');
    if (!selectAll) return;
    
    const checkboxes = document.querySelectorAll('.event-checkbox');
    const bulkContainer = document.getElementById('bulkActionsContainer');
    const bulkSelect = document.getElementById('bulkActionSelect');
    const statusSelect = document.getElementById('statusSelect');
    const applyBtn = document.getElementById('applyBulkAction');
    
    function updateBulkUI() {
        const selected = Array.from(checkboxes).filter(cb => cb.checked);
        if (selected.length > 0) {
            bulkContainer.style.display = 'flex';
            bulkContainer.style.gap = '8px';
        } else {
            bulkContainer.style.display = 'none';
        }
    }
    
    selectAll.addEventListener('change', function() {
        checkboxes.forEach(cb => cb.checked = this.checked);
        updateBulkUI();
    });
    
    checkboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            selectAll.checked = Array.from(checkboxes).every(c => c.checked);
            updateBulkUI();
        });
    });
    
    bulkSelect.addEventListener('change', function() {
        if (this.value === 'status') {
            statusSelect.style.display = 'inline-block';
        } else {
            statusSelect.style.display = 'none';
        }
    });
    
    applyBtn.addEventListener('click', function() {
        const action = bulkSelect.value;
        const selected = Array.from(checkboxes).filter(cb => cb.checked).map(cb => cb.value);
        
        if (!action) {
            window.toast.show('Please select an action', 'warning');
            return;
        }
        
        if (selected.length === 0) {
            window.toast.show('Please select at least one event', 'warning');
            return;
        }
        
        if (action === 'delete') {
            window.modal.show({
                title: 'Delete Events',
                message: `Delete ${selected.length} event(s)? This cannot be undone.`,
                type: 'confirm',
                confirmText: 'Delete'
            }).then(confirmed => {
                if (!confirmed) return;
                
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("events.bulk-delete") }}';
                
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                form.appendChild(csrf);
                
                selected.forEach(id => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = id;
                    form.appendChild(input);
                });
                
                document.body.appendChild(form);
                form.submit();
            });
        } else if (action === 'export') {
            const ids = selected.join(',');
            window.location.href = '{{ route("events.bulk-export") }}?ids=' + ids;
        } else if (action === 'status') {
            const status = statusSelect.value;
            if (!status) {
                window.toast.show('Please select a status', 'warning');
                return;
            }
            
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("events.bulk-status") }}';
            
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);
            
            const statusInput = document.createElement('input');
            statusInput.type = 'hidden';
            statusInput.name = 'status';
            statusInput.value = status;
            form.appendChild(statusInput);
            
            selected.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                form.appendChild(input);
            });
            
            document.body.appendChild(form);
            form.submit();
        }
    });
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
