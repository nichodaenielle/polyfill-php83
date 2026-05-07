<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Record;
use App\Traits\LogsAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    use LogsAudit;
    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $perPage  = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;

        $query = Attendance::with(['record', 'event'])
            ->where('tenant_id', $tenantId);

        // Students only see their own attendance
        $userRoles = Auth::user()->roles ?? [];
        $isStudentOnly = in_array('student', $userRoles) && !array_intersect(['admin', 'staff', 'teacher'], $userRoles);
        if ($isStudentOnly) {
            $studentRecord = Auth::user()->studentRecord;
            if ($studentRecord) {
                $query->where('record_id', $studentRecord->id);
            } else {
                $query->whereRaw('1=0');
            }
        }

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('record', fn($q) => $q->where('name', 'like', "%$search%")
                ->orWhere('qr_code', 'like', "%$search%"));
        }

        $attendances = $query->with(['dynamicValues.dynamicField'])->orderByDesc('created_at')->paginate($perPage)->withQueryString();

        $events = Event::where('tenant_id', $tenantId)->orderByDesc('start_date')->get(['id', 'name']);

        $tableSlug     = 'attendance';
        $categories    = [];
        $dynamicFields = collect();
        return view('attendance.index', compact('attendances', 'events', 'perPage', 'isStudentOnly', 'tableSlug', 'categories', 'dynamicFields'));
    }


    public function create()
    {
        $tenantId = Auth::user()->tenant_id;
        $events = Event::where('tenant_id', $tenantId)
            ->whereIn('status', ['active', 'upcoming'])
            ->orderByDesc('start_date')
            ->get();
        $records = Record::where('tenant_id', $tenantId)
            ->orderBy('name')
            ->get(['id', 'name', 'type', 'qr_code']);
        return view('attendance.create', compact('events', 'records'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id'  => 'required|exists:events,id',
            'record_id' => 'required|exists:records,id',
            'status'    => 'required|in:present,absent,late',
        ]);

        $tenantId = Auth::user()->tenant_id;

        $existing = Attendance::where('tenant_id', $tenantId)
            ->where('event_id', $request->event_id)
            ->where('record_id', $request->record_id)
            ->first();

        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['record_id' => 'Attendance already recorded for this person at this event.']);
        }

        $attendance = Attendance::create([
            'tenant_id'  => $tenantId,
            'event_id'   => $request->event_id,
            'record_id'  => $request->record_id,
            'status'     => $request->status,
            'time_in'    => now(),
            'marked_by'  => Auth::id(),
        ]);

        $this->logAudit('create', 'attendance', $attendance->id, null, $attendance->toArray());

        return redirect()->route('attendance.index')->with('success', 'Attendance marked successfully.');
    }

    public function show(Attendance $attendance)
    {
        if ($attendance->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }
        $attendance->load(['record', 'event', 'markedBy']);
        return view('attendance.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        if ($attendance->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }
        $tenantId = Auth::user()->tenant_id;
        // Load all non-inactive events so past attendance events still appear
        $events = Event::where('tenant_id', $tenantId)
            ->where('status', '!=', 'inactive')
            ->orderByDesc('start_date')
            ->get();
        $records = Record::where('tenant_id', $tenantId)
            ->orderBy('name')
            ->get(['id', 'name', 'type', 'qr_code']);
        $attendance->load(['record', 'event']);
        return view('attendance.edit', compact('attendance', 'events', 'records'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        if ($attendance->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }

        $request->validate([
            'event_id'  => 'required|exists:events,id',
            'record_id' => 'required|exists:records,id',
            'status'    => 'required|in:present,absent,late',
        ]);

        $oldValues = $attendance->toArray();

        $attendance->update($request->only(['event_id', 'record_id', 'status']));

        $this->logAudit('update', 'attendance', $attendance->id, $oldValues, $attendance->toArray());

        return redirect()->route('attendance.show', $attendance->id)->with('success', 'Attendance updated successfully.');
    }

    public function destroy(Attendance $attendance)
    {
        if ($attendance->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }

        $oldValues = $attendance->toArray();
        $attendance->delete();

        $this->logAudit('delete', 'attendance', $attendance->id, $oldValues, null);

        return redirect()->route('attendance.index')->with('success', 'Attendance deleted successfully.');
    }
}

