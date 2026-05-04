@extends('layouts.app')

@section('title', 'Add User')

@section('content')
<div style="max-width:700px;margin:0 auto;">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h1 style="font-size:1.75rem;font-weight:700;">Add User</h1>
            <p style="color:var(--text-secondary);margin-top:4px;">Create a new user in your organization</p>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">← Back</a>
    </div>

    <div class="card">
        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div style="display:flex;flex-direction:column;gap:16px;">

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="name">Full Name *</label>
                    <input type="text" id="name" name="name" class="form-input"
                           value="{{ old('name') }}" required>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="email">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-input"
                           value="{{ old('email') }}" required>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="password">Password *</label>
                    <input type="password" id="password" name="password" class="form-input"
                           placeholder="Minimum 8 characters" required>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="password_confirmation">Confirm Password *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-input" required>
                </div>

                <div style="display:flex;flex-direction:column;gap:8px;">
                    <label class="form-label">Role(s) *</label>
                    <div style="display:flex;gap:16px;flex-wrap:wrap;">
                        @foreach($roles as $role)
                            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:0.875rem;">
                                <input type="checkbox" name="roles[]" value="{{ $role }}"
                                       {{ in_array($role, old('roles', [])) ? 'checked' : '' }}>
                                {{ ucfirst($role) }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Create User</button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
.form-input {
    padding: 10px 14px;
    border: 1px solid var(--border);
    border-radius: 8px;
    font-size: 0.875rem;
    font-family: inherit;
    background: var(--surface);
    width: 100%;
}
.form-input:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
}
.form-label { font-size: 0.875rem; font-weight: 500; color: var(--text-primary); }
</style>
@endsection
