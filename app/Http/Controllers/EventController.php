<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Traits\LogsAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    use LogsAudit;

    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $perPage  = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;

        $query = Event::where('tenant_id', $tenantId);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%$search%")
                ->orWhere('type', 'like', "%$search%"));
        }

        $events = $query->with(['dynamicValues.dynamicField'])->orderByDesc('start_date')->paginate($perPage)->withQueryString();

        $tableSlug     = 'events';
        $categories    = [];
        $dynamicFields = collect();
        return view('events.index', compact('events', 'perPage', 'tableSlug', 'categories', 'dynamicFields'));
    }


    public function create()
    {
        $defaultMode = 'single';
        try {
            $saved = \App\Models\ScannerConfig::where('tenant_id', Auth::user()->tenant_id)
                ->where('config_key', 'general.default_attendance_mode')
                ->value('config_value');
            if ($saved) $defaultMode = $saved;
        } catch (\Exception $e) {}

        $tenantId    = Auth::user()->tenant_id;
        $departments = \App\Models\Department::where('tenant_id', $tenantId)->orderBy('name')->get(['id','name']);
        $teachers    = \App\Models\User::where('tenant_id', $tenantId)->whereJsonContains('roles','teacher')->orderBy('name')->get(['id','name']);
        $isTeacher   = in_array('teacher', Auth::user()->roles ?? []) && !in_array('admin', Auth::user()->roles ?? []);

        return view('events.create', compact('defaultMode', 'departments', 'teachers', 'isTeacher'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'type'            => 'required|string|max:50',
            'start_date'      => 'required|date',
            'end_date'        => 'required|date|after:start_date',
            'status'          => 'required|in:active,inactive,upcoming,completed',
            'attendance_mode' => 'required|in:single,time_in_out',
            'department_id'   => 'nullable|exists:departments,id',
            'subject_id'      => 'nullable|exists:subjects,id',
            'teacher_id'      => 'nullable|exists:users,id',
            'expected_attendees'   => 'nullable|array',
            'expected_attendees.*' => 'integer|exists:records,id',
        ]);

        // Tenant-scope expected_attendees to prevent cross-tenant injection
        $tenantId = Auth::user()->tenant_id;
        $expectedAttendees = [];
        if ($request->filled('expected_attendees')) {
            $expectedAttendees = \App\Models\Record::where('tenant_id', $tenantId)
                ->whereIn('id', $request->expected_attendees)
                ->pluck('id')->toArray();
        }

        // Teachers auto-assign themselves
        $teacherId = $request->teacher_id;
        if (in_array('teacher', Auth::user()->roles ?? []) && !in_array('admin', Auth::user()->roles ?? [])) {
            $teacherId = Auth::id();
        }

        $event = Event::create([
            'tenant_id'          => $tenantId,
            'name'               => $request->name,
            'description'        => $request->description,
            'type'               => $request->type,
            'start_date'         => $request->start_date,
            'end_date'           => $request->end_date,
            'status'             => $request->status,
            'attendance_mode'    => $request->attendance_mode,
            'department_id'      => $request->department_id,
            'subject_id'         => $request->subject_id,
            'teacher_id'         => $teacherId,
            'expected_attendees' => $expectedAttendees,
        ]);

        $this->logAudit('create', 'events', $event->id, null, $event->toArray());

        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        if ($event->tenant_id !== Auth::user()->tenant_id) abort(403);

        $expectedIds       = $event->expected_attendees ?? [];
        $expectedRecords   = collect();
        $attendedRecordIds = [];

        if (!empty($expectedIds)) {
            $expectedRecords   = \App\Models\Record::whereIn('id', $expectedIds)->get(['id', 'name', 'qr_code']);
            $attendedRecordIds = \App\Models\Attendance::where('event_id', $event->id)->pluck('record_id')->toArray();
        }

        return view('events.show', compact('event', 'expectedRecords', 'attendedRecordIds'));
    }

    public function edit(Event $event)
    {
        if ($event->tenant_id !== Auth::user()->tenant_id) abort(403);
        $this->authorizeEventMutation($event);
        $tenantId    = Auth::user()->tenant_id;
        $departments = \App\Models\Department::where('tenant_id', $tenantId)->orderBy('name')->get(['id','name']);
        $teachers    = \App\Models\User::where('tenant_id', $tenantId)->whereJsonContains('roles','teacher')->orderBy('name')->get(['id','name']);
        $subjects    = \App\Models\Subject::where('tenant_id', $tenantId)->orderBy('name')->get(['id','name','department_id']);
        $isTeacher   = in_array('teacher', Auth::user()->roles ?? []) && !in_array('admin', Auth::user()->roles ?? []);
        return view('events.edit', compact('event', 'departments', 'teachers', 'subjects', 'isTeacher'));
    }

    public function update(Request $request, Event $event)
    {
        if ($event->tenant_id !== Auth::user()->tenant_id) abort(403);
        $this->authorizeEventMutation($event);

        $request->validate([
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'type'            => 'required|string|max:50',
            'start_date'      => 'required|date',
            'end_date'        => 'required|date|after:start_date',
            'status'          => 'required|in:active,inactive,upcoming,completed',
            'attendance_mode' => 'required|in:single,time_in_out',
            'department_id'   => 'nullable|exists:departments,id',
            'subject_id'      => 'nullable|exists:subjects,id',
            'teacher_id'      => 'nullable|exists:users,id',
            'expected_attendees'   => 'nullable|array',
            'expected_attendees.*' => 'integer|exists:records,id',
        ]);

        $tenantId = Auth::user()->tenant_id;
        $expectedAttendees = [];
        if ($request->filled('expected_attendees')) {
            $expectedAttendees = \App\Models\Record::where('tenant_id', $tenantId)
                ->whereIn('id', $request->expected_attendees)
                ->pluck('id')->toArray();
        }

        $teacherId = $request->teacher_id;
        if (in_array('teacher', Auth::user()->roles ?? []) && !in_array('admin', Auth::user()->roles ?? [])) {
            $teacherId = Auth::id();
        }

        $oldValues = $event->toArray();
        $event->update(array_merge(
            $request->only(['name', 'description', 'type', 'start_date', 'end_date', 'status', 'attendance_mode', 'department_id', 'subject_id']),
            ['teacher_id' => $teacherId, 'expected_attendees' => $expectedAttendees]
        ));
        $this->logAudit('update', 'events', $event->id, $oldValues, $event->toArray());

        return redirect()->route('events.show', $event->id)->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        if ($event->tenant_id !== Auth::user()->tenant_id) abort(403);
        $this->authorizeEventMutation($event);

        $oldValues = $event->toArray();
        $event->delete();
        $this->logAudit('delete', 'events', $event->id, $oldValues, null);

        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }

    private function authorizeEventMutation(Event $event): void
    {
        $user = Auth::user();
        if (in_array('admin', $user->roles ?? [])) return;
        if ($event->teacher_id !== $user->id) abort(403);
    }
}
