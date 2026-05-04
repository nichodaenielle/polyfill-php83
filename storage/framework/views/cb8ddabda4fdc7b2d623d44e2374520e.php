<?php $__env->startSection('title', 'Tenants'); ?>

<?php $__env->startSection('content'); ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.5rem;font-weight:700;">Tenants</h1>
        <p style="color:var(--text-secondary);margin-top:4px;">All registered organizations</p>
    </div>
    <a href="<?php echo e(route('superadmin.tenants.create')); ?>" class="btn btn-primary">+ New Tenant</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="<?php echo e(route('superadmin.tenants.index')); ?>" style="display:flex;gap:12px;flex-wrap:wrap;">
        <input type="text" name="search" class="form-input" style="flex:1;min-width:200px;"
               placeholder="Search by name..." value="<?php echo e(request('search')); ?>">
        <select name="status" class="form-input" style="width:180px;">
            <option value="">All Statuses</option>
            <option value="active"               <?php echo e(request('status') === 'active'               ? 'selected' : ''); ?>>Active</option>
            <option value="pending_approval"      <?php echo e(request('status') === 'pending_approval'      ? 'selected' : ''); ?>>Pending Approval</option>
            <option value="pending_verification"  <?php echo e(request('status') === 'pending_verification'  ? 'selected' : ''); ?>>Pending Verification</option>
            <option value="rejected"              <?php echo e(request('status') === 'rejected'              ? 'selected' : ''); ?>>Rejected</option>
            <option value="suspended"             <?php echo e(request('status') === 'suspended'             ? 'selected' : ''); ?>>Suspended</option>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
        <?php if(request('search') || request('status')): ?>
            <a href="<?php echo e(route('superadmin.tenants.index')); ?>" class="btn btn-ghost">Clear</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <?php if($tenants->isEmpty()): ?>
        <div class="empty-state">
            <div class="empty-state-icon">🏢</div>
            <div class="empty-state-title">No tenants found</div>
            <div class="empty-state-description">Create the first tenant to get started.</div>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Organization</th>
                        <th>Domain</th>
                        <th>Users</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $tenants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tenant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td style="font-weight:500;"><?php echo e($tenant->settings['org_name'] ?? $tenant->name); ?></td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);font-family:monospace;"><?php echo e($tenant->domain); ?></td>
                            <td><?php echo e($tenant->users_count); ?></td>
                            <td>
                                <span class="badge <?php echo e($tenant->status === 'active' ? 'badge-success' : ($tenant->status === 'pending_approval' ? 'badge-warning' : ($tenant->status === 'pending_verification' ? 'badge-primary' : 'badge-danger'))); ?>">
                                    <?php echo e(ucfirst(str_replace('_', ' ', $tenant->status ?? ($tenant->is_active ? 'active' : 'suspended')))); ?>

                                </span>
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);"><?php echo e($tenant->created_at->format('M d, Y')); ?></td>
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    <a href="<?php echo e(route('superadmin.tenants.edit', $tenant)); ?>" class="btn btn-sm btn-secondary">Edit</a>

                                    <form method="POST" action="<?php echo e(route('superadmin.tenants.toggle', $tenant)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-sm <?php echo e($tenant->is_active ? 'btn-warning' : 'btn-success'); ?>">
                                            <?php echo e($tenant->is_active ? 'Suspend' : 'Activate'); ?>

                                        </button>
                                    </form>

                                    <?php if($tenant->status === 'pending_approval'): ?>
                                        <form method="POST" action="<?php echo e(route('superadmin.tenants.approve', $tenant)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-sm btn-success">✓ Approve</button>
                                        </form>
                                        <form method="POST" action="<?php echo e(route('superadmin.tenants.reject', $tenant)); ?>" id="reject-form-<?php echo e($tenant->id); ?>">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="reason" id="reject-reason-<?php echo e($tenant->id); ?>">
                                            <button type="button" class="btn btn-sm btn-danger"
                                                onclick="rejectTenant(<?php echo e($tenant->id); ?>)">✕ Reject</button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if($tenant->users_count > 0): ?>
                                        <form method="POST" action="<?php echo e(route('superadmin.impersonate', $tenant)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-sm btn-ghost">Impersonate</button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if($tenant->users_count === 0): ?>
                                        <form method="POST" action="<?php echo e(route('superadmin.tenants.destroy', $tenant)); ?>">
                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                data-delete="Delete tenant <?php echo e($tenant->name); ?>? This cannot be undone.">
                                                Delete
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div style="margin-top:16px;">
            <?php echo e($tenants->withQueryString()->links()); ?>

        </div>
    <?php endif; ?>
</div>


<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function rejectTenant(id) {
    const reason = prompt('Rejection reason (optional):');
    if (reason === null) return;
    document.getElementById('reject-reason-' + id).value = reason;
    document.getElementById('reject-form-' + id).submit();
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.superadmin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/superadmin/tenants/index.blade.php ENDPATH**/ ?>