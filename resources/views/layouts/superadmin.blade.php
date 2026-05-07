<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Superadmin') | {{ config('branding.app_name') }}</title>
    <style>
        :root {
            --accent: #7c3aed;
            --accent-light: #a78bfa;
            --accent-rgb: 124, 58, 237;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --background: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --radius: 12px;
            --radius-lg: 16px;
            --shadow-lg: 0 10px 25px rgba(0,0,0,0.1);
            --transition: all 0.2s cubic-bezier(0.4,0,0.2,1);
            --sidebar-top: #1e1b4b;
            --sidebar-bottom: #0f0a2e;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; background:var(--background); color:var(--text-primary); line-height:1.6; overflow-x:hidden; }
        .app-container { display:flex; min-height:100vh; }

        /* Sidebar */
        .sidebar {
            width:240px; background:linear-gradient(180deg,var(--sidebar-top) 0%,var(--sidebar-bottom) 100%);
            color:white; display:flex; flex-direction:column; position:fixed;
            height:100vh; left:0; top:0; z-index:1000;
            box-shadow:2px 0 16px rgba(0,0,0,0.12);
            transition:transform 0.3s cubic-bezier(0.4,0,0.2,1);
        }
        .sidebar-header { padding:12px 16px 10px; border-bottom:1px solid rgba(255,255,255,0.08); display:flex; align-items:center; justify-content:center; flex-shrink:0; }
        .brand { display:flex; align-items:center; gap:10px; text-decoration:none; }
        .brand-icon { width:34px; height:34px; background:linear-gradient(135deg,#7c3aed,#a78bfa); border-radius:8px; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.875rem; color:white; flex-shrink:0; }
        .brand-name { font-size:0.9rem; font-weight:800; color:white; line-height:1.2; }
        .brand-sub { font-size:0.6rem; color:rgba(255,255,255,0.45); margin-top:2px; letter-spacing:0.08em; text-transform:uppercase; }
        .sidebar-logo {
            padding: 12px 16px 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .sidebar-logo a {
            display: block;
        }
        .sidebar-logo a:hover { opacity: 1; }
        .sidebar-nav { flex:1; padding:8px 0; overflow-y:auto; overflow-x:hidden; position:relative; z-index:1; }
        .sidebar-nav::-webkit-scrollbar { width:3px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background:rgba(255,255,255,0.15); border-radius:2px; }
        .nav-section { margin-bottom:2px; }
        .nav-title { padding:8px 16px 3px; font-size:0.6rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:rgba(255,255,255,0.3); }
        .nav-link {
            display:flex; align-items:center; gap:9px; padding:6px 10px;
            color:rgba(255,255,255,0.62); text-decoration:none;
            transition:all 0.15s ease; margin:1px 7px; border-radius:6px;
            font-weight:500; font-size:0.8rem; position:relative; pointer-events:auto;
        }
        .nav-link:hover { background:rgba(255,255,255,0.08); color:rgba(255,255,255,0.95); }
        .nav-link.active { background:rgba(255,255,255,0.11); color:white; border-left:2px solid var(--accent); padding-left:8px; }
        .nav-icon { width:16px; height:16px; display:flex; align-items:center; justify-content:center; font-size:0.85rem; flex-shrink:0; opacity:0.75; }
        .nav-link.active .nav-icon, .nav-link:hover .nav-icon { opacity:1; }
        .sidebar-footer { padding:12px 10px; border-top:1px solid rgba(255,255,255,0.08); flex-shrink:0; }
        .sidebar-user { display:flex; align-items:center; gap:10px; padding:8px 10px; border-radius:8px; text-decoration:none; transition:background 0.2s; }
        .sidebar-user:hover { background:rgba(255,255,255,0.08); }
        .sidebar-user-name { font-size:0.8125rem; font-weight:600; color:rgba(255,255,255,0.95); line-height:1.2; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .sidebar-user-role { font-size:0.6875rem; color:rgba(255,255,255,0.45); line-height:1; margin-top:2px; }

        /* Main */
        .main-content { flex:1; margin-left:240px; display:flex; flex-direction:column; min-height:100vh; }
        .header { background:var(--surface); border-bottom:1px solid var(--border); padding:0 20px; height:56px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:100; box-shadow:0 1px 3px rgba(0,0,0,0.05); }
        .header-left { display:flex; align-items:center; gap:12px; }
        .header-right { display:flex; align-items:center; gap:12px; }
        .user-menu { display:flex; align-items:center; gap:12px; }
        .user-avatar { width:32px; height:32px; border-radius:50%; background:var(--accent); color:white; display:flex; align-items:center; justify-content:center; font-weight:600; font-size:0.8125rem; flex-shrink:0; }
        .user-info { display:flex; flex-direction:column; gap:2px; }
        .user-name { font-size:0.8125rem; font-weight:600; color:var(--text-primary); line-height:1.2; }
        .user-role { font-size:0.6875rem; color:var(--text-muted); line-height:1; }
        .content { flex:1; padding:24px; width:100%; }
        .impersonating-bar { background:linear-gradient(135deg,#f59e0b,#d97706); color:white; padding:8px 20px; display:flex; align-items:center; justify-content:space-between; font-size:0.8rem; font-weight:600; }

        /* Cards */
        .card { background:var(--surface); border-radius:var(--radius-lg); border:1px solid var(--border); padding:24px; margin-bottom:24px; transition:var(--transition); }
        .card:hover { box-shadow:var(--shadow-lg); }
        .card-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; }
        .card-title { font-size:1.125rem; font-weight:600; color:var(--text-primary); }
        .card-subtitle { font-size:0.875rem; color:var(--text-secondary); margin-top:4px; }

        /* Stats */
        .stats-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:20px; margin-bottom:28px; }
        .stat-card { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:20px; transition:var(--transition); }
        .stat-card:hover { transform:translateY(-2px); box-shadow:var(--shadow-lg); }
        .stat-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:12px; }
        .stat-icon { width:44px; height:44px; border-radius:var(--radius); display:flex; align-items:center; justify-content:center; font-size:1.2rem; }
        .stat-icon.primary { background:rgba(124,58,237,0.1); color:#7c3aed; }
        .stat-icon.success { background:rgba(16,185,129,0.1); color:var(--success); }
        .stat-icon.warning { background:rgba(245,158,11,0.1); color:var(--warning); }
        .stat-icon.danger  { background:rgba(239,68,68,0.1);  color:var(--danger); }
        .stat-value { font-size:2rem; font-weight:700; color:var(--text-primary); line-height:1; }
        .stat-label { font-size:0.875rem; color:var(--text-secondary); margin-top:4px; }

        /* Table */
        .table-container { border:1px solid var(--border); border-radius:var(--radius-lg); overflow:hidden; }
        .table { width:100%; border-collapse:collapse; }
        .table th { background:var(--background); padding:12px 16px; text-align:left; font-size:0.72rem; font-weight:600; text-transform:uppercase; letter-spacing:0.05em; color:var(--text-secondary); border-bottom:1px solid var(--border); }
        .table td { padding:14px 16px; border-bottom:1px solid var(--border); font-size:0.875rem; }
        .table tr:hover td { background:var(--background); }
        .table tr:last-child td { border-bottom:none; }

        /* Badges */
        .badge { display:inline-flex; align-items:center; padding:3px 8px; border-radius:9999px; font-size:0.7rem; font-weight:600; text-transform:uppercase; letter-spacing:0.05em; }
        .badge-success { background:rgba(16,185,129,0.1); color:var(--success); }
        .badge-danger  { background:rgba(239,68,68,0.1);  color:var(--danger); }
        .badge-primary { background:rgba(124,58,237,0.1); color:#7c3aed; }
        .badge-warning { background:rgba(245,158,11,0.1); color:var(--warning); }

        /* Empty state */
        .empty-state { text-align:center; padding:48px 24px; color:var(--text-secondary); }
        .empty-state-icon { font-size:2.5rem; margin-bottom:12px; opacity:0.5; }
        .empty-state-title { font-size:1.1rem; font-weight:600; margin-bottom:6px; color:var(--text-primary); }
        .empty-state-description { font-size:0.875rem; }

        /* Page header */
        .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; }
        .page-header-title { font-size:1.5rem; font-weight:700; }
        .page-header-sub { color:var(--text-secondary); margin-top:4px; font-size:0.875rem; }
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:10px 18px; border-radius:8px; font-size:0.875rem; font-weight:600; text-decoration:none; border:1px solid transparent; cursor:pointer; transition:var(--transition); white-space:nowrap; font-family:inherit; letter-spacing:0.025em; line-height:1.2; }
        .btn:disabled { opacity:0.5; cursor:not-allowed; transform:none !important; }
        .btn-sm { padding:7px 14px; font-size:0.8rem; font-weight:500; }
        .btn-primary { background:linear-gradient(135deg,#7c3aed,#6d28d9); color:white; border:none; box-shadow:0 1px 3px rgba(124,58,237,0.3); }
        .btn-primary:hover:not(:disabled) { background:linear-gradient(135deg,#6d28d9,#5b21b6); transform:translateY(-1px); box-shadow:0 4px 12px rgba(124,58,237,0.3); }
        .btn-secondary { background:#fff; color:#374151; border:1px solid #d1d5db; box-shadow:0 1px 2px rgba(0,0,0,0.05); }
        .btn-secondary:hover:not(:disabled) { background:#f9fafb; border-color:#9ca3af; transform:translateY(-1px); box-shadow:0 4px 6px rgba(0,0,0,0.1); }
        .btn-ghost { background:transparent; color:#6b7280; border:1px solid transparent; }
        .btn-ghost:hover:not(:disabled) { background:#f9fafb; color:#374151; border-color:#e5e7eb; }
        .btn-success { background:linear-gradient(135deg,var(--success),#059669); color:white; border:none; box-shadow:0 2px 4px rgba(16,185,129,0.1); }
        .btn-success:hover:not(:disabled) { transform:translateY(-1px); box-shadow:0 4px 12px rgba(16,185,129,0.2); }
        .btn-warning { background:linear-gradient(135deg,var(--warning),#d97706); color:white; border:none; box-shadow:0 2px 4px rgba(245,158,11,0.1); }
        .btn-warning:hover:not(:disabled) { transform:translateY(-1px); box-shadow:0 4px 12px rgba(245,158,11,0.2); }
        .btn-danger { background:linear-gradient(135deg,var(--danger),#dc2626); color:white; border:none; box-shadow:0 2px 4px rgba(239,68,68,0.1); }
        .btn-danger:hover:not(:disabled) { transform:translateY(-1px); box-shadow:0 4px 12px rgba(239,68,68,0.2); }

        /* Forms */
        .form-input { padding:10px 14px; border:1.5px solid var(--border); border-radius:8px; font-size:0.875rem; font-family:inherit; background:var(--surface); width:100%; color:var(--text-primary); transition:border-color 0.2s,box-shadow 0.2s; }
        .form-input:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(124,58,237,0.12); }
        .form-label { font-size:0.875rem; font-weight:500; color:var(--text-primary); }
        .form-field { display:flex; flex-direction:column; gap:6px; }
        .error-box { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; padding:14px 16px; border-radius:8px; margin-bottom:20px; }
        .error-box ul { margin:0; padding-left:16px; }
        .toast-container { position:fixed; top:20px; right:20px; z-index:10000; display:flex; flex-direction:column; gap:10px; }
        .toast { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:14px 16px; min-width:300px; max-width:400px; box-shadow:var(--shadow-lg); display:flex; align-items:center; gap:12px; transform:translateX(110%); transition:var(--transition); }
        .toast.show { transform:translateX(0); }
        .toast.success { border-left:4px solid var(--success); }
        .toast.error   { border-left:4px solid var(--danger); }
        .toast.warning { border-left:4px solid var(--warning); }
        .toast.info    { border-left:4px solid var(--accent); }
        .toast-content { flex:1; }
        .toast-message { font-size:0.875rem; color:var(--text-secondary); }
        .toast-close { background:none; border:none; color:var(--text-muted); cursor:pointer; padding:4px; border-radius:4px; transition:var(--transition); }
        .toast-close:hover { background:var(--background); color:var(--text-secondary); }

        /* Modal */
        .modal-overlay { position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); display:flex; align-items:center; justify-content:center; z-index:9999; opacity:0; visibility:hidden; transition:var(--transition); }
        .modal-overlay.active { opacity:1; visibility:visible; }
        .modal { background:var(--surface); border-radius:var(--radius-lg); max-width:500px; width:90%; max-height:90vh; overflow-y:auto; transform:scale(0.9); transition:var(--transition); }
        .modal-overlay.active .modal { transform:scale(1); }
        .modal-header { padding:24px 24px 0; display:flex; align-items:center; justify-content:space-between; }
        .modal-title { font-size:1.1rem; font-weight:600; color:var(--text-primary); }
        .modal-close { width:32px; height:32px; border:none; background:transparent; cursor:pointer; border-radius:6px; color:var(--text-secondary); display:flex; align-items:center; justify-content:center; transition:var(--transition); }
        .modal-close:hover { background:var(--background); color:var(--text-primary); }
        .modal-body { padding:24px; font-size:0.875rem; color:var(--text-secondary); }
        .modal-footer { padding:0 24px 24px; display:flex; gap:10px; justify-content:flex-end; }

        /* Mobile */
        .mobile-menu-toggle { display:none; width:40px; height:40px; border:none; background:transparent; color:var(--text-primary); cursor:pointer; border-radius:var(--radius); transition:var(--transition); align-items:center; justify-content:center; }
        .mobile-menu-toggle:hover { background:var(--background); }

        @media (max-width:768px) {
            .sidebar { transform:translateX(-100%); }
            .sidebar.active { transform:translateX(0); }
            .main-content { margin-left:0; }
            .mobile-menu-toggle { display:flex; }
            .content { padding:16px; }
            .stats-grid { grid-template-columns:1fr; gap:16px; }
            .table-container { overflow-x:auto; }
            .table { min-width:600px; }
            .toast-container { left:16px; right:16px; }
            .toast { min-width:auto; max-width:none; }
        }
        @media (max-width:480px) {
            .user-info { display:none; }
            .btn { padding:8px 14px; font-size:0.8rem; }
            .card { padding:16px; }
        }
    </style>
</head>
<body>
<div class="app-container">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <a href="{{ route('superadmin.dashboard') }}" style="display:block;width:186px;height:84px;background:url('{{ config('branding.logo_white_url') }}') no-repeat;background-size:202px auto;background-position:-10px -48px;filter:drop-shadow(0 0 0px #fff) drop-shadow(0 0 0px #fff) drop-shadow(1px 0 0 #fff) drop-shadow(-1px 0 0 #fff) drop-shadow(0 1px 0 #fff) drop-shadow(0 -1px 0 #fff);opacity:0.95;transition:opacity 0.2s ease;" aria-label="{{ config('branding.app_name') }} Home"></a>
        </div>

        <nav class="sidebar-nav">
            @php $pendingCount = \App\Models\Tenant::where('status', \App\Models\Tenant::STATUS_PENDING_APPROVAL)->count(); @endphp

            <div class="nav-section">
                <div class="nav-title">Overview</div>
                <a href="{{ route('superadmin.dashboard') }}" class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">🏠</span><span>Dashboard</span>
                </a>
            </div>

            <div class="nav-section">
                <div class="nav-title">Management</div>
                <a href="{{ route('superadmin.tenants.index') }}" class="nav-link {{ request()->routeIs('superadmin.tenants*') ? 'active' : '' }}">
                    <span class="nav-icon">🏢</span><span>Tenants</span>
                </a>
                <a href="{{ route('superadmin.approvals') }}" class="nav-link {{ request()->routeIs('superadmin.approvals') ? 'active' : '' }}">
                    <span class="nav-icon">⏳</span>
                    <span>Approvals</span>
                    @if($pendingCount > 0)
                        <span class="nav-badge" style="background:#f59e0b;color:white;">{{ $pendingCount }}</span>
                    @endif
                </a>
                <a href="{{ route('superadmin.notifications') }}" class="nav-link {{ request()->routeIs('superadmin.notifications*') ? 'active' : '' }}">
                    <span class="nav-icon">🔔</span>
                    <span>Notifications</span>
                </a>
            </div>

            @if(session('impersonating_as'))
            <div class="nav-section">
                <div class="nav-title">Session</div>
                <form method="POST" action="{{ route('superadmin.stop-impersonating') }}">
                    @csrf
                    <button type="submit" class="nav-link" style="width:100%;text-align:left;background:rgba(245,158,11,0.15);color:#f59e0b;border:none;cursor:pointer;">
                        <span class="nav-icon">⏹</span><span>Stop Impersonating</span>
                    </button>
                </form>
            </div>
            @endif
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <x-avatar :user="auth()->user()" :size="28" />
                <div style="flex:1;min-width:0;">
                    <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                    <div class="sidebar-user-role">Superadmin</div>
                </div>
            </div>
        </div>
    </aside>

    <main class="main-content">
        @if(session('impersonating_as'))
        <div class="impersonating-bar">
            <span>⚠ Impersonating a tenant admin.</span>
            <form method="POST" action="{{ route('superadmin.stop-impersonating') }}" style="display:inline;">
                @csrf
                <button type="submit" style="background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.4);color:white;padding:4px 12px;border-radius:6px;cursor:pointer;font-size:0.8rem;font-weight:600;">Stop</button>
            </form>
        </div>
        @endif

        <header class="header">
            <div class="header-left">
                <button class="mobile-menu-toggle" id="mobileMenuToggle">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="11" x2="19" y2="11"/><line x1="3" y1="6" x2="19" y2="6"/><line x1="3" y1="16" x2="19" y2="16"/>
                    </svg>
                </button>
            </div>
            <div class="header-right">
                <div class="user-menu">
                    @include('layouts.notification-toast-stack')
                    <x-avatar :user="auth()->user()" :size="32" />
                    <div class="user-info">
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">Superadmin</div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="btn btn-ghost btn-sm">Profile</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;margin:0;" data-confirm="Are you sure you want to log out?">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm">Logout</button>
                    </form>
                </div>
            </div>
        </header>

        <div class="content">
            @if(session('success'))<div data-success="{{ session('success') }}"></div>@endif
            @if(session('error'))<div data-error="{{ session('error') }}"></div>@endif
            @if(session('warning'))<div data-warning="{{ session('warning') }}"></div>@endif
            @yield('content')
        </div>
    </main>
</div>

<!-- Confirm Modal -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal">
        <div class="modal-header">
            <h2 class="modal-title" id="modalTitle">Confirm</h2>
            <button class="modal-close" id="modalClose">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body" id="modalBody"></div>
        <div class="modal-footer" id="modalFooter">
            <button class="btn btn-secondary" id="modalCancel">Cancel</button>
            <button class="btn btn-danger" id="modalConfirm">Confirm</button>
        </div>
    </div>
</div>

<!-- Reject Reason Modal -->
<div class="modal-overlay" id="rejectModal">
    <div class="modal">
        <div class="modal-header">
            <h2 class="modal-title">Reject Registration</h2>
            <button class="modal-close" id="rejectModalClose">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <p style="margin-bottom:12px;color:var(--text-secondary);">Provide a reason for rejection (optional). This will be emailed to the registrant.</p>
            <textarea id="rejectReasonInput" class="form-input" rows="3" placeholder="e.g. Incomplete information, duplicate registration..."></textarea>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" id="rejectModalCancel">Cancel</button>
            <button class="btn btn-danger" id="rejectModalConfirm">Reject</button>
        </div>
    </div>
</div>

<div class="toast-container" id="toastContainer"></div>

<script>
// Toast
const toastContainer = document.getElementById('toastContainer');
function showToast(message, type = 'success') {
    const icons = { success:'✓', error:'✕', warning:'⚠', info:'ℹ' };
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<div class="toast-content"><div class="toast-message">${message}</div></div><button class="toast-close" onclick="this.parentElement.remove()">✕</button>`;
    toastContainer.appendChild(t);
    setTimeout(() => t.classList.add('show'), 10);
    setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300); }, 5000);
}

// Confirm Modal
const overlay = document.getElementById('modalOverlay');
const modalBody = document.getElementById('modalBody');
const modalConfirm = document.getElementById('modalConfirm');
const modalCancel = document.getElementById('modalCancel');
const modalClose = document.getElementById('modalClose');
let pendingForm = null;

function closeModal() { overlay.classList.remove('active'); pendingForm = null; }
[modalCancel, modalClose].forEach(el => el.addEventListener('click', closeModal));
overlay.addEventListener('click', e => { if (e.target === overlay) closeModal(); });
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

// data-delete handler
document.addEventListener('click', e => {
    const btn = e.target.closest('[data-delete]');
    if (!btn) return;
    e.preventDefault();
    modalBody.textContent = btn.dataset.delete || 'Are you sure?';
    document.getElementById('modalTitle').textContent = 'Delete Confirmation';
    modalConfirm.textContent = 'Delete';
    pendingForm = btn.closest('form');
    overlay.classList.add('active');
});
modalConfirm.addEventListener('click', () => { if (pendingForm) pendingForm.submit(); closeModal(); });

// data-confirm handler (forms)
document.addEventListener('submit', e => {
    const form = e.target;
    if (form.dataset.confirm) {
        e.preventDefault();
        const isLogout = form.action && form.action.includes('logout');
        modalBody.textContent = form.dataset.confirm;
        document.getElementById('modalTitle').textContent = isLogout ? 'Log Out' : 'Confirm Action';
        modalConfirm.textContent = isLogout ? 'Log Out' : 'Continue';
        pendingForm = form;
        overlay.classList.add('active');
    }
});

// Reject Modal
const rejectModal = document.getElementById('rejectModal');
let pendingRejectForm = null;
window.openRejectModal = function(formId) {
    pendingRejectForm = document.getElementById(formId);
    document.getElementById('rejectReasonInput').value = '';
    rejectModal.classList.add('active');
};
document.getElementById('rejectModalConfirm').addEventListener('click', () => {
    if (!pendingRejectForm) return;
    pendingRejectForm.querySelector('[name=reason]').value = document.getElementById('rejectReasonInput').value;
    pendingRejectForm.submit();
});
['rejectModalClose','rejectModalCancel'].forEach(id => {
    document.getElementById(id).addEventListener('click', () => { rejectModal.classList.remove('active'); pendingRejectForm = null; });
});
rejectModal.addEventListener('click', e => { if (e.target === rejectModal) { rejectModal.classList.remove('active'); pendingRejectForm = null; } });

// Mobile menu
document.getElementById('mobileMenuToggle').addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('active');
});
document.addEventListener('click', e => {
    if (window.innerWidth <= 768) {
        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('mobileMenuToggle');
        if (!sidebar.contains(e.target) && !toggle.contains(e.target)) sidebar.classList.remove('active');
    }
});

// Flash messages
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-success]').forEach(el => { showToast(el.dataset.success, 'success'); el.remove(); });
    document.querySelectorAll('[data-error]').forEach(el => { showToast(el.dataset.error, 'error'); el.remove(); });
    document.querySelectorAll('[data-warning]').forEach(el => { showToast(el.dataset.warning, 'warning'); el.remove(); });
});
</script>
@stack('scripts')
</body>
</html>
