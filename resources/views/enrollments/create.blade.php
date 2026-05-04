@extends('layouts.app')
@section('title', 'Enroll Student')
@section('content')
<div style="max-width:700px;margin:0 auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <h1 style="font-size:1.75rem;font-weight:700;">Enroll Student</h1>
        <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">← Back</a>
    </div>
    <div class="card">
        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:14px 16px;border-radius:8px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <form method="POST" action="{{ route('enrollments.store') }}">
            @csrf
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label">Student *</label>
                    <select name="student_record_id" id="studentSelect" class="form-input" required>
                        <option value="">Select student</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('student_record_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->name }} {{ $student->qr_code ? '(' . $student->qr_code . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <label class="form-label">Subject *</label>
                    <select name="subject_id" id="subjectSelect" class="form-input" required>
                        <option value="">Select subject</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}"
                                    data-teachers="{{ $subject->teachers->map(fn($t) => ['id'=>$t->id,'name'=>$t->name])->toJson() }}"
                                    {{ old('subject_id', request('subject_id')) == $subject->id ? 'selected' : '' }}>
                                {{ $subject->code }} — {{ $subject->name }}
                            </option>
                        @endforeach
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
                    <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">Cancel</a>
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

@push('select2')
<script>
$(function(){
    $('#studentSelect').select2({ placeholder:'Search by name or ID number...', allowClear:true, width:'100%' });
    $('#subjectSelect').select2({ placeholder:'Select subject', allowClear:true, width:'100%' });
    // teacherSelect is re-inited inside updateTeachers()
    updateTeachers();
});
</script>
@endpush
<script>
const subjectSelect = document.getElementById('subjectSelect');
const teacherSelect = document.getElementById('teacherSelect');
const savedTeacherId = '{{ old('teacher_id') }}';

function updateTeachers() {
    $('#teacherSelect').select2('destroy');
    const opt = subjectSelect.options[subjectSelect.selectedIndex];
    teacherSelect.innerHTML = '<option value="">Select teacher</option>';
    if (!opt || !opt.dataset.teachers) {
        $('#teacherSelect').select2({ placeholder:'Select teacher', allowClear:true, width:'100%' });
        return;
    }
    const teachers = JSON.parse(opt.dataset.teachers);
    teachers.forEach(t => {
        const o = document.createElement('option');
        o.value = t.id; o.textContent = t.name;
        if (String(t.id) === savedTeacherId) o.selected = true;
        teacherSelect.appendChild(o);
    });
    $('#teacherSelect').select2({ placeholder:'Select teacher', allowClear:true, width:'100%' });
}

subjectSelect.addEventListener('change', updateTeachers);
document.addEventListener('DOMContentLoaded', updateTeachers);
</script>
@endsection
