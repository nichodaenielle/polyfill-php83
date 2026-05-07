@extends('layouts.superadmin')

@section('title', 'Edit Tenant')

@section('content')
<div style="max-width:700px;margin:0 auto;">

    <div class="page-header">
        <div>
            <div class="page-header-title">Edit Tenant</div>
            <div class="page-header-sub">{{ $tenant->settings['org_name'] ?? $tenant->name }}</div>
        </div>
        <a href="{{ route('superadmin.tenants.index') }}" class="btn btn-secondary">← Back</a>
    </div>

    @if($errors->any())
        <div class="error-box"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    {{-- Organization Details --}}
    <div class="card">
        <div class="card-header"><h3 class="card-title">Organization Details</h3></div>
        <form method="POST" action="{{ route('superadmin.tenants.update', $tenant) }}">
            @csrf @method('PUT')
            <div style="display:flex;flex-direction:column;gap:16px;">

                <div class="form-field">
                    <label class="form-label">Organization Name *</label>
                    <input type="text" name="org_name" class="form-input"
                           value="{{ old('org_name', $tenant->settings['org_name'] ?? $tenant->name) }}" required>
                </div>

                <div class="form-field">
                    <label class="form-label">Status</label>
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                               {{ old('is_active', $tenant->is_active) ? 'checked' : '' }}
                               style="width:16px;height:16px;accent-color:var(--accent);">
                        <span style="font-size:0.875rem;">Active — users of this tenant can log in</span>
                    </label>
                </div>

                <div style="padding:12px 16px;background:var(--background);border-radius:8px;border:1px solid var(--border);font-size:0.875rem;">
                    <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:8px;">Tenant Info</div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:4px;">
                        <div><span style="color:var(--text-secondary);">Domain:</span> <code style="font-size:0.8rem;">{{ $tenant->domain }}</code></div>
                        <div><span style="color:var(--text-secondary);">Users:</span> {{ $tenant->users()->count() }}</div>
                        <div><span style="color:var(--text-secondary);">Created:</span> {{ $tenant->created_at->format('M d, Y') }}</div>
                        <div><span style="color:var(--text-secondary);">Status:</span>
                            @php $s = $tenant->status ?? ($tenant->is_active ? 'active' : 'suspended'); @endphp
                            <span class="badge {{ $s === 'active' ? 'badge-success' : ($s === 'pending_approval' ? 'badge-warning' : ($s === 'pending_verification' ? 'badge-primary' : 'badge-danger')) }}">
                                {{ ucfirst(str_replace('_',' ',$s)) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:4px;">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('superadmin.tenants.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Registration Review --}}
    @if(in_array($tenant->status, ['pending_verification', 'pending_approval', 'rejected']))
    <div class="card" style="border-left:4px solid {{ $tenant->status === 'pending_approval' ? 'var(--warning)' : ($tenant->status === 'rejected' ? 'var(--danger)' : 'var(--text-muted)') }};">
        <div class="card-header">
            <h3 class="card-title">Registration Review</h3>
            <span class="badge {{ $tenant->status === 'pending_approval' ? 'badge-warning' : ($tenant->status === 'rejected' ? 'badge-danger' : 'badge-primary') }}">
                {{ ucfirst(str_replace('_',' ',$tenant->status)) }}
            </span>
        </div>
        <div style="display:flex;flex-direction:column;gap:12px;font-size:0.875rem;">
            <div style="display:flex;gap:24px;flex-wrap:wrap;">
                <div><span style="color:var(--text-secondary);">Email Verified:</span>
                    <strong>{{ $tenant->email_verified_at ? $tenant->email_verified_at->format('M d, Y H:i') : 'Not yet' }}</strong>
                </div>
                <div><span style="color:var(--text-secondary);">Registered:</span>
                    <strong>{{ $tenant->created_at->format('M d, Y H:i') }}</strong>
                </div>
            </div>
            @if($tenant->registration_notes)
            <div style="background:#fef9c3;border:1px solid #fde68a;border-radius:8px;padding:12px 14px;color:#92400e;">
                <strong>Message from registrant:</strong><br>{{ $tenant->registration_notes }}
            </div>
            @endif
            @if($tenant->status === 'pending_approval')
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <form method="POST" action="{{ route('superadmin.tenants.approve', $tenant) }}">
                    @csrf
                    <button type="submit" class="btn btn-success">✓ Approve & Activate</button>
                </form>
                <form method="POST" action="{{ route('superadmin.tenants.reject', $tenant) }}" id="edit-reject-form">
                    @csrf
                    <input type="hidden" name="reason">
                    <button type="button" class="btn btn-danger" onclick="openRejectModal('edit-reject-form')">✕ Reject</button>
                </form>
            </div>
            @elseif($tenant->status === 'rejected')
            <form method="POST" action="{{ route('superadmin.tenants.approve', $tenant) }}">
                @csrf
                <button type="submit" class="btn btn-success">↩ Reconsider & Approve</button>
            </form>
            @endif
        </div>
    </div>
    @endif

    {{-- Quick Actions --}}
    <div class="card">
        <div class="card-header"><h3 class="card-title">Quick Actions</h3></div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <form method="POST" action="{{ route('superadmin.tenants.toggle', $tenant) }}"
                  data-confirm="{{ $tenant->is_active ? 'Suspend tenant '.$tenant->name.'?' : 'Activate tenant '.$tenant->name.'?' }}">
                @csrf
                <button type="submit" class="btn {{ $tenant->is_active ? 'btn-warning' : 'btn-success' }}">
                    {{ $tenant->is_active ? '⏸ Suspend Tenant' : '▶ Activate Tenant' }}
                </button>
            </form>
            @if($tenant->users()->count() > 0)
                <form method="POST" action="{{ route('superadmin.impersonate', $tenant) }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary">👤 Impersonate Admin</button>
                </form>
            @endif
        </div>
    </div>

    {{-- Danger Zone --}}
    @if($tenant->users()->count() === 0)
    <div class="card" style="border-color:#fecaca;">
        <div class="card-header"><h3 class="card-title" style="color:var(--danger);">Danger Zone</h3></div>
        <p style="font-size:0.875rem;color:var(--text-secondary);margin-bottom:16px;">
            Permanently delete this tenant. Only possible when the tenant has no users.
        </p>
        <form method="POST" action="{{ route('superadmin.tenants.destroy', $tenant) }}">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger"
                data-delete="Permanently delete tenant {{ $tenant->name }}? This cannot be undone.">
                Delete Tenant
            </button>
        </form>
    </div>
    @endif

</div>
@endsection
