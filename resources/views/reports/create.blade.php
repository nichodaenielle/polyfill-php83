@extends('layouts.app')

@section('title', 'Generate Report')

@section('content')
<div style="max-width:680px;margin:0 auto;">
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Generate Report</h3>
                <p class="card-subtitle">Select a type and apply filters to generate a report.</p>
            </div>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary">← Back</a>
        </div>

        @if ($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('reports.store') }}" style="display:flex;flex-direction:column;gap:20px;">
            @csrf

            {{-- Name --}}
            <div style="display:flex;flex-direction:column;gap:6px;">
                <label class="form-label" for="name">Report Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       placeholder="e.g. May Attendance — Morning Assembly"
                       style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
            </div>

            {{-- Type --}}
            <div style="display:flex;flex-direction:column;gap:6px;">
                <label class="form-label" for="type">Report Type *</label>
                <select id="type" name="type" required
                        style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;"
                        onchange="showFilters(this.value)">
                    <option value="">Select type</option>
                    <option value="attendance" {{ old('type') === 'attendance' ? 'selected' : '' }}>Attendance Report</option>
                    <option value="event"      {{ old('type') === 'event'      ? 'selected' : '' }}>Event Report</option>
                    <option value="record"     {{ old('type') === 'record'     ? 'selected' : '' }}>Record Report</option>
                </select>
            </div>

            {{-- Date range (all types) --}}
            <div id="filter-dates" style="display:none;display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="date_from">Date From</label>
                    <input type="date" id="date_from" name="date_from" value="{{ old('date_from') }}"
                           style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                </div>
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="date_to">Date To</label>
                    <input type="date" id="date_to" name="date_to" value="{{ old('date_to') }}"
                           style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                </div>
            </div>

            {{-- Attendance filters --}}
            <div id="filter-attendance" style="display:none;flex-direction:column;gap:16px;">
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="event_id">Filter by Event</label>
                    <select id="event_id" name="event_id">
                        <option value="">— All events —</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                {{ $event->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="status">Filter by Status</label>
                    <select id="status" name="status"
                            style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                        <option value="">— All statuses —</option>
                        <option value="present" {{ old('status') === 'present' ? 'selected' : '' }}>Present</option>
                        <option value="late"    {{ old('status') === 'late'    ? 'selected' : '' }}>Late</option>
                        <option value="absent"  {{ old('status') === 'absent'  ? 'selected' : '' }}>Absent</option>
                    </select>
                </div>
            </div>

            {{-- Event filters --}}
            <div id="filter-event" style="display:none;flex-direction:column;gap:6px;">
                <label class="form-label" for="event_status">Filter by Status</label>
                <select id="event_status" name="status"
                        style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                    <option value="">— All statuses —</option>
                    <option value="active"    {{ old('status') === 'active'    ? 'selected' : '' }}>Active</option>
                    <option value="upcoming"  {{ old('status') === 'upcoming'  ? 'selected' : '' }}>Upcoming</option>
                    <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="inactive"  {{ old('status') === 'inactive'  ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            {{-- Record filters --}}
            <div id="filter-record" style="display:none;flex-direction:column;gap:6px;">
                <label class="form-label" for="record_type">Filter by Record Type</label>
                <select id="record_type" name="record_type"
                        style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                    <option value="">— All types —</option>
                    @foreach($recordTypes as $rt)
                        <option value="{{ $rt }}" {{ old('record_type') === $rt ? 'selected' : '' }}>{{ ucfirst($rt) }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex;gap:12px;padding-top:8px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">Generate Report</button>
                <a href="{{ route('reports.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
function showFilters(type) {
    ['filter-dates','filter-attendance','filter-event','filter-record'].forEach(id => {
        document.getElementById(id).style.display = 'none';
    });
    if (!type) return;
    document.getElementById('filter-dates').style.display = 'grid';
    if (type === 'attendance') {
        document.getElementById('filter-attendance').style.display = 'flex';
        // Re-trigger Select2 width calculation after becoming visible
        if (window.$) $('#event_id').trigger('change.select2');
    }
    if (type === 'event')  document.getElementById('filter-event').style.display  = 'flex';
    if (type === 'record') document.getElementById('filter-record').style.display = 'flex';
}
// Restore on old() repopulation
document.addEventListener('DOMContentLoaded', () => showFilters(document.getElementById('type').value));
</script>
@endsection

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
