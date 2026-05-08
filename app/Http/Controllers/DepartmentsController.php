<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use App\Traits\LogsAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DepartmentsController extends Controller
{
    use LogsAudit;

    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $perPage  = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;

        $query = Department::where('tenant_id', $tenantId)
            ->withCount(['instructors', 'subjects']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }

        $departments = $query->orderBy('name')->paginate($perPage)->withQueryString();

        return view('departments.index', compact('departments', 'perPage'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => ['required', 'string', 'max:10', Rule::unique('departments')->where('tenant_id', $tenantId)],
            'description' => 'nullable|string',
        ]);

        $department = Department::create([
            'tenant_id'   => $tenantId,
            'name'        => $request->name,
            'code'        => strtoupper($request->code),
            'description' => $request->description,
        ]);

        $this->logAudit('create', 'departments', $department->id, null, $department->toArray());

        return redirect()->route('departments.index')->with('success', 'Department created successfully.');
    }

    public function show(Department $department)
    {
        $this->authorizeDepartment($department);
        $department->load(['subjects', 'instructors']);
        $tenantId = Auth::user()->tenant_id;
        $availableTeachers = User::where('tenant_id', $tenantId)
            ->whereJsonContains('roles', 'instructor')
            ->where(function ($q) use ($department) {
                $q->whereNull('department_id')
                  ->orWhere('department_id', '!=', $department->id);
            })
            ->orderBy('name')
            ->get(['id', 'name']);
        return view('departments.show', compact('department', 'availableTeachers'));
    }

    public function edit(Department $department)
    {
        $this->authorizeDepartment($department);
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $this->authorizeDepartment($department);
        $tenantId = Auth::user()->tenant_id;

        $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => ['required', 'string', 'max:10', Rule::unique('departments')->where('tenant_id', $tenantId)->ignore($department->id)],
            'description' => 'nullable|string',
        ]);

        $old = $department->toArray();
        $department->update([
            'name'        => $request->name,
            'code'        => strtoupper($request->code),
            'description' => $request->description,
        ]);

        $this->logAudit('update', 'departments', $department->id, $old, $department->toArray());

        return redirect()->route('departments.index')->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        $this->authorizeDepartment($department);

        if ($department->subjects()->count() > 0 || $department->instructors()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete a department that has subjects or instructors assigned.');
        }

        $old = $department->toArray();
        $department->delete();
        $this->logAudit('delete', 'departments', $department->id, $old, null);

        return redirect()->route('departments.index')->with('success', 'Department deleted.');
    }

    public function assignInstructor(Request $request, Department $department)
    {
        $this->authorizeDepartment($department);
        $request->validate(['instructor_id' => 'required|exists:users,id']);
        $tenantId = Auth::user()->tenant_id;
        $instructor = \App\Models\User::where('tenant_id', $tenantId)->findOrFail($request->instructor_id);
        $instructor->update(['department_id' => $department->id]);
        return redirect()->route('departments.show', $department)->with('success', 'Instructor assigned to department.');
    }

    public function removeInstructor(Department $department, \App\Models\User $instructor)
    {
        $this->authorizeDepartment($department);
        if ((int) $instructor->department_id === (int) $department->id) {
            $instructor->update(['department_id' => null]);
        }
        return redirect()->route('departments.show', $department)->with('success', 'Instructor removed from department.');
    }

    private function authorizeDepartment(Department $department): void
    {
        if ($department->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }
    }
}
