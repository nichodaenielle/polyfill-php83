{{-- Toast Stack Notification System --}}
@php
    $notifs  = $_platformNotifications ?? collect();
    $unread  = $_platformUnread ?? collect();
    $nCount  = $_platformNotificationCount ?? 0;
    
    $notifData = $notifs->map(function($n) {
        return [
            'id' => $n->id,
            'title' => $n->title,
            'body' => $n->body,
            'type' => $n->type,
            'typeIcon' => $n->typeIcon(),
            'typeColor' => $n->typeColor(),
            'createdAt' => $n->created_at->format('M d, Y H:i')
        ];
    })->values();
    
    $unreadIds = $unread->pluck('id')->values();
@endphp

<div style="position:relative;" id="notifBellWrap">
    <button id="notifBell" onclick="toggleNotifDropdown()"
        style="position:relative;background:none;border:none;cursor:pointer;padding:6px;border-radius:8px;color:var(--text-secondary);display:flex;align-items:center;justify-content:center;transition:background 0.15s;"
        onmouseover="this.style.background='var(--background)'" onmouseout="this.style.background='none'">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>
        <span id="notifBadge" style="position:absolute;top:2px;right:2px;background:var(--danger);color:white;font-size:0.6rem;font-weight:700;min-width:16px;height:16px;border-radius:9999px;display:{{ $nCount > 0 ? 'flex' : 'none' }};align-items:center;justify-content:center;padding:0 3px;line-height:1;">{{ $nCount }}</span>
    </button>

    {{-- Dropdown --}}
    <div id="notifDropdown" style="display:none;position:absolute;top:calc(100% + 8px);right:0;width:340px;background:var(--surface);border:1px solid var(--border);border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,0.12);z-index:9000;overflow:hidden;">
        <div style="padding:12px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
            <span style="font-size:0.875rem;font-weight:600;">Notifications</span>
            @if($nCount > 0)
            <button onclick="markAllRead()" style="font-size:0.72rem;color:var(--accent);background:none;border:none;cursor:pointer;font-weight:500;">Mark all read</button>
            @endif
        </div>
        <div style="max-height:360px;overflow-y:auto;">
            @forelse($notifs as $notif)
            @php $isUnread = $unread->contains('id', $notif->id); @endphp
            <div class="notif-item" data-id="{{ $notif->id }}"
                 style="padding:12px 16px;border-bottom:1px solid var(--border);cursor:pointer;background:{{ $isUnread ? 'rgba(59,130,246,0.04)' : 'transparent' }};transition:background 0.15s;"
                 onclick="openNotifModal({{ $notif->id }}, '{{ addslashes($notif->title) }}', '{{ addslashes($notif->body) }}', '{{ $notif->typeIcon() }}', '{{ $notif->typeColor() }}')">
                <div style="display:flex;align-items:flex-start;gap:10px;">
                    <span style="font-size:1rem;flex-shrink:0;margin-top:1px;">{{ $notif->typeIcon() }}</span>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:0.8rem;font-weight:{{ $isUnread ? '600' : '500' }};color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $notif->title }}</div>
                        <div style="font-size:0.72rem;color:var(--text-muted);margin-top:2px;">{{ $notif->created_at->diffForHumans() }}</div>
                    </div>
                    @if($isUnread)
                    <span style="width:7px;height:7px;border-radius:50%;background:var(--accent);flex-shrink:0;margin-top:5px;display:inline-block;"></span>
                    @endif
                </div>
            </div>
            @empty
            <div style="padding:24px;text-align:center;color:var(--text-muted);font-size:0.8rem;">No notifications</div>
            @endforelse
        </div>
        <div style="padding:12px 16px;border-top:1px solid var(--border);text-align:center;">
            <a href="{{ route('notifications.history') }}" style="font-size:0.8rem;color:var(--accent);text-decoration:none;font-weight:500;display:inline-block;padding:4px 0;">View All Notifications</a>
        </div>
    </div>
</div>

<div id="notificationToastStack" style="position:fixed;top:20px;right:20px;z-index:9000;display:flex;flex-direction:column;gap:12px;max-width:420px;pointer-events:none;">
</div>

<script>
function toggleNotifDropdown() {
    var d = document.getElementById('notifDropdown');
    d.style.display = d.style.display === 'none' ? 'block' : 'none';
}

document.addEventListener('click', function(e) {
    var wrap = document.getElementById('notifBellWrap');
    if (wrap && !wrap.contains(e.target)) {
        var d = document.getElementById('notifDropdown');
        if (d) d.style.display = 'none';
    }
});

