<?php $__env->startSection('title', 'Users'); ?>

<?php $__env->startSection('content'); ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.75rem;font-weight:700;">Users</h1>
        <p style="color:var(--text-secondary);margin-top:4px;">Manage users in your organization</p>
    </div>
    <a href="<?php echo e(route('users.create')); ?>" class="btn btn-primary">+ Add User</a>
</div>


<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="<?php echo e(route('users.index')); ?>" style="display:flex;gap:12px;flex-wrap:wrap;">
        <input type="text" name="search" class="form-input" style="flex:1;min-width:200px;"
               placeholder="Search by name or email..." value="<?php echo e(request('search')); ?>">
        <select name="role" class="form-input" style="width:160px;">
            <option value="">All Roles</option>
            <?php $__currentLoopData = ['admin','staff','teacher','student']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($r); ?>" <?php echo e(request('role') === $r ? 'selected' : ''); ?>><?php echo e(ucfirst($r)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
        <?php if(request('search') || request('role')): ?>
            <a href="<?php echo e(route('users.index')); ?>" class="btn btn-ghost">Clear</a>
        <?php endif; ?>
    </form>
</div>


<div class="card">
    <?php if($users->isEmpty()): ?>
        <div class="empty-state">
            <div class="empty-state-icon">👤</div>
            <div class="empty-state-title">No users found</div>
            <div class="empty-state-description">Add users to your organization to get started.</div>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td style="width:48px;"><?php if (isset($component)) { $__componentOriginal7cfd8f8baef738949d4b6a5e8528bcb4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7cfd8f8baef738949d4b6a5e8528bcb4 = $attributes; } ?>
<?php $component = App\View\Components\Avatar::resolve(['user' => $user,'size' => 32] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Avatar::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7cfd8f8baef738949d4b6a5e8528bcb4)): ?>
<?php $attributes = $__attributesOriginal7cfd8f8baef738949d4b6a5e8528bcb4; ?>
<?php unset($__attributesOriginal7cfd8f8baef738949d4b6a5e8528bcb4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7cfd8f8baef738949d4b6a5e8528bcb4)): ?>
<?php $component = $__componentOriginal7cfd8f8baef738949d4b6a5e8528bcb4; ?>
<?php unset($__componentOriginal7cfd8f8baef738949d4b6a5e8528bcb4); ?>
<?php endif; ?></td>
                            <td style="font-weight:500;">
                                <?php echo e($user->name); ?>

                                <?php if($user->id === auth()->id()): ?>
                                    <span style="font-size:0.7rem;color:var(--text-muted);margin-left:4px;">(you)</span>
                                <?php endif; ?>
                            </td>
                            <td style="color:var(--text-secondary);"><?php echo e($user->email); ?></td>
                            <td>
                                <div style="display:flex;gap:4px;flex-wrap:wrap;">
                                    <?php $__currentLoopData = $user->roles ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="badge badge-primary"><?php echo e(ucfirst($role)); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?php echo e($user->is_active ? 'badge-success' : 'badge-danger'); ?>">
                                    <?php echo e($user->is_active ? 'Active' : 'Inactive'); ?>

                                </span>
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);">
                                <?php echo e($user->created_at->format('M d, Y')); ?>

                            </td>
                            <td>
                                <div style="display:flex;gap:8px;">
                                    <?php if($user->id !== auth()->id()): ?>
                                        <a href="<?php echo e(route('users.edit', $user)); ?>" class="btn btn-sm btn-secondary">Edit</a>
                                        <form method="POST" action="<?php echo e(route('users.destroy', $user)); ?>">
                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                data-delete="Delete <?php echo e($user->name); ?>? This cannot be undone.">
                                                Delete
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-sm btn-ghost">Edit Profile</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:12px;">
            <?php echo $__env->make('layouts.per-page', ['perPage' => $users->perPage()], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo e($users->withQueryString()->links()); ?>

        </div>
    <?php endif; ?>
</div>

<style>
.form-input {
    padding: 10px 14px;
    border: 1px solid var(--border);
    border-radius: 8px;
    font-size: 0.875rem;
    font-family: inherit;
    background: var(--surface);
    width: 100%;
}
.form-input:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
}
</style>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/users/index.blade.php ENDPATH**/ ?>