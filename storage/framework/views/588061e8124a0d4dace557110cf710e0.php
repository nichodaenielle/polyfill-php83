<?php $__env->startSection('title', 'Invite User'); ?>
<?php $__env->startPush('page-hint'); ?>
<?php if (isset($component)) { $__componentOriginalcd35c8872c76fc41f2adbcce50320d2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd35c8872c76fc41f2adbcce50320d2c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hint','data' => ['icon' => '✉️','dismissKey' => 'users-invite']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hint'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => '✉️','dismiss-key' => 'users-invite']); ?>
    Enter the invitee's email and assign their role. A unique join link is generated — copy and share it.
    Links expire in <strong>48 hours</strong> and are single-use. Generating a new invite for the same email cancels the previous one.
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

<div style="max-width:680px;margin:0 auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <div>
            <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Invite User</h1>
            <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">Send an invite link to join your organization</p>
        </div>
        <a href="<?php echo e(route('users.index')); ?>" class="btn btn-secondary btn-sm">← Back</a>
    </div>

    
    <div class="card" style="padding:20px;margin-bottom:14px;">
        <div style="font-size:0.8rem;font-weight:700;color:var(--text-primary);margin-bottom:14px;padding-bottom:10px;border-bottom:1px solid var(--border);">Generate Invite Link</div>

        <?php if(session('success')): ?>
        <div style="background:rgba(16,185,129,0.06);border:1px solid rgba(16,185,129,0.25);border-radius:8px;padding:12px 14px;margin-bottom:14px;">
            <div style="font-size:0.82rem;font-weight:600;color:var(--success);margin-bottom:6px;">✓ <?php echo e(session('success')); ?></div>
            <?php if(session('invite_url')): ?>
            <div style="font-size:0.75rem;color:var(--text-secondary);margin-bottom:6px;">Share this link (expires in 48 hours):</div>
            <div style="display:flex;gap:8px;align-items:center;">
                <input type="text" value="<?php echo e(session('invite_url')); ?>" readonly
                       style="flex:1;padding:6px 10px;border:1px solid rgba(16,185,129,0.3);border-radius:6px;font-size:0.75rem;font-family:monospace;background:rgba(16,185,129,0.04);">
                <button onclick="navigator.clipboard.writeText('<?php echo e(session('invite_url')); ?>');this.textContent='Copied!';"
                        class="btn btn-sm btn-success" style="font-size:0.75rem;padding:6px 12px;">Copy</button>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
        <div style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.25);border-radius:8px;padding:10px 14px;margin-bottom:14px;">
            <ul style="margin:0;padding-left:16px;font-size:0.8rem;color:var(--danger);">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('invite.store')); ?>">
            <?php echo csrf_field(); ?>
            <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;">
                <div style="flex:2;min-width:180px;">
                    <label class="lbl">Email Address *</label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="invitee@example.com" required class="inp">
                </div>
                <div style="width:150px;">
                    <label class="lbl">Role *</label>
                    <select name="role" required class="inp">
                        <option value="">Select role</option>
                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($role); ?>" <?php echo e(old('role') === $role ? 'selected' : ''); ?>><?php echo e(ucfirst($role)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-sm" style="margin-bottom:1px;">Generate Link</button>
            </div>
        </form>
    </div>

    
    <div class="card" style="padding:0;overflow:hidden;">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:1px solid var(--border);">
            <span style="font-size:0.8rem;font-weight:700;color:var(--text-primary);">Recent Invites</span>
            <span style="font-size:0.75rem;color:var(--text-muted);">Last 20</span>
        </div>
        <?php if($invites->isEmpty()): ?>
            <div class="empty-state" style="padding:32px 24px;">
                <div class="empty-state-icon">✉️</div>
                <div class="empty-state-title">No invites yet</div>
                <div class="empty-state-description">Generated invite links will appear here.</div>
            </div>
        <?php else: ?>
            <div style="overflow-x:auto;">
                <table class="table" style="width:100%;border-collapse:collapse;">
                    <thead>
                        <tr>
                            <th>Email</th><th>Role</th><th>Status</th><th>Expires</th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $invites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $status = $invite->isUsed() ? 'used' : ($invite->isExpired() ? 'expired' : 'pending');
                            $bc = $status === 'used' ? 'badge-success' : ($status === 'expired' ? 'badge-danger' : 'badge-warning');
                        ?>
                        <tr>
                            <td style="padding:8px 12px;font-size:0.8rem;"><?php echo e($invite->email); ?></td>
                            <td style="padding:8px 12px;"><span class="badge badge-primary" style="font-size:0.65rem;"><?php echo e(ucfirst($invite->role)); ?></span></td>
                            <td style="padding:8px 12px;"><span class="badge <?php echo e($bc); ?>" style="font-size:0.65rem;"><?php echo e(ucfirst($status)); ?></span></td>
                            <td style="padding:8px 12px;font-size:0.75rem;color:var(--text-muted);"><?php echo e($invite->expires_at->format('M d, Y H:i')); ?></td>
                            <td style="padding:8px 12px;">
                                <?php if($status === 'pending'): ?>
                                    <button onclick="navigator.clipboard.writeText('<?php echo e(route('invite.join', $invite->token)); ?>');this.textContent='Copied!';"
                                            class="btn btn-sm btn-ghost" style="font-size:0.72rem;padding:4px 10px;">Copy Link</button>
                                <?php else: ?>
                                    <span style="font-size:0.75rem;color:var(--text-muted);">—</span>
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
.lbl { font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px; }
.inp { width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.82rem;font-family:inherit;background:var(--surface);color:var(--text-primary);transition:border-color 0.15s; }
.inp:focus { outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
.table th { padding:9px 12px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-secondary);background:var(--background);border-bottom:1px solid var(--border); }
.table tr:last-child td { border-bottom:none; }
.table tr:hover td { background:var(--background); }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/users/invite.blade.php ENDPATH**/ ?>