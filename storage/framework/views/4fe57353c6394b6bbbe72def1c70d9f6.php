<?php $__env->startSection('title', 'Subjects'); ?>
<?php $__env->startSection('content'); ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.75rem;font-weight:700;">Subjects</h1>
        <p style="color:var(--text-secondary);margin-top:4px;">Manage subjects and teacher assignments</p>
    </div>
    <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
    <a href="<?php echo e(route('subjects.create')); ?>" class="btn btn-primary">+ Add Subject</a>
    <?php endif; ?>
</div>

<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="<?php echo e(route('subjects.index')); ?>" style="display:flex;gap:12px;flex-wrap:wrap;">
        <input type="text" name="search" class="form-input" style="flex:1;min-width:200px;"
               placeholder="Search by name or code..." value="<?php echo e(request('search')); ?>">
        <select name="department_id" class="form-input" style="width:200px;">
            <option value="">All Departments</option>
            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($dept->id); ?>" <?php echo e(request('department_id') == $dept->id ? 'selected' : ''); ?>><?php echo e($dept->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
        <?php if(request('search') || request('department_id')): ?>
            <a href="<?php echo e(route('subjects.index')); ?>" class="btn btn-ghost">Clear</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <?php if($subjects->isEmpty()): ?>
        <div class="empty-state">
            <div class="empty-state-icon">📚</div>
            <div class="empty-state-title">No subjects yet</div>
            <div class="empty-state-description">Add subjects to departments to start managing enrollments.</div>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th><th>Name</th><th>Department</th><th>Credits</th><th>Semester</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><span class="badge badge-primary"><?php echo e($subject->code); ?></span></td>
                            <td style="font-weight:500;"><?php echo e($subject->name); ?></td>
                            <td style="color:var(--text-secondary);"><?php echo e($subject->department->name ?? '—'); ?></td>
                            <td><?php echo e($subject->credits); ?></td>
                            <td><?php echo e($subject->semester ?? '—'); ?></td>
                            <td>
                                <div style="display:flex;gap:8px;">
                                    <a href="<?php echo e(route('subjects.show', $subject)); ?>" class="btn btn-sm btn-ghost">View</a>
                                    <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
                                    <a href="<?php echo e(route('subjects.edit', $subject)); ?>" class="btn btn-sm btn-secondary">Edit</a>
                                    <form method="POST" action="<?php echo e(route('subjects.destroy', $subject)); ?>">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            data-delete="Delete subject <?php echo e($subject->name); ?>?">Delete</button>
                                    </form>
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
            <?php echo e($subjects->withQueryString()->links()); ?>

        </div>
    <?php endif; ?>
</div>
<style>
.form-input { padding:10px 14px; border:1px solid var(--border); border-radius:8px; font-size:0.875rem; font-family:inherit; background:var(--surface); }
.form-input:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/subjects/index.blade.php ENDPATH**/ ?>