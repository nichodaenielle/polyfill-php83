@extends('layouts.app')

@section('title', 'Records')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-title">
                <h1>Records</h1>
                <p class="page-subtitle">Manage people and their identification</p>
            </div>
            <div class="page-actions">
                @if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []))
                <a href="{{ route('records.create') }}" class="btn btn-primary">
                    <span>+</span>
                    Create Record
                </a>
                @endif
            </div>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon primary">&#128101;</div>
                </div>
                <div class="stat-value">{{ $records->total() }}</div>
                <div class="stat-label">Total Records</div>
            </div>
        </div>

        <!-- Search -->
        <div class="card" style="margin-bottom: 24px;">
            <form method="GET" action="{{ route('records.index') }}" style="display: flex; gap: 12px;">
                <input type="text" name="search" class="form-input" style="flex: 1; padding: 10px 16px; border: 1px solid var(--border); border-radius: 8px; font-size: 0.875rem;" 
                       placeholder="Search by name, type, or ID number..." 
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-secondary">Search</button>
                @if(request('search'))
                    <a href="{{ route('records.index') }}" class="btn btn-ghost">Clear</a>
                @endif
            </form>
        </div>

        <!-- Records Table -->
        <div class="card">
            @if ($records->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">&#128203;</div>
                    <div class="empty-state-title">No records found</div>
                    <div class="empty-state-description">
                        @if(request('search'))
                            No records match your search. Try different keywords or <a href="{{ route('records.index') }}">clear the search</a>.
                        @else
                            When records are added, they will appear here for easy management.
                        @endif
                    </div>
                </div>
            @else
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>ID Number</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($records as $record)
                                <tr>
                                    <td>#{{ $record->id }}</td>
                                    <td style="font-weight: 500;">{{ $record->name }}</td>
                                    <td><span class="badge badge-primary">{{ ucfirst($record->type) }}</span></td>
                                    <td>
                                        @if($record->qr_code)
                                            <span class="id-badge">{{ $record->qr_code }}</span>
                                        @else
                                            <span style="color: var(--text-muted);">No ID</span>
                                        @endif
                                    </td>
                                    <td style="font-size: 0.8rem; color: var(--text-secondary);">{{ \Illuminate\Support\Carbon::parse($record->created_at)->format('M d, Y') }}</td>
                                    <td>
                                        <div style="display: flex; gap: 8px;">
                                            <a href="{{ route('records.show', $record->id) }}" class="btn btn-sm btn-ghost">View</a>
                                            <a href="{{ route('records.edit', $record->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:12px;">
                    @include('layouts.per-page', ['perPage' => $perPage])
                    {{ $records->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

<style>
.id-badge {
    display: inline-block;
    padding: 4px 8px;
    background: #f3f4f6;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    font-family: monospace;
    font-size: 0.875rem;
    color: #374151;
    font-weight: 500;
}

.id-badge:hover {
    background: #e5e7eb;
}
</style>
