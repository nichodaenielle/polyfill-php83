<?php $__env->startSection('title', 'Attendance'); ?>
<?php $__env->startPush('page-hint'); ?>
<?php if (isset($component)) { $__componentOriginalcd35c8872c76fc41f2adbcce50320d2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd35c8872c76fc41f2adbcce50320d2c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hint','data' => ['icon' => '✅','dismissKey' => 'attendance-index']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hint'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => '✅','dismiss-key' => 'attendance-index']); ?>
    Attendance records show who was marked present, late, or absent at each event.
    Use the <strong>Scanner</strong> for fast QR/barcode check-in, or click <strong>+ Mark Attendance</strong> to record manually.
    Filter by event or status to narrow results.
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
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;"><?php echo e(isset($isStudentOnly) && $isStudentOnly ? 'My Attendance' : 'Attendance'); ?></h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;"><?php echo e($attendances->total()); ?> <?php echo e($attendances->total() === 1 ? 'entry' : 'entries'); ?></p>
    </div>
    <div style="display:flex;gap:8px;">
        <?php if(isset($isStudentOnly) && $isStudentOnly): ?>
            <a href="<?php echo e(route('reports.student.export')); ?>" class="btn btn-success btn-sm">⬇ Export CSV</a>
        <?php else: ?>
            <?php if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? []) || in_array('teacher', auth()->user()->roles ?? [])): ?>
                <a href="<?php echo e(route('scanner')); ?>" class="btn btn-secondary btn-sm">📷 Scanner</a>
                <a href="<?php echo e(route('attendance.create')); ?>" class="btn btn-primary btn-sm">+ Mark Attendance</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    
    <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--border);flex-wrap:wrap;">
        <?php if(!isset($isStudentOnly) || !$isStudentOnly): ?>
        <form method="GET" action="<?php echo e(route('attendance.index')); ?>" style="display:flex;gap:8px;flex:1;min-width:200px;flex-wrap:wrap;">
            <?php $__currentLoopData = request()->except(['search','event_id','status','page']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" name="<?php echo e($k); ?>" value="<?php echo e($v); ?>">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div style="position:relative;flex:1;min-width:140px;">
                <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;pointer-events:none;">🔍</span>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Name or ID…"
                       style="width:100%;padding:7px 12px 7px 30px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                       onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
            </div>
            <select name="event_id" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;min-width:140px;">
                <option value="">All events</option>
                <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($event->id); ?>" <?php echo e(request('event_id') == $event->id ? 'selected' : ''); ?>><?php echo e($event->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select name="status" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;">
                <option value="">All statuses</option>
                <option value="present" <?php echo e(request('status') === 'present' ? 'selected' : ''); ?>>Present</option>
                <option value="late"    <?php echo e(request('status') === 'late'    ? 'selected' : ''); ?>>Late</option>
                <option value="absent"  <?php echo e(request('status') === 'absent'  ? 'selected' : ''); ?>>Absent</option>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            <?php if(request('search') || request('event_id') || request('status')): ?>
                <a href="<?php echo e(route('attendance.index')); ?>" class="btn btn-ghost btn-sm">✕ Clear</a>
            <?php endif; ?>
        </form>
        <?php endif; ?>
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

    <?php if($attendances->isEmpty()): ?>
        <div class="empty-state" style="padding:48px 24px;">
            <div class="empty-state-icon">✓</div>
            <div class="empty-state-title">No attendance records found</div>
            <div class="empty-state-description">Try adjusting your filters or mark attendance to get started.</div>
        </div>
    <?php else: ?>
        <script>
        (function(){
            var defaults=['person','event','status','time_in','time_out','actions'];
            var lsOk=false;
            try{localStorage.setItem('__t','1');localStorage.removeItem('__t');lsOk=true;}catch(e){}
            var saved={};
            if(lsOk){try{saved=JSON.parse(localStorage.getItem('REC_<?php echo e(auth()->user()->tenant_id ?? 0); ?>_attendance_cols')||'{}');}catch(e){}}
            var allCols=['id','person','event','status','time_in','time_out','actions'];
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
                        <th data-col="person">Person</th>
                        <th data-col="event">Event</th>
                        <th data-col="status">Status</th>
                        <th data-col="time_in">Time In</th>
                        <th data-col="time_out">Time Out</th>
                        <?php $__currentLoopData = $dynamicFields ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th data-dyn-field="<?php echo e($field->name); ?>" style="color:var(--accent);font-size:0.7rem;"><?php echo e($field->label); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <th data-col="actions"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td data-col="id" style="color:var(--text-muted);font-size:0.75rem;">#<?php echo e($attendance->id); ?></td>
                        <td data-col="person" style="font-weight:600;font-size:0.82rem;">
                            <?php echo e($attendance->record->name ?? 'N/A'); ?>

                            <?php if($attendance->record && $attendance->record->qr_code): ?>
                                <div style="font-size:0.7rem;color:var(--text-muted);font-family:monospace;"><?php echo e($attendance->record->qr_code); ?></div>
                            <?php endif; ?>
                        </td>
                        <td data-col="event" style="font-size:0.8rem;"><?php echo e($attendance->event->name ?? '—'); ?></td>
                        <td data-col="status">
                            <span class="badge <?php echo e($attendance->status === 'present' ? 'badge-success' : ($attendance->status === 'late' ? 'badge-warning' : 'badge-danger')); ?>" style="font-size:0.65rem;">
                                <?php echo e(ucfirst($attendance->status)); ?>

                            </span>
                        </td>
                        <td data-col="time_in" style="font-size:0.78rem;color:var(--text-muted);"><?php echo e($attendance->time_in ? \Carbon\Carbon::parse($attendance->time_in)->format('M d, Y H:i') : '—'); ?></td>
                        <td data-col="time_out" style="font-size:0.78rem;color:var(--text-muted);"><?php echo e($attendance->time_out ? \Carbon\Carbon::parse($attendance->time_out)->format('H:i') : '—'); ?></td>
                        <?php $__currentLoopData = $dynamicFields ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $dv = $attendance->dynamicValues->firstWhere('dynamic_field_id', $field->id); ?>
                            <td data-dyn-field="<?php echo e($field->name); ?>" style="font-size:0.8rem;color:var(--text-secondary);"><?php echo e($dv->value ?? '—'); ?></td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <td style="white-space:nowrap;">
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                <a href="<?php echo e(route('attendance.show', $attendance->id)); ?>" class="btn btn-sm btn-ghost" style="padding:4px 10px;font-size:0.75rem;">View</a>
                                <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
                                    <a href="<?php echo e(route('attendance.edit', $attendance->id)); ?>" class="btn btn-sm btn-secondary" style="padding:4px 10px;font-size:0.75rem;">Edit</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:flex-end;padding:12px 16px;border-top:1px solid var(--border);">
            <?php echo e($attendances->links()); ?>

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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/attendance/index.blade.php ENDPATH**/ ?>