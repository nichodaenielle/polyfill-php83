<?php $__env->startSection('title', 'Audit Logs'); ?>
<?php $__env->startPush('page-hint'); ?>
<?php if (isset($component)) { $__componentOriginalcd35c8872c76fc41f2adbcce50320d2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd35c8872c76fc41f2adbcce50320d2c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hint','data' => ['icon' => '🔍','dismissKey' => 'audit-logs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hint'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => '🔍','dismiss-key' => 'audit-logs']); ?>
    Audit logs record every create, update, and delete action in the system — who did it, when, and what changed.
    Click any row to expand the before/after field values. Use the filters to narrow by user, action type, table, or date range.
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
        <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Audit Logs</h1>
        <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;"><?php echo e($auditLogs->total()); ?> <?php echo e($auditLogs->total() === 1 ? 'entry' : 'entries'); ?></p>
    </div>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    
    <div style="padding:14px 16px;border-bottom:1px solid var(--border);">
        <form method="GET" action="<?php echo e(route('audit-logs')); ?>" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            <?php $__currentLoopData = request()->except(['search','action','table_name','date_from','date_to','page']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" name="<?php echo e($k); ?>" value="<?php echo e($v); ?>">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            
            <div style="position:relative;flex:1;min-width:160px;">
                <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.85rem;pointer-events:none;">🔍</span>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="User name, email or IP…"
                       style="width:100%;padding:7px 12px 7px 30px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                       onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
            </div>

            
            <select name="action" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;">
                <option value="">All actions</option>
                <option value="create" <?php echo e(request('action')==='create' ? 'selected' : ''); ?>>Create</option>
                <option value="update" <?php echo e(request('action')==='update' ? 'selected' : ''); ?>>Update</option>
                <option value="delete" <?php echo e(request('action')==='delete' ? 'selected' : ''); ?>>Delete</option>
            </select>

            
            <select name="table_name" style="padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;">
                <option value="">All tables</option>
                <?php $__currentLoopData = $tables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t); ?>" <?php echo e(request('table_name')===$t ? 'selected' : ''); ?>><?php echo e(ucfirst(str_replace('_',' ',$t))); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            
            <input type="date" name="date_from" value="<?php echo e(request('date_from')); ?>"
                   style="padding:7px 10px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                   title="From date">
            <input type="date" name="date_to" value="<?php echo e(request('date_to')); ?>"
                   style="padding:7px 10px;border:1px solid var(--border);border-radius:7px;font-size:0.8rem;background:var(--background);color:var(--text-primary);outline:none;"
                   title="To date">

            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            <?php if(request('search') || request('action') || request('table_name') || request('date_from') || request('date_to')): ?>
                <a href="<?php echo e(route('audit-logs')); ?>" class="btn btn-ghost btn-sm">✕ Clear</a>
            <?php endif; ?>

            <div style="margin-left:auto;">
                <?php echo $__env->make('layouts.per-page', ['perPage' => $perPage], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </form>
    </div>

    <?php if($auditLogs->isEmpty()): ?>
        <div class="empty-state" style="padding:48px 24px;">
            <div class="empty-state-icon">🔍</div>
            <div class="empty-state-title">No audit logs found</div>
            <div class="empty-state-description">Actions will appear here as users create, update, or delete records.</div>
        </div>
    <?php else: ?>
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="width:32px;"></th>
                        <th>When <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--text-muted);">(<?php echo e($timezone ?? 'UTC'); ?>)</span></th>
                        <th>Who</th>
                        <th>Action</th>
                        <th>Table</th>
                        <th>Subject</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $auditLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $ac = ['create'=>'badge-success','update'=>'badge-warning','delete'=>'badge-danger'];
                        $rowId = 'al-'.$log->id;
                        $hasChanges = $log->old_values || $log->new_values;
                        $vals = $log->new_values ?? $log->old_values ?? [];
                        $skipFields = ['tenant_id','updated_at','created_at','created_by','id','data','filters',
                                       'record_id','event_id','marked_by','department_id','record_name','event_name','marked_by_name','created_by_name','instructor_name','subject_id',
                                       'instructor_id','student_record_id','expected_attendees','qr_code','barcode'];
                        switch ($log->table_name) {
                            case 'attendance':
                                $recName = $vals['record_name'] ?? (isset($vals['record_id']) ? optional(App\Models\Record::find($vals['record_id']))->name : null);
                                $evName  = $vals['event_name']  ?? (isset($vals['event_id'])  ? optional(App\Models\Event::find($vals['event_id']))->name   : null);
                                $subjectName = implode(' @ ', array_filter([$recName, $evName])) ?: null;
                                $subjectType = $vals['status'] ?? null;
                                break;
                            case 'student_subject_assignments':
                                $subjectName = $vals['subject']['name'] ?? null;
                                $subjectType = $vals['status'] ?? null;
                                break;
                            case 'events':
                                $subjectName = $vals['name'] ?? null;
                                $subjectType = $vals['attendance_mode'] ?? null;
                                break;
                            default:
                                $subjectName = $vals['name'] ?? $vals['title'] ?? null;
                                $subjectType = $vals['type'] ?? null;
                        }
                    ?>
                    <tr class="al-row" style="cursor:<?php echo e($hasChanges ? 'pointer' : 'default'); ?>;"
                        <?php if($hasChanges): ?> onclick="toggleDetail('<?php echo e($rowId); ?>')" <?php endif; ?>>
                        <td style="text-align:center;color:var(--text-muted);font-size:0.75rem;">
                            <?php if($hasChanges): ?>
                                <span id="<?php echo e($rowId); ?>-icon" style="display:inline-block;transition:transform .2s;">▶</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-size:0.78rem;white-space:nowrap;">
                            <span style="font-weight:600;color:var(--text-primary);"><?php echo e(\Carbon\Carbon::parse($log->created_at)->format('M d, Y')); ?></span>
                            <span style="color:var(--text-muted);margin-left:4px;"><?php echo e(\Carbon\Carbon::parse($log->created_at)->format('H:i:s')); ?></span>
                        </td>
                        <td style="font-size:0.82rem;">
                            <div style="font-weight:600;color:var(--text-primary);"><?php echo e($log->user->name ?? '<deleted user>'); ?></div>
                            <div style="font-size:0.72rem;color:var(--text-muted);"><?php echo e($log->user->email ?? '—'); ?></div>
                            <?php $__currentLoopData = $log->user->roles ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="badge badge-primary" style="font-size:0.6rem;padding:1px 5px;"><?php echo e($role); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                        <td><span class="badge <?php echo e($ac[$log->action] ?? 'badge-primary'); ?>" style="font-size:0.65rem;"><?php echo e(ucfirst($log->action)); ?></span></td>
                        <td style="font-size:0.8rem;font-weight:500;"><?php echo e(ucfirst(str_replace('_',' ',$log->table_name))); ?></td>
                        <td style="font-size:0.78rem;">
                            <?php if($subjectName): ?>
                                <span style="font-weight:500;color:var(--text-primary);"><?php echo e($subjectName); ?></span>
                                <?php if($subjectType): ?>
                                    <span style="color:var(--text-muted);font-size:0.7rem;"> (<?php echo e($subjectType); ?>)</span>
                                <?php endif; ?>
                                <div style="font-size:0.7rem;color:var(--text-muted);">#<?php echo e($log->record_id); ?></div>
                            <?php else: ?>
                                <span style="color:var(--text-muted);">#<?php echo e($log->record_id); ?></span>
                            <?php endif; ?>
                            <?php
                                $skipFields = ['tenant_id','updated_at','created_at','created_by','id','data','filters'];
                                if ($log->action === 'update') {
                                    $str2 = fn($v) => is_array($v)||is_object($v) ? json_encode($v) : (string)($v ?? '');
                                    $old2 = $log->old_values ?? [];
                                    $new2 = $log->new_values ?? [];
                                    $affectedFields = array_values(array_filter(
                                        array_unique(array_merge(array_keys($old2), array_keys($new2))),
                                        fn($k) => !in_array($k, $skipFields) && $str2($old2[$k] ?? null) !== $str2($new2[$k] ?? null)
                                    ));
                                } elseif ($log->action === 'create') {
                                    $affectedFields = array_values(array_filter(
                                        array_keys($log->new_values ?? []),
                                        fn($k) => !in_array($k, $skipFields) && ($log->new_values[$k] ?? null) !== null && ($log->new_values[$k] ?? '') !== ''
                                    ));
                                } else {
                                    $affectedFields = array_values(array_filter(
                                        array_keys($log->old_values ?? []),
                                        fn($k) => !in_array($k, $skipFields)
                                    ));
                                }
                            ?>
                            <?php if(count($affectedFields)): ?>
                                <div style="margin-top:4px;display:flex;flex-wrap:wrap;gap:3px;">
                                    <?php $__currentLoopData = array_slice($affectedFields, 0, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span style="font-size:0.65rem;background:var(--background);border:1px solid var(--border);border-radius:4px;padding:1px 5px;color:var(--text-secondary);"><?php echo e(str_replace('_',' ',$f)); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(count($affectedFields) > 5): ?>
                                        <span style="font-size:0.65rem;color:var(--text-muted);">+<?php echo e(count($affectedFields)-5); ?> more</span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td style="font-size:0.75rem;color:var(--text-muted);font-family:monospace;"><?php echo e($log->ip_address ?? '—'); ?></td>
                    </tr>

                    <?php if($hasChanges): ?>
                    <tr id="<?php echo e($rowId); ?>" style="display:none;">
                        <td colspan="7" style="padding:0;background:var(--background);">
                            <div style="padding:16px 20px;border-top:1px solid var(--border);">

                                
                                <div style="display:flex;gap:24px;flex-wrap:wrap;margin-bottom:14px;font-size:0.75rem;color:var(--text-muted);">
                                    <span><strong>Log ID:</strong> #<?php echo e($log->id); ?></span>
                                    <span><strong>Timestamp:</strong> <?php echo e(\Carbon\Carbon::parse($log->created_at)->format('Y-m-d H:i:s')); ?> <?php echo e($timezone ?? 'UTC'); ?></span>
                                    <span><strong>IP:</strong> <?php echo e($log->ip_address ?? '—'); ?></span>
                                    <?php if($log->user_agent): ?>
                                        <span style="flex:1;min-width:200px;"><strong>User Agent:</strong> <?php echo e($log->user_agent); ?></span>
                                    <?php endif; ?>
                                </div>

                                <?php
                                    $old = $log->old_values ?? [];
                                    $new = $log->new_values ?? [];
                                    $allKeys = array_unique(array_merge(array_keys($old), array_keys($new)));
                                    $skip = ['tenant_id','updated_at','created_at','created_by','id','data','filters',
                                               'record_id','event_id','marked_by','department_id','record_name','event_name','marked_by_name','created_by_name','instructor_name',
                                               'subject_id','instructor_id','student_record_id',
                                               'expected_attendees','qr_code','barcode'];
                                    $allKeys = array_filter($allKeys, fn($k) => !in_array($k, $skip));
                                    // Safe stringify: handles nested arrays/objects
                                    $str = fn($v) => is_array($v) || is_object($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string)($v ?? '');
                                    $idResolved = array_filter([
                                        'Record'     => $new['record_name']    ?? $old['record_name']    ?? (($rid  = $new['record_id']  ?? $old['record_id']  ?? null) ? (optional(App\Models\Record::find($rid))->name  ?? '#'.$rid)  : null),
                                        'Event'      => $new['event_name']     ?? $old['event_name']     ?? (($eid  = $new['event_id']   ?? $old['event_id']   ?? null) ? (optional(App\Models\Event::find($eid))->name   ?? '#'.$eid)  : null),
                                        'Marked By'  => $new['marked_by_name'] ?? $old['marked_by_name'] ?? (($mid  = $new['marked_by']  ?? $old['marked_by']  ?? null) ? (optional(App\Models\User::find($mid))->name   ?? '#'.$mid)  : null),
                                        'Created By' => $new['created_by_name'] ?? $old['created_by_name'] ?? (($cbid = $new['created_by'] ?? $old['created_by'] ?? null) ? (optional(App\Models\User::find($cbid))->name  ?? '#'.$cbid) : null),
                                        'Instructor'    => $new['instructor_name']   ?? $old['instructor_name']   ?? (($iid  = $new['instructor_id'] ?? $old['instructor_id'] ?? null) ? (optional(App\Models\User::find($iid))->name   ?? '#'.$iid)  : null),
                                    ]);
                                ?>

                                <?php if(count($idResolved)): ?>
                                    <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:12px;">
                                        <?php $__currentLoopData = $idResolved; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lbl => $nm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div style="background:var(--surface);border:1px solid var(--border);border-radius:6px;padding:5px 10px;font-size:0.78rem;">
                                            <span style="font-size:0.65rem;font-weight:700;text-transform:uppercase;color:var(--text-muted);margin-right:4px;"><?php echo e($lbl); ?></span>
                                            <span style="color:var(--text-primary);font-weight:500;"><?php echo e($nm); ?></span>
                                        </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <?php endif; ?>
                                <?php if($log->action === 'create'): ?>
                                    <div style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);margin-bottom:8px;">Created Values</div>
                                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:6px;">
                                        <?php $__currentLoopData = $allKeys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php $val = $new[$key] ?? null; ?>
                                            <?php if($val !== null && $val !== ''): ?>
                                            <div style="background:var(--surface);border:1px solid var(--border);border-radius:6px;padding:7px 10px;">
                                                <div style="font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:2px;"><?php echo e(str_replace('_',' ',$key)); ?></div>
                                                <div style="font-size:0.8rem;color:var(--text-primary);word-break:break-all;"><?php echo e($str($val)); ?></div>
                                            </div>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>

                                <?php elseif($log->action === 'delete'): ?>
                                    <div style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);margin-bottom:8px;">Deleted Values</div>
                                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:6px;">
                                        <?php $__currentLoopData = $allKeys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php $val = $old[$key] ?? null; ?>
                                            <?php if($val !== null && $val !== ''): ?>
                                            <div style="background:var(--surface);border:1px solid var(--border);border-left:3px solid #ef4444;border-radius:6px;padding:7px 10px;">
                                                <div style="font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:2px;"><?php echo e(str_replace('_',' ',$key)); ?></div>
                                                <div style="font-size:0.8rem;color:#ef4444;word-break:break-all;"><?php echo e($str($val)); ?></div>
                                            </div>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>

                                <?php else: ?>
                                    
                                    <?php
                                        $changed = array_filter($allKeys, function($k) use ($old, $new, $str) {
                                            return $str($old[$k] ?? null) !== $str($new[$k] ?? null);
                                        });
                                        $changedKeys = array_values($changed);
                                        $unchanged = array_filter($allKeys, fn($k) => !in_array($k, $changedKeys));
                                    ?>

                                    <?php if(count($changed)): ?>
                                        <div style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);margin-bottom:8px;">
                                            Changed Fields (<?php echo e(count($changed)); ?>)
                                        </div>
                                        <div style="display:flex;flex-direction:column;gap:6px;margin-bottom:14px;">
                                            <?php $__currentLoopData = $changed; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $ov = $old[$key] ?? null;
                                                $nv = $new[$key] ?? null;
                                                $ovStr = $str($ov);
                                                $nvStr = $str($nv);
                                            ?>
                                            <div style="background:var(--surface);border:1px solid var(--border);border-radius:6px;padding:8px 12px;">
                                                <div style="font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:6px;"><?php echo e(str_replace('_',' ',$key)); ?></div>
                                                <div style="display:flex;gap:8px;align-items:flex-start;flex-wrap:wrap;">
                                                    <div style="flex:1;min-width:120px;background:#fef2f2;border:1px solid #fecaca;border-radius:4px;padding:5px 8px;">
                                                        <div style="font-size:0.65rem;color:#ef4444;font-weight:700;margin-bottom:2px;">BEFORE</div>
                                                        <div style="font-size:0.8rem;color:#b91c1c;word-break:break-all;"><?php echo e($ovStr !== '' && $ovStr !== null ? $ovStr : '(empty)'); ?></div>
                                                    </div>
                                                    <div style="padding-top:14px;color:var(--text-muted);font-size:0.8rem;">→</div>
                                                    <div style="flex:1;min-width:120px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:4px;padding:5px 8px;">
                                                        <div style="font-size:0.65rem;color:#16a34a;font-weight:700;margin-bottom:2px;">AFTER</div>
                                                        <div style="font-size:0.8rem;color:#15803d;word-break:break-all;"><?php echo e($nvStr !== '' && $nvStr !== null ? $nvStr : '(empty)'); ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    <?php else: ?>
                                        <p style="font-size:0.8rem;color:var(--text-muted);">No field changes detected.</p>
                                    <?php endif; ?>

                                    <?php if(count($unchanged)): ?>
                                        <details style="margin-top:4px;">
                                            <summary style="font-size:0.72rem;color:var(--text-muted);cursor:pointer;user-select:none;">
                                                Show <?php echo e(count($unchanged)); ?> unchanged field(s)
                                            </summary>
                                            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:5px;margin-top:8px;">
                                                <?php $__currentLoopData = $unchanged; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php $val = $new[$key] ?? $old[$key] ?? null; ?>
                                                <?php if($val !== null && $val !== ''): ?>
                                                <div style="background:var(--surface);border:1px solid var(--border);border-radius:5px;padding:6px 9px;">
                                                    <div style="font-size:0.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:1px;"><?php echo e(str_replace('_',' ',$key)); ?></div>
                                                    <div style="font-size:0.78rem;color:var(--text-secondary);word-break:break-all;"><?php echo e($str($val)); ?></div>
                                                </div>
                                                <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </details>
                                    <?php endif; ?>
                                <?php endif; ?>

                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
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
.al-row:hover td { background:var(--background); }
</style>

<?php $__env->startPush('scripts'); ?>
<script>
function toggleDetail(id) {
    var row = document.getElementById(id);
    var icon = document.getElementById(id + '-icon');
    if (!row) return;
    var open = row.style.display !== 'none';
    row.style.display = open ? 'none' : 'table-row';
    if (icon) icon.style.transform = open ? '' : 'rotate(90deg)';
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/audit-logs.blade.php ENDPATH**/ ?>