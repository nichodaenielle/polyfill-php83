<?php $__env->startSection('title', 'Attendance'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title"><?php echo e(isset($isStudentOnly) && $isStudentOnly ? 'My Attendance' : 'Attendance Records'); ?></h3>
            <p class="card-subtitle"><?php echo e($attendances->total()); ?> total entries</p>
        </div>
        <?php if(isset($isStudentOnly) && $isStudentOnly): ?>
            <a href="<?php echo e(route('reports.student.export')); ?>" class="btn btn-success">⬇ Export CSV</a>
        <?php else: ?>
            <?php if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []) || in_array('teacher', auth()->user()->roles ?? [])): ?>
                <div class="flex gap-2">
                    <a href="<?php echo e(route('scanner')); ?>" class="btn btn-secondary">📷 Scanner</a>
                    <a href="<?php echo e(route('attendance.create')); ?>" class="btn btn-primary">+ Mark Attendance</a>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    
    <?php if(!isset($isStudentOnly) || !$isStudentOnly): ?>
    <form method="GET" action="<?php echo e(route('attendance.index')); ?>" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;align-items:flex-end;">
        <div style="flex:1;min-width:180px;">
            <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Search</label>
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Name or ID number…"
                   style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
        </div>
        <div style="min-width:180px;">
            <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Event</label>
            <select name="event_id" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                <option value="">All events</option>
                <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($event->id); ?>" <?php echo e(request('event_id') == $event->id ? 'selected' : ''); ?>><?php echo e($event->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div style="min-width:130px;">
            <label style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px;">Status</label>
            <select name="status" style="width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;">
                <option value="">All statuses</option>
                <option value="present" <?php echo e(request('status') === 'present' ? 'selected' : ''); ?>>Present</option>
                <option value="late"    <?php echo e(request('status') === 'late'    ? 'selected' : ''); ?>>Late</option>
                <option value="absent"  <?php echo e(request('status') === 'absent'  ? 'selected' : ''); ?>>Absent</option>
            </select>
        </div>
        <div style="display:flex;gap:8px;align-items:flex-end;">
            <button type="submit" class="btn btn-secondary">Filter</button>
            <?php if(request('search') || request('event_id') || request('status')): ?>
                <a href="<?php echo e(route('attendance.index')); ?>" class="btn btn-ghost">Clear</a>
            <?php endif; ?>
        </div>
    </form>

    <?php endif; ?>

    <?php if($attendances->isEmpty()): ?>
        <div class="empty-state">
            <div class="empty-state-icon">✓</div>
            <div class="empty-state-title">No attendance records found</div>
            <div class="empty-state-description">Try adjusting your filters or mark attendance to get started.</div>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Person / Record</th>
                        <th>Event</th>
                        <th>Status</th>
                        <th>Time In</th>
                        <th>Time Out</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td style="color:var(--text-muted);font-size:0.8rem;">#<?php echo e($attendance->id); ?></td>
                            <td style="font-weight:500;">
                                <?php echo e($attendance->record->name ?? 'N/A'); ?>

                                <?php if($attendance->record && $attendance->record->qr_code): ?>
                                    <div style="font-size:0.75rem;color:var(--text-muted);font-family:monospace;"><?php echo e($attendance->record->qr_code); ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($attendance->event->name ?? '—'); ?></td>
                            <td>
                                <span class="badge <?php echo e($attendance->status === 'present' ? 'badge-success' : ($attendance->status === 'late' ? 'badge-warning' : 'badge-danger')); ?>">
                                    <?php echo e(ucfirst($attendance->status)); ?>

                                </span>
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);">
                                <?php echo e($attendance->time_in ? \Carbon\Carbon::parse($attendance->time_in)->format('M d, Y H:i') : '—'); ?>

                            </td>
                            <td style="font-size:0.8rem;color:var(--text-secondary);">
                                <?php echo e($attendance->time_out ? \Carbon\Carbon::parse($attendance->time_out)->format('H:i') : '—'); ?>

                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="<?php echo e(route('attendance.show', $attendance->id)); ?>" class="btn btn-sm btn-secondary">View</a>
                                    <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
                                        <a href="<?php echo e(route('attendance.edit', $attendance->id)); ?>" class="btn btn-sm btn-warning">Edit</a>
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
            <?php echo e($attendances->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/attendance/index.blade.php ENDPATH**/ ?>