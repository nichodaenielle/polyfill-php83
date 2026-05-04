<?php $__env->startSection('title', 'Edit Tenant'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:700px;margin:0 auto;">

    <div class="page-header">
        <div>
            <div class="page-header-title">Edit Tenant</div>
            <div class="page-header-sub"><?php echo e($tenant->settings['org_name'] ?? $tenant->name); ?></div>
        </div>
        <a href="<?php echo e(route('superadmin.tenants.index')); ?>" class="btn btn-secondary">← Back</a>
    </div>

    
    <div class="card">
        <div class="card-header"><h3 class="card-title">Organization Details</h3></div>

        <?php if($errors->any()): ?>
            <div class="error-box"><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('superadmin.tenants.update', $tenant)); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div style="display:flex;flex-direction:column;gap:16px;">

                <div class="form-field">
                    <label class="form-label">Organization Name *</label>
                    <input type="text" name="org_name" class="form-input"
                           value="<?php echo e(old('org_name', $tenant->settings['org_name'] ?? $tenant->name)); ?>" required>
                </div>

                <div class="form-field">
                    <label class="form-label">Status</label>
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                               <?php echo e(old('is_active', $tenant->is_active) ? 'checked' : ''); ?>

                               style="width:16px;height:16px;accent-color:var(--accent);">
                        <span style="font-size:0.875rem;">Active — users of this tenant can log in</span>
                    </label>
                </div>

                <div style="padding:12px 16px;background:var(--background);border-radius:8px;border:1px solid var(--border);font-size:0.875rem;">
                    <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:8px;">Tenant Info</div>
                    <div style="display:flex;flex-direction:column;gap:4px;">
                        <div><span style="color:var(--text-secondary);">Domain:</span> <code><?php echo e($tenant->domain); ?></code></div>
                        <div><span style="color:var(--text-secondary);">Users:</span> <?php echo e($tenant->users()->count()); ?></div>
                        <div><span style="color:var(--text-secondary);">Created:</span> <?php echo e($tenant->created_at->format('M d, Y')); ?></div>
                    </div>
                </div>

                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="<?php echo e(route('superadmin.tenants.index')); ?>" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>

    
    <?php if(in_array($tenant->status, ['pending_verification', 'pending_approval', 'rejected'])): ?>
    <div class="card" style="border-left:4px solid <?php echo e($tenant->status === 'pending_approval' ? 'var(--warning)' : ($tenant->status === 'rejected' ? 'var(--danger)' : 'var(--text-muted)')); ?>;">
        <div class="card-header">
            <h3 class="card-title">Registration Review</h3>
            <span class="badge <?php echo e($tenant->status === 'pending_approval' ? 'badge-warning' : ($tenant->status === 'rejected' ? 'badge-danger' : 'badge-primary')); ?>">
                <?php echo e(ucfirst(str_replace('_', ' ', $tenant->status))); ?>

            </span>
        </div>
        <div style="display:flex;flex-direction:column;gap:12px;font-size:0.875rem;">
            <div style="display:flex;gap:24px;flex-wrap:wrap;">
                <div><span style="color:var(--text-secondary);">Email Verified:</span>
                    <strong><?php echo e($tenant->email_verified_at ? $tenant->email_verified_at->format('M d, Y H:i') : 'Not yet'); ?></strong>
                </div>
                <div><span style="color:var(--text-secondary);">Registered:</span>
                    <strong><?php echo e($tenant->created_at->format('M d, Y H:i')); ?></strong>
                </div>
            </div>
            <?php if($tenant->registration_notes): ?>
            <div style="background:#fef9c3;border:1px solid #fde68a;border-radius:8px;padding:12px 14px;color:#92400e;">
                <strong>Message from registrant:</strong><br><?php echo e($tenant->registration_notes); ?>

            </div>
            <?php endif; ?>
            <?php if($tenant->status === 'pending_approval'): ?>
            <div style="display:flex;gap:12px;margin-top:4px;flex-wrap:wrap;align-items:center;">
                <form method="POST" action="<?php echo e(route('superadmin.tenants.approve', $tenant)); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-success">✓ Approve & Activate</button>
                </form>
                <form method="POST" action="<?php echo e(route('superadmin.tenants.reject', $tenant)); ?>" id="reject-form">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="reason" id="reject-reason">
                    <button type="button" class="btn btn-danger" onclick="doReject()">✕ Reject</button>
                </form>
            </div>
            <?php elseif($tenant->status === 'rejected'): ?>
            <form method="POST" action="<?php echo e(route('superadmin.tenants.approve', $tenant)); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-success">↩ Reconsider & Approve</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    
    <div class="card">
        <div class="card-header"><h3 class="card-title">Quick Actions</h3></div>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <form method="POST" action="<?php echo e(route('superadmin.tenants.toggle', $tenant)); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn <?php echo e($tenant->is_active ? 'btn-warning' : 'btn-success'); ?>">
                    <?php echo e($tenant->is_active ? '⏸ Suspend Tenant' : '▶ Activate Tenant'); ?>

                </button>
            </form>
            <?php if($tenant->users()->count() > 0): ?>
                <form method="POST" action="<?php echo e(route('superadmin.impersonate', $tenant)); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-secondary">👤 Impersonate Admin</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    
    <?php if($tenant->users()->count() === 0): ?>
    <div class="card" style="border-color:#fecaca;">
        <div class="card-header"><h3 class="card-title" style="color:var(--danger);">Danger Zone</h3></div>
        <p style="font-size:0.875rem;color:var(--text-secondary);margin-bottom:16px;">
            Permanently delete this tenant. Only possible when the tenant has no users.
        </p>
        <form method="POST" action="<?php echo e(route('superadmin.tenants.destroy', $tenant)); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-danger"
                data-delete="Permanently delete tenant <?php echo e($tenant->name); ?>?">
                Delete Tenant
            </button>
        </form>
    </div>
    <?php endif; ?>

</div>

<script>
function doReject() {
    const reason = prompt('Rejection reason (optional):');
    if (reason === null) return;
    document.getElementById('reject-reason').value = reason;
    document.getElementById('reject-form').submit();
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.superadmin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/superadmin/tenants/edit.blade.php ENDPATH**/ ?>