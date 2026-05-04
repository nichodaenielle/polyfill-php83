<?php $__env->startSection('title', 'Events'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Events</h3>
            <p class="card-subtitle"><?php echo e($events->total()); ?> total events</p>
        </div>
        <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
            <a href="<?php echo e(route('events.create')); ?>" class="btn btn-primary">+ Create Event</a>
        <?php endif; ?>
    </div>

    
    <form method="GET" action="<?php echo e(route('events.index')); ?>" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;align-items:flex-end;">
        <div style="flex:1;min-width:200px;">
            <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Search</label>
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Name or type…"
                   style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
        </div>
        <div style="min-width:150px;">
            <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Status</label>
            <select name="status" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                <option value="">All statuses</option>
                <option value="active"    <?php echo e(request('status') === 'active'    ? 'selected' : ''); ?>>Active</option>
                <option value="upcoming"  <?php echo e(request('status') === 'upcoming'  ? 'selected' : ''); ?>>Upcoming</option>
                <option value="completed" <?php echo e(request('status') === 'completed' ? 'selected' : ''); ?>>Completed</option>
                <option value="inactive"  <?php echo e(request('status') === 'inactive'  ? 'selected' : ''); ?>>Inactive</option>
            </select>
        </div>
        <div style="display:flex;gap:8px;align-items:flex-end;">
            <button type="submit" class="btn btn-secondary">Filter</button>
            <?php if(request('search') || request('status')): ?>
                <a href="<?php echo e(route('events.index')); ?>" class="btn btn-ghost">Clear</a>
            <?php endif; ?>
        </div>
    </form>

    <?php if($events->isEmpty()): ?>
        <div class="empty-state">
            <div class="empty-state-icon">📅</div>
            <div class="empty-state-title">No events found</div>
            <div class="empty-state-description">Try adjusting your filters or create a new event.</div>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Mode</th>
                        <th>Status</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td style="color:var(--text-muted);font-size:0.8rem;">#<?php echo e($event->id); ?></td>
                            <td style="font-weight:500;"><?php echo e($event->name); ?></td>
                            <td><?php echo e(ucfirst($event->type)); ?></td>
                            <td>
                                <span class="badge <?php echo e(($event->attendance_mode ?? 'single') === 'time_in_out' ? 'badge-primary' : 'badge-secondary'); ?>"
                                      style="<?php echo e(($event->attendance_mode ?? 'single') === 'single' ? 'background:rgba(100,116,139,0.1);color:var(--text-secondary);' : ''); ?>">
                                    <?php echo e(($event->attendance_mode ?? 'single') === 'time_in_out' ? 'Time In/Out' : 'Single'); ?>

                                </span>
                            </td>
                            <td>
                                <span class="badge <?php echo e($event->status === 'active' ? 'badge-success' : ($event->status === 'upcoming' ? 'badge-primary' : 'badge-warning')); ?>">
                                    <?php echo e(ucfirst($event->status)); ?>

                                </span>
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);"><?php echo e(\Carbon\Carbon::parse($event->start_date)->format('M d, Y H:i')); ?></td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);"><?php echo e(\Carbon\Carbon::parse($event->end_date)->format('M d, Y H:i')); ?></td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="<?php echo e(route('events.show', $event->id)); ?>" class="btn btn-sm btn-secondary">View</a>
                                    <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
                                        <a href="<?php echo e(route('events.edit', $event->id)); ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:12px;">
            <?php echo $__env->make('layouts.per-page', ['perPage' => $perPage], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo e($events->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/events/index.blade.php ENDPATH**/ ?>