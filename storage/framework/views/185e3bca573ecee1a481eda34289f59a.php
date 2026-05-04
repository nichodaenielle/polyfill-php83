<?php $__env->startSection('title', 'Edit User'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:700px;margin:0 auto;">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h1 style="font-size:1.75rem;font-weight:700;">Edit User</h1>
            <p style="color:var(--text-secondary);margin-top:4px;"><?php echo e($user->name); ?></p>
        </div>
        <a href="<?php echo e(route('users.index')); ?>" class="btn btn-secondary">← Back</a>
    </div>

    <div class="card">
        <?php if($errors->any()): ?>
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('users.update', $user)); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div style="display:flex;flex-direction:column;gap:16px;">

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="name">Full Name *</label>
                    <input type="text" id="name" name="name" class="form-input"
                           value="<?php echo e(old('name', $user->name)); ?>" required>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="email">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-input"
                           value="<?php echo e(old('email', $user->email)); ?>" required>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="password">New Password</label>
                    <input type="password" id="password" name="password" class="form-input"
                           placeholder="Leave blank to keep current password">
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span style="font-size:0.75rem;color:var(--danger);"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label" for="password_confirmation">Confirm New Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-input" placeholder="Leave blank to keep current password">
                </div>

                <div style="display:flex;flex-direction:column;gap:8px;">
                    <label class="form-label">Role(s) *</label>
                    <div style="display:flex;gap:16px;flex-wrap:wrap;">
                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:0.875rem;">
                                <input type="checkbox" name="roles[]" value="<?php echo e($role); ?>"
                                       <?php echo e(in_array($role, old('roles', $user->roles ?? [])) ? 'checked' : ''); ?>>
                                <?php echo e(ucfirst($role)); ?>

                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:8px;">
                    <label class="form-label">Account Status</label>
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                               <?php echo e(old('is_active', $user->is_active) ? 'checked' : ''); ?>

                               style="width:16px;height:16px;">
                        <span style="font-size:0.875rem;">Active — user can log in</span>
                    </label>
                </div>

                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="<?php echo e(route('users.index')); ?>" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>

    
    <div class="card" style="margin-top:20px;border-color:#fecaca;">
        <div class="card-header">
            <h3 class="card-title" style="color:var(--danger);">Danger Zone</h3>
        </div>
        <p style="font-size:0.875rem;color:var(--text-secondary);margin-bottom:16px;">
            Permanently delete this user. This action cannot be undone.
        </p>
        <form method="POST" action="<?php echo e(route('users.destroy', $user)); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-danger"
                data-delete="Permanently delete <?php echo e($user->name); ?>? This cannot be undone.">
                Delete User
            </button>
        </form>
    </div>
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
.form-label { font-size: 0.875rem; font-weight: 500; color: var(--text-primary); }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/users/edit.blade.php ENDPATH**/ ?>