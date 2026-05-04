@extends('layouts.superadmin')

@section('title', 'Tenants')

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.5rem;font-weight:700;">Tenants</h1>
        <p style="color:var(--text-secondary);margin-top:4px;">All registered organizations</p>
    </div>
    <a href="{{ route('superadmin.tenants.create') }}" class="btn btn-primary">+ New Tenant</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="{{ route('superadmin.tenants.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;">
        <input type="text" name="search" class="form-input" style="flex:1;min-width:200px;"
               placeholder="Search by name..." value="{{ request('search') }}">
        <select name="status" class="form-input" style="width:180px;">
            <option value="">All Statuses</option>
            <option value="active"               {{ request('status') === 'active'               ? 'selected' : '' }}>Active</option>
            <option value="pending_approval"      {{ request('status') === 'pending_approval'      ? 'selected' : '' }}>Pending Approval</option>
            <option value="pending_verification"  {{ request('status') === 'pending_verification'  ? 'selected' : '' }}>Pending Verification</option>
            <option value="rejected"              {{ request('status') === 'rejected'              ? 'selected' : '' }}>Rejected</option>
            <option value="suspended"             {{ request('status') === 'suspended'             ? 'selected' : '' }}>Suspended</option>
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
                        <th>Domain</th>
                        <th>Users</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tenants as $tenant)
                        <tr>
                            <td style="font-weight:500;">{{ $tenant->settings['org_name'] ?? $tenant->name }}</td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);font-family:monospace;">{{ $tenant->domain }}</td>
                            <td>{{ $tenant->users_count }}</td>
                            <td>
                                <span class="badge {{ $tenant->status === 'active' ? 'badge-success' : ($tenant->status === 'pending_approval' ? 'badge-warning' : ($tenant->status === 'pending_verification' ? 'badge-primary' : 'badge-danger')) }}">
                                    {{ ucfirst(str_replace('_', ' ', $tenant->status ?? ($tenant->is_active ? 'active' : 'suspended'))) }}
                                </span>
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);">{{ $tenant->created_at->format('M d, Y') }}</td>
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    <a href="{{ route('superadmin.tenants.edit', $tenant) }}" class="btn btn-sm btn-secondary">Edit</a>

                                    <form method="POST" action="{{ route('superadmin.tenants.toggle', $tenant) }}">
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
                                        <form method="POST" action="{{ route('superadmin.tenants.reject', $tenant) }}" id="reject-form-{{ $tenant->id }}">
                                            @csrf
                                            <input type="hidden" name="reason" id="reject-reason-{{ $tenant->id }}">
                                            <button type="button" class="btn btn-sm btn-danger"
                                                onclick="rejectTenant({{ $tenant->id }})">✕ Reject</button>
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
                                                data-delete="Delete tenant {{ $tenant->name }}? This cannot be undone.">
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
        <div style="margin-top:16px;">
            {{ $tenants->withQueryString()->links() }}
        </div>
    @endif
</div>


@endsection

@push('scripts')
<script>
function rejectTenant(id) {
    const reason = prompt('Rejection reason (optional):');
    if (reason === null) return;
    document.getElementById('reject-reason-' + id).value = reason;
    document.getElementById('reject-form-' + id).submit();
}
</script>
@endpush
