@extends('layouts.app')
@section('title', 'Add Subject')
@section('content')

<div style="max-width:600px;margin:0 auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <div>
            <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Add Subject</h1>
        </div>
        <a href="{{ route('subjects.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>

    <div class="card" style="padding:20px;">
        @if($errors->any())
        <div style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.25);border-radius:8px;padding:10px 14px;margin-bottom:16px;">
            <ul style="margin:0;padding-left:16px;font-size:0.8rem;color:var(--danger);">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('subjects.store') }}">
            @csrf
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div>
                        <label class="lbl">Department *</label>
                        <select name="department_id" required class="inp">
                            <option value="">Select department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id', request('department_id')) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="lbl">Subject Code *</label>
                        <input type="text" name="code" value="{{ old('code') }}" required maxlength="20" class="inp" placeholder="e.g. CS101">
                    </div>
                    <div style="grid-column:span 2;">
                        <label class="lbl">Subject Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="inp" placeholder="e.g. Introduction to Algorithms">
                    </div>
                    <div>
                        <label class="lbl">Credits</label>
                        <input type="number" name="credits" value="{{ old('credits', 3) }}" min="0" max="10" step="0.5" class="inp">
                    </div>
                    <div>
                        <label class="lbl">Semester</label>
                        <input type="text" name="semester" value="{{ old('semester') }}" class="inp" placeholder="e.g. Fall 2024">
                    </div>
                </div>

                @if($teachers->isNotEmpty())
                <div>
                    <label class="lbl">Assign Teachers</label>
                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:4px;">
                        @foreach($teachers as $teacher)
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-size:0.8rem;padding:5px 10px;border:1px solid var(--border);border-radius:6px;background:var(--background);">
                            <input type="checkbox" name="teacher_ids[]" value="{{ $teacher->id }}"
                                   {{ in_array($teacher->id, old('teacher_ids', [])) ? 'checked' : '' }}>
                            {{ $teacher->name }}
                        </label>
                        @endforeach
                    </div>
                </div>
                @else
                <p style="font-size:0.78rem;color:var(--text-muted);">No teachers found. Add users with the teacher role first.</p>
                @endif

                <div style="display:flex;gap:8px;padding-top:8px;border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary btn-sm">Create Subject</button>
                    <a href="{{ route('subjects.index') }}" class="btn btn-secondary btn-sm">Cancel</a>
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
