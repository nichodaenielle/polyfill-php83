@extends('layouts.superadmin')

@section('title', 'Tenants')

@section('content')

<div class="page-header">
    <div>
        <div class="page-header-title">Tenants</div>
        <div class="page-header-sub">All registered organizations</div>
    </div>
    <a href="{{ route('superadmin.tenants.create') }}" class="btn btn-primary">+ New Tenant</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="{{ route('superadmin.tenants.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;">
        <input type="text" name="search" class="form-input" style="flex:1;min-width:180px;"
               placeholder="Search by name..." value="{{ request('search') }}">
        <select name="status" class="form-input" style="width:180px;">
            <option value="">All Statuses</option>
            <option value="active"              {{ request('status') === 'active'              ? 'selected' : '' }}>Active</option>
            <option value="pending_approval"    {{ request('status') === 'pending_approval'    ? 'selected' : '' }}>Pending Approval</option>
            <option value="pending_verification"{{ request('status') === 'pending_verification'? 'selected' : '' }}>Pending Verification</option>
            <option value="rejected"            {{ request('status') === 'rejected'            ? 'selected' : '' }}>Rejected</option>
            <option value="suspended"           {{ request('status') === 'suspended'           ? 'selected' : '' }}>Suspended</option>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
        @if(request('search') || request('status'))
            <a href="{{ route('superadmin.tenants.index') }}" class="btn btn-ghost">Clear</a>
        @endif
    </form>
</div>

<div class="card">
    @if($tenants->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">🏢</div>
            <div class="empty-state-title">No tenants found</div>
            <div class="empty-state-description">Create the first tenant to get started.</div>
        </div>
    @else
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Organization</th>
                        <th>Users</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tenants as $tenant)
                        @php
                            $s = $tenant->status ?? ($tenant->is_active ? 'active' : 'suspended');
                            $cls = $s === 'active' ? 'badge-success' : ($s === 'pending_approval' ? 'badge-warning' : ($s === 'pending_verification' ? 'badge-primary' : 'badge-danger'));
                        @endphp
                        <tr>
                            <td>
                                <div style="font-weight:500;">{{ $tenant->settings['org_name'] ?? $tenant->name }}</div>
                                <div style="font-size:0.75rem;color:var(--text-muted);font-family:monospace;">{{ $tenant->domain }}</div>
                            </td>
                            <td>{{ $tenant->users_count }}</td>
                            <td><span class="badge {{ $cls }}">{{ ucfirst(str_replace('_',' ',$s)) }}</span></td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);">{{ $tenant->created_at->format('M d, Y') }}</td>
                            <td>
                                <div style="display:flex;gap:5px;flex-wrap:wrap;">
                                    <a href="{{ route('superadmin.tenants.show', $tenant) }}" class="btn btn-sm btn-secondary">View</a>
                                    <a href="{{ route('superadmin.tenants.edit', $tenant) }}" class="btn btn-sm btn-ghost">Edit</a>

                                    <form method="POST" action="{{ route('superadmin.tenants.toggle', $tenant) }}"
                                          data-confirm="{{ $tenant->is_active ? 'Suspend tenant '.$tenant->name.'?' : 'Activate tenant '.$tenant->name.'?' }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $tenant->is_active ? 'btn-warning' : 'btn-success' }}">
                                            {{ $tenant->is_active ? 'Suspend' : 'Activate' }}
                                        </button>
                                    </form>

                                    @if($tenant->status === 'pending_approval')
                                        <form method="POST" action="{{ route('superadmin.tenants.approve', $tenant) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">✓ Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('superadmin.tenants.reject', $tenant) }}" id="idx-reject-{{ $tenant->id }}">
                                            @csrf
                                            <input type="hidden" name="reason">
                                            <button type="button" class="btn btn-sm btn-danger" onclick="openRejectModal('idx-reject-{{ $tenant->id }}')">✕ Reject</button>
                                        </form>
                                    @endif

                                    @if($tenant->users_count > 0)
                                        <form method="POST" action="{{ route('superadmin.impersonate', $tenant) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-ghost">Impersonate</button>
                                        </form>
                                    @endif

                                    @if($tenant->users_count === 0)
                                        <form method="POST" action="{{ route('superadmin.tenants.destroy', $tenant) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                data-delete="Permanently delete tenant {{ $tenant->name }}? This cannot be undone.">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top:16px;">{{ $tenants->withQueryString()->links() }}</div>
    @endif
</div>

@endsection
