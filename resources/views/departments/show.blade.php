@extends('layouts.app')
@section('title', 'Department Details')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.75rem;font-weight:700;">{{ $department->name }}</h1>
        <p style="color:var(--text-secondary);margin-top:4px;"><span class="badge badge-primary">{{ $department->code }}</span></p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('departments.edit', $department) }}" class="btn btn-secondary">Edit</a>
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
            <a href="{{ route('subjects.create') }}?department_id={{ $department->id }}" class="btn btn-sm btn-primary">+ Add Subject</a>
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

    {{-- Teachers --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Teachers ({{ $department->teachers->count() }})</h3>
        </div>
        @forelse($department->teachers as $teacher)
            <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);">
                <div style="width:32px;height:32px;border-radius:50%;background:var(--accent);color:white;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:0.8rem;flex-shrink:0;">
                    {{ substr($teacher->name, 0, 1) }}
                </div>
                <div>
                    <div style="font-weight:500;font-size:0.875rem;">{{ $teacher->name }}</div>
                    <div style="font-size:0.75rem;color:var(--text-secondary);">{{ $teacher->email }}</div>
                </div>
            </div>
        @empty
            <p style="color:var(--text-muted);font-size:0.875rem;">No teachers assigned yet.</p>
        @endforelse
    </div>
</div>
@endsection
