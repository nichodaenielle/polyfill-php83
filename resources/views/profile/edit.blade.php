@extends(auth()->user()->is_superadmin ? 'layouts.superadmin' : 'layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div style="max-width:700px;margin:0 auto;">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h1 style="font-size:1.75rem;font-weight:700;">Edit Profile</h1>
            <p style="color:var(--text-secondary);margin-top:4px;">Update your account information</p>
        </div>
        <a href="{{ route('profile.show') }}" class="btn btn-secondary">← Back</a>
    </div>

    {{-- Profile Info Form --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header">
            <h3 class="card-title">Account Details</h3>
        </div>

        @if($errors->has('name') || $errors->has('email') || $errors->has('current_password'))
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">
                    @foreach($errors->only(['name','email','current_password']) as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Avatar Upload --}}
        <div style="display:flex;align-items:center;gap:20px;margin-bottom:24px;padding-bottom:24px;border-bottom:1px solid var(--border);">
            <x-avatar :user="$user" :size="80" />
            <div>
                <div style="font-weight:600;margin-bottom:4px;">Profile Photo</div>
                <div style="font-size:0.8rem;color:var(--text-secondary);margin-bottom:8px;">JPG, PNG, WEBP or GIF · Max 2 MB</div>
                @if($user->avatar_path)
                    <form method="POST" action="{{ route('profile.avatar.remove') }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Remove photo</button>
                    </form>
                @endif
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="name">Full Name *</label>
                    <input type="text" id="name" name="name" class="form-input"
                           value="{{ old('name', $user->name) }}" required>
                </div>
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="email">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-input"
                           value="{{ old('email', $user->email) }}" required>
                    <small style="font-size:0.75rem;color:var(--text-secondary);">Changing your email requires your current password.</small>
                </div>
                <div style="display:flex;flex-direction:column;gap:6px;" id="currentPasswordField">
                    <label class="form-label" for="current_password">Current Password <span id="pwRequired" style="display:none;">*</span></label>
                    <input type="password" id="current_password" name="current_password" class="form-input"
                           placeholder="Required only if changing email">
                    @error('current_password')
                        <span style="font-size:0.75rem;color:var(--danger);">{{ $message }}</span>
                    @enderror
                </div>
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label">Upload New Photo</label>
                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" class="form-input" style="padding:6px 10px;">
                    <small style="font-size:0.75rem;color:var(--text-secondary);">Leave blank to keep current photo</small>
                    @error('avatar')<span style="font-size:0.75rem;color:var(--danger);">{{ $message }}</span>@enderror
                </div>
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('profile.show') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Password Change Form --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Change Password</h3>
        </div>

        @if($errors->has('password') || $errors->has('password_confirmation'))
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">
                    @foreach($errors->only(['password','password_confirmation']) as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('profile.password') }}">
            @csrf
            @method('PUT')
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="current_password_pw">Current Password *</label>
                    <input type="password" id="current_password_pw" name="current_password" class="form-input" required>
                    @error('current_password')
                        <span style="font-size:0.75rem;color:var(--danger);">{{ $message }}</span>
                    @enderror
                </div>
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="password">New Password *</label>
                    <input type="password" id="password" name="password" class="form-input"
                           placeholder="Minimum 8 characters" required>
                    @error('password')
                        <span style="font-size:0.75rem;color:var(--danger);">{{ $message }}</span>
                    @enderror
                </div>
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="password_confirmation">Confirm New Password *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" required>
                </div>
                <div style="margin-top:8px;">
                    <button type="submit" class="btn btn-warning">Update Password</button>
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
    transition: border-color 0.2s;
    width: 100%;
}
.form-input:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
}
.form-label { font-size: 0.875rem; font-weight: 500; color: var(--text-primary); }
</style>

<script>
const emailInput    = document.getElementById('email');
const originalEmail = '{{ $user->email }}';
const pwField       = document.getElementById('currentPasswordField');

// Fix 3.8 — show field if there's already a server-side error on it
const hasError = {{ $errors->has('current_password') ? 'true' : 'false' }};
const emailChanged = document.getElementById('email').value !== originalEmail;
pwField.style.display = (hasError || emailChanged) ? 'flex' : 'none';

emailInput.addEventListener('input', function () {
    pwField.style.display = this.value !== originalEmail ? 'flex' : 'none';
});
</script>
@endsection
