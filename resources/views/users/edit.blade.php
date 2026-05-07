@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div style="max-width:700px;margin:0 auto;">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h1 style="font-size:1.75rem;font-weight:700;">Edit User</h1>
            <p style="color:var(--text-secondary);margin-top:4px;">{{ $user->name }}</p>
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

        <form method="POST" action="{{ route('users.update', $user) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div style="display:flex;flex-direction:column;gap:16px;">

                <div style="display:flex;align-items:center;gap:16px;padding-bottom:16px;border-bottom:1px solid var(--border);">
                    <x-avatar :user="$user" :size="56" />
                    <div>
                        <label class="form-label">Profile Photo</label>
                        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" class="form-input" style="padding:6px 10px;margin-top:6px;">
                        <small style="font-size:0.75rem;color:var(--text-secondary);">Leave blank to keep current · Max 2 MB</small>
                        @error('avatar')<span style="font-size:0.75rem;color:var(--danger);">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="name">Full Name *</label>
                    <input type="text" id="name" name="name" class="form-input"
                           value="{{ old('name', $user->name) }}" required>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="email">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-input"
                           value="{{ old('email', $user->email) }}" required>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="password">New Password</label>
                    <input type="password" id="password" name="password" class="form-input"
                           placeholder="Leave blank to keep current password">
                    @error('password')
                        <span style="font-size:0.75rem;color:var(--danger);">{{ $message }}</span>
                    @enderror
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="password_confirmation">Confirm New Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-input" placeholder="Leave blank to keep current password">
                </div>

                <div style="display:flex;flex-direction:column;gap:8px;">
                    <label class="form-label">Role(s) *</label>
                    <div style="display:flex;gap:16px;flex-wrap:wrap;">
                        @foreach($roles as $role)
                            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:0.875rem;">
                                <input type="checkbox" name="roles[]" value="{{ $role }}"
                                       {{ in_array($role, old('roles', $user->roles ?? [])) ? 'checked' : '' }}>
                                {{ ucfirst($role) }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:8px;">
                    <label class="form-label">Account Status</label>
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                               {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                               style="width:16px;height:16px;">
                        <span style="font-size:0.875rem;">Active — user can log in</span>
                    </label>
                </div>

                @if(isset($records) && $records->isNotEmpty())
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="linked_record_id">Linked Student Record</label>
                    <select id="linked_record_id" name="linked_record_id" class="form-input">
                        <option value="">— Not linked —</option>
                        @foreach($records as $record)
                            <option value="{{ $record->id }}"
                                {{ old('linked_record_id', $user->linked_record_id) == $record->id ? 'selected' : '' }}>
                                {{ $record->name }}{{ $record->qr_code ? ' · ' . $record->qr_code : '' }}
                            </option>
                        @endforeach
                    </select>
                    <small style="font-size:0.75rem;color:var(--text-secondary);">Links this user account to a student record for attendance tracking.</small>
                    @if($user->studentRecord)
                        <div style="font-size:0.75rem;color:var(--success);margin-top:2px;">✓ Currently linked to: <strong>{{ $user->studentRecord->name }}</strong></div>
                    @else
                        <div style="font-size:0.75rem;color:var(--danger);margin-top:2px;">✕ No record linked — student cannot track attendance.</div>
                    @endif
                </div>
                @endif

                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Danger zone --}}
    <div class="card" style="margin-top:20px;border-color:#fecaca;">
        <div class="card-header">
            <h3 class="card-title" style="color:var(--danger);">Danger Zone</h3>
        </div>
        <p style="font-size:0.875rem;color:var(--text-secondary);margin-bottom:16px;">
            Permanently delete this user. This action cannot be undone.
        </p>
        <form method="POST" action="{{ route('users.destroy', $user) }}">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger"
                data-delete="Permanently delete {{ $user->name }}? This cannot be undone.">
                Delete User
            </button>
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
@push('select2')
@if(isset($records) && $records->isNotEmpty())
<script>
$(function(){
    $('#linked_record_id').select2({
        placeholder: '— Not linked —',
        allowClear: true,
        width: '100%',
    });
});
</script>
@endif
@endpush
@endsection
