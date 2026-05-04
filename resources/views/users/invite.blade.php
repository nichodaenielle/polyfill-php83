@extends('layouts.app')

@section('title', 'Invite User')

@section('content')
<div style="max-width:800px;margin:0 auto;">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h1 style="font-size:1.75rem;font-weight:700;">Invite User</h1>
            <p style="color:var(--text-secondary);margin-top:4px;">Send an invite link to join your organization</p>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">← Back to Users</a>
    </div>

    {{-- Generate Invite Form --}}
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <h3 class="card-title">Generate Invite Link</h3>
        </div>

        @if(session('success'))
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <div style="font-weight:600;margin-bottom:8px;">✓ {{ session('success') }}</div>
                @if(session('invite_url'))
                    <div style="font-size:0.875rem;margin-bottom:8px;">Share this link with the invitee (expires in 48 hours):</div>
                    <div style="display:flex;gap:8px;align-items:center;">
                        <input type="text" id="inviteUrl" value="{{ session('invite_url') }}" readonly
                               style="flex:1;padding:8px 12px;border:1px solid #bbf7d0;border-radius:6px;font-size:0.8rem;font-family:monospace;background:#dcfce7;">
                        <button onclick="navigator.clipboard.writeText('{{ session('invite_url') }}');this.textContent='Copied!';"
                                class="btn btn-sm btn-success">Copy</button>
                    </div>
                @endif
            </div>
        @endif

        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('invite.store') }}">
            @csrf
            <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                <div style="display:flex;flex-direction:column;gap:6px;flex:2;min-width:200px;">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-input"
                           value="{{ old('email') }}" placeholder="invitee@example.com" required>
                </div>
                <div style="display:flex;flex-direction:column;gap:6px;width:160px;">
                    <label class="form-label">Role *</label>
                    <select name="role" class="form-input" required>
                        <option value="">Select role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role }}" {{ old('role') === $role ? 'selected' : '' }}>
                                {{ ucfirst($role) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-bottom:1px;">Generate Link</button>
            </div>
        </form>
    </div>

    {{-- Recent Invites --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent Invites</h3>
            <span style="font-size:0.8rem;color:var(--text-secondary);">Last 20</span>
        </div>

        @if($invites->isEmpty())
            <div class="empty-state" style="padding:24px;">
                <div class="empty-state-icon">✉️</div>
                <div class="empty-state-title">No invites yet</div>
                <div class="empty-state-description">Generated invite links will appear here.</div>
            </div>
        @else
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Expires</th>
                            <th>Link</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invites as $invite)
                            @php
                                $status = $invite->isUsed() ? 'used' : ($invite->isExpired() ? 'expired' : 'pending');
                                $badgeClass = $status === 'used' ? 'badge-success' : ($status === 'expired' ? 'badge-danger' : 'badge-warning');
                            @endphp
                            <tr>
                                <td>{{ $invite->email }}</td>
                                <td><span class="badge badge-primary">{{ ucfirst($invite->role) }}</span></td>
                                <td><span class="badge {{ $badgeClass }}">{{ ucfirst($status) }}</span></td>
                                <td style="font-size:0.8rem;color:var(--text-secondary);">
                                    {{ $invite->expires_at->format('M d, Y H:i') }}
                                </td>
                                <td>
                                    @if($status === 'pending')
                                        <button onclick="navigator.clipboard.writeText('{{ route('invite.join', $invite->token) }}');this.textContent='Copied!';"
                                                class="btn btn-sm btn-ghost">Copy Link</button>
                                    @else
                                        <span style="font-size:0.8rem;color:var(--text-muted);">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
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
