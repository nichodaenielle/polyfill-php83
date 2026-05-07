@extends('layouts.app')
@section('title', 'Notification History')
@section('content')

<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.5rem;font-weight:700;margin:0;">Notification History</h1>
        <p style="color:var(--text-secondary);margin:4px 0 0;font-size:0.875rem;">View all platform notifications</p>
    </div>
</div>

<div class="card">
    @if($notifications->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">🔔</div>
            <div class="empty-state-title">No notifications</div>
            <div class="empty-state-description">You're all caught up! There are no active notifications at this time.</div>
        </div>
    @else
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Message</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($notifications as $notif)
                    @php
                        $isRead = $notif->reads->contains('user_id', auth()->id());
                    @endphp
                    <tr style="background:{{ $isRead ? 'transparent' : 'rgba(var(--accent-rgb),0.04)' }};">
                        <td>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <span style="font-size:1rem;flex-shrink:0;">{{ $notif->typeIcon() }}</span>
                                <div style="flex:1;min-width:0;">
                                    <div style="font-weight:500;font-size:0.875rem;color:var(--text-primary);">{{ $notif->title }}</div>
                                    <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden;">{{ $notif->body }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-primary" style="text-transform:capitalize;font-size:0.7rem;">{{ $notif->type }}</span>
                        </td>
                        <td>
                            @if($isRead)
                                <span class="badge badge-success">Read</span>
                            @else
                                <span class="badge badge-primary">Unread</span>
                            @endif
                        </td>
                        <td style="font-size:0.8rem;color:var(--text-secondary);">
                            {{ $notif->created_at->format('M d, Y') }}
                        </td>
                        <td>
                            <button onclick="viewNotification({{ $notif->id }}, {{ json_encode($notif->title) }}, {{ json_encode($notif->body) }}, '{{ $notif->typeIcon() }}', '{{ $notif->typeColor() }}')" class="btn btn-sm btn-primary" style="padding:6px 12px;font-size:0.75rem;">
                                View
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top:16px;">
            {{ $notifications->links() }}
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
function viewNotification(id, title, body, icon, color) {
    var modal = document.createElement('div');
    modal.style.cssText = 'position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;z-index:10002;padding:20px;';
    modal.onclick = function(e) { if (e.target === modal) { modal.remove(); document.body.style.overflow = ''; } };
    var content = document.createElement('div');
    content.style.cssText = 'background:var(--surface);border-radius:16px;max-width:500px;width:100%;max-height:80vh;overflow-y:auto;box-shadow:0 24px 48px rgba(0,0,0,0.18);';
    content.innerHTML = `
        <div style="height: 4px; background: ${color};"></div>
        <div style="padding: 24px;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                <span style="font-size: 1.6rem; line-height: 1;">${icon}</span>
                <div style="flex: 1; min-width: 0;">
                    <div style="font-size: 1rem; font-weight: 700; color: var(--text-primary);">${escapeHtml(title)}</div>
                </div>
            </div>
            <div style="font-size: 0.875rem; color: var(--text-secondary); line-height: 1.75; white-space: pre-wrap; word-break: break-word; margin-bottom: 20px;">${escapeHtml(body)}</div>
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button onclick="this.closest('[style*=position]').remove(); document.body.style.overflow = '';" class="btn btn-secondary" style="padding:9px 18px;font-size:0.875rem;">Close</button>
                <button onclick="markAsRead(${id}); this.closest('[style*=position]').remove(); document.body.style.overflow = '';" class="btn btn-primary" style="padding:9px 18px;font-size:0.875rem;background:${color};border:none;color:white;">Got it</button>
            </div>
        </div>
    `;
    modal.appendChild(content);
    document.body.appendChild(modal);
    document.body.style.overflow = 'hidden';
    document.addEventListener('keydown', function closeOnEscape(e) {
        if (e.key === 'Escape') {
            modal.remove();
            document.body.style.overflow = '';
            document.removeEventListener('keydown', closeOnEscape);
        }
    });
}

function markAsRead(id) {
    fetch('/notifications/' + id + '/read', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Content-Type': 'application/json'
        }
    }).then(() => {
        // Update row background
        const row = document.querySelector(`button[onclick*="viewNotification(${id}"]`)?.closest('tr');
        if (row) {
            row.style.background = 'transparent';
            const badge = row.querySelector('.badge-primary');
            if (badge && badge.textContent === 'Unread') {
                badge.className = 'badge badge-success';
                badge.textContent = 'Read';
            }
        }
    }).catch(() => {});
}

function escapeHtml(text) {
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>
@endpush
