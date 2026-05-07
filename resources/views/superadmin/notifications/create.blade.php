@extends('layouts.superadmin')
@section('title', 'New Notification')
@section('content')

<div style="max-width:640px;margin:0 auto;">
    <div class="page-header">
        <div>
            <div class="page-header-title">New Notification</div>
            <div class="page-header-sub">Broadcast a message to all users</div>
        </div>
        <a href="{{ route('superadmin.notifications') }}" class="btn btn-secondary">← Back</a>
    </div>

    @if($errors->any())
        <div class="error-box"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('superadmin.notifications.store') }}">
            @csrf
            <div style="display:flex;flex-direction:column;gap:16px;">

                <div class="form-field">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-input" value="{{ old('title') }}"
                           placeholder="e.g. Scheduled Maintenance on May 15" required>
                </div>

                <div class="form-field">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-input" required>
                        <option value="info"        {{ old('type','info') === 'info'        ? 'selected' : '' }}>ℹ️ Info</option>
                        <option value="warning"     {{ old('type') === 'warning'     ? 'selected' : '' }}>⚠️ Warning</option>
                        <option value="maintenance" {{ old('type') === 'maintenance' ? 'selected' : '' }}>🔧 Maintenance</option>
                        <option value="update"      {{ old('type') === 'update'      ? 'selected' : '' }}>🚀 Update</option>
                    </select>
                </div>

                <div class="form-field">
                    <label class="form-label">Target Audience *</label>
                    <select name="target_roles[]" class="form-input" multiple id="target-roles-select" style="height:auto;">
                        <option value="all"        {{ in_array('all', old('target_roles', ['all'])) ? 'selected' : '' }}>👥 All Users</option>
                        <option value="superadmin" {{ in_array('superadmin', old('target_roles', [])) ? 'selected' : '' }}>🔐 Superadmins</option>
                        <option value="admin"      {{ in_array('admin', old('target_roles', [])) ? 'selected' : '' }}>👔 Administrators</option>
                        <option value="instructor" {{ in_array('instructor', old('target_roles', [])) ? 'selected' : '' }}>👨‍🏫 Instructors</option>
                        <option value="staff"      {{ in_array('staff', old('target_roles', [])) ? 'selected' : '' }}>👷 Staff</option>
                        <option value="student"    {{ in_array('student', old('target_roles', [])) ? 'selected' : '' }}>🎓 Students</option>
                    </select>
                    <small style="font-size:0.72rem;color:var(--text-muted);">Hold Ctrl/Cmd to select multiple roles. Select "All Users" to target everyone.</small>
                </div>

                <div class="form-field">
                    <label class="form-label">Message *</label>
                    <textarea name="body" class="form-input" rows="5"
                              placeholder="Describe the notification in detail..." required style="resize:vertical;">{{ old('body') }}</textarea>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-field">
                        <label class="form-label">Schedule At</label>
                        <input type="datetime-local" name="scheduled_at" class="form-input" value="{{ old('scheduled_at') }}">
                        <small style="font-size:0.72rem;color:var(--text-muted);">Leave blank to show immediately</small>
                    </div>
                    <div class="form-field">
                        <label class="form-label">Expires At</label>
                        <input type="datetime-local" name="expires_at" class="form-input" value="{{ old('expires_at') }}">
                        <small style="font-size:0.72rem;color:var(--text-muted);">Leave blank to never expire</small>
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:4px;">
                    <button type="submit" class="btn btn-primary">🔔 Publish Notification</button>
                    <a href="{{ route('superadmin.notifications') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
