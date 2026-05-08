@extends('layouts.app')

@section('title', 'Create Record')
@push('page-hint')
<x-page-hint icon="👥" dismiss-key="records-create">
    Select the <strong>Record Type</strong> first — this loads the custom fields for that category.
    The <strong>ID Number</strong> is used for QR and barcode scanning; click <strong>Generate</strong> to auto-create one, or enter your own.
</x-page-hint>
@endpush
@section('content')
<div style="max-width:900px;margin:0 auto;">
    <div class="card-header" style="margin-bottom:24px;">
        <div>
            <h1 class="page-title" style="font-size:1.75rem;font-weight:700;">Create New Record</h1>
            <p style="color:var(--text-secondary);margin-top:4px;">Add a new record with identification and custom fields</p>
        </div>
        <a href="{{ route('records.index') }}" class="btn btn-secondary">← Back to Records</a>
    </div>

    <form method="POST" action="{{ route('records.store') }}" id="recordForm" enctype="multipart/form-data">
        @csrf

        {{-- Basic Information --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Basic Information</h3>
            </div>

            @if ($errors->any())
                <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                    <ul style="margin:0;padding-left:16px;">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px;">
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="name">Full Name *</label>
                    <input type="text" id="name" name="name" class="form-input" required
                           placeholder="Enter full name" value="{{ old('name') }}">
                    @error('name')<span style="font-size:0.75rem;color:var(--danger);">{{ $message }}</span>@enderror
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="type">Record Type *</label>
                    <select id="type" name="type" class="form-select" required>
                        <option value="">Select type</option>
                        <option value="student" {{ old('type') == 'student' ? 'selected' : '' }}>Student</option>
                        <option value="staff"   {{ old('type') == 'staff'   ? 'selected' : '' }}>Staff</option>
                        <option value="general" {{ old('type') == 'general' ? 'selected' : '' }}>General</option>
                    </select>
                    @error('type')<span style="font-size:0.75rem;color:var(--danger);">{{ $message }}</span>@enderror
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input"
                           placeholder="email@example.com" value="{{ old('email') }}">
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-input"
                           placeholder="+1 (555) 123-4567" value="{{ old('phone') }}">
                </div>
            </div>
        </div>

        {{-- Identification --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Identification</h3>
                <p class="card-subtitle">The ID number is used for both QR code and barcode scanning</p>
            </div>

            <div style="display:grid;grid-template-columns:1fr auto;gap:12px;align-items:end;max-width:480px;">
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="id_number">ID Number</label>
                    <input type="text" id="id_number" name="id_number" class="form-input"
                           placeholder="e.g. STU-2024-001"
                           value="{{ old('id_number') }}"
                           style="font-family:monospace;letter-spacing:0.05em;">
                    <small style="font-size:0.75rem;color:var(--text-secondary);">
                        Alphanumeric, hyphens and underscores only. Used for QR &amp; barcode scanning.
                    </small>
                    @error('id_number')<span style="font-size:0.75rem;color:var(--danger);">{{ $message }}</span>@enderror
                </div>
                <button type="button" class="btn btn-secondary" id="generateIdBtn" style="margin-bottom:22px;">
                    🔄 Generate
                </button>
            </div>
        </div>

        {{-- Dynamic Fields --}}
        <div class="card" id="dynamicFieldsCard" style="display:none;">
            <div class="card-header">
                <h3 class="card-title">Additional Information</h3>
                <p class="card-subtitle" id="dynamicFieldsSubtitle">Custom fields for this record type</p>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px;" id="dynamicFieldsContainer"></div>
        </div>

        {{-- Notes --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Notes</h3>
            </div>
            <div style="display:flex;flex-direction:column;gap:6px;">
                <label class="form-label" for="notes">Additional Notes</label>
                <textarea id="notes" name="notes" class="form-textarea" rows="3"
                          placeholder="Any additional notes or observations...">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div style="display:flex;gap:12px;margin-top:8px;">
            <button type="submit" class="btn btn-primary" id="submitBtn">✓ Create Record</button>
            <a href="{{ route('records.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<style>
.form-input, .form-select, .form-textarea {
    padding: 10px 14px;
    border: 1px solid var(--border);
    border-radius: 8px;
    font-size: 0.875rem;
    font-family: inherit;
    background: var(--surface);
    transition: border-color 0.2s;
    width: 100%;
}
.form-input:focus, .form-select:focus, .form-textarea:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
}
.form-textarea { resize: vertical; min-height: 80px; }
.form-label { font-size: 0.875rem; font-weight: 500; color: var(--text-primary); }
</style>

<script>
const categoryMap = { student: 'student', staff: 'staff', general: 'general' };

document.getElementById('type').addEventListener('change', function () {
    loadDynamicFields(this.value);
});

document.getElementById('generateIdBtn').addEventListener('click', function () {
    const name = document.getElementById('name').value.trim();
    const type = document.getElementById('type').value;
    const prefix = type ? type.slice(0, 3).toUpperCase() : 'ID';
    const base   = name ? name.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 6) : '';
    const suffix = Date.now().toString().slice(-4);
    document.getElementById('id_number').value = prefix + (base ? '-' + base : '') + '-' + suffix;
});

async function loadDynamicFields(recordType) {
    const card      = document.getElementById('dynamicFieldsCard');
    const container = document.getElementById('dynamicFieldsContainer');
    const subtitle  = document.getElementById('dynamicFieldsSubtitle');

    if (!recordType) { card.style.display = 'none'; return; }

    const category = categoryMap[recordType] || 'general';
    subtitle.textContent = 'Custom fields for ' + recordType + ' records';

    try {
        const res    = await fetch('/records/fields/' + category);
        const fields = await res.json();

        if (!Array.isArray(fields) || fields.length === 0) {
            card.style.display = 'none';
            return;
        }

        container.innerHTML = fields.map(field => renderField(field, '')).join('');
        card.style.display = 'block';
    } catch (e) {
        card.style.display = 'none';
    }
}

function renderField(field, value) {
    const id   = 'field_' + field.name;
    const name = 'dynamic_fields[' + field.name + ']';
    const ph   = field.placeholder ? 'placeholder="' + field.placeholder + '"' : '';
    const req  = field.required ? 'required' : '';
    const help = field.help_text ? '<small style="font-size:0.75rem;color:var(--text-secondary);">' + field.help_text + '</small>' : '';
    const label = field.label + (field.required ? ' *' : '');

    let input = '';
    switch (field.type) {
        case 'textarea':
            input = '<textarea id="' + id + '" name="' + name + '" class="form-textarea" rows="3" ' + ph + ' ' + req + '>' + (value || '') + '</textarea>';
            break;
        case 'select':
            const opts = (field.options || []).map(o =>
                '<option value="' + o + '"' + (value === o ? ' selected' : '') + '>' + o + '</option>'
            ).join('');
            input = '<select id="' + id + '" name="' + name + '" class="form-select" ' + req + '><option value="">Select ' + field.label + '</option>' + opts + '</select>';
            break;
        case 'checkbox':
            input = '<label style="display:flex;align-items:center;gap:8px;cursor:pointer;"><input type="checkbox" id="' + id + '" name="' + name + '" value="1"' + (value ? ' checked' : '') + '> <span>' + (field.placeholder || 'Yes') + '</span></label>';
            break;
        case 'file':
            input = '<input type="file" id="' + id + '" name="' + name + '" class="form-input" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx" ' + req + '><small style="font-size:0.7rem;color:var(--text-muted);margin-top:4px;display:block;">Max 10MB. Allowed: JPG, PNG, PDF, DOC, DOCX, XLS, XLSX</small>';
            break;
        default:
            input = '<input type="' + field.type + '" id="' + id + '" name="' + name + '" class="form-input" ' + ph + ' value="' + (value || '') + '" ' + req + '>';
    }

    return '<div style="display:flex;flex-direction:column;gap:6px;"><label class="form-label" for="' + id + '">' + label + '</label>' + input + help + '</div>';
}

// Load on page load if type is pre-selected (e.g. after validation error)
document.addEventListener('DOMContentLoaded', function () {
    const t = document.getElementById('type').value;
    if (t) loadDynamicFields(t);

    document.getElementById('recordForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.textContent = 'Saving...';
    });
});
</script>
@endsection
