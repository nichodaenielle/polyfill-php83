<?php $__env->startSection('title', 'Departments'); ?>
<?php $__env->startPush('page-hint'); ?>
<?php if (isset($component)) { $__componentOriginalcd35c8872c76fc41f2adbcce50320d2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd35c8872c76fc41f2adbcce50320d2c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hint','data' => ['icon' => '🏫','dismissKey' => 'departments-index']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hint'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => '🏫','dismiss-key' => 'departments-index']); ?>
    Departments group subjects and instructors into academic units.
    Click a department to view its instructors and subjects, or assign instructors to it.
    <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
        Use <strong>+ Add Department</strong> to create a new one.
    <?php endif; ?>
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

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Departments</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">Manage academic departments and their structure</p>
    </div>
    <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
    <a href="<?php echo e(route('departments.create')); ?>" class="btn btn-primary btn-sm">+ Add Department</a>
    <?php endif; ?>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--border);flex-wrap:wrap;">
        <form method="GET" action="<?php echo e(route('departments.index')); ?>" style="display:flex;gap:8px;flex:1;min-width:200px;">
            <div style="position:relative;flex:1;">
                <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;pointer-events:none;">🔍</span>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search by name or code…"
                       style="width:100%;padding:7px 12px 7px 30px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                       onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
            </div>
            <button type="submit" class="btn btn-secondary btn-sm">Search</button>
            <?php if(request('search')): ?>
                <a href="<?php echo e(route('departments.index')); ?>" class="btn btn-ghost btn-sm">✕ Clear</a>
            <?php endif; ?>
        </form>
        <div style="margin-left:auto;">
            <?php echo $__env->make('layouts.per-page', ['perPage' => $perPage], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    <?php if($departments->isEmpty()): ?>
        <div class="empty-state" style="padding:48px 24px;">
            <div class="empty-state-icon">🏛️</div>
            <div class="empty-state-title">No departments yet</div>
            <div class="empty-state-description">Create your first department to start organizing subjects and teachers.</div>
        </div>
    <?php else: ?>
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr><th>Code</th><th>Name</th><th>Description</th><th>Instructors</th><th>Subjects</th><th></th></tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><span class="badge badge-primary" style="font-size:0.65rem;"><?php echo e($dept->code); ?></span></td>
                        <td style="font-weight:600;font-size:0.82rem;"><?php echo e($dept->name); ?></td>
                        <td style="font-size:0.78rem;color:var(--text-secondary);"><?php echo e($dept->description ? mb_strimwidth($dept->description, 0, 60, '…') : '—'); ?></td>
                        <td style="font-size:0.8rem;"><?php echo e($dept->teachers_count); ?></td>
                        <td style="font-size:0.8rem;"><?php echo e($dept->subjects_count); ?></td>
                        <td style="white-space:nowrap;">
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                <a href="<?php echo e(route('departments.show', $dept)); ?>" class="btn btn-sm btn-ghost" style="padding:4px 10px;font-size:0.75rem;">View</a>
                                <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
                                <a href="<?php echo e(route('departments.edit', $dept)); ?>" class="btn btn-sm btn-secondary" style="padding:4px 10px;font-size:0.75rem;">Edit</a>
                                <form method="POST" action="<?php echo e(route('departments.destroy', $dept)); ?>">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-danger" style="padding:4px 10px;font-size:0.75rem;"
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
        <div style="display:flex;justify-content:flex-end;padding:12px 16px;border-top:1px solid var(--border);">
            <?php echo e($departments->withQueryString()->links()); ?>

        </div>
    <?php endif; ?>
</div>

<style>
.table th { padding:9px 12px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-secondary);background:var(--background);border-bottom:1px solid var(--border); }
.table td { padding:9px 12px;border-bottom:1px solid var(--border);vertical-align:middle; }
.table tr:last-child td { border-bottom:none; }
.table tr:hover td { background:var(--background); }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/departments/index.blade.php ENDPATH**/ ?>