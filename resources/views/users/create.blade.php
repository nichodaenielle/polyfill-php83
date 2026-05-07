@extends('layouts.app')
@section('title', 'Add User')
@section('content')

<div style="max-width:560px;margin:0 auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <div>
            <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Add User</h1>
            <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">Create a new user in your organization</p>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>

    <div class="card" style="padding:20px;">
        @if($errors->any())
        <div style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.25);border-radius:8px;padding:10px 14px;margin-bottom:16px;">
            <ul style="margin:0;padding-left:16px;font-size:0.8rem;color:var(--danger);">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div>
                    <label class="lbl">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="inp">
                </div>
                <div>
                    <label class="lbl">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="inp">
                </div>
                <div>
                    <label class="lbl">Password *</label>
                    <input type="password" name="password" class="inp" placeholder="Minimum 8 characters" required>
                </div>
                <div>
                    <label class="lbl">Confirm Password *</label>
                    <input type="password" name="password_confirmation" class="inp" required>
                </div>
                <div>
                    <label class="lbl">Role(s) *</label>
                    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:4px;">
                        @foreach($roles as $role)
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-size:0.82rem;">
                            <input type="checkbox" name="roles[]" value="{{ $role }}"
                                   {{ in_array($role, old('roles', [])) ? 'checked' : '' }}>
                            {{ ucfirst($role) }}
                        </label>
                        @endforeach
                    </div>
                </div>
                <div style="display:flex;gap:8px;margin-top:4px;">
                    <button type="submit" class="btn btn-primary btn-sm">Create User</button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
.lbl { font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px; }
.inp { width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.82rem;font-family:inherit;background:var(--surface);color:var(--text-primary);transition:border-color 0.15s; }
.inp:focus { outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
</style>
@endsection
