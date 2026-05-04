

<?php $__env->startSection('title', 'Records'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="page-header">
            <div class="page-title">
                <h1>Records</h1>
                <p class="page-subtitle">Manage people and their identification</p>
            </div>
            <div class="page-actions">
                <?php if(in_array('admin', auth()->user()->roles ?? []) || in_array('staff', auth()->user()->roles ?? [])): ?>
                <a href="<?php echo e(route('records.create')); ?>" class="btn btn-primary">
                    <span>+</span>
                    Create Record
                </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon primary">&#128101;</div>
                </div>
                <div class="stat-value"><?php echo e($records->total()); ?></div>
                <div class="stat-label">Total Records</div>
            </div>
        </div>

        <!-- Search -->
        <div class="card" style="margin-bottom: 24px;">
            <form method="GET" action="<?php echo e(route('records.index')); ?>" style="display: flex; gap: 12px;">
                <input type="text" name="search" class="form-input" style="flex: 1; padding: 10px 16px; border: 1px solid var(--border); border-radius: 8px; font-size: 0.875rem;" 
                       placeholder="Search by name, type, or ID number..." 
                       value="<?php echo e(request('search')); ?>">
                <button type="submit" class="btn btn-secondary">Search</button>
                <?php if(request('search')): ?>
                    <a href="<?php echo e(route('records.index')); ?>" class="btn btn-ghost">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Records Table -->
        <div class="card">
            <?php if($records->isEmpty()): ?>
                <div class="empty-state">
                    <div class="empty-state-icon">&#128203;</div>
                    <div class="empty-state-title">No records found</div>
                    <div class="empty-state-description">
                        <?php if(request('search')): ?>
                            No records match your search. Try different keywords or <a href="<?php echo e(route('records.index')); ?>">clear the search</a>.
                        <?php else: ?>
                            When records are added, they will appear here for easy management.
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>ID Number</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>#<?php echo e($record->id); ?></td>
                                    <td style="font-weight: 500;"><?php echo e($record->name); ?></td>
                                    <td><span class="badge badge-primary"><?php echo e(ucfirst($record->type)); ?></span></td>
                                    <td>
                                        <?php if($record->qr_code): ?>
                                            <span class="id-badge"><?php echo e($record->qr_code); ?></span>
                                        <?php else: ?>
                                            <span style="color: var(--text-muted);">No ID</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="font-size: 0.8rem; color: var(--text-secondary);"><?php echo e(\Illuminate\Support\Carbon::parse($record->created_at)->format('M d, Y')); ?></td>
                                    <td>
                                        <div style="display: flex; gap: 8px;">
                                            <a href="<?php echo e(route('records.show', $record->id)); ?>" class="btn btn-sm btn-ghost">View</a>
                                            <a href="<?php echo e(route('records.edit', $record->id)); ?>" class="btn btn-sm btn-secondary">Edit</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:12px;">
                    <?php echo $__env->make('layouts.per-page', ['perPage' => $perPage], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo e($records->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<style>
.id-badge {
    display: inline-block;
    padding: 4px 8px;
    background: #f3f4f6;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    font-family: monospace;
    font-size: 0.875rem;
    color: #374151;
    font-weight: 500;
}

.id-badge:hover {
    background: #e5e7eb;
}
</style>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/records.blade.php ENDPATH**/ ?>