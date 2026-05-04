@extends('layouts.app')
@section('title', 'Edit Department')
@section('content')
<div style="max-width:600px;margin:0 auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h1 style="font-size:1.75rem;font-weight:700;">Edit Department</h1>
            <p style="color:var(--text-secondary);margin-top:4px;">{{ $department->name }}</p>
        </div>
        <a href="{{ route('departments.index') }}" class="btn btn-secondary">← Back</a>
    </div>
    <div class="card">
        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <form method="POST" action="{{ route('departments.update', $department) }}">
            @csrf @method('PUT')
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label">Code *</label>
                    <input type="text" name="code" class="form-input" value="{{ old('code', $department->code) }}" required maxlength="10">
                </div>
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-input" value="{{ old('name', $department->name) }}" required>
                </div>
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-input" rows="3">{{ old('description', $department->description) }}</textarea>
                </div>
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('departments.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<style>
.form-input { padding:10px 14px; border:1px solid var(--border); border-radius:8px; font-size:0.875rem; font-family:inherit; background:var(--surface); width:100%; }
.form-input:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
.form-label { font-size:0.875rem; font-weight:500; color:var(--text-primary); }
</style>
@endsection
