<?php $__env->startSection('title', 'Audit Logs'); ?>
<?php $__env->startSection('content'); ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Audit Logs</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;"><?php echo e($auditLogs->total()); ?> <?php echo e($auditLogs->total() === 1 ? 'entry' : 'entries'); ?></p>
    </div>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    
    <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--border);flex-wrap:wrap;">
        <form method="GET" action="<?php echo e(route('audit-logs')); ?>" style="display:flex;gap:8px;flex:1;min-width:200px;flex-wrap:wrap;">
            <?php $__currentLoopData = request()->except(['search','action','table_name','page']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" name="<?php echo e($k); ?>" value="<?php echo e($v); ?>">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div style="position:relative;flex:1;min-width:140px;">
                <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;pointer-events:none;">🔍</span>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search user…"
                       style="width:100%;padding:7px 12px 7px 30px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                       onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
            </div>
            <select name="action" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;">
                <option value="">All actions</option>
                <option value="create" <?php echo e(request('action') === 'create' ? 'selected' : ''); ?>>Create</option>
                <option value="update" <?php echo e(request('action') === 'update' ? 'selected' : ''); ?>>Update</option>
                <option value="delete" <?php echo e(request('action') === 'delete' ? 'selected' : ''); ?>>Delete</option>
            </select>
            <select name="table_name" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;">
                <option value="">All tables</option>
                <?php $__currentLoopData = $tables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t); ?>" <?php echo e(request('table_name') === $t ? 'selected' : ''); ?>><?php echo e(ucfirst(str_replace('_', ' ', $t))); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            <?php if(request('search') || request('action') || request('table_name')): ?>
                <a href="<?php echo e(route('audit-logs')); ?>" class="btn btn-ghost btn-sm">✕ Clear</a>
            <?php endif; ?>
        </form>
        <div style="display:flex;align-items:center;gap:8px;margin-left:auto;">
            <?php echo $__env->make('layouts.per-page', ['perPage' => $perPage], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php if(isset($tableSlug) && isset($categories)): ?>
            <div class="col-toggle-wrap">
                <button class="btn btn-sm btn-secondary col-toggle-btn" data-table="<?php echo e($tableSlug); ?>" aria-expanded="false">⚙ Columns</button>
                <div class="col-toggle-dropdown" data-table="<?php echo e($tableSlug); ?>"></div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if($auditLogs->isEmpty()): ?>
        <div class="empty-state" style="padding:48px 24px;">
            <div class="empty-state-icon">🔍</div>
            <div class="empty-state-title">No audit logs found</div>
            <div class="empty-state-description">Actions will appear here as users create, update, or delete records.</div>
        </div>
    <?php else: ?>
        <script>
        (function(){
            var defaults=['user','action','table','when'];
            var lsOk=false;
            try{localStorage.setItem('__t','1');localStorage.removeItem('__t');lsOk=true;}catch(e){}
            var saved={};
            if(lsOk){try{saved=JSON.parse(localStorage.getItem('REC_<?php echo e(auth()->user()->tenant_id ?? 0); ?>_audit-logs_cols')||'{}');}catch(e){}}
            var allCols=['id','user','action','table','record','ip','when'];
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
                        <th data-col="user">User</th>
                        <th data-col="action">Action</th>
                        <th data-col="table">Table</th>
                        <th data-col="record">Record</th>
                        <th data-col="ip">IP</th>
                        <th data-col="when">When</th>
                        <?php $__currentLoopData = $dynamicFields ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th data-dyn-field="<?php echo e($field->name); ?>" style="color:var(--accent);font-size:0.7rem;"><?php echo e($field->label); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $auditLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $ac = ['create'=>'badge-success','update'=>'badge-warning','delete'=>'badge-danger']; ?>
                    <tr>
                        <td data-col="id" style="color:var(--text-muted);font-size:0.75rem;">#<?php echo e($log->id); ?></td>
                        <td data-col="user" style="font-weight:600;font-size:0.82rem;"><?php echo e($log->user_name ?? 'Unknown'); ?></td>
                        <td data-col="action"><span class="badge <?php echo e($ac[$log->action] ?? 'badge-primary'); ?>" style="font-size:0.65rem;"><?php echo e(ucfirst($log->action)); ?></span></td>
                        <td data-col="table" style="font-size:0.8rem;"><?php echo e(ucfirst(str_replace('_', ' ', $log->table_name))); ?></td>
                        <td data-col="record" style="font-size:0.78rem;color:var(--text-muted);">#<?php echo e($log->record_id); ?></td>
                        <td data-col="ip" style="font-size:0.72rem;color:var(--text-muted);"><?php echo e($log->ip_address ?? '—'); ?></td>
                        <td data-col="when" style="font-size:0.78rem;color:var(--text-muted);"><?php echo e(\Carbon\Carbon::parse($log->created_at)->format('M d, Y H:i')); ?></td>
                        <?php $__currentLoopData = $dynamicFields ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $dv = $log->dynamicValues->firstWhere('dynamic_field_id', $field->id); ?>
                            <td data-dyn-field="<?php echo e($field->name); ?>" style="font-size:0.8rem;color:var(--text-secondary);"><?php echo e($dv->value ?? '—'); ?></td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:flex-end;padding:12px 16px;border-top:1px solid var(--border);">
            <?php echo e($auditLogs->links()); ?>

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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/audit-logs.blade.php ENDPATH**/ ?>