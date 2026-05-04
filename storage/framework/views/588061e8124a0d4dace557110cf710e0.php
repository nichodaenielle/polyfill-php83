<?php $__env->startSection('title', 'Invite User'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:800px;margin:0 auto;">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h1 style="font-size:1.75rem;font-weight:700;">Invite User</h1>
            <p style="color:var(--text-secondary);margin-top:4px;">Send an invite link to join your organization</p>
        </div>
        <a href="<?php echo e(route('users.index')); ?>" class="btn btn-secondary">← Back to Users</a>
    </div>

    
    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <h3 class="card-title">Generate Invite Link</h3>
        </div>

        <?php if(session('success')): ?>
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <div style="font-weight:600;margin-bottom:8px;">✓ <?php echo e(session('success')); ?></div>
                <?php if(session('invite_url')): ?>
                    <div style="font-size:0.875rem;margin-bottom:8px;">Share this link with the invitee (expires in 48 hours):</div>
                    <div style="display:flex;gap:8px;align-items:center;">
                        <input type="text" id="inviteUrl" value="<?php echo e(session('invite_url')); ?>" readonly
                               style="flex:1;padding:8px 12px;border:1px solid #bbf7d0;border-radius:6px;font-size:0.8rem;font-family:monospace;background:#dcfce7;">
                        <button onclick="navigator.clipboard.writeText('<?php echo e(session('invite_url')); ?>');this.textContent='Copied!';"
                                class="btn btn-sm btn-success">Copy</button>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('invite.store')); ?>">
            <?php echo csrf_field(); ?>
            <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                <div style="display:flex;flex-direction:column;gap:6px;flex:2;min-width:200px;">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-input"
                           value="<?php echo e(old('email')); ?>" placeholder="invitee@example.com" required>
                </div>
                <div style="display:flex;flex-direction:column;gap:6px;width:160px;">
                    <label class="form-label">Role *</label>
                    <select name="role" class="form-input" required>
                        <option value="">Select role</option>
                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($role); ?>" <?php echo e(old('role') === $role ? 'selected' : ''); ?>>
                                <?php echo e(ucfirst($role)); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-bottom:1px;">Generate Link</button>
            </div>
        </form>
    </div>

    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent Invites</h3>
            <span style="font-size:0.8rem;color:var(--text-secondary);">Last 20</span>
        </div>

        <?php if($invites->isEmpty()): ?>
            <div class="empty-state" style="padding:24px;">
                <div class="empty-state-icon">✉️</div>
                <div class="empty-state-title">No invites yet</div>
                <div class="empty-state-description">Generated invite links will appear here.</div>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Expires</th>
                            <th>Link</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $invites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $status = $invite->isUsed() ? 'used' : ($invite->isExpired() ? 'expired' : 'pending');
                                $badgeClass = $status === 'used' ? 'badge-success' : ($status === 'expired' ? 'badge-danger' : 'badge-warning');
                            ?>
                            <tr>
                                <td><?php echo e($invite->email); ?></td>
                                <td><span class="badge badge-primary"><?php echo e(ucfirst($invite->role)); ?></span></td>
                                <td><span class="badge <?php echo e($badgeClass); ?>"><?php echo e(ucfirst($status)); ?></span></td>
                                <td style="font-size:0.8rem;color:var(--text-secondary);">
                                    <?php echo e($invite->expires_at->format('M d, Y H:i')); ?>

                                </td>
                                <td>
                                    <?php if($status === 'pending'): ?>
                                        <button onclick="navigator.clipboard.writeText('<?php echo e(route('invite.join', $invite->token)); ?>');this.textContent='Copied!';"
                                                class="btn btn-sm btn-ghost">Copy Link</button>
                                    <?php else: ?>
                                        <span style="font-size:0.8rem;color:var(--text-muted);">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/users/invite.blade.php ENDPATH**/ ?>