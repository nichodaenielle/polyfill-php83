@extends('layouts.app')
@section('title', 'Subjects')
@push('page-hint')
<x-page-hint icon="📖" dismiss-key="subjects-index">
    Subjects belong to departments and can have instructors assigned to them.
    Enrolling students in a subject lets you auto-populate expected attendees when creating events.
    @if(in_array('admin', auth()->user()->roles ?? []))
        Click a subject to manage its instructor assignments and enrolled students.
    @endif
</x-page-hint>
@endpush
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Subjects</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">Manage subjects and instructor assignments</p>
    </div>
    @if(in_array('admin', auth()->user()->roles ?? []))
    <a href="{{ route('subjects.create') }}" class="btn btn-primary btn-sm">+ Add Subject</a>
    @endif
</div>

<div class="card" style="padding:0;overflow:hidden;">
    <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--border);flex-wrap:wrap;">
        <form method="GET" action="{{ route('subjects.index') }}" style="display:flex;gap:8px;flex:1;min-width:200px;flex-wrap:wrap;">
            <div style="position:relative;flex:1;min-width:140px;">
                <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;pointer-events:none;">🔍</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or code…"
                       style="width:100%;padding:7px 12px 7px 30px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                       onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
            </div>
            <select name="department_id" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;min-width:160px;">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            @if(request('search') || request('department_id'))
                <a href="{{ route('subjects.index') }}" class="btn btn-ghost btn-sm">✕ Clear</a>
            @endif
        </form>
        <div style="margin-left:auto;">
            @include('layouts.per-page', ['perPage' => $perPage])
        </div>
    </div>

    @if($subjects->isEmpty())
        <div class="empty-state" style="padding:48px 24px;">
            <div class="empty-state-icon">📚</div>
            <div class="empty-state-title">No subjects yet</div>
            <div class="empty-state-description">Add subjects to departments to start managing enrollments.</div>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr><th>Code</th><th>Name</th><th>Department</th><th>Credits</th><th>Semester</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach($subjects as $subject)
                    <tr>
                        <td><span class="badge badge-primary" style="font-size:0.65rem;">{{ $subject->code }}</span></td>
                        <td style="font-weight:600;font-size:0.82rem;">{{ $subject->name }}</td>
                        <td style="font-size:0.78rem;color:var(--text-secondary);">{{ $subject->department->name ?? '—' }}</td>
                        <td style="font-size:0.8rem;">{{ $subject->credits }}</td>
                        <td style="font-size:0.78rem;color:var(--text-muted);">{{ $subject->semester ?? '—' }}</td>
                        <td style="white-space:nowrap;">
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                <a href="{{ route('subjects.show', $subject) }}" class="btn btn-sm btn-ghost" style="padding:4px 10px;font-size:0.75rem;">View</a>
                                @if(in_array('admin', auth()->user()->roles ?? []))
                                <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-sm btn-secondary" style="padding:4px 10px;font-size:0.75rem;">Edit</a>
                                <form method="POST" action="{{ route('subjects.destroy', $subject) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" style="padding:4px 10px;font-size:0.75rem;"
                                        data-delete="Delete subject {{ $subject->name }}?">Delete</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:flex-end;padding:12px 16px;border-top:1px solid var(--border);">
            {{ $subjects->withQueryString()->links() }}
        </div>
    @endif
</div>

<style>
.table th { padding:9px 12px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-secondary);background:var(--background);border-bottom:1px solid var(--border); }
.table td { padding:9px 12px;border-bottom:1px solid var(--border);vertical-align:middle; }
.table tr:last-child td { border-bottom:none; }
.table tr:hover td { background:var(--background); }
</style>
@endsection
