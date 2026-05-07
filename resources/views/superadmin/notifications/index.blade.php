@extends('layouts.superadmin')
@section('title', 'Platform Notifications')
@section('content')

<div class="page-header">
    <div>
        <div class="page-header-title">Platform Notifications</div>
        <div class="page-header-sub">Broadcast messages to users</div>
    </div>
    <a href="{{ route('superadmin.notifications.create') }}" class="btn btn-primary">+ New Notification</a>
</div>

<div class="card">
    @if($notifications->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">🔔</div>
            <div class="empty-state-title">No notifications yet</div>
            <div class="empty-state-description">Create a notification to broadcast a message to users.</div>
        </div>
    @else
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Notification</th>
                        <th>Audience</th>
                        <th>Status</th>
                        <th>Schedule</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($notifications as $n)
                    @php
                        $isScheduled = $n->scheduled_at && $n->scheduled_at > now();
                        $isExpired = $n->expires_at && $n->expires_at <= now();
                        $isVisible = $n->active && !$isScheduled && !$isExpired;
                    @endphp
                    <tr style="opacity:{{ $isExpired ? '0.5' : '1' }};">
                        <td>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <span style="font-size:1.2rem;flex-shrink:0;">{{ $n->typeIcon() }}</span>
                                <div style="flex:1;min-width:0;">
                                    <div style="font-weight:600;font-size:0.875rem;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $n->title }}</div>
                                    <div style="font-size:0.72rem;color:var(--text-muted);margin-top:2px;max-width:320px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $n->body }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @php
                                $roleLabels = [
                                    'all' => 'All Users',
                                    'superadmin' => 'Superadmin',
                                    'admin' => 'Admin',
                                    'instructor' => 'Instructor',
                                    'staff' => 'Staff',
                                    'student' => 'Student',
                                ];
                                $targetRoles = $n->target_roles ?? ['all'];
                                if (!is_array($targetRoles)) $targetRoles = [$n->target_role ?? 'all'];
                                $displayRoles = array_map(fn($r) => $roleLabels[$r] ?? ucfirst($r), $targetRoles);
                            @endphp
                            <span style="font-size:0.75rem;color:var(--text-secondary);">{{ implode(', ', $displayRoles) }}</span>
                        </td>
                        <td>
                            @if($isScheduled)
                                <span class="badge" style="background:rgba(245,158,11,0.1);color:#f59e0b;font-size:0.65rem;padding:3px 7px;">Scheduled</span>
                            @elseif($isExpired)
                                <span class="badge" style="background:rgba(239,68,68,0.1);color:#ef4444;font-size:0.65rem;padding:3px 7px;">Expired</span>
                            @elseif($isVisible)
                                <span class="badge badge-success" style="font-size:0.65rem;padding:3px 7px;">Live</span>
                            @else
                                <span class="badge badge-danger" style="font-size:0.65rem;padding:3px 7px;">Inactive</span>
                            @endif
                        </td>
                        <td style="font-size:0.75rem;color:var(--text-secondary);">
                            <div>{{ $n->scheduled_at?->format('M d, H:i') ?? 'Now' }}</div>
                            @if($n->expires_at)
                                <div style="font-size:0.7rem;color:var(--text-muted);">Exp: {{ $n->expires_at->format('M d') }}</div>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:4px;flex-wrap:wrap;">
                                <a href="{{ route('superadmin.notifications.edit', $n) }}" class="btn btn-sm" style="background:#3b82f6;color:white;border:none;padding:5px 10px;font-size:0.72rem;">Edit</a>
                                <button onclick="testNotification({{ $n->id }})" class="btn btn-sm" style="background:#10b981;color:white;border:none;padding:5px 10px;font-size:0.72rem;">Test</button>
                                <form method="POST" action="{{ route('superadmin.notifications.toggle', $n) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm" style="background:{{ $n->active ? '#f59e0b' : '#10b981' }};color:white;border:none;padding:5px 10px;font-size:0.72rem;">{{ $n->active ? 'Pause' : 'Activate' }}</button>
                                </form>
                                <form method="POST" action="{{ route('superadmin.notifications.destroy', $n) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="background:#ef4444;color:white;border:none;padding:5px 10px;font-size:0.72rem;"
                                        data-delete="Delete notification &quot;{{ $n->title }}&quot;?">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top:16px;">{{ $notifications->links() }}</div>
    @endif
</div>

@endsection

@push('scripts')
<script>
function testNotification(notificationId) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    
    fetch('/notifications/' + notificationId + '/preview', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success && data.notification) {
            if (window._notificationToasts && window._notificationToasts.show) {
                window._notificationToasts.show(data.notification);
            } else {
                alert('✅ Test notification displayed!');
            }
        } else {
            alert('❌ Failed to preview notification.');
        }
    })
    .catch(err => {
        console.error(err);
        alert('❌ Error: ' + err.message);
    });
}
</script>
@endpush
