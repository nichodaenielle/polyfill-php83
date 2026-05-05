@extends('layouts.app')
@section('title', 'Departments')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.75rem;font-weight:700;">Departments</h1>
        <p style="color:var(--text-secondary);margin-top:4px;">Manage academic departments and their structure</p>
    </div>
    @if(in_array('admin', auth()->user()->roles ?? []))
    <a href="{{ route('departments.create') }}" class="btn btn-primary">+ Add Department</a>
    @endif
</div>

<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="{{ route('departments.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;">
        <input type="text" name="search" class="form-input" style="flex:1;min-width:200px;"
               placeholder="Search by name or code..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-secondary">Search</button>
        @if(request('search'))
            <a href="{{ route('departments.index') }}" class="btn btn-ghost">Clear</a>
        @endif
    </form>
</div>

<div class="card">
    @if($departments->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">🏛️</div>
            <div class="empty-state-title">No departments yet</div>
            <div class="empty-state-description">Create your first department to start organizing subjects and teachers.</div>
        </div>
    @else
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Teachers</th>
                        <th>Subjects</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($departments as $dept)
                        <tr>
                            <td><span class="badge badge-primary">{{ $dept->code }}</span></td>
                            <td style="font-weight:500;">{{ $dept->name }}</td>
                            <td style="color:var(--text-secondary);font-size:0.8rem;">{{ $dept->description ? mb_strimwidth($dept->description, 0, 60, '…') : '—' }}</td>
                            <td>{{ $dept->teachers_count }}</td>
                            <td>{{ $dept->subjects_count }}</td>
                            <td>
                                <div style="display:flex;gap:8px;">
                                    <a href="{{ route('departments.show', $dept) }}" class="btn btn-sm btn-ghost">View</a>
                                    @if(in_array('admin', auth()->user()->roles ?? []))
                                    <a href="{{ route('departments.edit', $dept) }}" class="btn btn-sm btn-secondary">Edit</a>
                                    <form method="POST" action="{{ route('departments.destroy', $dept) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            data-delete="Delete department {{ $dept->name }}?">Delete</button>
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
            {{ $departments->withQueryString()->links() }}
        </div>
    @endif
</div>

<style>
.form-input { padding:10px 14px; border:1px solid var(--border); border-radius:8px; font-size:0.875rem; font-family:inherit; background:var(--surface); width:100%; }
.form-input:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
</style>
@endsection