function openNotifModal(id, title, body, icon, color) {
    var d = document.getElementById('notifDropdown');
    if (d) d.style.display = 'none';
    
    // Mark as read when opening from bell dropdown
    markRead(id);
    
    var overlay = document.createElement('div');
    overlay.style.cssText = 'position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;z-index:10001;padding:20px;';
    overlay.onclick = function(e) { if (e.target === overlay) overlay.remove(); };
    var modal = document.createElement('div');
    modal.style.cssText = 'background:var(--surface);border-radius:16px;max-width:500px;width:100%;max-height:80vh;overflow-y:auto;box-shadow:0 24px 48px rgba(0,0,0,0.18);animation:slideInUp 0.3s cubic-bezier(0.34,1.56,0.64,1);';
    modal.innerHTML = `
        <div style="height: 4px; background: ${color};"></div>
        <div style="padding: 24px;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                <span style="font-size: 1.6rem; line-height: 1;">${icon}</span>
                <div style="flex: 1; min-width: 0;">
                    <div style="font-size: 1rem; font-weight: 700; color: var(--text-primary);">${escHtml(title)}</div>
                </div>
            </div>
            <div style="font-size: 0.875rem; color: var(--text-secondary); line-height: 1.75; white-space: pre-wrap; word-break: break-word; margin-bottom: 20px;">${escHtml(body)}</div>
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button onclick="this.closest('[style*=position]').remove(); document.body.style.overflow = '';" class="btn btn-secondary" style="padding:9px 18px;font-size:0.875rem;background:#fff;color:#374151;border:1px solid #d1d5db;cursor:pointer;border-radius:8px;">Close</button>
                <button onclick="this.closest('[style*=position]').remove(); document.body.style.overflow = '';" class="btn btn-primary" style="padding:9px 18px;font-size:0.875rem;background:${color};border:none;color:white;cursor:pointer;border-radius:8px;">Got it</button>
            </div>
        </div>
    `;
    overlay.appendChild(modal);
    document.body.appendChild(overlay);
    document.body.style.overflow = 'hidden';
    document.addEventListener('keydown', function closeOnEscape(e) {
        if (e.key === 'Escape') {
            overlay.remove();
            document.body.style.overflow = '';
            document.removeEventListener('keydown', closeOnEscape);
        }
    });
}

function escHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function markRead(id) {
    fetch('/notifications/' + id + '/read', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}', 'Content-Type': 'application/json' }
    }).then(function() {
        var badge = document.getElementById('notifBadge');
        var item  = document.querySelector('.notif-item[data-id="' + id + '"]');
        if (item) {
            item.style.background = 'transparent';
            var dot = item.querySelector('span[style*="border-radius:50%"]');
            if (dot) dot.remove();
        }
        if (badge) {
            var next = Math.max(0, (parseInt(badge.textContent) || 0) - 1);
            badge.textContent = next;
            badge.style.display = next > 0 ? 'flex' : 'none';
        }
    });
}

function markAllRead() {
    var items = document.querySelectorAll('.notif-item');
    items.forEach(function(item) {
        var id = item.dataset.id;
        if (id) markRead(id);
    });
}

