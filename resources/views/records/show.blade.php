@extends('layouts.app')

@section('title', 'Record Details')
@push('page-hint')
<x-page-hint icon="👥" dismiss-key="records-show">
    This page shows all details for this record including identification, custom fields, and a full change history.
    The ID Number / QR code shown here is what the scanner uses to look up this person.
</x-page-hint>
@endpush
@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-title">
                <h1>Record Details</h1>
                <p class="page-subtitle">{{ $record->name }} - {{ ucfirst($record->type) }}</p>
            </div>
            <div class="page-actions">
                <a href="{{ route('records.index') }}" class="btn btn-secondary">
                    <span>&#8592;</span>
                    Back to Records
                </a>
                @if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []))
                <a href="{{ route('records.edit', $record->id) }}" class="btn btn-primary">
                    <span>&#9998;</span>
                    Edit Record
                </a>
                @endif
            </div>
        </div>

        <!-- Basic Information Card -->
        <div class="card" style="margin-bottom: 24px;">
            <div class="card-header">
                <h3 class="card-title">Basic Information</h3>
                <span class="badge badge-primary">{{ ucfirst($record->type) }}</span>
            </div>
            <div class="grid grid-cols-2" style="gap: 24px;">
                <div>
                    <div style="margin-bottom: 16px;">
                        <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary); margin-bottom: 4px;">Full Name</div>
                        <div style="font-size: 1rem; font-weight: 500; color: var(--text-primary);">{{ $record->name }}</div>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary); margin-bottom: 4px;">Record Type</div>
                        <div style="font-size: 1rem; font-weight: 500; color: var(--text-primary);">{{ ucfirst($record->type) }}</div>
                    </div>
                </div>
                <div>
                    <div style="margin-bottom: 16px;">
                        <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary); margin-bottom: 4px;">Email</div>
                        <div style="font-size: 1rem; font-weight: 500; color: var(--text-primary);">{{ $record->data['email'] ?? 'Not provided' }}</div>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary); margin-bottom: 4px;">Phone</div>
                        <div style="font-size: 1rem; font-weight: 500; color: var(--text-primary);">{{ $record->data['phone'] ?? 'Not provided' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Identification Card -->
        <div class="card" style="margin-bottom: 24px;">
            <div class="card-header">
                <h3 class="card-title">Identification</h3>
            </div>
            <div class="grid grid-cols-2" style="gap: 24px;">
                <div>
                    <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary); margin-bottom: 4px;">ID Number (QR / Barcode)</div>
                    @if($record->qr_code)
                        <span class="id-badge" style="display: inline-block; padding: 6px 12px; background: #f3f4f6; border: 1px solid #d1d5db; border-radius: 6px; font-family: monospace; font-size: 0.9rem; color: #374151; font-weight: 600;">{{ $record->qr_code }}</span>
                    @else
                        <span style="color: var(--text-muted);">No ID assigned</span>
                    @endif
                </div>
                <div>
                    <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary); margin-bottom: 4px;">Record ID</div>
                    <div style="font-size: 1rem; font-weight: 500; color: var(--text-primary);">#{{ $record->id }}</div>
                </div>
            </div>
        </div>

        @if(isset($record->data['notes']) && $record->data['notes'])
        <!-- Notes Card -->
        <div class="card" style="margin-bottom: 24px;">
            <div class="card-header">
                <h3 class="card-title">Notes</h3>
            </div>
            <div style="font-size: 0.875rem; color: var(--text-primary); line-height: 1.6; white-space: pre-wrap;">{{ $record->data['notes'] }}</div>
        </div>
        @endif

        <!-- Dynamic Fields Card -->
        @php
            $dynamicValues = \App\Models\RecordFieldValue::with('dynamicField')
                ->where('record_id', $record->id)->get()
                ->filter(fn($v) => $v->dynamicField !== null);
        @endphp
        @if($dynamicValues->count() > 0)
        <div class="card" style="margin-bottom: 24px;">
            <div class="card-header">
                <h3 class="card-title">Additional Information</h3>
            </div>
            <div class="grid grid-cols-2" style="gap: 16px;">
                @foreach($dynamicValues as $fieldValue)
                    <div>
                        <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary); margin-bottom: 4px;">{{ $fieldValue->dynamicField->label }}</div>
                        @if($fieldValue->dynamicField->type === 'file' && $fieldValue->value)
                            <a href="{{ asset('storage/' . $fieldValue->value) }}" target="_blank" class="btn btn-sm btn-secondary" style="display:inline-flex;align-items:center;gap:6px;padding:6px 12px;font-size:0.8rem;">
                                📎 Download File
                            </a>
                        @else
                            <div style="font-size: 1rem; font-weight: 500; color: var(--text-primary);">{{ $fieldValue->value }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Record History -->
        <div class="card" style="margin-bottom: 24px;">
            <div class="card-header">
                <h3 class="card-title">Record History</h3>
                <span class="badge badge-secondary">{{ $auditLogs->count() }} {{ $auditLogs->count() === 1 ? 'entry' : 'entries' }}</span>
            </div>

            @if($auditLogs->isEmpty())
                <p style="color: var(--text-secondary); font-size: 0.875rem;">No history available.</p>
            @else
            <div class="audit-timeline">
                @foreach($auditLogs as $log)
                @php
                    $isCreate = $log->action === 'create';
                    $isDelete = $log->action === 'delete';
                    $isUpdate = $log->action === 'update';

                    $icon  = $isCreate ? '✦' : ($isDelete ? '✕' : '✎');
                    $color = $isCreate ? '#22c55e' : ($isDelete ? '#ef4444' : '#3b82f6');

                    // Compute changed fields for updates
                    $changes = [];
                    if ($isUpdate && $log->old_values && $log->new_values) {
                        // Skip internal/metadata keys that appear in old-format raw toArray() logs
                        $skip = ['id', 'tenant_id', 'created_at', 'updated_at', 'qr_code', 'barcode', 'data', 'updated_by', 'created_by'];
                        $allKeys = array_unique(array_merge(
                            array_keys($log->old_values),
                            array_keys($log->new_values)
                        ));
                        foreach ($allKeys as $key) {
                            if (in_array($key, $skip)) continue;
                            $old = $log->old_values[$key] ?? null;
                            $new = $log->new_values[$key] ?? null;
                            // Normalize arrays (old-format data blobs) to JSON strings
                            if (is_array($old)) $old = json_encode($old);
                            if (is_array($new)) $new = json_encode($new);
                            if ((string)$old !== (string)$new) {
                                $changes[] = ['field' => $key, 'old' => $old, 'new' => $new];
                            }
                        }
                    }
                @endphp
                <div class="audit-entry">
                    <div class="audit-dot" style="background: {{ $color }};">
                        <span style="font-size: 0.65rem; color: #fff; line-height: 1;">{{ $icon }}</span>
                    </div>
                    <div class="audit-body">
                        <div class="audit-meta">
                            <span class="audit-action" style="color: {{ $color }}; font-weight: 600; text-transform: capitalize;">{{ $log->action }}</span>
                            <span style="color: var(--text-secondary);">by</span>
                            <span style="font-weight: 500; color: var(--text-primary);">{{ $log->user->name ?? 'Unknown' }}</span>
                            <span style="color: var(--text-muted); font-size: 0.75rem;">·</span>
                            <span style="color: var(--text-muted); font-size: 0.75rem;" title="{{ $log->created_at }}">
                                {{ \Carbon\Carbon::parse($log->created_at)->format('M d, Y \a\t h:i A') }}
                            </span>
                            @if($log->ip_address)
                            <span style="color: var(--text-muted); font-size: 0.75rem;">· {{ $log->ip_address }}</span>
                            @endif
                        </div>

                        @if($isCreate)
                            <div class="audit-detail">Record was created.</div>
                        @elseif($isDelete)
                            <div class="audit-detail">Record was deleted.</div>
                        @elseif($isUpdate)
                            @if(count($changes) > 0)
                                <div class="audit-changes">
                                    @foreach($changes as $change)
                                    <div class="audit-change-row">
                                        <span class="audit-field">{{ str_replace(['field:', '_'], ['', ' '], $change['field']) }}</span>
                                        <span class="audit-old">{{ $change['old'] ?? '—' }}</span>
                                        <span class="audit-arrow">→</span>
                                        <span class="audit-new">{{ $change['new'] ?? '—' }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="audit-detail">Record was updated (no tracked field changes).</div>
                            @endif
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Actions -->
        @if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []))
        <div style="display: flex; gap: 12px; margin-top: 24px;">
            <a href="{{ route('records.edit', $record->id) }}" class="btn btn-primary">
                <span>&#9998;</span>
                Edit Record
            </a>
            <form method="POST" action="{{ route('records.destroy', $record->id) }}" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" data-delete="Are you sure you want to delete this record? This action cannot be undone.">
                    <span>&#128465;</span>
                    Delete Record
                </button>
            </form>
        </div>
        @endif
    </div>

