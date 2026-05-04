@extends('layouts.superadmin')

@section('title', 'Superadmin Dashboard')

@section('content')

@if($stats['pending_approval'] > 0)
<div style="background:#fef9c3;border:1px solid #fde68a;border-radius:12px;padding:14px 20px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;">
    <div style="display:flex;align-items:center;gap:10px;font-size:0.9rem;color:#92400e;font-weight:600;">
        ⏳ {{ $stats['pending_approval'] }} organization{{ $stats['pending_approval'] > 1 ? 's' : '' }} pending approval
    </div>
    <a href="{{ route('superadmin.tenants.index') }}?status=pending_approval" class="btn btn-sm btn-warning">Review Now →</a>
</div>
@endif

<div style="margin-bottom:24px;">
    <div class="page-header-title">Superadmin Dashboard</div>
    <p style="color:var(--text-secondary);margin-top:4px;">Platform-wide overview</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon primary">🏢</div></div>
        <div class="stat-value">{{ $stats['total_tenants'] }}</div>
        <div class="stat-label">Total Tenants</div>
    </div>
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon success">✓</div></div>
        <div class="stat-value">{{ $stats['active_tenants'] }}</div>
        <div class="stat-label">Active Tenants</div>
    </div>
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon warning">⏳</div></div>
        <div class="stat-value">{{ $stats['pending_approval'] }}</div>
        <div class="stat-label">Pending Approval</div>
    </div>
    <div class="stat-card">
        <div class="stat-header"><div class="stat-icon warning">👥</div></div>
        <div class="stat-value">{{ $stats['total_users'] }}</div>
        <div class="stat-label">Total Users</div>
    </div>
</div>

@if($pending_tenants->isNotEmpty())
<div class="card" style="margin-bottom:20px;border-left:4px solid #f59e0b;">
    <div class="card-header">
        <div>
            <h3 class="card-title">Pending Approval</h3>
            <p class="card-subtitle">Organizations awaiting review</p>
        </div>
    </div>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Organization</th>
                    <th>Admin Email</th>
                    <th>Verified</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pending_tenants as $tenant)
                    @php $admin = $tenant->users->first(); @endphp
                    <tr>
                        <td style="font-weight:500;">{{ $tenant->settings['org_name'] ?? $tenant->name }}</td>
                        <td style="font-size:0.85rem;color:var(--text-secondary);">{{ $admin?->email ?? '—' }}</td>
                        <td style="font-size:0.8rem;color:var(--text-secondary);">{{ $tenant->email_verified_at?->format('M d, Y') ?? '—' }}</td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <form method="POST" action="{{ route('superadmin.tenants.approve', $tenant) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">✓ Approve</button>
                                </form>
                                <form method="POST" action="{{ route('superadmin.tenants.reject', $tenant) }}" id="dash-reject-{{ $tenant->id }}">
                                    @csrf
                                    <input type="hidden" name="reason" id="dash-reject-reason-{{ $tenant->id }}">
                                    <button type="button" class="btn btn-sm btn-danger"
                                        onclick="dashReject({{ $tenant->id }})">✕ Reject</button>
                                </form>
                                <a href="{{ route('superadmin.tenants.edit', $tenant) }}" class="btn btn-sm btn-secondary">Details</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Recent Tenants</h3>
            <p class="card-subtitle">Latest registered organizations</p>
        </div>
        <a href="{{ route('superadmin.tenants.index') }}" class="btn btn-ghost btn-sm">View All →</a>
    </div>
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
                @forelse($recent_tenants as $tenant)
                    <tr>
                        <td style="font-weight:500;">{{ $tenant->settings['org_name'] ?? $tenant->name }}</td>
                        <td>{{ $tenant->users_count }}</td>
                        <td>
                            <span class="badge {{ $tenant->status === 'active' ? 'badge-success' : ($tenant->status === 'pending_approval' ? 'badge-warning' : ($tenant->status === 'pending_verification' ? 'badge-primary' : 'badge-danger')) }}">
                                {{ ucfirst(str_replace('_', ' ', $tenant->status ?? ($tenant->is_active ? 'active' : 'suspended'))) }}
                            </span>
                        </td>
                        <td style="font-size:0.8rem;color:var(--text-secondary);">{{ $tenant->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('superadmin.tenants.edit', $tenant) }}" class="btn btn-sm btn-secondary">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:24px;">No tenants yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
function dashReject(id) {
    const reason = prompt('Rejection reason (optional):');
    if (reason === null) return;
    document.getElementById('dash-reject-reason-' + id).value = reason;
    document.getElementById('dash-reject-' + id).submit();
}
</script>
@endpush
