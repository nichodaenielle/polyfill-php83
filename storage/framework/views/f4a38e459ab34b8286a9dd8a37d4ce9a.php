<?php $__env->startSection('title', 'Reports'); ?>
<?php $__env->startSection('content'); ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Reports</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;"><?php echo e($reports->total()); ?> <?php echo e($reports->total() === 1 ? 'report' : 'reports'); ?></p>
    </div>
    <?php if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? [])): ?>
    <a href="<?php echo e(route('reports.create')); ?>" class="btn btn-primary btn-sm">+ Generate Report</a>
    <?php endif; ?>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--border);flex-wrap:wrap;">
        <div style="margin-left:auto;display:flex;align-items:center;gap:8px;">
            <?php echo $__env->make('layouts.per-page', ['perPage' => $perPage], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php if(isset($tableSlug) && isset($categories)): ?>
            <div class="col-toggle-wrap">
                <button class="btn btn-sm btn-secondary col-toggle-btn" data-table="<?php echo e($tableSlug); ?>" aria-expanded="false">⚙ Columns</button>
                <div class="col-toggle-dropdown" data-table="<?php echo e($tableSlug); ?>"></div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if($reports->isEmpty()): ?>
        <div class="empty-state" style="padding:48px 24px;">
            <div class="empty-state-icon">📊</div>
            <div class="empty-state-title">No reports yet</div>
            <div class="empty-state-description">Generated reports will appear here for review and export.</div>
        </div>
    <?php else: ?>
        <script>
        (function(){
            var defaults=['name','type','rows','created','actions'];
            var lsOk=false;
            try{localStorage.setItem('__t','1');localStorage.removeItem('__t');lsOk=true;}catch(e){}
            var saved={};
            if(lsOk){try{saved=JSON.parse(localStorage.getItem('REC_<?php echo e(auth()->user()->tenant_id ?? 0); ?>_reports_cols')||'{}');}catch(e){}}
            var allCols=['id','name','type','rows','created','actions'];
            <?php $__currentLoopData = $dynamicFields ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> allCols.push('<?php echo e($field->name); ?>'); <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            var hidden=allCols.filter(function(n){var v=(n in saved)?!!saved[n]:(defaults.indexOf(n)!==-1);return !v;});
            if(hidden.length){var s=document.createElement('style');s.id='tbl-flash';s.textContent=hidden.map(function(n){return '[data-col="'+n+'"],[data-dyn-field="'+n+'"]{display:none}';}).join('');document.head.appendChild(s);}
        })();
        </script>
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th data-col="id">ID</th>
                        <th data-col="name">Name</th>
                        <th data-col="type">Type</th>
                        <th data-col="rows">Rows</th>
                        <th data-col="created">Created</th>
                        <?php $__currentLoopData = $dynamicFields ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th data-dyn-field="<?php echo e($field->name); ?>" style="color:var(--accent);font-size:0.7rem;"><?php echo e($field->label); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <th data-col="actions"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $rowCount = is_array($report->data) ? count($report->data) : count(json_decode($report->data ?? '[]', true)); ?>
                    <tr>
                        <td data-col="id" style="color:var(--text-muted);font-size:0.75rem;"><?php echo e($report->id); ?></td>
                        <td data-col="name" style="font-weight:600;font-size:0.82rem;"><?php echo e($report->name); ?></td>
                        <td data-col="type"><span class="badge badge-primary" style="font-size:0.65rem;"><?php echo e(ucfirst($report->type)); ?></span></td>
                        <td data-col="rows" style="font-size:0.8rem;"><?php echo e($rowCount); ?></td>
                        <td data-col="created" style="font-size:0.78rem;color:var(--text-muted);"><?php echo e(\Carbon\Carbon::parse($report->created_at)->format('M d, Y H:i')); ?></td>
                        <?php $__currentLoopData = $dynamicFields ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $dv = $report->dynamicValues->firstWhere('dynamic_field_id', $field->id); ?>
                            <td data-dyn-field="<?php echo e($field->name); ?>" style="font-size:0.8rem;color:var(--text-secondary);"><?php echo e($dv->value ?? '—'); ?></td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <td style="white-space:nowrap;">
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                <a href="<?php echo e(route('reports.show', $report->id)); ?>" class="btn btn-sm btn-ghost" style="padding:4px 10px;font-size:0.75rem;">View</a>
                                <a href="<?php echo e(route('reports.export', $report->id)); ?>" class="btn btn-sm btn-success" style="padding:4px 10px;font-size:0.75rem;">CSV</a>
                                <form method="POST" action="<?php echo e(route('reports.destroy', $report->id)); ?>" style="display:inline;"
                                      data-confirm="Delete '<?php echo e(addslashes($report->name)); ?>'? This cannot be undone.">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-danger" style="padding:4px 10px;font-size:0.75rem;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:flex-end;padding:12px 16px;border-top:1px solid var(--border);">
            <?php echo e($reports->links()); ?>

        </div>
    <?php endif; ?>
</div>

<style>
.table th { padding:9px 12px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-secondary);background:var(--background);border-bottom:1px solid var(--border); }
.table td { padding:9px 12px;border-bottom:1px solid var(--border);vertical-align:middle; }
.table tr:last-child td { border-bottom:none; }
.table tr:hover td { background:var(--background); }
</style>

<?php $__env->startPush('scripts'); ?>
<?php if(isset($tableSlug) && isset($categories)): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    window.initDynamicColumns(<?php echo json_encode($tableSlug, 15, 512) ?>, <?php echo json_encode($categories, 15, 512) ?>).then(function(){
        var s=document.getElementById('tbl-flash');if(s)s.parentNode.removeChild(s);
    });
});
</script>
<?php endif; ?>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/reports/index.blade.php ENDPATH**/ ?>