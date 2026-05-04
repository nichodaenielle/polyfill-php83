<?php $__env->startSection('title', 'Attendance Details'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:700px;margin:0 auto;">
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Attendance #<?php echo e($attendance->id); ?></h3>
                <p class="card-subtitle">
                    <span class="badge <?php echo e($attendance->status === 'present' ? 'badge-success' : ($attendance->status === 'late' ? 'badge-warning' : 'badge-danger')); ?>">
                        <?php echo e(ucfirst($attendance->status)); ?>

                    </span>
                </p>
            </div>
            <div class="flex gap-2">
                <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
                    <a href="<?php echo e(route('attendance.edit', $attendance->id)); ?>" class="btn btn-warning">Edit</a>
                <?php endif; ?>
                <a href="<?php echo e(route('attendance.index')); ?>" class="btn btn-secondary">← Back</a>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Person / Record</div>
                <div style="font-size:1rem;font-weight:500;"><?php echo e($attendance->record->name ?? ($attendance->record->type ?? 'N/A')); ?></div>
                <?php if($attendance->record && $attendance->record->qr_code): ?>
                    <div style="font-size:0.75rem;color:var(--text-muted);font-family:monospace;margin-top:2px;"><?php echo e($attendance->record->qr_code); ?></div>
                <?php endif; ?>
            </div>
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Event</div>
                <div style="font-size:1rem;font-weight:500;"><?php echo e($attendance->event->name ?? 'N/A'); ?></div>
                <?php if($attendance->event): ?>
                    <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px;">
                        <?php echo e(\Illuminate\Support\Carbon::parse($attendance->event->start_date)->format('M d, Y')); ?>

                    </div>
                <?php endif; ?>
            </div>
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Status</div>
                <span class="badge <?php echo e($attendance->status === 'present' ? 'badge-success' : ($attendance->status === 'late' ? 'badge-warning' : 'badge-danger')); ?>">
                    <?php echo e(ucfirst($attendance->status)); ?>

                </span>
            </div>
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Marked By</div>
                <div style="font-size:1rem;font-weight:500;"><?php echo e($attendance->markedBy->name ?? 'N/A'); ?></div>
            </div>
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Time In</div>
                <div style="font-size:1rem;font-weight:500;">
                    <?php echo e($attendance->time_in ? \Illuminate\Support\Carbon::parse($attendance->time_in)->format('M d, Y H:i') : '—'); ?>

                </div>
            </div>
            <div>
                <div style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Recorded At</div>
                <div style="font-size:1rem;font-weight:500;"><?php echo e(\Illuminate\Support\Carbon::parse($attendance->created_at)->format('M d, Y H:i:s')); ?></div>
            </div>
        </div>

        <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
        <div style="display:flex;gap:12px;padding-top:20px;border-top:1px solid var(--border);">
            <a href="<?php echo e(route('attendance.edit', $attendance->id)); ?>" class="btn btn-warning">Edit</a>
            <form method="POST" action="<?php echo e(route('attendance.destroy', $attendance->id)); ?>" style="display:inline;"
                  data-confirm="Are you sure you want to delete this attendance record?">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/attendance/show.blade.php ENDPATH**/ ?>