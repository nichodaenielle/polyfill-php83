<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Record;
use App\Models\StudentSubjectAssignment;
use App\Models\Subject;
use App\Models\User;
use App\Traits\LogsAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    use LogsAudit;

    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $perPage  = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;

        $query = StudentSubjectAssignment::with(['studentRecord', 'subject.department', 'subject.teachers', 'teacher'])
            ->whereHas('subject', fn($q) => $q->where('tenant_id', $tenantId));

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $enrollments = $query->paginate($perPage)->withQueryString();
        $subjects    = Subject::where('tenant_id', $tenantId)->orderBy('name')->get(['id', 'name', 'code']);

        return view('enrollments.index', compact('enrollments', 'subjects', 'perPage'));
    }

    public function create()
    {
        $tenantId = Auth::user()->tenant_id;
        $subjects = Subject::with('instructors')
            ->where('tenant_id', $tenantId)
            ->orderBy('name')
            ->get();
        $students = Record::where('tenant_id', $tenantId)
            ->where('type', 'student')
            ->orderBy('name')
            ->get(['id', 'name', 'qr_code']);

        return view('enrollments.create', compact('subjects', 'students'));
    }

    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        $request->validate([
            'subject_id'        => 'required|exists:subjects,id',
            'student_record_id' => 'required|exists:records,id',
            'teacher_id'        => 'nullable|exists:users,id',
            'status'            => 'required|in:enrolled,completed,dropped',
        ]);

        // Verify subject belongs to tenant
        $subject = Subject::with('instructors')->where('tenant_id', $tenantId)->findOrFail($request->subject_id);

        $existing = StudentSubjectAssignment::where('student_record_id', $request->student_record_id)
            ->where('subject_id', $request->subject_id)
            ->first();

        if ($existing) {
            return redirect()->back()->withErrors(['student_record_id' => 'This student is already enrolled in this subject.'])->withInput();
        }

        // If no teacher selected but subject has exactly one teacher, auto-assign
        $teacherId = $request->teacher_id;
        if (!$teacherId) {
            $subjectTeachers = $subject->instructors;
            if ($subjectTeachers->count() === 1) {
                $teacherId = $subjectTeachers->first()->id;
            }
        }

        $enrollment = StudentSubjectAssignment::create([
            'student_record_id' => $request->student_record_id,
            'subject_id'        => $request->subject_id,
            'teacher_id'        => $teacherId,
            'status'            => $request->status,
        ]);

        $this->logAudit('create', 'student_subject_assignments', $enrollment->id, null, $enrollment->toArray());

        return redirect()->route('enrollments.index')->with('success', 'Student enrolled successfully.');
    }

    public function update(Request $request, StudentSubjectAssignment $enrollment)
    {
        if ($enrollment->subject->tenant_id !== Auth::user()->tenant_id) abort(403);

        $request->validate([
            'status'     => 'sometimes|required|in:enrolled,completed,dropped',
            'teacher_id' => 'sometimes|nullable|exists:users,id',
        ]);

        $old = $enrollment->toArray();
        $data = [];
        if ($request->has('status'))     $data['status']     = $request->status;
        if ($request->has('teacher_id')) $data['teacher_id'] = $request->teacher_id ?: null;
        $enrollment->update($data);
        $this->logAudit('update', 'student_subject_assignments', $enrollment->id, $old, $enrollment->toArray());

        return redirect()->back()->with('success', 'Enrollment updated.');
    }

    public function destroy(StudentSubjectAssignment $enrollment)
    {
        if ($enrollment->subject->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }

        $old = $enrollment->toArray();
        $enrollment->delete();
        $this->logAudit('delete', 'student_subject_assignments', $enrollment->id, $old, null);

        return redirect()->route('enrollments.index')->with('success', 'Enrollment removed.');
    }

    // JSON endpoint — get teachers for a subject (for cascading selects)
    public function instructorsForSubject(Subject $subject)
    {
        if ($subject->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }
        return response()->json($subject->instructors()->get(['users.id', 'users.name']));
    }

    // JSON endpoint — get enrolled student records for a subject (for event expected attendees)
    public function enrolledRecordsForSubject(Subject $subject)
    {
        if ($subject->tenant_id !== Auth::user()->tenant_id) abort(403);

        $records = StudentSubjectAssignment::with('studentRecord:id,name,qr_code')
            ->where('subject_id', $subject->id)
            ->where('status', 'enrolled')
            ->get()
            ->map(fn($a) => $a->studentRecord ? [
                'id'      => $a->studentRecord->id,
                'name'    => $a->studentRecord->name,
                'qr_code' => $a->studentRecord->qr_code,
            ] : null)
            ->filter(); // Remove nulls

        return response()->json($records->values()); // Re-index array
    }
}
