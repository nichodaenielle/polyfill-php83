{{-- Notification Bell + Dropdown + Auto-popup Modal --}}
@php
    $notifs  = $_platformNotifications ?? collect();
    $unread  = $_platformUnread ?? collect();
    $nCount  = $_platformNotificationCount ?? 0;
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
            <div style="display:flex;gap:8px;align-items:center;">
                @if($nCount > 0)
                <button onclick="markAllRead()" style="font-size:0.72rem;color:var(--accent);background:none;border:none;cursor:pointer;font-weight:500;">Mark all read</button>
                @endif
                <button onclick="closeNotifDropdown()" style="font-size:1rem;color:var(--text-muted);background:none;border:none;cursor:pointer;padding:4px;display:flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:4px;transition:background 0.15s;" onmouseover="this.style.background='var(--background)'" onmouseout="this.style.background='none';">✕</button>
            </div>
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
    </div>
</div>

{{-- Individual notification modals — rendered at body root via portal pattern --}}
@foreach($notifs as $notif)
<div id="notif-modal-{{ $notif->id }}"
     style="display:none;position:fixed;inset:0;z-index:2147483647;align-items:center;justify-content:center;padding:20px;"
     onclick="if(event.target===this)dismissNotif({{ $notif->id }})">
    {{-- Backdrop --}}
    <div id="notif-backdrop-{{ $notif->id }}"
         style="position:absolute;inset:0;background:rgba(0,0,0,0);transition:background 0.25s ease;"></div>
    {{-- Card --}}
    <div id="notif-card-{{ $notif->id }}"
         style="position:relative;background:var(--surface);border-radius:16px;max-width:480px;width:100%;box-shadow:0 24px 48px rgba(0,0,0,0.18);overflow:hidden;transform:scale(0.88) translateY(24px);opacity:0;transition:transform 0.28s cubic-bezier(0.34,1.56,0.64,1),opacity 0.22s ease;">
        <div style="height:4px;background:{{ $notif->typeColor() }};"></div>
        <div style="padding:24px;">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                <span style="font-size:1.6rem;line-height:1;">{{ $notif->typeIcon() }}</span>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:1rem;font-weight:700;color:var(--text-primary);">{{ $notif->title }}</div>
                    <div style="font-size:0.72rem;color:var(--text-muted);margin-top:2px;">{{ $notif->created_at->format('M d, Y H:i') }}</div>
                </div>
            </div>
            <div style="font-size:0.875rem;color:var(--text-secondary);line-height:1.75;white-space:pre-wrap;">{{ $notif->body }}</div>
            <div style="margin-top:20px;display:flex;justify-content:flex-end;">
                <button onclick="dismissNotif({{ $notif->id }})"
                    style="padding:9px 22px;background:{{ $notif->typeColor() }};color:white;border:none;border-radius:8px;font-size:0.875rem;font-weight:600;cursor:pointer;transition:opacity 0.15s;"
                    onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
                    Got it
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
window._unreadNotifIds = @json($unread->pluck('id')->values());
window._notifReadUrl   = '{{ url('/notifications') }}';
window._csrfToken      = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

function toggleNotifDropdown() {
    var d = document.getElementById('notifDropdown');
    d.style.display = d.style.display === 'none' ? 'block' : 'none';
}

document.addEventListener('click', function(e) {
    var wrap = document.getElementById('notifBellWrap');
    var d = document.getElementById('notifDropdown');
    if (wrap && !wrap.contains(e.target)) {
        if (d) d.style.display = 'none';
    }
});

function closeNotifDropdown() {
    var d = document.getElementById('notifDropdown');
    if (d) d.style.display = 'none';
}

function escHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function openNotifModal(id, title, body, icon, color) {
    var overlay = document.createElement('div');
    overlay.id = 'notif-modal-' + id;
    overlay.style.cssText = 'display:flex;position:fixed;inset:0;z-index:2147483647;align-items:center;justify-content:center;padding:20px;';
    overlay.onclick = function(e) { if (e.target === overlay) dismissNotif(id); };
    var backdrop = document.createElement('div');
    backdrop.id = 'notif-backdrop-' + id;
    backdrop.style.cssText = 'position:absolute;inset:0;background:rgba(0,0,0,0);transition:background 0.25s ease;';
    var card = document.createElement('div');
    card.id = 'notif-card-' + id;
    card.style.cssText = 'position:relative;background:var(--surface);border-radius:16px;max-width:480px;width:100%;box-shadow:0 24px 48px rgba(0,0,0,0.18);overflow:hidden;transform:scale(0.88) translateY(24px);opacity:0;transition:transform 0.28s cubic-bezier(0.34,1.56,0.64,1),opacity 0.22s ease;';
    card.innerHTML = '<div style="height:4px;background:' + color + ';"></div><div style="padding:24px;"><div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;"><span style="font-size:1.6rem;line-height:1;">' + icon + '</span><div style="flex:1;min-width:0;"><div style="font-size:1rem;font-weight:700;color:var(--text-primary);">' + escHtml(title) + '</div></div></div><div style="font-size:0.875rem;color:var(--text-secondary);line-height:1.75;white-space:pre-wrap;word-break:break-word;margin-bottom:20px;">' + escHtml(body) + '</div><div style="display:flex;justify-content:flex-end;"><button onclick="dismissNotif(' + id + ')" style="padding:9px 22px;background:' + color + ';color:white;border:none;border-radius:8px;font-size:0.875rem;font-weight:600;cursor:pointer;transition:opacity 0.15s;" onmouseover="this.style.opacity=\'0.85\'" onmouseout="this.style.opacity=\'1\'">Got it</button></div></div>';
    overlay.appendChild(backdrop);
    overlay.appendChild(card);
    document.body.appendChild(overlay);
    document.body.style.overflow = 'hidden';
    // Trigger animation on next frame
    requestAnimationFrame(function() {
        requestAnimationFrame(function() {
            if (backdrop) backdrop.style.background = 'rgba(0,0,0,0.5)';
            if (card) { card.style.transform = 'scale(1) translateY(0)'; card.style.opacity = '1'; }
        });
    });
    markRead(id);
}

function dismissNotif(id) {
    var m  = document.getElementById('notif-modal-' + id);
    var bd = document.getElementById('notif-backdrop-' + id);
    var cd = document.getElementById('notif-card-' + id);
    if (!m) return;
    // Reverse animation
    if (bd) bd.style.background = 'rgba(0,0,0,0)';
    if (cd) { cd.style.transform = 'scale(0.88) translateY(24px)'; cd.style.opacity = '0'; }
    setTimeout(function() {
        m.style.display = 'none';
        document.body.style.overflow = '';
        // Reset for next open
        if (cd) { cd.style.transition = 'none'; cd.style.transform = 'scale(0.88) translateY(24px)'; cd.style.opacity = '0'; }
        setTimeout(function() { if (cd) cd.style.transition = 'transform 0.28s cubic-bezier(0.34,1.56,0.64,1),opacity 0.22s ease'; }, 50);
    }, 250);
    markRead(id);
}

function markRead(id) {
    fetch(window._notifReadUrl + '/' + id + '/read', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': window._csrfToken, 'Content-Type': 'application/json' }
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
        window._unreadNotifIds = (window._unreadNotifIds || []).filter(function(i) { return i !== id; });
    });
}

function markAllRead() {
    (window._unreadNotifIds || []).slice().forEach(function(id) { markRead(id); });
}

document.addEventListener('DOMContentLoaded', function() {
    // Auto-popup first unread on page load
    if (window._unreadNotifIds && window._unreadNotifIds.length > 0) {
        openNotifModal(window._unreadNotifIds[0]);
    }

    // Long-polling — check for new notifications every 5s
    var pollUrl  = '{{ route('sse.notifications') }}';
    var lastTime = new Date().toISOString();

    function pollNotifications() {
        fetch(pollUrl + '?after=' + encodeURIComponent(lastTime), {
            headers: { 'X-CSRF-TOKEN': window._csrfToken, 'Accept': 'application/json' }
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            lastTime = data.serverTime || new Date().toISOString();
            (data.notifications || []).forEach(function(n) {
                if (!document.getElementById('notif-modal-' + n.id)) {
                    injectNotifModal(n);
                }
                injectNotifDropdownItem(n);
                var badge = document.getElementById('notifBadge');
                if (badge) {
                    var next = (parseInt(badge.textContent) || 0) + 1;
                    badge.textContent = next;
                    badge.style.display = 'flex';
                }
                window._unreadNotifIds = window._unreadNotifIds || [];
                if (window._unreadNotifIds.indexOf(n.id) === -1) {
                    window._unreadNotifIds.push(n.id);
                    openNotifModal(n.id);
                }
            });
        })
        .catch(function() {}); // silently ignore network errors
    }

    // Start polling after a short delay to not compete with page load
    setTimeout(function() {
        pollNotifications();
        setInterval(pollNotifications, 5000);
    }, 3000);
});

