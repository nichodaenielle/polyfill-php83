@extends('layouts.superadmin')
@section('title', 'Edit Notification')
@section('content')

<div style="max-width:640px;margin:0 auto;">
    <div class="page-header">
        <div>
            <div class="page-header-title">Edit Notification</div>
            <div class="page-header-sub">Update notification details</div>
        </div>
        <a href="{{ route('superadmin.notifications') }}" class="btn btn-secondary">← Back</a>
    </div>

    @if($errors->any())
        <div class="error-box"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('superadmin.notifications.update', $notification) }}">
            @csrf
            @method('PUT')
            <div style="display:flex;flex-direction:column;gap:16px;">

                <div class="form-field">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-input" value="{{ old('title', $notification->title) }}" required placeholder="Notification title">
                </div>

                <div class="form-field">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-input" required>
                        <option value="info" {{ old('type', $notification->type) === 'info' ? 'selected' : '' }}>ℹ️ Info</option>
                        <option value="warning" {{ old('type', $notification->type) === 'warning' ? 'selected' : '' }}>⚠️ Warning</option>
                        <option value="maintenance" {{ old('type', $notification->type) === 'maintenance' ? 'selected' : '' }}>🔧 Maintenance</option>
                        <option value="update" {{ old('type', $notification->type) === 'update' ? 'selected' : '' }}>🚀 Update</option>
                    </select>
                </div>

                <div class="form-field">
                    <label class="form-label">Target Audience *</label>
                    @php
                        $selectedRoles = old('target_roles', $notification->target_roles ?? ['all']);
                        if (!is_array($selectedRoles)) {
                            $selectedRoles = is_string($selectedRoles) ? json_decode($selectedRoles, true) : [$notification->target_role ?? 'all'];
                        }
                        if (!$selectedRoles) $selectedRoles = ['all'];
                    @endphp
                    <select name="target_roles[]" class="form-input" multiple id="target-roles-select" style="height:auto;">
                        <option value="all"        {{ in_array('all', $selectedRoles) ? 'selected' : '' }}>👥 All Users</option>
                        <option value="superadmin" {{ in_array('superadmin', $selectedRoles) ? 'selected' : '' }}>🔐 Superadmins</option>
                        <option value="admin"      {{ in_array('admin', $selectedRoles) ? 'selected' : '' }}>👔 Administrators</option>
                        <option value="instructor" {{ in_array('instructor', $selectedRoles) ? 'selected' : '' }}>👨🏫 Instructors</option>
                        <option value="staff"      {{ in_array('staff', $selectedRoles) ? 'selected' : '' }}>👷 Staff</option>
                        <option value="student"    {{ in_array('student', $selectedRoles) ? 'selected' : '' }}>🎓 Students</option>
                    </select>
                    <small style="font-size:0.72rem;color:var(--text-muted);">Hold Ctrl/Cmd to select multiple roles. Select "All Users" to target everyone.</small>
                </div>

                <div class="form-field">
                    <label class="form-label">Message *</label>
                    <textarea name="body" class="form-input" rows="5" required placeholder="Notification message" style="resize:vertical;">{{ old('body', $notification->body) }}</textarea>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-field">
                        <label class="form-label">Schedule At</label>
                        <input type="datetime-local" name="scheduled_at" class="form-input" value="{{ old('scheduled_at', $notification->scheduled_at?->format('Y-m-d\TH:i')) }}">
                        <small style="font-size:0.72rem;color:var(--text-muted);">Leave blank to show immediately</small>
                    </div>
                    <div class="form-field">
                        <label class="form-label">Expires At</label>
                        <input type="datetime-local" name="expires_at" class="form-input" value="{{ old('expires_at', $notification->expires_at?->format('Y-m-d\TH:i')) }}">
                        <small style="font-size:0.72rem;color:var(--text-muted);">Leave blank to never expire</small>
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:4px;">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('superadmin.notifications') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