window._notificationToasts = {
    stack: [],
    maxVisible: 3,
    
    show: function(notification) {
        const id = notification.id;
        if (this.stack.find(t => t.id === id)) return;
        const toast = this.createToast(notification);
        const container = document.getElementById('notificationToastStack');
        if (!container) return;
        container.appendChild(toast);
        this.stack.push({ id, element: toast });
        if (this.stack.length > this.maxVisible) {
            const oldest = this.stack.shift();
            this.removeToast(oldest.element);
        }
        setTimeout(() => this.removeToast(toast), 8000);
        // Don't mark as read on show, only when expanded
    },
    
    createToast: function(n) {
        const toast = document.createElement('div');
        toast.id = 'toast-' + n.id;
        toast.style.cssText = `pointer-events: auto; background: var(--surface); border-left: 4px solid ${n.typeColor}; border-radius: 12px; padding: 16px; box-shadow: 0 8px 24px rgba(0,0,0,0.12); display: flex; gap: 12px; align-items: flex-start; animation: slideInRight 0.3s cubic-bezier(0.34,1.56,0.64,1); max-height: 120px; overflow: hidden; cursor: pointer;`;
        toast.innerHTML = `<span style="font-size: 1.4rem; flex-shrink: 0; line-height: 1;">${n.typeIcon}</span><div style="flex: 1; min-width: 0;"><div style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary); margin-bottom: 4px;">${this.escHtml(n.title)}</div><div style="font-size: 0.8rem; color: var(--text-secondary); line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">${this.escHtml(n.body)}</div><div style="font-size: 0.7rem; color: var(--text-muted); margin-top: 4px;">Click to view full message</div></div><button onclick="event.stopPropagation(); window._notificationToasts.removeToast(document.getElementById('toast-${n.id}'))" style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 4px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="4" x2="12" y2="12"/><line x1="12" y1="4" x2="4" y2="12"/></svg></button>`;
        toast.addEventListener('click', () => this.showFullNotification(n));
        return toast;
    },
    
    showFullNotification: function(n) {
        // Mark as read when expanding from toast
        this.markRead(n.id);
        
        const overlay = document.createElement('div');
        overlay.id = 'notif-overlay-' + n.id;
        overlay.style.cssText = `position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 10001; opacity: 1; transition: opacity 0.3s ease;`;
        const modal = document.createElement('div');
        modal.style.cssText = `background: var(--surface); border-radius: 16px; max-width: 500px; width: 90%; max-height: 80vh; overflow-y: auto; box-shadow: 0 24px 48px rgba(0,0,0,0.18); animation: slideInUp 0.3s cubic-bezier(0.34,1.56,0.64,1);`;
        const closeOverlay = () => {
            overlay.style.opacity = '0';
            setTimeout(() => {
                if (overlay && overlay.parentNode) overlay.parentNode.removeChild(overlay);
                document.body.style.overflow = '';
            }, 300);
        };
        modal.innerHTML = `<div style="height: 4px; background: ${n.typeColor};"></div><div style="padding: 24px;"><div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;"><span style="font-size: 1.6rem; line-height: 1;">${n.typeIcon}</span><div style="flex: 1; min-width: 0;"><div style="font-size: 1rem; font-weight: 700; color: var(--text-primary);">${this.escHtml(n.title)}</div><div style="font-size: 0.72rem; color: var(--text-muted); margin-top: 2px;">${this.escHtml(n.createdAt)}</div></div></div><div style="font-size: 0.875rem; color: var(--text-secondary); line-height: 1.75; white-space: pre-wrap; word-break: break-word;">${this.escHtml(n.body)}</div><div style="margin-top: 20px; display: flex; justify-content: flex-end;"><button id="notif-close-${n.id}" style="padding: 9px 22px; background: ${n.typeColor}; color: white; border: none; border-radius: 8px; font-size: 0.875rem; font-weight: 600; cursor: pointer;">Close</button></div></div>`;
        overlay.appendChild(modal);
        document.body.appendChild(overlay);
        document.body.style.overflow = 'hidden';
        document.getElementById('notif-close-' + n.id).addEventListener('click', closeOverlay);
        overlay.addEventListener('click', (e) => { if (e.target === overlay) closeOverlay(); });
        const closeOnEscape = (e) => { if (e.key === 'Escape') { closeOverlay(); document.removeEventListener('keydown', closeOnEscape); } };
        document.addEventListener('keydown', closeOnEscape);
        
        // Update UI to reflect read status
        this.updateReadStatus(n.id);
    },
    
    removeToast: function(element) {
        if (!element) return;
        element.style.animation = 'slideOutRight 0.3s cubic-bezier(0.34,1.56,0.64,1) forwards';
        setTimeout(() => {
            if (element.parentNode) element.parentNode.removeChild(element);
            this.stack = this.stack.filter(t => t.element !== element);
        }, 300);
    },
    
    markRead: function(id) {
        fetch('/notifications/' + id + '/read', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}', 'Content-Type': 'application/json' }
        }).then(() => {
            this.updateReadStatus(id);
        }).catch(() => {});
    },
    
    updateReadStatus: function(id) {
        // Update badge count
        const badge = document.getElementById('notifBadge');
        if (badge) {
            const next = Math.max(0, (parseInt(badge.textContent) || 0) - 1);
            badge.textContent = next;
            badge.style.display = next > 0 ? 'flex' : 'none';
        }
        
        // Update dropdown item
        const item = document.querySelector('.notif-item[data-id="' + id + '"]');
        if (item) {
            item.style.background = 'transparent';
            const dot = item.querySelector('span[style*="border-radius:50%"]');
            if (dot) dot.remove();
            const titleDiv = item.querySelector('div[style*="font-weight"]');
            if (titleDiv) {
                titleDiv.style.fontWeight = '500';
            }
        }
    },
    
    escHtml: function(s) {
        return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
};

const style = document.createElement('style');
style.textContent = `@keyframes slideInRight { from { transform: translateX(420px); opacity: 0; } to { transform: translateX(0); opacity: 1; } } @keyframes slideOutRight { from { transform: translateX(0); opacity: 1; } to { transform: translateX(420px); opacity: 0; } } @keyframes slideInUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }`;
document.head.appendChild(style);

document.addEventListener('DOMContentLoaded', function() {
    const unreadIds = @json($unreadIds);
    const notifs = @json($notifData);
    
    // Don't auto-show toasts on page load - only show via polling for new notifications
    // This prevents showing old unread notifications as toasts on every page refresh
    
    const pollUrl = '{{ route("sse.notifications") }}';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
    let lastTime = new Date().toISOString();
    function pollNotifications() {
        fetch(pollUrl + '?after=' + encodeURIComponent(lastTime), {
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        }).then(r => r.json()).then(data => {
            lastTime = data.serverTime || new Date().toISOString();
            (data.notifications || []).forEach(n => window._notificationToasts.show(n));
        }).catch(() => {});
    }
    setTimeout(() => { pollNotifications(); setInterval(pollNotifications, 5000); }, 3000);
});
</script>
