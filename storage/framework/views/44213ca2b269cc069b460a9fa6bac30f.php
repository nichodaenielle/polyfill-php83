
<form method="GET" style="display:inline-flex;align-items:center;gap:8px;font-size:0.875rem;">
    <?php $__currentLoopData = request()->except('per_page', 'page'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <input type="hidden" name="<?php echo e($key); ?>" value="<?php echo e($val); ?>">
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <label style="color:var(--text-secondary);white-space:nowrap;">Rows per page</label>
    <select name="per_page" onchange="this.form.submit()"
            style="padding:6px 10px;border:1px solid var(--border);border-radius:6px;font-size:0.875rem;background:var(--surface);">
        <?php $__currentLoopData = [10, 20, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($n); ?>" <?php echo e($perPage == $n ? 'selected' : ''); ?>><?php echo e($n); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</form>
<?php /**PATH C:\xampp\www\RECAP\resources\views/layouts/per-page.blade.php ENDPATH**/ ?>