<?php $__env->startSection('title', 'Pending Approvals'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-header">
    <div>
        <div class="page-header-title">Pending Approvals</div>
        <div class="page-header-sub">Organizations that have verified their email and are awaiting review</div>
    </div>
</div>

<?php if($tenants->isEmpty()): ?>
    <div class="card">
        <div class="empty-state">
            <div class="empty-state-icon">✅</div>
            <div class="empty-state-title">All caught up</div>
            <div class="empty-state-description">No organizations are pending approval right now.</div>
        </div>
    </div>
<?php else: ?>
    <div class="card" style="padding:0;">
        <?php $__currentLoopData = $tenants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tenant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $admin = $tenant->users->first(); ?>
            <div style="padding:24px;border-bottom:1px solid var(--border);<?php echo e($loop->last ? 'border-bottom:none;' : ''); ?>">
                <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;">

                    
                    <div style="flex:1;min-width:260px;">
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;">
                            <div style="width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,#7c3aed,#a78bfa);display:flex;align-items:center;justify-content:center;font-weight:700;color:white;font-size:1rem;flex-shrink:0;">
                                <?php echo e(strtoupper(substr($tenant->settings['org_name'] ?? $tenant->name, 0, 1))); ?>

                            </div>
                            <div>
                                <div style="font-weight:700;font-size:1rem;"><?php echo e($tenant->settings['org_name'] ?? $tenant->name); ?></div>
                                <div style="font-size:0.8rem;color:var(--text-secondary);">
                                    Admin: <strong><?php echo e($admin?->name ?? '—'); ?></strong>
                                    &nbsp;·&nbsp; <?php echo e($admin?->email ?? '—'); ?>

                                </div>
                            </div>
                        </div>

                        <div style="display:flex;gap:20px;flex-wrap:wrap;font-size:0.8rem;color:var(--text-secondary);margin-top:10px;">
                            <div>
                                📅 Registered
                                <strong style="color:var(--text-primary);"><?php echo e($tenant->created_at->format('M d, Y')); ?></strong>
                            </div>
                            <div>
                                ✅ Email verified
                                <strong style="color:var(--text-primary);"><?php echo e($tenant->email_verified_at?->format('M d, Y H:i') ?? '—'); ?></strong>
                            </div>
                            <div>
                                ⏱ Waiting
                                <strong style="color:var(--text-primary);"><?php echo e($tenant->email_verified_at?->diffForHumans() ?? '—'); ?></strong>
                            </div>
                        </div>

                        <?php if($tenant->registration_notes): ?>
                            <div style="margin-top:12px;background:#fef9c3;border:1px solid #fde68a;border-radius:8px;padding:10px 14px;font-size:0.8rem;color:#92400e;line-height:1.6;">
                                <strong>Message from registrant:</strong><br>
                                <?php echo e($tenant->registration_notes); ?>

                            </div>
                        <?php endif; ?>
                    </div>

                    
                    <div style="display:flex;flex-direction:column;gap:8px;align-items:flex-end;flex-shrink:0;">
                        <form method="POST" action="<?php echo e(route('superadmin.tenants.approve', $tenant)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-success" style="width:160px;">✓ Approve</button>
                        </form>
                        <form method="POST" action="<?php echo e(route('superadmin.tenants.reject', $tenant)); ?>" id="reject-<?php echo e($tenant->id); ?>">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="reason" id="reason-<?php echo e($tenant->id); ?>">
                            <button type="button" class="btn btn-danger" style="width:160px;"
                                onclick="doReject(<?php echo e($tenant->id); ?>)">✕ Reject</button>
                        </form>
                        <a href="<?php echo e(route('superadmin.tenants.edit', $tenant)); ?>" class="btn btn-secondary" style="width:160px;text-align:center;">
                            View Details
                        </a>
                    </div>

                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div style="margin-top:4px;">
        <?php echo e($tenants->links()); ?>

    </div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function doReject(id) {
    const reason = prompt('Rejection reason (optional):');
    if (reason === null) return;
    document.getElementById('reason-' + id).value = reason;
    document.getElementById('reject-' + id).submit();
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.superadmin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/superadmin/approvals.blade.php ENDPATH**/ ?>