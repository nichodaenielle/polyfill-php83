<?php $__env->startSection('title', 'Report Details'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:1000px;margin:0 auto;">

    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <div>
                <h3 class="card-title"><?php echo e($report->name); ?></h3>
                <p class="card-subtitle">Generated <?php echo e(\Carbon\Carbon::parse($report->created_at)->format('M d, Y \a\t h:i A')); ?></p>
            </div>
            <a href="<?php echo e(route('reports.index')); ?>" class="btn btn-secondary">← Back</a>
        </div>

        
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:24px;">
            <div>
                <div style="font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Type</div>
                <span class="badge badge-primary"><?php echo e(ucfirst($report->type)); ?></span>
            </div>
            <?php $data = is_array($report->data) ? $report->data : (json_decode($report->data, true) ?? []); ?>
            <div>
                <div style="font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:4px;">Total Rows</div>
                <div style="font-size:1rem;font-weight:600;"><?php echo e(count($data)); ?></div>
            </div>
            <?php if($report->filters): ?>
            <?php $filters = is_array($report->filters) ? $report->filters : (json_decode($report->filters, true) ?? []); ?>
            <div style="grid-column:1/-1;">
                <div style="font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);margin-bottom:8px;">Filters Applied</div>
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    <?php $__currentLoopData = $filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($value): ?>
                        <span style="background:var(--background);border:1px solid var(--border);border-radius:6px;padding:4px 10px;font-size:0.8rem;">
                            <strong><?php echo e(str_replace('_', ' ', $key)); ?>:</strong> <?php echo e($value); ?>

                        </span>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div style="display:flex;gap:12px;padding-top:20px;border-top:1px solid var(--border);">
            <a href="<?php echo e(route('reports.export', $report->id)); ?>" class="btn btn-success">⬇ Export CSV</a>
            <form method="POST" action="<?php echo e(route('reports.destroy', $report->id)); ?>" style="display:inline;"
                  data-confirm="Are you sure you want to delete this report?">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>

    
    <?php if(!empty($data)): ?>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Data Preview</h3>
            <span class="badge badge-primary">
                <?php echo e(count($data) > 10 ? 'First 10 of ' . count($data) . ' rows' : count($data) . ' rows'); ?>

            </span>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <?php $__currentLoopData = array_keys((array)$data[0]); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th><?php echo e(ucfirst(str_replace('_', ' ', $col))); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = array_slice($data, 0, 10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <?php $__currentLoopData = (array)$row; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td>
                            <?php if($col === 'status'): ?>
                                <?php $colors = ['present'=>'badge-success','late'=>'badge-warning','absent'=>'badge-danger']; ?>
                                <span class="badge <?php echo e($colors[$value] ?? 'badge-primary'); ?>"><?php echo e($value); ?></span>
                            <?php elseif($col === 'attendance_mode'): ?>
                                <?php echo e($value === 'time_in_out' ? 'Time In/Out' : 'Single'); ?>

                            <?php elseif(in_array($col, ['time_in','time_out','created_at','start_date','end_date']) && $value): ?>
                                <?php echo e(\Carbon\Carbon::parse($value)->format('M d, Y h:i A')); ?>

                            <?php elseif($col === 'time_out' && !$value): ?>
                                <span style="color:var(--text-muted);">—</span>
                            <?php else: ?>
                                <?php echo e(is_array($value) ? json_encode($value) : ($value ?? '—')); ?>

                            <?php endif; ?>
                        </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php if(count($data) > 10): ?>
            <p style="margin-top:12px;font-size:0.875rem;color:var(--text-secondary);">
                Showing first 10 of <?php echo e(count($data)); ?> rows. Export CSV for full data.
            </p>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="card">
        <div class="empty-state">
            <div class="empty-state-icon">📊</div>
            <div class="empty-state-title">No data matched the selected filters.</div>
        </div>
    </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/reports/show.blade.php ENDPATH**/ ?>