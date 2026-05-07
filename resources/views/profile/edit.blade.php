@extends(auth()->user()->is_superadmin ? 'layouts.superadmin' : 'layouts.app')
@section('title', 'Edit Profile')
@push('page-hint')
<x-page-hint icon="👤" dismiss-key="profile-edit">
    Update your name, email, or profile photo here. Changing your <strong>email</strong> requires your current password.
    Use the separate <strong>Change Password</strong> section below to update your password.
</x-page-hint>
@endpush
@section('content')

<div style="max-width:640px;margin:0 auto;">

    {{-- Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <div>
            <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Edit Profile</h1>
            <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">Update your account information</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>

    {{-- Account Details --}}
    <div class="card" style="padding:20px;margin-bottom:14px;">
        <div style="font-size:0.8rem;font-weight:700;color:var(--text-primary);margin-bottom:16px;padding-bottom:10px;border-bottom:1px solid var(--border);">Account Details</div>

        @if($errors->hasAny(['name','email','current_password']))
        <div style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.25);border-radius:8px;padding:10px 14px;margin-bottom:16px;">
            <ul style="margin:0;padding-left:16px;font-size:0.8rem;color:var(--danger);">
                @foreach($errors->only(['name','email','current_password']) as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        {{-- Avatar --}}
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:18px;padding-bottom:18px;border-bottom:1px solid var(--border);">
            <x-avatar :user="$user" :size="64" />
            <div>
                <div style="font-size:0.82rem;font-weight:600;margin-bottom:3px;">Profile Photo</div>
                <div style="font-size:0.72rem;color:var(--text-secondary);margin-bottom:6px;">JPG, PNG, WEBP or GIF · Max 2 MB</div>
                @if($user->avatar_path)
                <form method="POST" action="{{ route('profile.avatar.remove') }}" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" style="font-size:0.72rem;padding:4px 10px;">Remove</button>
                </form>
                @endif
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div style="display:flex;flex-direction:column;gap:12px;">

                <div>
                    <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="pf-input">
                </div>

                <div>
                    <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Email Address *</label>
                    <input type="email" id="pf-email" name="email" value="{{ old('email', $user->email) }}" required class="pf-input">
                    <div style="font-size:0.7rem;color:var(--text-muted);margin-top:3px;">Changing email requires your current password.</div>
                </div>

                <div id="pf-pw-field" style="{{ ($errors->has('current_password') || old('email',$user->email)!==$user->email) ? '' : 'display:none;' }}">
                    <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Current Password</label>
                    <input type="password" name="current_password" class="pf-input" placeholder="Required when changing email">
                    @error('current_password')<div style="font-size:0.7rem;color:var(--danger);margin-top:3px;">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Upload New Photo</label>
                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" class="pf-input" style="padding:5px 10px;">
                    @error('avatar')<div style="font-size:0.7rem;color:var(--danger);margin-top:3px;">{{ $message }}</div>@enderror
                </div>

                <div style="display:flex;gap:8px;margin-top:4px;">
                    <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                    <a href="{{ route('profile.show') }}" class="btn btn-secondary btn-sm">Cancel</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Change Password --}}
    <div class="card" style="padding:20px;">
        <div style="font-size:0.8rem;font-weight:700;color:var(--text-primary);margin-bottom:16px;padding-bottom:10px;border-bottom:1px solid var(--border);">Change Password</div>

        @if($errors->hasAny(['password','password_confirmation']))
        <div style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.25);border-radius:8px;padding:10px 14px;margin-bottom:16px;">
            <ul style="margin:0;padding-left:16px;font-size:0.8rem;color:var(--danger);">
                @foreach($errors->only(['password','password_confirmation']) as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('profile.password') }}">
            @csrf @method('PUT')
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div>
                    <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Current Password *</label>
                    <input type="password" name="current_password" required class="pf-input">
                    @error('current_password')<div style="font-size:0.7rem;color:var(--danger);margin-top:3px;">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">New Password *</label>
                    <input type="password" name="password" required class="pf-input" placeholder="Minimum 8 characters">
                    @error('password')<div style="font-size:0.7rem;color:var(--danger);margin-top:3px;">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Confirm New Password *</label>
                    <input type="password" name="password_confirmation" required class="pf-input">
                </div>
                <div style="margin-top:4px;">
                    <button type="submit" class="btn btn-warning btn-sm">Update Password</button>
                </div>
            </div>
        </form>
    </div>

</div>

<style>
.pf-input {
    width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:7px;
    font-size:0.82rem;font-family:inherit;background:var(--surface);color:var(--text-primary);
    transition:border-color 0.15s;
}
.pf-input:focus { outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
</style>

<script>
const pfEmail = document.getElementById('pf-email');
const pfPwField = document.getElementById('pf-pw-field');
const origEmail = '{{ $user->email }}';
pfEmail.addEventListener('input', function() {
    pfPwField.style.display = this.value !== origEmail ? '' : 'none';
});
</script>
@endsection
