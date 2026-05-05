<?php $__env->startSection('title', 'Subject Details'); ?>
<?php $__env->startSection('content'); ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.75rem;font-weight:700;"><?php echo e($subject->name); ?></h1>
        <p style="color:var(--text-secondary);margin-top:4px;">
            <span class="badge badge-primary"><?php echo e($subject->code); ?></span>
            &nbsp;<?php echo e($subject->department->name ?? ''); ?>

            &nbsp;· <?php echo e($subject->credits); ?> credits
            <?php if($subject->semester): ?> &nbsp;· <?php echo e($subject->semester); ?> <?php endif; ?>
        </p>
    </div>
    <div style="display:flex;gap:8px;">
        <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
        <a href="<?php echo e(route('subjects.edit', $subject)); ?>" class="btn btn-secondary">Edit</a>
        <?php endif; ?>
        <a href="<?php echo e(route('subjects.index')); ?>" class="btn btn-ghost">&#x2190; Back</a>
    </div>
</div>

<div class="grid grid-cols-2">
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Teachers (<?php echo e($subject->teachers->count()); ?>)</h3>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $subject->teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);">
                <div style="width:32px;height:32px;border-radius:50%;background:var(--accent);color:white;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:0.8rem;flex-shrink:0;">
                    <?php echo e(substr($teacher->name, 0, 1)); ?>

                </div>
                <div style="flex:1;">
                    <div style="font-weight:500;font-size:0.875rem;"><?php echo e($teacher->name); ?></div>
                    <div style="font-size:0.75rem;color:var(--text-secondary);"><?php echo e($teacher->email); ?></div>
                </div>
                <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
                <form method="POST" action="<?php echo e(route('subjects.remove-teacher', [$subject, $teacher])); ?>"
                      data-confirm="Remove <?php echo e($teacher->name); ?> from this subject?">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                </form>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p style="color:var(--text-muted);font-size:0.875rem;">No teachers assigned.</p>
        <?php endif; ?>

        <?php if(in_array('admin', auth()->user()->roles ?? []) && isset($availableTeachers) && $availableTeachers->isNotEmpty()): ?>
        <form method="POST" action="<?php echo e(route('subjects.assign-teacher', $subject)); ?>" style="display:flex;gap:8px;margin-top:16px;padding-top:16px;border-top:1px solid var(--border);">
            <?php echo csrf_field(); ?>
            <select name="teacher_id" class="form-input" style="flex:1;padding:8px 12px;" required>
                <option value="">Assign a teacher...</option>
                <?php $__currentLoopData = $availableTeachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t->id); ?>"><?php echo e($t->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Assign</button>
        </form>
        <?php endif; ?>
    </div>

    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Enrolled Students (<?php echo e($subject->studentAssignments->count()); ?>)</h3>
            <?php if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? [])): ?>
            <a href="<?php echo e(route('enrollments.create')); ?>?subject_id=<?php echo e($subject->id); ?>" class="btn btn-sm btn-primary">+ Enroll</a>
            <?php endif; ?>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $subject->studentAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);">
                <div>
                    <div style="font-weight:500;font-size:0.875rem;"><?php echo e($assignment->studentRecord->name ?? 'Unknown'); ?></div>
                    <div style="font-size:0.75rem;color:var(--text-secondary);"><?php echo e($assignment->studentRecord->qr_code ?? ''); ?></div>
                </div>
                <span class="badge <?php echo e($assignment->status === 'enrolled' ? 'badge-success' : ($assignment->status === 'completed' ? 'badge-primary' : 'badge-danger')); ?>">
                    <?php echo e(ucfirst($assignment->status)); ?>

                </span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p style="color:var(--text-muted);font-size:0.875rem;">No students enrolled yet.</p>
        <?php endif; ?>
    </div>
</div>
<style>
.form-input { padding:10px 14px; border:1px solid var(--border); border-radius:8px; font-size:0.875rem; font-family:inherit; background:var(--surface); width:100%; }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/subjects/show.blade.php ENDPATH**/ ?>