@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Audit Logs</h3>
            <p class="card-subtitle">{{ $auditLogs->total() }} total entries</p>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('audit-logs') }}" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;align-items:flex-end;">
        <div style="flex:1;min-width:180px;">
            <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Search User</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="User name…"
                   style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
        </div>
        <div style="min-width:130px;">
            <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Action</label>
            <select name="action" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                <option value="">All actions</option>
                <option value="create" {{ request('action') === 'create' ? 'selected' : '' }}>Create</option>
                <option value="update" {{ request('action') === 'update' ? 'selected' : '' }}>Update</option>
                <option value="delete" {{ request('action') === 'delete' ? 'selected' : '' }}>Delete</option>
            </select>
        </div>
        <div style="min-width:150px;">
            <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Table</label>
            <select name="table_name" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                <option value="">All tables</option>
                @foreach($tables as $t)
                    <option value="{{ $t }}" {{ request('table_name') === $t ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $t)) }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex;gap:8px;align-items:flex-end;">
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if(request('search') || request('action') || request('table_name'))
                <a href="{{ route('audit-logs') }}" class="btn btn-ghost">Clear</a>
            @endif
        </div>
    </form>

    @if ($auditLogs->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">🔍</div>
            <div class="empty-state-title">No audit logs found</div>
            <div class="empty-state-description">Actions will appear here as users create, update, or delete records.</div>
        </div>
    @else
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Table</th>
                        <th>Record</th>
                        <th>IP</th>
                        <th>When</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($auditLogs as $log)
                    @php
                        $actionColors = ['create' => 'badge-success', 'update' => 'badge-warning', 'delete' => 'badge-danger'];
                    @endphp
                    <tr>
                        <td style="color:var(--text-muted);font-size:0.8rem;">#{{ $log->id }}</td>
                        <td style="font-weight:500;">{{ $log->user_name ?? 'Unknown' }}</td>
                        <td><span class="badge {{ $actionColors[$log->action] ?? 'badge-primary' }}">{{ ucfirst($log->action) }}</span></td>
                        <td style="font-size:0.875rem;">{{ ucfirst(str_replace('_', ' ', $log->table_name)) }}</td>
                        <td style="font-size:0.875rem;color:var(--text-secondary);">#{{ $log->record_id }}</td>
                        <td style="font-size:0.75rem;color:var(--text-muted);">{{ $log->ip_address ?? '—' }}</td>
                        <td style="font-size:0.8rem;color:var(--text-secondary);">{{ \Carbon\Carbon::parse($log->created_at)->format('M d, Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:12px;">
            @include('layouts.per-page', ['perPage' => $perPage])
            {{ $auditLogs->links() }}
        </div>
    @endif
</div>
@endsection
