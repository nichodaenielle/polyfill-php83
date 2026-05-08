@extends('layouts.app')
@section('title', 'Users')
@push('page-hint')
<x-page-hint icon="🧑‍💼" dismiss-key="users-index">
    Manage all users in your organization. Use <strong>+ Add User</strong> to create an account directly, or <strong>Invite</strong> to send a join link via email.
    You cannot edit your own account here — use <a href="{{ route('profile.edit') }}">Profile</a> instead.
</x-page-hint>
@endpush
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Users</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">{{ $users->total() }} {{ $users->total() === 1 ? 'user' : 'users' }} in your organization</p>
    </div>
    <div style="display:flex;gap:8px;align-items:center;">
        <div id="bulkActionsContainer" style="display:none;">
            <select id="bulkActionSelect" class="btn btn-secondary btn-sm" style="padding:6px 10px;">
                <option value="">Bulk Actions</option>
                <option value="delete">Delete Selected</option>
                <option value="export">Export Selected</option>
            </select>
            <button type="button" id="applyBulkAction" class="btn btn-primary btn-sm">Apply</button>
        </div>
        <a href="{{ route('invite.create') }}" class="btn btn-secondary btn-sm">✉ Invite</a>
        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">+ Add User</a>
    </div>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    {{-- Toolbar --}}
    <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--border);flex-wrap:wrap;">
        <form method="GET" action="{{ route('users.index') }}" style="display:flex;gap:8px;flex:1;min-width:200px;flex-wrap:wrap;">
            @foreach(request()->except(['search','role','page']) as $k => $v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endforeach
            <div style="position:relative;flex:1;min-width:160px;">
                <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;pointer-events:none;">🔍</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email…"
                       style="width:100%;padding:7px 12px 7px 30px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                       onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
            </div>
            <select name="role" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;">
                <option value="">All Roles</option>
                @foreach(['admin','staff','instructor','student'] as $r)
                    <option value="{{ $r }}" {{ request('role') === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            @if(request('search') || request('role'))
                <a href="{{ route('users.index') }}" class="btn btn-ghost btn-sm">✕ Clear</a>
            @endif
        </form>
        <div style="margin-left:auto;">
            @include('layouts.per-page', ['perPage' => $users->perPage()])
        </div>
    </div>

    @if($users->isEmpty())
        <div class="empty-state" style="padding:48px 24px;">
            <div class="empty-state-icon">👤</div>
            <div class="empty-state-title">No users found</div>
            <div class="empty-state-description">Add users to your organization to get started.</div>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="width:40px;">
                            <input type="checkbox" id="selectAll" style="cursor:pointer;">
                        </th>
                        <th style="width:40px;"></th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td style="padding:8px 12px;">
                            @if($user->id !== auth()->id())
                            <input type="checkbox" class="user-checkbox" value="{{ $user->id }}" style="cursor:pointer;">
                            @endif
                        </td>
                        <td style="padding:8px 12px;"><x-avatar :user="$user" :size="28" /></td>
                        <td style="padding:8px 12px;font-size:0.82rem;font-weight:600;">
                            {{ $user->name }}
                            @if($user->id === auth()->id())
                                <span style="font-size:0.68rem;color:var(--text-muted);font-weight:400;"> (you)</span>
                            @endif
                        </td>
                        <td style="padding:8px 12px;font-size:0.78rem;color:var(--text-secondary);">{{ $user->email }}</td>
                        <td style="padding:8px 12px;">
                            <div style="display:flex;gap:4px;flex-wrap:wrap;">
                                @foreach($user->roles ?? [] as $role)
                                    <span class="badge badge-primary" style="font-size:0.65rem;">{{ ucfirst($role) }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td style="padding:8px 12px;">
                            <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}" style="font-size:0.65rem;">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="padding:8px 12px;font-size:0.75rem;color:var(--text-muted);">{{ $user->created_at->format('M d, Y') }}</td>
                        <td style="padding:8px 12px;white-space:nowrap;">
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                @if($user->id !== auth()->id())
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-secondary" style="padding:4px 10px;font-size:0.75rem;">Edit</a>
                                    <form method="POST" action="{{ route('users.destroy', $user) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" style="padding:4px 10px;font-size:0.75rem;"
                                            data-delete="Delete {{ $user->name }}? This cannot be undone.">Delete</button>
                                    </form>
                                @else
                                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-ghost" style="padding:4px 10px;font-size:0.75rem;">Edit Profile</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:flex-end;padding:12px 16px;border-top:1px solid var(--border);">
            {{ $users->withQueryString()->links() }}
        </div>
    @endif
</div>

<style>
.table th { padding:9px 12px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-secondary);background:var(--background);border-bottom:1px solid var(--border); }
.table tr:last-child td { border-bottom:none; }
.table tr:hover td { background:var(--background); }
</style>

<script>
// Bulk actions
(function() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.user-checkbox');
    const bulkContainer = document.getElementById('bulkActionsContainer');
    const bulkSelect = document.getElementById('bulkActionSelect');
    const applyBtn = document.getElementById('applyBulkAction');
    
    if (!selectAll) return;
    
    function updateBulkUI() {
        const selected = Array.from(checkboxes).filter(cb => cb.checked);
        if (selected.length > 0) {
            bulkContainer.style.display = 'flex';
            bulkContainer.style.gap = '8px';
        } else {
            bulkContainer.style.display = 'none';
        }
    }
    
    selectAll.addEventListener('change', function() {
        checkboxes.forEach(cb => cb.checked = this.checked);
        updateBulkUI();
    });
    
    checkboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            selectAll.checked = Array.from(checkboxes).every(c => c.checked);
            updateBulkUI();
        });
    });
    
    applyBtn.addEventListener('click', function() {
        const action = bulkSelect.value;
        const selected = Array.from(checkboxes).filter(cb => cb.checked).map(cb => cb.value);
        
        if (!action) {
            window.toast.show('Please select an action', 'warning');
            return;
        }
        
        if (selected.length === 0) {
            window.toast.show('Please select at least one user', 'warning');
            return;
        }
        
        if (action === 'delete') {
            window.modal.show({
                title: 'Delete Users',
                message: `Delete ${selected.length} user(s)? This cannot be undone.`,
                type: 'confirm',
                confirmText: 'Delete'
            }).then(confirmed => {
                if (!confirmed) return;
                
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("users.bulk-delete") }}';
                
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                form.appendChild(csrf);
                
                selected.forEach(id => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = id;
                    form.appendChild(input);
                });
                
                document.body.appendChild(form);
                form.submit();
            });
        } else if (action === 'export') {
            const ids = selected.join(',');
            window.location.href = '{{ route("users.bulk-export") }}?ids=' + ids;
        }
    });
})();
</script>
@endsection
