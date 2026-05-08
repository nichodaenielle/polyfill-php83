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
        @if(in_array('admin', auth()->user()->roles ?? []))
        <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-secondary">Edit</a>
        @endif
        <a href="{{ route('subjects.index') }}" class="btn btn-ghost">&#x2190; Back</a>
    </div>
</div>

<div class="grid grid-cols-2">
    {{-- Instructors --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Instructors ({{ $subject->instructors->count() }})</h3>
        </div>
        @forelse($subject->instructors as $instructor)
            <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);">
                <div style="width:32px;height:32px;border-radius:50%;background:var(--accent);color:white;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:0.8rem;flex-shrink:0;">
                    {{ substr($instructor->name, 0, 1) }}
                </div>
                <div style="flex:1;">
                    <div style="font-weight:500;font-size:0.875rem;">{{ $instructor->name }}</div>
                    <div style="font-size:0.75rem;color:var(--text-secondary);">{{ $instructor->email }}</div>
                </div>
                @if(in_array('admin', auth()->user()->roles ?? []))
                <form method="POST" action="{{ route('subjects.remove-instructor', [$subject, $instructor]) }}"
                      data-confirm="Remove {{ $instructor->name }} from this subject?">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                </form>
                @endif
            </div>
        @empty
            <p style="color:var(--text-muted);font-size:0.875rem;">No instructors assigned.</p>
        @endforelse

        @if(in_array('admin', auth()->user()->roles ?? []) && isset($availableInstructors) && $availableInstructors->isNotEmpty())
        <form method="POST" action="{{ route('subjects.assign-instructor', $subject) }}" style="display:flex;gap:8px;margin-top:16px;padding-top:16px;border-top:1px solid var(--border);">
            @csrf
            <select name="instructor_id" class="form-input select2-search" required data-select2 data-placeholder="Assign an instructor...">
                <option value="">Assign an instructor...</option>
                @foreach($availableInstructors as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Assign</button>
        </form>
        @endif
    </div>

    {{-- Enrolled Students --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Enrolled Students ({{ $subject->studentAssignments->count() }})</h3>
            @if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []))
            <a href="{{ route('enrollments.create') }}?subject_id={{ $subject->id }}" class="btn btn-sm btn-primary">+ Enroll</a>
            @endif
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
<style>
.form-input { padding:10px 14px; border:1px solid var(--border); border-radius:8px; font-size:0.875rem; font-family:inherit; background:var(--surface); width:100%; }
</style>
@endsection
