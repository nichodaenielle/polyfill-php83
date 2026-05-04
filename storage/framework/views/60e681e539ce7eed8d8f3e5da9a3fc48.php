<?php $__env->startSection('title', 'Enroll Student'); ?>
<?php $__env->startSection('content'); ?>
<div style="max-width:700px;margin:0 auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <h1 style="font-size:1.75rem;font-weight:700;">Enroll Student</h1>
        <a href="<?php echo e(route('enrollments.index')); ?>" class="btn btn-secondary">← Back</a>
    </div>
    <div class="card">
        <?php if($errors->any()): ?>
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
            </div>
        <?php endif; ?>
        <form method="POST" action="<?php echo e(route('enrollments.store')); ?>">
            <?php echo csrf_field(); ?>
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label">Student *</label>
                    <select name="student_record_id" class="form-input" required>
                        <option value="">Select student</option>
                        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($student->id); ?>" <?php echo e(old('student_record_id') == $student->id ? 'selected' : ''); ?>>
                                <?php echo e($student->name); ?> <?php echo e($student->qr_code ? '(' . $student->qr_code . ')' : ''); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label">Subject *</label>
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
                    <label class="form-label">Teacher *</label>
                    <select name="teacher_id" id="teacherSelect" class="form-input" required>
                        <option value="">Select subject first</option>
                    </select>
                </div>
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-input" required>
                        <option value="enrolled" selected>Enrolled</option>
                        <option value="completed">Completed</option>
                        <option value="dropped">Dropped</option>
                    </select>
                </div>
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary">Enroll Student</button>
                    <a href="<?php echo e(route('enrollments.index')); ?>" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<style>
.form-input { padding:10px 14px; border:1px solid var(--border); border-radius:8px; font-size:0.875rem; font-family:inherit; background:var(--surface); width:100%; }
.form-input:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
.form-label { font-size:0.875rem; font-weight:500; color:var(--text-primary); }
</style>
<script>
const subjectSelect = document.getElementById('subjectSelect');
const teacherSelect = document.getElementById('teacherSelect');
const savedTeacherId = '<?php echo e(old('teacher_id')); ?>';

function updateTeachers() {
    const opt = subjectSelect.options[subjectSelect.selectedIndex];
    teacherSelect.innerHTML = '<option value="">Select teacher</option>';
    if (!opt || !opt.dataset.teachers) return;
    const teachers = JSON.parse(opt.dataset.teachers);
    teachers.forEach(t => {
        const o = document.createElement('option');
        o.value = t.id; o.textContent = t.name;
        if (String(t.id) === savedTeacherId) o.selected = true;
        teacherSelect.appendChild(o);
    });
}

subjectSelect.addEventListener('change', updateTeachers);
document.addEventListener('DOMContentLoaded', updateTeachers);
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\www\RECAP\resources\views/enrollments/create.blade.php ENDPATH**/ ?>