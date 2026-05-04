<?php $__env->startSection('title', 'Reports'); ?>

<?php $__env->startSection('content'); ?>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Reports</h3>
            <?php if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? [])): ?>
                <a href="<?php echo e(route('reports.create')); ?>" class="btn btn-primary">Generate Report</a>
            <?php endif; ?>
        </div>

        <?php if($reports->isEmpty()): ?>
            <div class="empty-state">
                <div class="empty-state-icon">📊</div>
                <div class="empty-state-title">No reports yet</div>
                <div class="empty-state-description">When reports are generated, they will appear here for review and export.</div>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Rows</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $rowCount = is_array($report->data) ? count($report->data) : count(json_decode($report->data ?? '[]', true)); ?>
                            <tr>
                                <td><?php echo e($report->id); ?></td>
                                <td><?php echo e($report->name); ?></td>
                                <td><span class="badge badge-primary"><?php echo e(ucfirst($report->type)); ?></span></td>
                                <td><?php echo e($rowCount); ?></td>
                                <td><?php echo e(\Illuminate\Support\Carbon::parse($report->created_at)->format('M d, Y H:i')); ?></td>
                                <td>
                                    <div class="flex gap-2">
                                        <a href="<?php echo e(route('reports.show', $report->id)); ?>" class="btn btn-sm btn-secondary">View</a>
                                        <a href="<?php echo e(route('reports.export', $report->id)); ?>" class="btn btn-sm btn-success">Export CSV</a>
                                        <form method="POST" action="<?php echo e(route('reports.destroy', $report->id)); ?>" style="display:inline;"
                                              data-confirm="Delete '<?php echo e(addslashes($report->name)); ?>'? This cannot be undone.">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:12px;">
                <?php echo $__env->make('layouts.per-page', ['perPage' => $perPage], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php echo e($reports->links()); ?>

            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/reports/index.blade.php ENDPATH**/ ?>