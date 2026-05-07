<?php $__env->startSection('title', 'Events'); ?>
<?php $__env->startPush('page-hint'); ?>
<?php if (isset($component)) { $__componentOriginalcd35c8872c76fc41f2adbcce50320d2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd35c8872c76fc41f2adbcce50320d2c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hint','data' => ['icon' => '📅','dismissKey' => 'events-index']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hint'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => '📅','dismiss-key' => 'events-index']); ?>
    Events are sessions or activities that attendance is tracked against.
    <?php if(in_array('admin', auth()->user()->roles ?? []) || in_array('instructor', auth()->user()->roles ?? [])): ?>
        Click <strong>+ Create Event</strong> to schedule a new one. Set the attendance mode to <em>Time In/Out</em> if you need entry and exit times.
    <?php else: ?>
        Contact an admin or instructor to create events.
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
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Events</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;"><?php echo e($events->total()); ?> <?php echo e($events->total() === 1 ? 'event' : 'events'); ?></p>
    </div>
    <?php if(in_array('admin', auth()->user()->roles ?? []) || in_array('instructor', auth()->user()->roles ?? [])): ?>
    <a href="<?php echo e(route('events.create')); ?>" class="btn btn-primary btn-sm">+ Create Event</a>
    <?php endif; ?>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    
    <div style="display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--border);flex-wrap:wrap;">
        <form method="GET" action="<?php echo e(route('events.index')); ?>" style="display:flex;gap:8px;flex:1;min-width:200px;flex-wrap:wrap;">
            <?php $__currentLoopData = request()->except(['search','status','page']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" name="<?php echo e($k); ?>" value="<?php echo e($v); ?>">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div style="position:relative;flex:1;min-width:160px;">
                <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;pointer-events:none;">🔍</span>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search events…"
                       style="width:100%;padding:7px 12px 7px 30px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                       onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
            </div>
            <select name="status" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;">
                <option value="">All statuses</option>
                <?php $__currentLoopData = ['active','upcoming','completed','inactive']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s); ?>" <?php echo e(request('status') === $s ? 'selected' : ''); ?>><?php echo e(ucfirst($s)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            <?php if(request('search') || request('status')): ?>
                <a href="<?php echo e(route('events.index')); ?>" class="btn btn-ghost btn-sm">✕ Clear</a>
            <?php endif; ?>
        </form>
        
        <?php if(isset($isInstructor) && $isInstructor): ?>
        <div style="display:flex;gap:4px;background:var(--background);border:1px solid var(--border);border-radius:7px;padding:3px;flex-shrink:0;">
            <a href="<?php echo e(route('events.index', array_merge(request()->except('scope','page'), ['scope'=>'mine']))); ?>"
               class="btn btn-sm" style="padding:4px 12px;font-size:0.75rem;<?php echo e(!isset($myEventsOnly) || $myEventsOnly ? 'background:var(--surface);box-shadow:0 1px 3px rgba(0,0,0,0.1);font-weight:600;color:var(--text-primary);' : 'background:transparent;color:var(--text-secondary);'); ?>">
                My Events
            </a>
            <a href="<?php echo e(route('events.index', array_merge(request()->except('scope','page'), ['scope'=>'all']))); ?>"
               class="btn btn-sm" style="padding:4px 12px;font-size:0.75rem;<?php echo e(isset($myEventsOnly) && !$myEventsOnly ? 'background:var(--surface);box-shadow:0 1px 3px rgba(0,0,0,0.1);font-weight:600;color:var(--text-primary);' : 'background:transparent;color:var(--text-secondary);'); ?>">
                All Events
            </a>
        </div>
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

    <?php if($events->isEmpty()): ?>
        <div class="empty-state" style="padding:48px 24px;">
            <div class="empty-state-icon">📅</div>
            <div class="empty-state-title">No events found</div>
            <div class="empty-state-description">Try adjusting your filters or create a new event.</div>
        </div>
    <?php else: ?>
        <script>
        (function(){
            var defaults=['name','type','status','start','end','actions'];
            var lsOk=false;
            try{localStorage.setItem('__t','1');localStorage.removeItem('__t');lsOk=true;}catch(e){}
            var saved={};
            if(lsOk){try{saved=JSON.parse(localStorage.getItem('REC_<?php echo e(auth()->user()->tenant_id ?? 0); ?>_events_cols')||'{}');}catch(e){}}
            var allCols=['id','name','type','mode','status','start','end','actions'];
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
                        <th data-col="mode">Mode</th>
                        <th data-col="visibility">Visibility</th>
                        <th data-col="status">Status</th>
                        <th data-col="start">Start</th>
                        <th data-col="end">End</th>
                        <?php $__currentLoopData = $dynamicFields ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th data-dyn-field="<?php echo e($field->name); ?>" style="color:var(--accent);font-size:0.7rem;"><?php echo e($field->label); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <th data-col="actions"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td data-col="id" style="color:var(--text-muted);font-size:0.75rem;">#<?php echo e($event->id); ?></td>
                        <td data-col="name" style="font-weight:600;font-size:0.82rem;">
                            <a href="<?php echo e(route('events.show', $event->id)); ?>" style="color:var(--text-primary);text-decoration:none;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-primary)'"><?php echo e($event->name); ?></a>
                        </td>
                        <td data-col="type" style="font-size:0.8rem;color:var(--text-secondary);"><?php echo e(ucfirst($event->type)); ?></td>
                        <td data-col="mode">
                            <span class="badge" style="font-size:0.65rem;<?php echo e(($event->attendance_mode ?? 'single') === 'time_in_out' ? '' : 'background:rgba(100,116,139,0.1);color:var(--text-secondary);'); ?>">
                                <?php echo e(($event->attendance_mode ?? 'single') === 'time_in_out' ? 'Time In/Out' : 'Single'); ?>

                            </span>
                        </td>
                        <td data-col="visibility">
                            <?php if(($event->visibility ?? 'public') === 'enrolled'): ?>
                                <span class="badge badge-warning" style="font-size:0.65rem;">🔒 Enrolled</span>
                            <?php else: ?>
                                <span class="badge badge-success" style="font-size:0.65rem;">🌐 Public</span>
                            <?php endif; ?>
                        </td>
                        <td data-col="visibility">
                            <?php if(($event->visibility ?? 'public') === 'enrolled'): ?>
                                <span class="badge badge-warning" style="font-size:0.65rem;">🔒 Enrolled</span>
                            <?php else: ?>
                                <span class="badge badge-success" style="font-size:0.65rem;">🌐 Public</span>
                            <?php endif; ?>
                        </td>
                        <td data-col="status">
                            <span class="badge <?php echo e($event->status === 'active' ? 'badge-success' : ($event->status === 'upcoming' ? 'badge-primary' : 'badge-warning')); ?>" style="font-size:0.65rem;">
                                <?php echo e(ucfirst($event->status)); ?>

                            </span>
                        </td>
                        <td data-col="start" style="font-size:0.78rem;color:var(--text-muted);"><?php echo e(\Carbon\Carbon::parse($event->start_date)->format('M d, Y H:i')); ?></td>
                        <td data-col="end"   style="font-size:0.78rem;color:var(--text-muted);"><?php echo e(\Carbon\Carbon::parse($event->end_date)->format('M d, Y H:i')); ?></td>
                        <?php $__currentLoopData = $dynamicFields ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $dv = $event->dynamicValues->firstWhere('dynamic_field_id', $field->id); ?>
                            <td data-dyn-field="<?php echo e($field->name); ?>" style="font-size:0.8rem;color:var(--text-secondary);"><?php echo e($dv->value ?? '—'); ?></td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <td style="white-space:nowrap;">
                            <div style="display:flex;gap:6px;justify-content:flex-end;">
                                <a href="<?php echo e(route('events.show', $event->id)); ?>" class="btn btn-sm btn-ghost" style="padding:4px 10px;font-size:0.75rem;">View</a>
                                <?php if(in_array('admin', auth()->user()->roles ?? []) || (in_array('instructor', auth()->user()->roles ?? []) && $event->instructor_id === auth()->id())): ?>
                                    <a href="<?php echo e(route('events.edit', $event->id)); ?>" class="btn btn-sm btn-secondary" style="padding:4px 10px;font-size:0.75rem;">Edit</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:flex-end;padding:12px 16px;border-top:1px solid var(--border);">
            <?php echo e($events->links()); ?>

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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/events/index.blade.php ENDPATH**/ ?>