<?php $__env->startSection('title', 'Audit Logs'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Audit Logs</h3>
            <p class="card-subtitle"><?php echo e($auditLogs->total()); ?> total entries</p>
        </div>
    </div>

    
    <form method="GET" action="<?php echo e(route('audit-logs')); ?>" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;align-items:flex-end;">
        <div style="flex:1;min-width:180px;">
            <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Search User</label>
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="User name…"
                   style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
        </div>
        <div style="min-width:130px;">
            <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Action</label>
            <select name="action" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                <option value="">All actions</option>
                <option value="create" <?php echo e(request('action') === 'create' ? 'selected' : ''); ?>>Create</option>
                <option value="update" <?php echo e(request('action') === 'update' ? 'selected' : ''); ?>>Update</option>
                <option value="delete" <?php echo e(request('action') === 'delete' ? 'selected' : ''); ?>>Delete</option>
            </select>
        </div>
        <div style="min-width:150px;">
            <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Table</label>
            <select name="table_name" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                <option value="">All tables</option>
                <?php $__currentLoopData = $tables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t); ?>" <?php echo e(request('table_name') === $t ? 'selected' : ''); ?>><?php echo e(ucfirst(str_replace('_', ' ', $t))); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div style="display:flex;gap:8px;align-items:flex-end;">
            <button type="submit" class="btn btn-secondary">Filter</button>
            <?php if(request('search') || request('action') || request('table_name')): ?>
                <a href="<?php echo e(route('audit-logs')); ?>" class="btn btn-ghost">Clear</a>
            <?php endif; ?>
        </div>
    </form>

    <?php if($auditLogs->isEmpty()): ?>
        <div class="empty-state">
            <div class="empty-state-icon">🔍</div>
            <div class="empty-state-title">No audit logs found</div>
            <div class="empty-state-description">Actions will appear here as users create, update, or delete records.</div>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Table</th>
                        <th>Record</th>
                        <th>IP</th>
                        <th>When</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $auditLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $actionColors = ['create' => 'badge-success', 'update' => 'badge-warning', 'delete' => 'badge-danger'];
                    ?>
                    <tr>
                        <td style="color:var(--text-muted);font-size:0.8rem;">#<?php echo e($log->id); ?></td>
                        <td style="font-weight:500;"><?php echo e($log->user_name ?? 'Unknown'); ?></td>
                        <td><span class="badge <?php echo e($actionColors[$log->action] ?? 'badge-primary'); ?>"><?php echo e(ucfirst($log->action)); ?></span></td>
                        <td style="font-size:0.875rem;"><?php echo e(ucfirst(str_replace('_', ' ', $log->table_name))); ?></td>
                        <td style="font-size:0.875rem;color:var(--text-secondary);">#<?php echo e($log->record_id); ?></td>
                        <td style="font-size:0.75rem;color:var(--text-muted);"><?php echo e($log->ip_address ?? '—'); ?></td>
                        <td style="font-size:0.8rem;color:var(--text-secondary);"><?php echo e(\Carbon\Carbon::parse($log->created_at)->format('M d, Y H:i')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:12px;">
            <?php echo $__env->make('layouts.per-page', ['perPage' => $perPage], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo e($auditLogs->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/audit-logs.blade.php ENDPATH**/ ?>