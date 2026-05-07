@extends('layouts.superadmin')

@section('title', 'Dashboard')

@section('content')

@if($stats['pending_approval'] > 0)
<div style="background:#fef9c3;border:1px solid #fde68a;border-radius:12px;padding:12px 20px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:8px;font-size:0.875rem;color:#92400e;font-weight:600;">
        ⏳ {{ $stats['pending_approval'] }} organization{{ $stats['pending_approval'] > 1 ? 's' : '' }} pending approval
    </div>
    <a href="{{ route('superadmin.approvals') }}" class="btn btn-sm btn-warning">Review Now →</a>
</div>
@endif

<div style="margin-bottom:20px;">
    <div style="font-size:1.5rem;font-weight:700;">Dashboard</div>
    <p style="color:var(--text-secondary);margin-top:2px;font-size:0.875rem;">Platform-wide overview</p>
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
        <div class="stat-header"><div class="stat-icon primary">👥</div></div>
        <div class="stat-value">{{ $stats['total_users'] }}</div>
        <div class="stat-label">Total Users</div>
    </div>
</div>

@if($pending_tenants->isNotEmpty())
<div class="card" style="border-left:4px solid var(--warning);">
    <div class="card-header">
        <div>
            <h3 class="card-title">Pending Approval</h3>
            <p class="card-subtitle">Organizations awaiting review</p>
        </div>
        <a href="{{ route('superadmin.approvals') }}" class="btn btn-ghost btn-sm">View All →</a>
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
                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                <form method="POST" action="{{ route('superadmin.tenants.approve', $tenant) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">✓ Approve</button>
                                </form>
                                <form method="POST" action="{{ route('superadmin.tenants.reject', $tenant) }}" id="dash-reject-{{ $tenant->id }}">
                                    @csrf
                                    <input type="hidden" name="reason">
                                    <button type="button" class="btn btn-sm btn-danger" onclick="openRejectModal('dash-reject-{{ $tenant->id }}')">✕ Reject</button>
                                </form>
                                <a href="{{ route('superadmin.tenants.show', $tenant) }}" class="btn btn-sm btn-secondary">Details</a>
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
                            @php
                                $s = $tenant->status ?? ($tenant->is_active ? 'active' : 'suspended');
                                $cls = $s === 'active' ? 'badge-success' : ($s === 'pending_approval' ? 'badge-warning' : ($s === 'pending_verification' ? 'badge-primary' : 'badge-danger'));
                            @endphp
                            <span class="badge {{ $cls }}">{{ ucfirst(str_replace('_',' ',$s)) }}</span>
                        </td>
                        <td style="font-size:0.8rem;color:var(--text-secondary);">{{ $tenant->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('superadmin.tenants.show', $tenant) }}" class="btn btn-sm btn-secondary">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:24px;">No tenants yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="border-color:#fecaca;margin-top:8px;">
    <div class="card-header">
        <div>
            <h3 class="card-title" style="color:var(--danger);">Danger Zone</h3>
            <p class="card-subtitle">Irreversible platform-wide actions</p>
        </div>
    </div>
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div style="font-size:0.875rem;color:var(--text-secondary);max-width:520px;">
            <strong style="color:var(--danger);">Purge all test data</strong> — permanently deletes every tenant, user (except superadmin accounts), record, event, attendance, report, audit log, and all related data. The platform will be left in a clean state ready for production.
        </div>
        <form method="POST" action="{{ route('superadmin.purge') }}"
              data-confirm="PURGE ALL DATA? This will permanently delete every tenant, user, record, event, attendance entry, report and audit log. Superadmin accounts are kept. This CANNOT be undone.">
            @csrf
            <button type="submit" class="btn btn-danger">🗑 Purge All Test Data</button>
        </form>
    </div>
</div>

@endsection
