<?php $__env->startSection('title', 'Add Subject'); ?>
<?php $__env->startSection('content'); ?>
<div style="max-width:700px;margin:0 auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <h1 style="font-size:1.75rem;font-weight:700;">Add Subject</h1>
        <a href="<?php echo e(route('subjects.index')); ?>" class="btn btn-secondary">← Back</a>
    </div>
    <div class="card">
        <?php if($errors->any()): ?>
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
            </div>
        <?php endif; ?>
        <form method="POST" action="<?php echo e(route('subjects.store')); ?>">
            <?php echo csrf_field(); ?>
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <label class="form-label">Department *</label>
                        <select name="department_id" class="form-input" required>
                            <option value="">Select department</option>
                            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($dept->id); ?>" <?php echo e(old('department_id', request('department_id')) == $dept->id ? 'selected' : ''); ?>><?php echo e($dept->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <label class="form-label">Subject Code *</label>
                        <input type="text" name="code" class="form-input" value="<?php echo e(old('code')); ?>" placeholder="e.g. CS101" required maxlength="20">
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px;grid-column:span 2;">
                        <label class="form-label">Subject Name *</label>
                        <input type="text" name="name" class="form-input" value="<?php echo e(old('name')); ?>" placeholder="e.g. Introduction to Algorithms" required>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <label class="form-label">Credits</label>
                        <input type="number" name="credits" class="form-input" value="<?php echo e(old('credits', 3)); ?>" min="0" max="10" step="0.5">
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <label class="form-label">Semester</label>
                        <input type="text" name="semester" class="form-input" value="<?php echo e(old('semester')); ?>" placeholder="e.g. Fall 2024">
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <label class="form-label">Assign Teachers</label>
                    <div style="display:flex;flex-wrap:wrap;gap:10px;">
                        <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-size:0.875rem;padding:6px 10px;border:1px solid var(--border);border-radius:6px;">
                                <input type="checkbox" name="teacher_ids[]" value="<?php echo e($teacher->id); ?>"
                                       <?php echo e(in_array($teacher->id, old('teacher_ids', [])) ? 'checked' : ''); ?>>
                                <?php echo e($teacher->name); ?>

                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php if($teachers->isEmpty()): ?>
                        <p style="font-size:0.8rem;color:var(--text-muted);">No teachers found. Add users with the teacher role first.</p>
                    <?php endif; ?>
                </div>
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Create Subject</button>
                    <a href="<?php echo e(route('subjects.index')); ?>" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<style>
.form-input { padding:10px 14px; border:1px solid var(--border); border-radius:8px; font-size:0.875rem; font-family:inherit; background:var(--surface); width:100%; }
.form-input:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
.form-label { font-size:0.875rem; font-weight:500; color:var(--text-primary); }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/subjects/create.blade.php ENDPATH**/ ?>