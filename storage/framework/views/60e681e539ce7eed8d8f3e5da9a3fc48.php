<?php $__env->startSection('title', 'Enroll Student'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $backUrl = request('subject_id')
        ? route('subjects.show', request('subject_id'))
        : route('enrollments.index');
?>
<div style="max-width:700px;margin:0 auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <h1 style="font-size:1.75rem;font-weight:700;">Enroll Student</h1>
        <a href="<?php echo e($backUrl); ?>" class="btn btn-secondary">&#x2190; Back</a>
    </div>
    <div class="card">
        <?php if($errors->any()): ?>
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
            </div>
        <?php endif; ?>

        <?php if($students->isEmpty()): ?>
            <div class="empty-state">
                <div class="empty-state-icon">&#x1F9D1;</div>
                <div class="empty-state-title">No student records found</div>
                <div class="empty-state-description">Create records with type <strong>student</strong> before enrolling.</div>
                <a href="<?php echo e(route('records.create')); ?>" class="btn btn-primary" style="margin-top:16px;">Create Record</a>
            </div>
        <?php else: ?>
        <form method="POST" action="<?php echo e(route('enrollments.store')); ?>">
            <?php echo csrf_field(); ?>
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label">Student *</label>
                    <select name="student_record_id" id="studentSelect" class="form-input" required>
                        <option value="">Select student</option>
                        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($student->id); ?>" <?php echo e(old('student_record_id') == $student->id ? 'selected' : ''); ?>>
                                <?php echo e($student->name); ?><?php echo e($student->qr_code ? ' (' . $student->qr_code . ')' : ''); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label">Subject (Stub Code) *</label>
                    <select name="subject_id" id="subjectSelect" class="form-input" required>
                        <option value="">Select subject</option>
                        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($subject->id); ?>"
                                    data-teachers="<?php echo e($subject->teachers->map(fn($t) => ['id'=>$t->id,'name'=>$t->name])->toJson()); ?>"
                                    <?php echo e(old('subject_id', request('subject_id')) == $subject->id ? 'selected' : ''); ?>>
                                <?php echo e($subject->code); ?> — <?php echo e($subject->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label">Teacher <span id="teacher-optional" style="color:var(--text-muted);font-weight:400;">(optional — assign if subject has teachers)</span></label>
                    <select name="teacher_id" id="teacherSelect" class="form-input">
                        <option value="">Select subject first</option>
                    </select>
                    <small id="no-teachers-msg" style="color:var(--text-muted);display:none;">No teachers assigned to this subject yet. You can enroll without one.</small>
                </div>

                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-input" required>
                        <option value="enrolled" <?php echo e(old('status', 'enrolled') === 'enrolled' ? 'selected' : ''); ?>>Enrolled</option>
                        <option value="completed" <?php echo e(old('status') === 'completed' ? 'selected' : ''); ?>>Completed</option>
                        <option value="dropped" <?php echo e(old('status') === 'dropped' ? 'selected' : ''); ?>>Dropped</option>
                    </select>
                </div>

                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Enroll Student</button>
                    <a href="<?php echo e($backUrl); ?>" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>
<style>
.form-input { padding:10px 14px; border:1px solid var(--border); border-radius:8px; font-size:0.875rem; font-family:inherit; background:var(--surface); width:100%; }
.form-input:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
.form-label { font-size:0.875rem; font-weight:500; color:var(--text-primary); }
</style>

<?php $__env->startPush('select2'); ?>
<script>
const savedTeacherId = '<?php echo e(old('teacher_id')); ?>';

function updateTeachers() {
    if (typeof $ === 'undefined') return;
    if ($('#teacherSelect').data('select2')) $('#teacherSelect').select2('destroy');
    const teacherSelect = document.getElementById('teacherSelect');
    const subjectId = $('#subjectSelect').val();
    teacherSelect.innerHTML = '<option value="">None</option>';
    document.getElementById('no-teachers-msg').style.display = 'none';

    if (!subjectId) {
        $('#teacherSelect').select2({ placeholder:'Select teacher', allowClear:true, width:'100%' });
        return;
    }

    const opt = document.querySelector('#subjectSelect option[value="' + subjectId + '"]');
    if (!opt || !opt.dataset.teachers) {
        $('#teacherSelect').select2({ placeholder:'Select teacher', allowClear:true, width:'100%' });
        return;
    }

    const teachers = JSON.parse(opt.dataset.teachers);
    if (!teachers.length) {
        document.getElementById('no-teachers-msg').style.display = 'block';
    } else {
        teachers.forEach(t => {
            const o = document.createElement('option');
            o.value = t.id;
            o.textContent = t.name;
            if (String(t.id) === savedTeacherId) o.selected = true;
            teacherSelect.appendChild(o);
        });
    }
    $('#teacherSelect').select2({ placeholder:'Select teacher', allowClear:true, width:'100%' });
}

$(function(){
    $('#studentSelect').select2({ placeholder:'Search by name or ID number...', allowClear:true, width:'100%' });
    $('#subjectSelect').select2({ placeholder:'Select subject', allowClear:true, width:'100%' });
    updateTeachers();
    $('#subjectSelect').on('select2:select select2:unselect select2:clear', updateTeachers);
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/enrollments/create.blade.php ENDPATH**/ ?>