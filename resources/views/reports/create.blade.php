@extends('layouts.app')
@section('title', 'Generate Report')
@push('page-hint')
<x-page-hint icon="📊" dismiss-key="reports-create">
    Choose a report type, then apply optional filters (date range, event, status).
    Select an export format to download immediately, or leave blank to save the report for later export.
</x-page-hint>
@endpush
@section('content')

<div style="max-width:600px;margin:0 auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <div>
            <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Generate Report</h1>
            <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">Select a type and apply filters to generate a report</p>
        </div>
        <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>

    <div class="card" style="padding:20px;">
        @if($errors->any())
        <div style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.25);border-radius:8px;padding:10px 14px;margin-bottom:16px;">
            <ul style="margin:0;padding-left:16px;font-size:0.8rem;color:var(--danger);">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('reports.store') }}">
            @csrf
            <div style="display:flex;flex-direction:column;gap:12px;">

                <div>
                    <label class="lbl">Report Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                           placeholder="e.g. May Attendance — Morning Assembly" class="inp">
                </div>

                <div>
                    <label class="lbl">Report Type *</label>
                    <select id="type" name="type" required class="inp" onchange="showFilters(this.value)">
                        <option value="">Select type</option>
                        <option value="attendance" {{ old('type') === 'attendance' ? 'selected' : '' }}>Attendance Report</option>
                        <option value="event"      {{ old('type') === 'event'      ? 'selected' : '' }}>Event Report</option>
                        <option value="record"     {{ old('type') === 'record'     ? 'selected' : '' }}>Record Report</option>
                    </select>
                </div>

                <div>
                    <label class="lbl">Export Format</label>
                    <select id="export_format" name="export_format" class="inp">
                        <option value="" {{ old('export_format') === '' ? 'selected' : '' }}>Save only (no export)</option>
                        <option value="csv" {{ old('export_format') === 'csv' ? 'selected' : '' }}>📄 Export as CSV</option>
                        <option value="excel" {{ old('export_format') === 'excel' ? 'selected' : '' }}>📊 Export as Excel</option>
                        <option value="pdf" {{ old('export_format') === 'pdf' ? 'selected' : '' }}>📑 Export as PDF</option>
                    </select>
                    <p style="font-size:0.7rem;color:var(--text-muted);margin-top:4px;">Choose a format to download immediately, or leave blank to save for later export</p>
                </div>

                {{-- Date range --}}
                <div id="filter-dates" style="display:none;grid-template-columns:1fr 1fr;gap:12px;">
                    <div>
                        <label class="lbl">Date From</label>
                        <input type="date" name="date_from" value="{{ old('date_from') }}" class="inp">
                    </div>
                    <div>
                        <label class="lbl">Date To</label>
                        <input type="date" name="date_to" value="{{ old('date_to') }}" class="inp">
                    </div>
                </div>

                {{-- Attendance filters --}}
                <div id="filter-attendance" style="display:none;flex-direction:column;gap:12px;">
                    <div>
                        <label class="lbl">Filter by Event</label>
                        <select id="event_id" name="event_id" class="inp">
                            <option value="">— All events —</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>{{ $event->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="lbl">Filter by Status</label>
                        <select name="status" class="inp">
                            <option value="">— All statuses —</option>
                            <option value="present" {{ old('status') === 'present' ? 'selected' : '' }}>Present</option>
                            <option value="late"    {{ old('status') === 'late'    ? 'selected' : '' }}>Late</option>
                            <option value="absent"  {{ old('status') === 'absent'  ? 'selected' : '' }}>Absent</option>
                        </select>
                    </div>
                </div>

                {{-- Event filters --}}
                <div id="filter-event" style="display:none;flex-direction:column;gap:12px;">
                    <div>
                        <label class="lbl">Filter by Status</label>
                        <select name="status" class="inp">
                            <option value="">— All statuses —</option>
                            <option value="active"    {{ old('status') === 'active'    ? 'selected' : '' }}>Active</option>
                            <option value="upcoming"  {{ old('status') === 'upcoming'  ? 'selected' : '' }}>Upcoming</option>
                            <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="inactive"  {{ old('status') === 'inactive'  ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                {{-- Record filters --}}
                <div id="filter-record" style="display:none;flex-direction:column;gap:12px;">
                    <div>
                        <label class="lbl">Filter by Record Type</label>
                        <select name="record_type" class="inp">
                            <option value="">— All types —</option>
                            @foreach($recordTypes as $rt)
                                <option value="{{ $rt }}" {{ old('record_type') === $rt ? 'selected' : '' }}>{{ ucfirst($rt) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="display:flex;gap:8px;padding-top:8px;border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary btn-sm" id="submitBtn">Generate Report</button>
                    <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
.lbl { font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px; }
.inp { width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.82rem;font-family:inherit;background:var(--surface);color:var(--text-primary);transition:border-color 0.15s; }
.inp:focus { outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
</style>

<script>
function showFilters(type) {
    document.getElementById('filter-dates').style.display      = 'none';
    document.getElementById('filter-attendance').style.display = 'none';
    document.getElementById('filter-event').style.display      = 'none';
    document.getElementById('filter-record').style.display     = 'none';
    if (!type) return;
    document.getElementById('filter-dates').style.display = 'grid';
    if (type === 'attendance') {
        document.getElementById('filter-attendance').style.display = 'flex';
        if (window.$) $('#event_id').trigger('change.select2');
    }
    if (type === 'event')  document.getElementById('filter-event').style.display  = 'flex';
    if (type === 'record') document.getElementById('filter-record').style.display = 'flex';
}

function updateSubmitButton() {
    const format = document.getElementById('export_format').value;
    const btn = document.getElementById('submitBtn');
    
    if (!format) {
        btn.textContent = 'Generate Report';
    } else if (format === 'csv') {
        btn.textContent = 'Generate & Export CSV';
    } else if (format === 'excel') {
        btn.textContent = 'Generate & Export Excel';
    } else if (format === 'pdf') {
        btn.textContent = 'Generate & Export PDF';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    showFilters(document.getElementById('type').value);
    document.getElementById('export_format').addEventListener('change', updateSubmitButton);
    updateSubmitButton();
});
</script>

@push('select2')
<script>
$(function(){
    $('#event_id').select2({
        placeholder: '— All events —',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#filter-attendance'),
    });
});
</script>
@endpush
@endsection
