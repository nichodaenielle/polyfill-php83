@extends('layouts.superadmin')

@section('title', 'New Tenant')

@section('content')
<div style="max-width:680px;margin:0 auto;">

    <div class="page-header">
        <div>
            <div class="page-header-title">New Tenant</div>
            <div class="page-header-sub">Create a new organization and its first admin account</div>
        </div>
        <a href="{{ route('superadmin.tenants.index') }}" class="btn btn-secondary">← Back</a>
    </div>

    @if($errors->any())
        <div class="error-box"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('superadmin.tenants.store') }}">
            @csrf
            <div style="display:flex;flex-direction:column;gap:16px;">

                <div class="form-field">
                    <label class="form-label">Organization Name *</label>
                    <input type="text" name="org_name" class="form-input"
                           value="{{ old('org_name') }}" placeholder="e.g. Springfield High School" required>
                </div>

                <hr style="border:none;border-top:1px solid var(--border);">
                <p style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);">First Admin Account</p>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-field">
                        <label class="form-label">Admin Name *</label>
                        <input type="text" name="admin_name" class="form-input"
                               value="{{ old('admin_name') }}" placeholder="Full name" required>
                    </div>
                    <div class="form-field">
                        <label class="form-label">Admin Email *</label>
                        <input type="email" name="admin_email" class="form-input"
                               value="{{ old('admin_email') }}" placeholder="admin@org.com" required>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-field">
                        <label class="form-label">Password *</label>
                        <input type="password" name="admin_password" class="form-input" placeholder="Min 8 characters" required>
                    </div>
                    <div class="form-field">
                        <label class="form-label">Confirm Password *</label>
                        <input type="password" name="admin_password_confirmation" class="form-input" required>
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:4px;">
                    <button type="submit" class="btn btn-primary">Create Tenant</button>
                    <a href="{{ route('superadmin.tenants.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
