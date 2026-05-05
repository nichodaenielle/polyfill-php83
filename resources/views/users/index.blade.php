@extends('layouts.app')

@section('title', 'Users')

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.75rem;font-weight:700;">Users</h1>
        <p style="color:var(--text-secondary);margin-top:4px;">Manage users in your organization</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">+ Add User</a>
</div>

{{-- Filters --}}
<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="{{ route('users.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;">
        <input type="text" name="search" class="form-input" style="flex:1;min-width:200px;"
               placeholder="Search by name or email..." value="{{ request('search') }}">
        <select name="role" class="form-input" style="width:160px;">
            <option value="">All Roles</option>
            @foreach(['admin','staff','teacher','student'] as $r)
                <option value="{{ $r }}" {{ request('role') === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
        @if(request('search') || request('role'))
            <a href="{{ route('users.index') }}" class="btn btn-ghost">Clear</a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="card">
    @if($users->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">👤</div>
            <div class="empty-state-title">No users found</div>
            <div class="empty-state-description">Add users to your organization to get started.</div>
        </div>
    @else
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td style="width:48px;"><x-avatar :user="$user" :size="32" /></td>
                            <td style="font-weight:500;">
                                {{ $user->name }}
                                @if($user->id === auth()->id())
                                    <span style="font-size:0.7rem;color:var(--text-muted);margin-left:4px;">(you)</span>
                                @endif
                            </td>
                            <td style="color:var(--text-secondary);">{{ $user->email }}</td>
                            <td>
                                <div style="display:flex;gap:4px;flex-wrap:wrap;">
                                    @foreach($user->roles ?? [] as $role)
                                        <span class="badge badge-primary">{{ ucfirst($role) }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>
                            <td>
                                <div style="display:flex;gap:8px;">
                                    @if($user->id !== auth()->id())
                                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-secondary">Edit</a>
                                        <form method="POST" action="{{ route('users.destroy', $user) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                data-delete="Delete {{ $user->name }}? This cannot be undone.">
                                                Delete
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-ghost">Edit Profile</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:12px;">
            @include('layouts.per-page', ['perPage' => $users->perPage()])
            {{ $users->withQueryString()->links() }}
        </div>
    @endif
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
</style>

@endsection
