<?php $__env->startSection('title', 'My Profile'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:700px;margin:0 auto;">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h1 style="font-size:1.75rem;font-weight:700;">My Profile</h1>
            <p style="color:var(--text-secondary);margin-top:4px;">Your account information</p>
        </div>
        <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-primary">✎ Edit Profile</a>
    </div>

    <div class="card" style="margin-bottom:20px;">
        <div class="card-header">
            <h3 class="card-title">Account Details</h3>
        </div>
        <div style="display:flex;flex-direction:column;gap:16px;">
            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--border);">
                <span style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);">Name</span>
                <span style="font-weight:500;"><?php echo e($user->name); ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--border);">
                <span style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);">Email</span>
                <span style="font-weight:500;"><?php echo e($user->email); ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--border);">
                <span style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);">Role(s)</span>
                <div style="display:flex;gap:6px;flex-wrap:wrap;justify-content:flex-end;">
                    <?php if($user->is_superadmin): ?>
                        <span class="badge badge-danger">Superadmin</span>
                    <?php else: ?>
                        <?php $__currentLoopData = $user->roles ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="badge badge-primary"><?php echo e(ucfirst($role)); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </div>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--border);">
                <span style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);">Status</span>
                <span class="badge <?php echo e($user->is_active ? 'badge-success' : 'badge-danger'); ?>">
                    <?php echo e($user->is_active ? 'Active' : 'Inactive'); ?>

                </span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;">
                <span style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);">Member Since</span>
                <span style="font-weight:500;"><?php echo e($user->created_at->format('M d, Y')); ?></span>
            </div>
        </div>
    </div>

    <?php if(!$user->is_superadmin && $user->tenant): ?>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Organization</h3>
        </div>
        <div style="display:flex;flex-direction:column;gap:16px;">
            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--border);">
                <span style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);">Organization</span>
                <span style="font-weight:500;"><?php echo e($user->tenant->settings['org_name'] ?? $user->tenant->name); ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;">
                <span style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);">Tenant Status</span>
                <span class="badge <?php echo e($user->tenant->is_active ? 'badge-success' : 'badge-danger'); ?>">
                    <?php echo e($user->tenant->is_active ? 'Active' : 'Suspended'); ?>

                </span>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make(auth()->user()->is_superadmin ? 'layouts.superadmin' : 'layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/profile/show.blade.php ENDPATH**/ ?>