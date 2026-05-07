@extends('layouts.app')
@section('title', 'Add Department')
@section('content')

<div style="max-width:520px;margin:0 auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <div>
            <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Add Department</h1>
        </div>
        <a href="{{ route('departments.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>

    <div class="card" style="padding:20px;">
        @if($errors->any())
        <div style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.25);border-radius:8px;padding:10px 14px;margin-bottom:16px;">
            <ul style="margin:0;padding-left:16px;font-size:0.8rem;color:var(--danger);">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('departments.store') }}">
            @csrf
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div>
                    <label class="lbl">Code * <span style="font-weight:400;color:var(--text-muted);">(max 10 chars, auto-uppercased)</span></label>
                    <input type="text" name="code" value="{{ old('code') }}" required maxlength="10" class="inp" placeholder="e.g. CS, MATH">
                </div>
                <div>
                    <label class="lbl">Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="inp" placeholder="e.g. Computer Science">
                </div>
                <div>
                    <label class="lbl">Description</label>
                    <textarea name="description" rows="2" class="inp" style="resize:vertical;" placeholder="Optional">{{ old('description') }}</textarea>
                </div>
                <div style="display:flex;gap:8px;margin-top:4px;">
                    <button type="submit" class="btn btn-primary btn-sm">Create Department</button>
                    <a href="{{ route('departments.index') }}" class="btn btn-secondary btn-sm">Cancel</a>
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
@endsection
