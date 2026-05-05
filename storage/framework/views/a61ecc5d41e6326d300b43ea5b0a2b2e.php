<?php $__env->startSection('title', 'Departments'); ?>
<?php $__env->startSection('content'); ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-size:1.75rem;font-weight:700;">Departments</h1>
        <p style="color:var(--text-secondary);margin-top:4px;">Manage academic departments and their structure</p>
    </div>
    <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
    <a href="<?php echo e(route('departments.create')); ?>" class="btn btn-primary">+ Add Department</a>
    <?php endif; ?>
</div>

<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="<?php echo e(route('departments.index')); ?>" style="display:flex;gap:12px;flex-wrap:wrap;">
        <input type="text" name="search" class="form-input" style="flex:1;min-width:200px;"
               placeholder="Search by name or code..." value="<?php echo e(request('search')); ?>">
        <button type="submit" class="btn btn-secondary">Search</button>
        <?php if(request('search')): ?>
            <a href="<?php echo e(route('departments.index')); ?>" class="btn btn-ghost">Clear</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <?php if($departments->isEmpty()): ?>
        <div class="empty-state">
            <div class="empty-state-icon">🏛️</div>
            <div class="empty-state-title">No departments yet</div>
            <div class="empty-state-description">Create your first department to start organizing subjects and teachers.</div>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Teachers</th>
                        <th>Subjects</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><span class="badge badge-primary"><?php echo e($dept->code); ?></span></td>
                            <td style="font-weight:500;"><?php echo e($dept->name); ?></td>
                            <td style="color:var(--text-secondary);font-size:0.8rem;"><?php echo e($dept->description ? mb_strimwidth($dept->description, 0, 60, '…') : '—'); ?></td>
                            <td><?php echo e($dept->teachers_count); ?></td>
                            <td><?php echo e($dept->subjects_count); ?></td>
                            <td>
                                <div style="display:flex;gap:8px;">
                                    <a href="<?php echo e(route('departments.show', $dept)); ?>" class="btn btn-sm btn-ghost">View</a>
                                    <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
                                    <a href="<?php echo e(route('departments.edit', $dept)); ?>" class="btn btn-sm btn-secondary">Edit</a>
                                    <form method="POST" action="<?php echo e(route('departments.destroy', $dept)); ?>">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            data-delete="Delete department <?php echo e($dept->name); ?>?">Delete</button>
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
            <?php echo e($departments->withQueryString()->links()); ?>

        </div>
    <?php endif; ?>
</div>

<style>
.form-input { padding:10px 14px; border:1px solid var(--border); border-radius:8px; font-size:0.875rem; font-family:inherit; background:var(--surface); width:100%; }
.form-input:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/departments/index.blade.php ENDPATH**/ ?>