@extends('layouts.app')
@section('title', 'Subjects')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.75rem;font-weight:700;">Subjects</h1>
        <p style="color:var(--text-secondary);margin-top:4px;">Manage subjects and teacher assignments</p>
    </div>
    @if(in_array('admin', auth()->user()->roles ?? []))
    <a href="{{ route('subjects.create') }}" class="btn btn-primary">+ Add Subject</a>
    @endif
</div>

<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="{{ route('subjects.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;">
        <input type="text" name="search" class="form-input" style="flex:1;min-width:200px;"
               placeholder="Search by name or code..." value="{{ request('search') }}">
        <select name="department_id" class="form-input" style="width:200px;">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
        @if(request('search') || request('department_id'))
            <a href="{{ route('subjects.index') }}" class="btn btn-ghost">Clear</a>
        @endif
    </form>
</div>

<div class="card">
    @if($subjects->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">📚</div>
            <div class="empty-state-title">No subjects yet</div>
            <div class="empty-state-description">Add subjects to departments to start managing enrollments.</div>
        </div>
    @else
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th><th>Name</th><th>Department</th><th>Credits</th><th>Semester</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subjects as $subject)
                        <tr>
                            <td><span class="badge badge-primary">{{ $subject->code }}</span></td>
                            <td style="font-weight:500;">{{ $subject->name }}</td>
                            <td style="color:var(--text-secondary);">{{ $subject->department->name ?? '—' }}</td>
                            <td>{{ $subject->credits }}</td>
                            <td>{{ $subject->semester ?? '—' }}</td>
                            <td>
                                <div style="display:flex;gap:8px;">
                                    <a href="{{ route('subjects.show', $subject) }}" class="btn btn-sm btn-ghost">View</a>
                                    @if(in_array('admin', auth()->user()->roles ?? []))
                                    <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-sm btn-secondary">Edit</a>
                                    <form method="POST" action="{{ route('subjects.destroy', $subject) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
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
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:12px;">
            @include('layouts.per-page', ['perPage' => $perPage])
            {{ $subjects->withQueryString()->links() }}
        </div>
    @endif
</div>
<style>
.form-input { padding:10px 14px; border:1px solid var(--border); border-radius:8px; font-size:0.875rem; font-family:inherit; background:var(--surface); }
.form-input:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
</style>
@endsection
