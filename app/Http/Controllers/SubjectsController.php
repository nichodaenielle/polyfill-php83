<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Subject;
use App\Models\User;
use App\Traits\LogsAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SubjectsController extends Controller
{
    use LogsAudit;

    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $perPage  = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;

        $query = Subject::with('department')
            ->where('tenant_id', $tenantId);

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }

        $subjects    = $query->orderBy('name')->paginate($perPage)->withQueryString();
        $departments = Department::where('tenant_id', $tenantId)->orderBy('name')->get(['id', 'name']);

        if ($request->input('format') === 'json') {
            return response()->json(
                Subject::where('tenant_id', $tenantId)
                    ->when($request->filled('department_id'), fn($q) => $q->where('department_id', $request->department_id))
                    ->orderBy('name')
                    ->get(['id', 'code', 'name'])
            );
        }

        return view('subjects.index', compact('subjects', 'departments', 'perPage'));
    }

    public function create()
    {
        $tenantId    = Auth::user()->tenant_id;
        $departments = Department::where('tenant_id', $tenantId)->orderBy('name')->get(['id', 'name']);
        $teachers    = User::where('tenant_id', $tenantId)
            ->whereJsonContains('roles', 'teacher')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('subjects.create', compact('departments', 'teachers'));
    }

    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'code'          => ['required', 'string', 'max:20',
                               \Illuminate\Validation\Rule::unique('subjects', 'code')->where('tenant_id', $tenantId)],
            'name'          => 'required|string|max:255',
            'credits'       => 'nullable|numeric|min:0|max:10',
            'semester'      => 'nullable|string|max:50',
            'teacher_ids'   => 'nullable|array',
            'teacher_ids.*' => 'exists:users,id',
        ]);

        $subject = Subject::create([
            'tenant_id'     => $tenantId,
            'department_id' => $request->department_id,
            'code'          => strtoupper($request->code),
            'name'          => $request->name,
            'credits'       => $request->credits ?? 3,
            'semester'      => $request->semester,
        ]);

        if ($request->filled('teacher_ids')) {
            $subject->teachers()->sync($request->teacher_ids);
        }

        $this->logAudit('create', 'subjects', $subject->id, null, $subject->toArray());

        return redirect()->route('subjects.index')->with('success', 'Subject created successfully.');
    }

    public function show(Subject $subject)
    {
        $this->authorizeSubject($subject);
        $subject->load(['department', 'teachers', 'studentAssignments.studentRecord']);
        $tenantId = Auth::user()->tenant_id;
        $availableTeachers = User::where('tenant_id', $tenantId)
            ->whereJsonContains('roles', 'teacher')
            ->whereNotIn('id', $subject->teachers->pluck('id'))
            ->orderBy('name')
            ->get(['id', 'name']);
        return view('subjects.show', compact('subject', 'availableTeachers'));
    }

    public function edit(Subject $subject)
    {
        $this->authorizeSubject($subject);
        $tenantId    = Auth::user()->tenant_id;
        $departments = Department::where('tenant_id', $tenantId)->orderBy('name')->get(['id', 'name']);
        $teachers    = User::where('tenant_id', $tenantId)
            ->whereJsonContains('roles', 'teacher')
            ->orderBy('name')
            ->get(['id', 'name']);
        $assignedTeacherIds = $subject->teachers->pluck('id')->toArray();

        return view('subjects.edit', compact('subject', 'departments', 'teachers', 'assignedTeacherIds'));
    }

    public function update(Request $request, Subject $subject)
    {
        $this->authorizeSubject($subject);

        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'code'          => ['required', 'string', 'max:20',
                               \Illuminate\Validation\Rule::unique('subjects', 'code')->where('tenant_id', $subject->tenant_id)->ignore($subject->id)],
            'name'          => 'required|string|max:255',
            'credits'       => 'nullable|numeric|min:0|max:10',
            'semester'      => 'nullable|string|max:50',
            'teacher_ids'   => 'nullable|array',
            'teacher_ids.*' => 'exists:users,id',
        ]);

        $old = $subject->toArray();
        $subject->update([
            'department_id' => $request->department_id,
            'code'          => strtoupper($request->code),
            'name'          => $request->name,
            'credits'       => $request->credits ?? 3,
            'semester'      => $request->semester,
        ]);

        $subject->teachers()->sync($request->teacher_ids ?? []);
        $this->logAudit('update', 'subjects', $subject->id, $old, $subject->toArray());

        return redirect()->route('subjects.index')->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject)
    {
        $this->authorizeSubject($subject);

        if ($subject->studentAssignments()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete a subject with enrolled students.');
        }

        $old = $subject->toArray();
        $subject->teachers()->detach();
        $subject->delete();
        $this->logAudit('delete', 'subjects', $subject->id, $old, null);

        return redirect()->route('subjects.index')->with('success', 'Subject deleted.');
    }

    public function assignTeacher(Request $request, Subject $subject)
    {
        $this->authorizeSubject($subject);
        $request->validate(['teacher_id' => 'required|exists:users,id']);
        $subject->teachers()->syncWithoutDetaching([$request->teacher_id]);

        // Backfill existing enrollment rows that have no teacher assigned
        \App\Models\StudentSubjectAssignment::where('subject_id', $subject->id)
            ->whereNull('teacher_id')
            ->update(['teacher_id' => $request->teacher_id]);

        return redirect()->route('subjects.show', $subject)->with('success', 'Teacher assigned.');
    }

    public function removeTeacher(Subject $subject, User $teacher)
    {
        $this->authorizeSubject($subject);
        $subject->teachers()->detach($teacher->id);

        // Clear teacher from enrollment rows for this subject
        \App\Models\StudentSubjectAssignment::where('subject_id', $subject->id)
            ->where('teacher_id', $teacher->id)
            ->update(['teacher_id' => null]);

        return redirect()->route('subjects.show', $subject)->with('success', 'Teacher removed.');
    }

    private function authorizeSubject(Subject $subject): void
    {
        if ($subject->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }
    }
}