<style>
.audit-timeline {
    display: flex;
    flex-direction: column;
    gap: 0;
}
.audit-entry {
    display: flex;
    gap: 16px;
    position: relative;
    padding-bottom: 20px;
}
.audit-entry:last-child {
    padding-bottom: 0;
}
.audit-entry:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 13px;
    top: 28px;
    bottom: 0;
    width: 2px;
    background: var(--border);
}
.audit-dot {
    flex-shrink: 0;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1;
}
.audit-body {
    flex: 1;
    padding-top: 4px;
}
.audit-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
    font-size: 0.875rem;
    margin-bottom: 6px;
}
.audit-detail {
    font-size: 0.8rem;
    color: var(--text-secondary);
}
.audit-changes {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.audit-change-row {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.8rem;
    background: var(--background);
    border: 1px solid var(--border);
    border-radius: 6px;
    padding: 4px 10px;
}
.audit-field {
    font-weight: 600;
    color: var(--text-primary);
    text-transform: capitalize;
    min-width: 80px;
}
.audit-old {
    color: #ef4444;
    text-decoration: line-through;
    font-size: 0.78rem;
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.audit-arrow {
    color: var(--text-muted);
}
.audit-new {
    color: #22c55e;
    font-size: 0.78rem;
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
</style>
@endsection