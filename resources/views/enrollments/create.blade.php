@extends('layouts.app')
@section('title', 'Enroll Student')
@section('content')
@php
    $backUrl = request('subject_id') ? route('subjects.show', request('subject_id')) : route('enrollments.index');
@endphp

<div style="max-width:560px;margin:0 auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <div>
            <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Enroll Student</h1>
        </div>
        <a href="{{ $backUrl }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>

    <div class="card" style="padding:20px;">
        @if($errors->any())
        <div style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.25);border-radius:8px;padding:10px 14px;margin-bottom:16px;">
            <ul style="margin:0;padding-left:16px;font-size:0.8rem;color:var(--danger);">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        @if($students->isEmpty())
            <div class="empty-state" style="padding:32px 0;">
                <div class="empty-state-icon">🧑</div>
                <div class="empty-state-title">No student records found</div>
                <div class="empty-state-description">Create records with type <strong>student</strong> before enrolling.</div>
                <a href="{{ route('records.create') }}" class="btn btn-primary btn-sm" style="margin-top:16px;">Create Record</a>
            </div>
        @else
        <form method="POST" action="{{ route('enrollments.store') }}">
            @csrf
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div>
                    <label class="lbl">Student *</label>
                    <select name="student_record_id" id="studentSelect" required class="inp">
                        <option value="">Select student</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('student_record_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->name }}{{ $student->qr_code ? ' (' . $student->qr_code . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="lbl">Subject (Stub Code) *</label>
                    <select name="subject_id" id="subjectSelect" required class="inp">
                        <option value="">Select subject</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}"
                                    data-teachers="{{ $subject->instructors->map(fn($t) => ['id'=>$t->id,'name'=>$t->name])->toJson() }}"
                                    {{ old('subject_id', request('subject_id')) == $subject->id ? 'selected' : '' }}>
                                {{ $subject->code }} — {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="lbl">Instructor <span style="font-weight:400;color:var(--text-muted);">(optional)</span></label>
                    <select name="teacher_id" id="teacherSelect" class="inp">
                        <option value="">Select subject first</option>
                    </select>
                    <small id="no-teachers-msg" style="font-size:0.7rem;color:var(--text-muted);display:none;">No instructors assigned to this subject yet.</small>
                </div>
                <div>
                    <label class="lbl">Status *</label>
                    <select name="status" required class="inp">
                        <option value="enrolled"  {{ old('status', 'enrolled') === 'enrolled'  ? 'selected' : '' }}>Enrolled</option>
                        <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="dropped"   {{ old('status') === 'dropped'   ? 'selected' : '' }}>Dropped</option>
                    </select>
                </div>
                <div style="display:flex;gap:8px;padding-top:8px;border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary btn-sm">Enroll Student</button>
                    <a href="{{ $backUrl }}" class="btn btn-secondary btn-sm">Cancel</a>
                </div>
            </div>
        </form>
        @endif
    </div>
</div>

<style>
.lbl { font-size:0.75rem;font-weight:600;color:var(--text-secondary);display:block;margin-bottom:4px; }
.inp { width:100%;padding:8px 12px;border:1px solid var(--border);border-radius:7px;font-size:0.82rem;font-family:inherit;background:var(--surface);color:var(--text-primary);transition:border-color 0.15s; }
.inp:focus { outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
</style>

@push('select2')
<script>
const savedTeacherId = '{{ old('teacher_id') }}';

function updateTeachers() {
    if (typeof $ === 'undefined') return;
    if ($('#teacherSelect').data('select2')) $('#teacherSelect').select2('destroy');
    const teacherSelect = document.getElementById('teacherSelect');
    const subjectId = $('#subjectSelect').val();
    teacherSelect.innerHTML = '<option value="">None</option>';
    document.getElementById('no-teachers-msg').style.display = 'none';
    if (!subjectId) { $('#teacherSelect').select2({ placeholder:'Select teacher', allowClear:true, width:'100%' }); return; }
    const opt = document.querySelector('#subjectSelect option[value="' + subjectId + '"]');
    if (!opt || !opt.dataset.teachers) { $('#teacherSelect').select2({ placeholder:'Select teacher', allowClear:true, width:'100%' }); return; }
    const teachers = JSON.parse(opt.dataset.teachers);
    if (!teachers.length) {
        document.getElementById('no-teachers-msg').style.display = 'block';
    } else {
        teachers.forEach(t => {
            const o = document.createElement('option');
            o.value = t.id; o.textContent = t.name;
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
@endpush
@endsection
