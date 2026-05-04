@extends('layouts.app')
@section('title', 'Subject Details')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.75rem;font-weight:700;">{{ $subject->name }}</h1>
        <p style="color:var(--text-secondary);margin-top:4px;">
            <span class="badge badge-primary">{{ $subject->code }}</span>
            &nbsp;{{ $subject->department->name ?? '' }}
            &nbsp;· {{ $subject->credits }} credits
            @if($subject->semester) &nbsp;· {{ $subject->semester }} @endif
        </p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-secondary">Edit</a>
        <a href="{{ route('subjects.index') }}" class="btn btn-ghost">← Back</a>
    </div>
</div>

<div class="grid grid-cols-2">
    {{-- Teachers --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Teachers ({{ $subject->teachers->count() }})</h3>
        </div>
        @forelse($subject->teachers as $teacher)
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
            <p style="color:var(--text-muted);font-size:0.875rem;">No teachers assigned.</p>
        @endforelse
    </div>

    {{-- Enrolled Students --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Enrolled Students ({{ $subject->studentAssignments->count() }})</h3>
            <a href="{{ route('enrollments.create') }}?subject_id={{ $subject->id }}" class="btn btn-sm btn-primary">+ Enroll</a>
        </div>
        @forelse($subject->studentAssignments as $assignment)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);">
                <div>
                    <div style="font-weight:500;font-size:0.875rem;">{{ $assignment->studentRecord->name ?? 'Unknown' }}</div>
                    <div style="font-size:0.75rem;color:var(--text-secondary);">{{ $assignment->studentRecord->qr_code ?? '' }}</div>
                </div>
                <span class="badge {{ $assignment->status === 'enrolled' ? 'badge-success' : ($assignment->status === 'completed' ? 'badge-primary' : 'badge-danger') }}">
                    {{ ucfirst($assignment->status) }}
                </span>
            </div>
        @empty
            <p style="color:var(--text-muted);font-size:0.875rem;">No students enrolled yet.</p>
        @endforelse
    </div>
</div>
@endsection
