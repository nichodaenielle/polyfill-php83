@extends(auth()->user()->is_superadmin ? 'layouts.superadmin' : 'layouts.app')
@section('title', 'Notifications')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.5rem;font-weight:700;color:var(--text-primary);">Notifications</h1>
        <p style="font-size:0.875rem;color:var(--text-secondary);margin-top:4px;">View all platform notifications</p>
    </div>
</div>

<div class="card">
    <div style="display:flex;gap:12px;margin-bottom:0;flex-wrap:wrap;padding:16px;border-bottom:1px solid var(--border);align-items:center;">
        <input type="text" id="searchInput" placeholder="Search notifications..." class="form-input" style="flex:1;min-width:200px;">
        <select id="typeFilter" class="form-input" style="min-width:140px;">
            <option value="">All Types</option>
            <option value="info">Info</option>
            <option value="warning">Warning</option>
            <option value="maintenance">Maintenance</option>
            <option value="update">Update</option>
        </select>
        <select id="statusFilter" class="form-input" style="min-width:140px;">
            <option value="">All Status</option>
            <option value="unread">Unread</option>
            <option value="read">Read</option>
        </select>
    </div>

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
                        <th style="width:50px;">Status</th>
                        <th>Message</th>
                        <th style="width:100px;">Type</th>
                        <th style="width:140px;">Date</th>
                        <th style="width:80px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($notifications as $notif)
                    @php
                        $isRead = $notif->reads->contains('user_id', auth()->id());
                    @endphp
                    <tr class="notification-row" data-type="{{ $notif->type }}" data-status="{{ $isRead ? 'read' : 'unread' }}" style="background:{{ $isRead ? 'transparent' : 'rgba(var(--accent-rgb),0.04)' }};">
                        <td>
                            @if($isRead)
                                <span class="badge badge-success">Read</span>
                            @else
                                <span class="badge badge-primary">Unread</span>
                            @endif
                        </td>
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
                        <td style="font-size:0.8rem;color:var(--text-secondary);">
                            {{ $notif->created_at->format('M d, Y') }}
                        </td>
                        <td>
                            <button onclick="viewNotification({{ $notif->id }}, '{{ addslashes($notif->title) }}', '{{ addslashes($notif->body) }}', '{{ $notif->typeIcon() }}')" class="btn btn-sm btn-primary" style="padding:6px 12px;font-size:0.75rem;">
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

<style>
.table th { padding:12px 16px;font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);background:var(--background);border-bottom:1px solid var(--border); }
.table td { padding:16px;border-bottom:1px solid var(--border);vertical-align:middle; }
.table tr:last-child td { border-bottom:none; }
.table tr:hover td { background:var(--background); }
</style>

<!-- Full Notification Modal -->
<div id="notificationModal" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;z-index:10001;opacity:0;transition:opacity 0.3s ease;padding:20px;">
    <div style="background:var(--surface);border-radius:16px;max-width:500px;width:100%;max-height:80vh;overflow-y:auto;box-shadow:0 24px 48px rgba(0,0,0,0.18);animation:slideInUp 0.3s cubic-bezier(0.34,1.56,0.64,1);">
        <div id="modalContent"></div>
    </div>
</div>

<style>
@keyframes slideInUp {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
.notification-row:hover {
    background: rgba(var(--accent-rgb),0.08) !important;
}
</style>

@push('scripts')
<script>
const searchInput = document.getElementById('searchInput');
const typeFilter = document.getElementById('typeFilter');
const statusFilter = document.getElementById('statusFilter');

function filterNotifications() {
    const searchTerm = searchInput.value.toLowerCase();
    const typeValue = typeFilter.value;
    const statusValue = statusFilter.value;
    
    document.querySelectorAll('.notification-row').forEach(row => {
        const titleText = row.querySelector('div').textContent.toLowerCase();
        const type = row.dataset.type;
        const status = row.dataset.status;
        
        const matchesSearch = titleText.includes(searchTerm);
        const matchesType = !typeValue || type === typeValue;
        const matchesStatus = !statusValue || status === statusValue;
        
        row.style.display = (matchesSearch && matchesType && matchesStatus) ? '' : 'none';
    });
}

searchInput.addEventListener('input', filterNotifications);
typeFilter.addEventListener('change', filterNotifications);
statusFilter.addEventListener('change', filterNotifications);

function viewNotification(id, title, body, icon) {
    const modal = document.getElementById('notificationModal');
    const content = document.getElementById('modalContent');
    
    content.innerHTML = `
        <div style="height: 4px; background: var(--accent);"></div>
        <div style="padding: 24px;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                <span style="font-size: 1.6rem; line-height: 1;">${icon}</span>
                <div style="flex: 1; min-width: 0;">
                    <div style="font-size: 1rem; font-weight: 700; color: var(--text-primary);">${escapeHtml(title)}</div>
                </div>
            </div>
            <div style="font-size: 0.875rem; color: var(--text-secondary); line-height: 1.75; white-space: pre-wrap; word-break: break-word; margin-bottom: 20px;">${escapeHtml(body)}</div>
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button onclick="closeNotificationModal()" class="btn btn-secondary" style="padding:9px 18px;font-size:0.875rem;">Close</button>
                <button onclick="closeNotificationModal()" class="btn btn-primary" style="padding:9px 18px;font-size:0.875rem;">Got it</button>
            </div>
        </div>
    `;
    
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    setTimeout(() => { modal.style.opacity = '1'; }, 10);
    
    fetch('/notifications/' + id + '/read', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Content-Type': 'application/json'
        }
    }).catch(() => {});
}

function closeNotificationModal() {
    const modal = document.getElementById('notificationModal');
    modal.style.opacity = '0';
    setTimeout(() => {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }, 300);
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

document.getElementById('notificationModal').addEventListener('click', (e) => {
    if (e.target.id === 'notificationModal') closeNotificationModal();
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && document.getElementById('notificationModal').style.display !== 'none') {
        closeNotificationModal();
    }
});
</script>
@endpush

@endsection
