@extends('layouts.app')
@section('title', 'Department Details')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.75rem;font-weight:700;">{{ $department->name }}</h1>
        <p style="color:var(--text-secondary);margin-top:4px;"><span class="badge badge-primary">{{ $department->code }}</span></p>
    </div>
    <div style="display:flex;gap:8px;">
        @if(in_array('admin', auth()->user()->roles ?? []))
        <a href="{{ route('departments.edit', $department) }}" class="btn btn-secondary">Edit</a>
        @endif
        <a href="{{ route('departments.index') }}" class="btn btn-ghost">← Back</a>
    </div>
</div>

@if($department->description)
<div class="card" style="margin-bottom:20px;">
    <p style="color:var(--text-secondary);font-size:0.875rem;">{{ $department->description }}</p>
</div>
@endif

<div class="grid grid-cols-2">
    {{-- Subjects --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Subjects ({{ $department->subjects->count() }})</h3>
            @if(in_array('admin', auth()->user()->roles ?? []))
            <a href="{{ route('subjects.create') }}?department_id={{ $department->id }}" class="btn btn-sm btn-primary">+ Add Subject</a>
            @endif
        </div>
        @forelse($department->subjects as $subject)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);">
                <div>
                    <div style="font-weight:500;font-size:0.875rem;">{{ $subject->name }}</div>
                    <div style="font-size:0.75rem;color:var(--text-secondary);">{{ $subject->code }} · {{ $subject->credits }} credits{{ $subject->semester ? ' · ' . $subject->semester : '' }}</div>
                </div>
                <a href="{{ route('subjects.show', $subject) }}" class="btn btn-sm btn-ghost">View</a>
            </div>
        @empty
            <p style="color:var(--text-muted);font-size:0.875rem;">No subjects yet.</p>
        @endforelse
    </div>

    {{-- Instructors --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Instructors ({{ $department->instructors->count() }})</h3>
        </div>
        @forelse($department->instructors as $instructor)
            <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);">
                <div style="width:32px;height:32px;border-radius:50%;background:var(--accent);color:white;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:0.8rem;flex-shrink:0;">
                    {{ substr($instructor->name, 0, 1) }}
                </div>
                <div style="flex:1;">
                    <div style="font-weight:500;font-size:0.875rem;">{{ $instructor->name }}</div>
                    <div style="font-size:0.75rem;color:var(--text-secondary);">{{ $instructor->email }}</div>
                </div>
                @if(in_array('admin', auth()->user()->roles ?? []))
                <form method="POST" action="{{ route('departments.remove-instructor', [$department, $instructor]) }}"
                      data-confirm="Remove {{ $instructor->name }} from this department?">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                </form>
                @endif
            </div>
        @empty
            <p style="color:var(--text-muted);font-size:0.875rem;">No instructors assigned yet.</p>
        @endforelse

        @if(in_array('admin', auth()->user()->roles ?? []) && $availableTeachers->isNotEmpty())
        <form method="POST" action="{{ route('departments.assign-instructor', $department) }}" style="display:flex;gap:8px;margin-top:16px;padding-top:16px;border-top:1px solid var(--border);">
            @csrf
            <select name="instructor_id" class="form-input" style="flex:1;" required data-select2 data-placeholder="Assign an instructor...">
                <option value="">Assign an instructor...</option>
                @foreach($availableTeachers as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Assign</button>
        </form>
        @endif
    </div>
</div>
<style>
.form-input { padding:10px 14px; border:1px solid var(--border); border-radius:8px; font-size:0.875rem; font-family:inherit; background:var(--surface); width:100%; }
</style>
@endsection
