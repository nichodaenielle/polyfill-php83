<?php $__env->startSection('title', 'Users'); ?>
<?php $__env->startPush('page-hint'); ?>
<?php if (isset($component)) { $__componentOriginalcd35c8872c76fc41f2adbcce50320d2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd35c8872c76fc41f2adbcce50320d2c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hint','data' => ['icon' => '🧑‍💼','dismissKey' => 'users-index']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hint'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => '🧑‍💼','dismiss-key' => 'users-index']); ?>
    Manage all users in your organization. Use <strong>+ Add User</strong> to create an account directly, or <strong>Invite</strong> to send a join link via email.
    You cannot edit your own account here — use <a href="<?php echo e(route('profile.edit')); ?>">Profile</a> instead.
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd35c8872c76fc41f2adbcce50320d2c)): ?>
<?php $attributes = $__attributesOriginalcd35c8872c76fc41f2adbcce50320d2c; ?>
<?php unset($__attributesOriginalcd35c8872c76fc41f2adbcce50320d2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd35c8872c76fc41f2adbcce50320d2c)): ?>
<?php $component = $__componentOriginalcd35c8872c76fc41f2adbcce50320d2c; ?>
<?php unset($__componentOriginalcd35c8872c76fc41f2adbcce50320d2c); ?>
<?php endif; ?>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Users</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;"><?php echo e($users->total()); ?> <?php echo e($users->total() === 1 ? 'user' : 'users'); ?> in your organization</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="<?php echo e(route('invite.create')); ?>" class="btn btn-secondary btn-sm">✉ Invite</a>
        <a href="<?php echo e(route('users.create')); ?>" class="btn btn-primary btn-sm">+ Add User</a>
    </div>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    
    <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--border);flex-wrap:wrap;">
        <form method="GET" action="<?php echo e(route('users.index')); ?>" style="display:flex;gap:8px;flex:1;min-width:200px;flex-wrap:wrap;">
            <?php $__currentLoopData = request()->except(['search','role','page']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" name="<?php echo e($k); ?>" value="<?php echo e($v); ?>">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div style="position:relative;flex:1;min-width:160px;">
                <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;pointer-events:none;">🔍</span>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search name or email…"
                       style="width:100%;padding:7px 12px 7px 30px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                       onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
            </div>
            <select name="role" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;">
                <option value="">All Roles</option>
                <?php $__currentLoopData = ['admin','staff','instructor','student']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($r); ?>" <?php echo e(request('role') === $r ? 'selected' : ''); ?>><?php echo e(ucfirst($r)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            <?php if(request('search') || request('role')): ?>
                <a href="<?php echo e(route('users.index')); ?>" class="btn btn-ghost btn-sm">✕ Clear</a>
            <?php endif; ?>
        </form>
        <div style="margin-left:auto;">
            <?php echo $__env->make('layouts.per-page', ['perPage' => $users->perPage()], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    <?php if($users->isEmpty()): ?>
        <div class="empty-state" style="padding:48px 24px;">
            <div class="empty-state-icon">👤</div>
            <div class="empty-state-title">No users found</div>
            <div class="empty-state-description">Add users to your organization to get started.</div>
        </div>
    <?php else: ?>
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="width:40px;"></th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td style="padding:8px 12px;"><?php if (isset($component)) { $__componentOriginal7cfd8f8baef738949d4b6a5e8528bcb4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7cfd8f8baef738949d4b6a5e8528bcb4 = $attributes; } ?>
<?php $component = App\View\Components\Avatar::resolve(['user' => $user,'size' => 28] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <td style="padding:8px 12px;font-size:0.82rem;font-weight:600;">
                            <?php echo e($user->name); ?>

                            <?php if($user->id === auth()->id()): ?>
                                <span style="font-size:0.68rem;color:var(--text-muted);font-weight:400;"> (you)</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:8px 12px;font-size:0.78rem;color:var(--text-secondary);"><?php echo e($user->email); ?></td>
                        <td style="padding:8px 12px;">
                            <div style="display:flex;gap:4px;flex-wrap:wrap;">
                                <?php $__currentLoopData = $user->roles ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="badge badge-primary" style="font-size:0.65rem;"><?php echo e(ucfirst($role)); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </td>
                        <td style="padding:8px 12px;">
                            <span class="badge <?php echo e($user->is_active ? 'badge-success' : 'badge-danger'); ?>" style="font-size:0.65rem;">
                                <?php echo e($user->is_active ? 'Active' : 'Inactive'); ?>

                            </span>
                        </td>
                        <td style="padding:8px 12px;font-size:0.75rem;color:var(--text-muted);"><?php echo e($user->created_at->format('M d, Y')); ?></td>
                        <td style="padding:8px 12px;white-space:nowrap;">
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                <?php if($user->id !== auth()->id()): ?>
                                    <a href="<?php echo e(route('users.edit', $user)); ?>" class="btn btn-sm btn-secondary" style="padding:4px 10px;font-size:0.75rem;">Edit</a>
                                    <form method="POST" action="<?php echo e(route('users.destroy', $user)); ?>">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger" style="padding:4px 10px;font-size:0.75rem;"
                                            data-delete="Delete <?php echo e($user->name); ?>? This cannot be undone.">Delete</button>
                                    </form>
                                <?php else: ?>
                                    <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-sm btn-ghost" style="padding:4px 10px;font-size:0.75rem;">Edit Profile</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:flex-end;padding:12px 16px;border-top:1px solid var(--border);">
            <?php echo e($users->withQueryString()->links()); ?>

        </div>
    <?php endif; ?>
</div>

<style>
.table th { padding:9px 12px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-secondary);background:var(--background);border-bottom:1px solid var(--border); }
.table tr:last-child td { border-bottom:none; }
.table tr:hover td { background:var(--background); }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/users/index.blade.php ENDPATH**/ ?>