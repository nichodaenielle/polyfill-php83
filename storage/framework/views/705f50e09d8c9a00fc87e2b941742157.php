<?php $__env->startSection('title', 'Mark Attendance'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:680px;margin:0 auto;">
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Mark Attendance</h3>
                <p class="card-subtitle">Record attendance for a person at an event.</p>
            </div>
            <a href="<?php echo e(route('attendance.index')); ?>" class="btn btn-secondary">← Back</a>
        </div>

        <?php if($errors->any()): ?>
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('attendance.store')); ?>" style="display:flex;flex-direction:column;gap:20px;">
            <?php echo csrf_field(); ?>

            
            <div style="display:flex;flex-direction:column;gap:6px;">
                <label class="form-label" for="event_id">Event *</label>
                <?php if($events->isEmpty()): ?>
                    <p style="font-size:0.875rem;color:var(--danger);">No active or upcoming events found. <a href="<?php echo e(route('events.create')); ?>">Create one first.</a></p>
                    <input type="hidden" name="event_id" value="">
                <?php else: ?>
                    <select id="event_id" name="event_id" required>
                        <option value="">Select event</option>
                        <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($event->id); ?>" <?php echo e(old('event_id') == $event->id ? 'selected' : ''); ?>>
                                <?php echo e($event->name); ?> — <?php echo e(\Illuminate\Support\Carbon::parse($event->start_date)->format('M d, Y')); ?>

                                (<?php echo e(ucfirst($event->status)); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                <?php endif; ?>
            </div>

            
            <div style="display:flex;flex-direction:column;gap:6px;">
                <label class="form-label" for="record_id">Person / Record *</label>
                <?php if($records->isEmpty()): ?>
                    <p style="font-size:0.875rem;color:var(--danger);">No records found. <a href="<?php echo e(route('records.create')); ?>">Create a record first.</a></p>
                    <input type="hidden" name="record_id" value="">
                <?php else: ?>
                    <select id="record_id" name="record_id" required>
                        <option value="">Select person</option>
                        <?php $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($record->id); ?>" <?php echo e(old('record_id') == $record->id ? 'selected' : ''); ?>>
                                <?php echo e($record->name); ?> (<?php echo e(ucfirst($record->type)); ?><?php echo e($record->qr_code ? ' · ' . $record->qr_code : ''); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                <?php endif; ?>
                <small style="font-size:0.75rem;color:var(--text-secondary);">
                    Can't find the person? Use the <a href="<?php echo e(route('scanner')); ?>">scanner</a> or <a href="<?php echo e(route('records.create')); ?>">create a record</a>.
                </small>
            </div>

            
            <div style="display:flex;flex-direction:column;gap:6px;">
                <label class="form-label" for="status">Status *</label>
                <select id="status" name="status" required
                        style="padding:12px 16px;border:1px solid var(--border);border-radius:8px;font-size:0.875rem;background:var(--surface);">
                    <option value="present" <?php echo e(old('status', 'present') === 'present' ? 'selected' : ''); ?>>✓ Present</option>
                    <option value="late"    <?php echo e(old('status') === 'late'    ? 'selected' : ''); ?>>⏰ Late</option>
                    <option value="absent"  <?php echo e(old('status') === 'absent'  ? 'selected' : ''); ?>>✗ Absent</option>
                </select>
            </div>

            <div style="display:flex;gap:12px;padding-top:8px;border-top:1px solid var(--border);">
                <button type="submit" class="btn btn-primary">Mark Attendance</button>
                <a href="<?php echo e(route('attendance.index')); ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('select2'); ?>
<script>
$(function(){
    $('#record_id').select2({ placeholder:'Search by name or ID number...', allowClear:true, width:'100%' });
    $('#event_id').select2({ placeholder:'Select event', allowClear:true, width:'100%' });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/attendance/create.blade.php ENDPATH**/ ?>