function injectNotifModal(n) {
    var div = document.createElement('div');
    div.id = 'notif-modal-' + n.id;
    div.style.cssText = 'display:none;position:fixed;inset:0;z-index:2147483647;align-items:center;justify-content:center;padding:20px;';
    div.setAttribute('onclick', 'if(event.target===this)dismissNotif(' + n.id + ')');
    div.innerHTML =
        '<div id="notif-backdrop-' + n.id + '" style="position:absolute;inset:0;background:rgba(0,0,0,0);transition:background 0.25s ease;"></div>' +
        '<div id="notif-card-' + n.id + '" style="position:relative;background:var(--surface);border-radius:16px;max-width:480px;width:100%;box-shadow:0 24px 48px rgba(0,0,0,0.18);overflow:hidden;transform:scale(0.88) translateY(24px);opacity:0;transition:transform 0.28s cubic-bezier(0.34,1.56,0.64,1),opacity 0.22s ease;">' +
            '<div style="height:4px;background:' + n.typeColor + ';"></div>' +
            '<div style="padding:24px;">' +
                '<div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">' +
                    '<span style="font-size:1.6rem;line-height:1;">' + n.typeIcon + '</span>' +
                    '<div style="flex:1;min-width:0;">' +
                        '<div style="font-size:1rem;font-weight:700;color:var(--text-primary);">' + escHtml(n.title) + '</div>' +
                        '<div style="font-size:0.72rem;color:var(--text-muted);margin-top:2px;">' + escHtml(n.createdAt) + '</div>' +
                    '</div>' +
                '</div>' +
                '<div style="font-size:0.875rem;color:var(--text-secondary);line-height:1.75;white-space:pre-wrap;">' + escHtml(n.body) + '</div>' +
                '<div style="margin-top:20px;display:flex;justify-content:flex-end;">' +
                    '<button onclick="dismissNotif(' + n.id + ')" style="padding:9px 22px;background:' + n.typeColor + ';color:white;border:none;border-radius:8px;font-size:0.875rem;font-weight:600;cursor:pointer;" onmouseover="this.style.opacity=\'0.85\'" onmouseout="this.style.opacity=\'1\'">Got it</button>' +
                '</div>' +
            '</div>' +
        '</div>';
    document.body.appendChild(div);
}

function injectNotifDropdownItem(n) {
    var list = document.querySelector('#notifDropdown > div:last-child');
    if (!list) return;
    // Remove empty state if present
    var empty = list.querySelector('div[style*="text-align:center"]');
    if (empty) empty.remove();
    var item = document.createElement('div');
    item.className = 'notif-item';
    item.dataset.id = n.id;
    item.style.cssText = 'padding:12px 16px;border-bottom:1px solid var(--border);cursor:pointer;background:rgba(59,130,246,0.04);transition:background 0.15s;';
    item.setAttribute('onclick', 'openNotifModal(' + n.id + ')');
    item.innerHTML =
        '<div style="display:flex;align-items:flex-start;gap:10px;">' +
            '<span style="font-size:1rem;flex-shrink:0;margin-top:1px;">' + n.typeIcon + '</span>' +
            '<div style="flex:1;min-width:0;">' +
                '<div style="font-size:0.8rem;font-weight:600;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' + escHtml(n.title) + '</div>' +
                '<div style="font-size:0.72rem;color:var(--text-muted);margin-top:2px;">just now</div>' +
            '</div>' +
            '<span style="width:7px;height:7px;border-radius:50%;background:var(--accent);flex-shrink:0;margin-top:5px;display:inline-block;"></span>' +
        '</div>';
    list.prepend(item);
}

function escHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function openNotificationHistoryModal() {
    var d = document.getElementById('notifDropdown');
    if (d) d.style.display = 'none';
    var modal = document.getElementById('notificationHistoryModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'notificationHistoryModal';
        modal.style.cssText = 'position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;z-index:10001;padding:20px;';
        modal.onclick = function(e) { if (e.target === modal) closeNotificationHistoryModal(); };
        document.body.appendChild(modal);
    }
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    fetch('/notifications', { headers: { 'Accept': 'text/html' } })
        .then(r => r.text())
        .then(html => {
            var parser = new DOMParser();
            var doc = parser.parseFromString(html, 'text/html');
            var content = doc.querySelector('.card');
            if (content) {
                modal.innerHTML = '<div style="background:var(--surface);border-radius:16px;max-width:800px;width:100%;max-height:80vh;overflow-y:auto;box-shadow:0 24px 48px rgba(0,0,0,0.18);padding:24px;position:relative;"><button onclick="closeNotificationHistoryModal()" style="position:absolute;top:16px;right:16px;background:none;border:none;font-size:1.5rem;cursor:pointer;color:var(--text-muted);">✕</button>' + content.innerHTML + '</div>';
            }
        })
        .catch(() => {
            modal.innerHTML = '<div style="background:var(--surface);border-radius:16px;max-width:500px;width:100%;padding:24px;text-align:center;"><p>Failed to load notifications</p><button onclick="closeNotificationHistoryModal()" class="btn btn-primary">Close</button></div>';
        });
}

function closeNotificationHistoryModal() {
    var modal = document.getElementById('notificationHistoryModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
}
</script>
