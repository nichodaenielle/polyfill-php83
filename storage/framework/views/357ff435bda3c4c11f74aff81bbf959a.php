<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Superadmin'); ?> | <?php echo e(config('branding.app_name')); ?> Superadmin</title>
    <style>
        :root {
            --primary: #0f172a;
            --accent: #7c3aed;
            --accent-light: #a78bfa;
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
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; background:var(--background); color:var(--text-primary); line-height:1.6; }
        .app-container { display:flex; min-height:100vh; }

        .sidebar {
            width:260px; background:linear-gradient(180deg,#1e1b4b 0%,#0f0a2e 100%);
            color:white; display:flex; flex-direction:column; position:fixed;
            height:100vh; left:0; top:0; z-index:1000;
            box-shadow:4px 0 24px rgba(0,0,0,0.15);
        }
        .sidebar-header { padding:24px 20px; border-bottom:1px solid rgba(255,255,255,0.08); }
        .brand { display:flex; align-items:center; gap:12px; text-decoration:none; }
        .brand-icon {
            width:38px; height:38px; background:linear-gradient(135deg,#7c3aed,#a78bfa);
            border-radius:10px; display:flex; align-items:center; justify-content:center;
            font-weight:700; font-size:1rem; color:white;
        }
        .brand-name { font-size:1rem; font-weight:800; color:white; line-height:1; }
        .brand-sub { font-size:0.7rem; color:rgba(255,255,255,0.5); margin-top:2px; letter-spacing:0.05em; text-transform:uppercase; }

        .sidebar-nav { flex:1; padding:20px 0; overflow-y:auto; }
        .nav-title { padding:0 20px 8px; font-size:0.6rem; font-weight:700; text-transform:uppercase; letter-spacing:0.1em; opacity:0.4; color:#a78bfa; }
        .nav-link {
            display:flex; align-items:center; gap:12px; padding:12px 20px;
            color:rgba(255,255,255,0.65); text-decoration:none;
            transition:var(--transition); margin:2px 10px; border-radius:10px;
            font-weight:500; font-size:0.875rem;
        }
        .nav-link:hover { background:rgba(255,255,255,0.08); color:white; transform:translateX(3px); }
        .nav-link.active {
            background:linear-gradient(135deg,#7c3aed,#a78bfa); color:white;
            box-shadow:0 4px 12px rgba(124,58,237,0.35);
        }
        .nav-icon { width:18px; height:18px; display:flex; align-items:center; justify-content:center; font-size:1rem; }

        .impersonating-bar {
            background:linear-gradient(135deg,#f59e0b,#d97706);
            color:white; padding:10px 20px;
            display:flex; align-items:center; justify-content:space-between;
            font-size:0.8rem; font-weight:600;
        }

        .main-content { flex:1; margin-left:260px; display:flex; flex-direction:column; min-height:100vh; }
        .header {
            background:var(--surface); border-bottom:1px solid var(--border);
            padding:14px 24px; display:flex; align-items:center;
            justify-content:space-between; position:sticky; top:0; z-index:100;
        }
        .page-title { font-size:1.25rem; font-weight:600; color:var(--text-primary); }
        .content { flex:1; padding:24px; max-width:1400px; margin:0 auto; width:100%; }

        /* Reuse component styles */
        .card { background:var(--surface); border-radius:var(--radius-lg); border:1px solid var(--border); padding:24px; margin-bottom:24px; }
        .card-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; }
        .card-title { font-size:1.125rem; font-weight:600; }
        .card-subtitle { font-size:0.875rem; color:var(--text-secondary); margin-top:4px; }
        .stats-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:20px; margin-bottom:28px; }
        .stat-card { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:20px; }
        .stat-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:12px; }
        .stat-icon { width:44px; height:44px; border-radius:var(--radius); display:flex; align-items:center; justify-content:center; font-size:1.2rem; }
        .stat-icon.primary { background:rgba(124,58,237,0.1); color:#7c3aed; }
        .stat-icon.success { background:rgba(16,185,129,0.1); color:var(--success); }
        .stat-icon.warning { background:rgba(245,158,11,0.1); color:var(--warning); }
        .stat-icon.danger  { background:rgba(239,68,68,0.1);  color:var(--danger); }
        .stat-value { font-size:1.75rem; font-weight:700; line-height:1; }
        .stat-label { font-size:0.875rem; color:var(--text-secondary); margin-top:4px; }
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:10px 18px; border-radius:8px; font-size:0.875rem; font-weight:600; text-decoration:none; border:1px solid transparent; cursor:pointer; transition:var(--transition); white-space:nowrap; font-family:inherit; }
        .btn-sm { padding:7px 14px; font-size:0.8rem; }
        .btn-primary { background:linear-gradient(135deg,#7c3aed,#6d28d9); color:white; border:none; }
        .btn-primary:hover { background:linear-gradient(135deg,#6d28d9,#5b21b6); transform:translateY(-1px); }
        .btn-secondary { background:#fff; color:#374151; border:1px solid #d1d5db; }
        .btn-secondary:hover { background:#f9fafb; border-color:#9ca3af; transform:translateY(-1px); }
        .btn-ghost { background:transparent; color:#6b7280; border:1px solid transparent; }
        .btn-ghost:hover { background:#f9fafb; color:#374151; border-color:#e5e7eb; }
        .btn-success { background:linear-gradient(135deg,var(--success),#059669); color:white; border:none; }
        .btn-success:hover { transform:translateY(-1px); }
        .btn-warning { background:linear-gradient(135deg,var(--warning),#d97706); color:white; border:none; }
        .btn-warning:hover { transform:translateY(-1px); }
        .btn-danger { background:linear-gradient(135deg,var(--danger),#dc2626); color:white; border:none; }
        .btn-danger:hover { transform:translateY(-1px); }
        .badge { display:inline-flex; align-items:center; padding:3px 8px; border-radius:9999px; font-size:0.7rem; font-weight:600; text-transform:uppercase; letter-spacing:0.05em; }
        .badge-success { background:rgba(16,185,129,0.1); color:var(--success); }
        .badge-danger  { background:rgba(239,68,68,0.1);  color:var(--danger); }
        .badge-primary { background:rgba(124,58,237,0.1); color:#7c3aed; }
        .badge-warning { background:rgba(245,158,11,0.1); color:var(--warning); }
        .table-container { border:1px solid var(--border); border-radius:var(--radius-lg); overflow:hidden; }
        .table { width:100%; border-collapse:collapse; }
        .table th { background:var(--background); padding:11px 16px; text-align:left; font-size:0.72rem; font-weight:600; text-transform:uppercase; letter-spacing:0.05em; color:var(--text-secondary); border-bottom:1px solid var(--border); }
        .table td { padding:14px 16px; border-bottom:1px solid var(--border); font-size:0.875rem; }
        .table tr:hover td { background:var(--background); }
        .empty-state { text-align:center; padding:48px 24px; color:var(--text-secondary); }
        .empty-state-icon { font-size:2.5rem; margin-bottom:12px; opacity:0.5; }
        .empty-state-title { font-size:1.1rem; font-weight:600; margin-bottom:6px; color:var(--text-primary); }
        .empty-state-description { font-size:0.875rem; }
        .form-input {
            padding:10px 14px; border:1.5px solid var(--border); border-radius:8px;
            font-size:0.875rem; font-family:inherit; background:var(--surface);
            width:100%; color:var(--text-primary); transition:border-color 0.2s,box-shadow 0.2s;
        }
        .form-input:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(124,58,237,0.12); }
        .form-label { font-size:0.875rem; font-weight:500; color:var(--text-primary); }
        .form-field { display:flex; flex-direction:column; gap:6px; }
        .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; }
        .page-header-title { font-size:1.5rem; font-weight:700; }
        .page-header-sub { color:var(--text-secondary); margin-top:4px; font-size:0.875rem; }
        .error-box { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; padding:14px 16px; border-radius:8px; margin-bottom:20px; }
        .error-box ul { margin:0; padding-left:16px; }

        /* Toast */
        .toast-container { position:fixed; top:20px; right:20px; z-index:10000; display:flex; flex-direction:column; gap:10px; }
        .toast { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:14px; min-width:280px; box-shadow:var(--shadow-lg); display:flex; align-items:center; gap:10px; transform:translateX(110%); transition:var(--transition); }
        .toast.show { transform:translateX(0); }
        .toast.success { border-left:4px solid var(--success); }
        .toast.error   { border-left:4px solid var(--danger); }
        .toast.warning { border-left:4px solid var(--warning); }
        .toast-message { flex:1; font-size:0.875rem; }
        .toast-close { background:none; border:none; color:var(--text-muted); cursor:pointer; padding:2px; }

        /* Modal */
        .modal-overlay { position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.5); display:flex; align-items:center; justify-content:center; z-index:9999; opacity:0; visibility:hidden; transition:var(--transition); }
        .modal-overlay.active { opacity:1; visibility:visible; }
        .modal { background:var(--surface); border-radius:var(--radius-lg); max-width:480px; width:90%; transform:scale(0.9); transition:var(--transition); }
        .modal-overlay.active .modal { transform:scale(1); }
        .modal-header { padding:20px 20px 0; display:flex; align-items:center; justify-content:space-between; }
        .modal-title { font-size:1.1rem; font-weight:600; }
        .modal-close { width:30px; height:30px; border:none; background:transparent; cursor:pointer; border-radius:6px; color:var(--text-secondary); }
        .modal-close:hover { background:var(--background); }
        .modal-body { padding:20px; font-size:0.875rem; color:var(--text-secondary); }
        .modal-footer { padding:0 20px 20px; display:flex; gap:10px; justify-content:flex-end; }
    </style>
</head>
<body>
<div class="app-container">
    <aside class="sidebar">
        <div class="sidebar-header">
            <a href="<?php echo e(route('superadmin.dashboard')); ?>" class="brand">
                <?php if(config('branding.logo_white_url')): ?>
                    <div style="background:rgba(255,255,255,0.12);border-radius:10px;padding:6px 10px;display:flex;align-items:center;">
                        <img src="<?php echo e(config('branding.logo_white_url')); ?>" alt="<?php echo e(config('branding.app_name')); ?>"
                             style="height:28px;width:auto;object-fit:contain;">
                    </div>
                    <div>
                        <div class="brand-sub" style="opacity:0.9;font-size:0.65rem;">Superadmin Panel</div>
                    </div>
                <?php else: ?>
                    <div class="brand-icon">SA</div>
                    <div>
                        <div class="brand-name"><?php echo e(config('branding.app_name')); ?></div>
                        <div class="brand-sub">Superadmin</div>
                    </div>
                <?php endif; ?>
            </a>
        </div>
        <nav class="sidebar-nav">
            <?php $pendingCount = \App\Models\Tenant::where('status', \App\Models\Tenant::STATUS_PENDING_APPROVAL)->count(); ?>
            <div style="margin-bottom:24px;">
                <div class="nav-title">Overview</div>
                <a href="<?php echo e(route('superadmin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('superadmin.dashboard') ? 'active' : ''); ?>">
                    <span class="nav-icon">🏠</span><span>Dashboard</span>
                </a>
            </div>
            <div style="margin-bottom:24px;">
                <div class="nav-title">Management</div>
                <a href="<?php echo e(route('superadmin.tenants.index')); ?>" class="nav-link <?php echo e(request()->routeIs('superadmin.tenants*') ? 'active' : ''); ?>">
                    <span class="nav-icon">🏢</span><span>Tenants</span>
                </a>
                <a href="<?php echo e(route('superadmin.approvals')); ?>" class="nav-link <?php echo e(request()->routeIs('superadmin.approvals') ? 'active' : ''); ?>" style="justify-content:space-between;">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <span class="nav-icon">⏳</span><span>Approvals</span>
                    </div>
                    <?php if($pendingCount > 0): ?>
                        <span style="background:#f59e0b;color:white;font-size:0.65rem;font-weight:700;padding:2px 7px;border-radius:9999px;min-width:20px;text-align:center;"><?php echo e($pendingCount); ?></span>
                    <?php endif; ?>
                </a>
            </div>
            <?php if(session('impersonating_as')): ?>
            <div style="margin-bottom:24px;">
                <div class="nav-title">Session</div>
                <form method="POST" action="<?php echo e(route('superadmin.stop-impersonating')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="nav-link" style="width:100%;text-align:left;background:rgba(245,158,11,0.15);color:#f59e0b;border:none;cursor:pointer;">
                        <span class="nav-icon">⏹</span><span>Stop Impersonating</span>
                    </button>
                </form>
            </div>
            <?php endif; ?>
            <div style="margin-bottom:24px;">
                <div class="nav-title">Account</div>
                <a href="<?php echo e(route('profile.edit')); ?>" class="nav-link <?php echo e(request()->routeIs('profile*') ? 'active' : ''); ?>">
                    <span class="nav-icon">👤</span><span>Profile</span>
                </a>
            </div>
        </nav>
    </aside>

    <main class="main-content">
        <?php if(session('impersonating_as')): ?>
        <div class="impersonating-bar">
            <span>⚠ You are impersonating a tenant admin.</span>
            <form method="POST" action="<?php echo e(route('superadmin.stop-impersonating')); ?>" style="display:inline;">
                <?php echo csrf_field(); ?>
                <button type="submit" style="background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.4);color:white;padding:4px 12px;border-radius:6px;cursor:pointer;font-size:0.8rem;font-weight:600;">Stop</button>
            </form>
        </div>
        <?php endif; ?>

        <header class="header">
            <h1 class="page-title"><?php echo $__env->yieldContent('title', 'Superadmin'); ?></h1>
            <div style="display:flex;align-items:center;gap:12px;">
                <span style="font-size:0.875rem;color:var(--text-secondary);"><?php echo e(auth()->user()->name); ?></span>
                <span class="badge badge-primary">Superadmin</span>
                <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-ghost btn-sm">Logout</button>
                </form>
            </div>
        </header>

        <div class="content">
            <?php if(session('success')): ?>
                <div data-success="<?php echo e(session('success')); ?>"></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div data-error="<?php echo e(session('error')); ?>"></div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>
</div>

<div class="toast-container" id="toastContainer"></div>

<div class="modal-overlay" id="modalOverlay">
    <div class="modal">
        <div class="modal-header">
            <h2 class="modal-title" id="modalTitle">Confirm</h2>
            <button class="modal-close" id="modalClose">✕</button>
        </div>
        <div class="modal-body" id="modalBody"></div>
        <div class="modal-footer" id="modalFooter">
            <button class="btn btn-secondary" id="modalCancel">Cancel</button>
            <button class="btn btn-danger" id="modalConfirm">Confirm</button>
        </div>
    </div>
</div>

<script>
const toastContainer = document.getElementById('toastContainer');
function showToast(message, type = 'success') {
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<div class="toast-message">${message}</div><button class="toast-close" onclick="this.parentElement.remove()">✕</button>`;
    toastContainer.appendChild(t);
    setTimeout(() => t.classList.add('show'), 10);
    setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300); }, 5000);
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-success]').forEach(el => { showToast(el.dataset.success, 'success'); el.remove(); });
    document.querySelectorAll('[data-error]').forEach(el => { showToast(el.dataset.error, 'error'); el.remove(); });
});

// Delete confirmation
const overlay = document.getElementById('modalOverlay');
const modalBody = document.getElementById('modalBody');
const modalConfirm = document.getElementById('modalConfirm');
const modalCancel = document.getElementById('modalCancel');
const modalClose = document.getElementById('modalClose');

let pendingForm = null;

document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-delete]');
    if (!btn) return;
    e.preventDefault();
    modalBody.textContent = btn.dataset.delete || 'Are you sure?';
    pendingForm = btn.closest('form');
    overlay.classList.add('active');
});

modalConfirm.addEventListener('click', () => { if (pendingForm) pendingForm.submit(); overlay.classList.remove('active'); });
[modalCancel, modalClose].forEach(el => el.addEventListener('click', () => overlay.classList.remove('active')));
overlay.addEventListener('click', (e) => { if (e.target === overlay) overlay.classList.remove('active'); });
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\www\RECAP\resources\views/layouts/superadmin.blade.php ENDPATH**/ ?>