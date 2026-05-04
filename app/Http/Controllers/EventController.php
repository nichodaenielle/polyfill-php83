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

        $events = $query->orderByDesc('start_date')->paginate($perPage)->withQueryString();

        return view('events.index', compact('events', 'perPage'));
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

        return view('events.create', compact('defaultMode', 'departments', 'teachers'));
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
        ]);

        $event = Event::create([
            'tenant_id'       => Auth::user()->tenant_id,
            'name'            => $request->name,
            'description'     => $request->description,
            'type'            => $request->type,
            'start_date'      => $request->start_date,
            'end_date'        => $request->end_date,
            'status'          => $request->status,
            'attendance_mode' => $request->attendance_mode,
            'department_id'   => $request->department_id,
            'subject_id'      => $request->subject_id,
            'teacher_id'      => $request->teacher_id,
        ]);

        $this->logAudit('create', 'events', $event->id, null, $event->toArray());

        // Fix 1.8 — use events.index not route('events.index')
        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        if ($event->tenant_id !== Auth::user()->tenant_id) abort(403);
        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        if ($event->tenant_id !== Auth::user()->tenant_id) abort(403);
        $tenantId    = Auth::user()->tenant_id;
        $departments = \App\Models\Department::where('tenant_id', $tenantId)->orderBy('name')->get(['id','name']);
        $teachers    = \App\Models\User::where('tenant_id', $tenantId)->whereJsonContains('roles','teacher')->orderBy('name')->get(['id','name']);
        $subjects    = \App\Models\Subject::where('tenant_id', $tenantId)->orderBy('name')->get(['id','name','department_id']);
        return view('events.edit', compact('event', 'departments', 'teachers', 'subjects'));
    }

    public function update(Request $request, Event $event)
    {
        if ($event->tenant_id !== Auth::user()->tenant_id) abort(403);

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
        ]);

        $oldValues = $event->toArray();
        $event->update($request->only(['name', 'description', 'type', 'start_date', 'end_date', 'status', 'attendance_mode', 'department_id', 'subject_id', 'teacher_id']));
        $this->logAudit('update', 'events', $event->id, $oldValues, $event->toArray());

        return redirect()->route('events.show', $event->id)->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        if ($event->tenant_id !== Auth::user()->tenant_id) abort(403);

        $oldValues = $event->toArray();
        $event->delete();
        $this->logAudit('delete', 'events', $event->id, $oldValues, null);

        // Fix 1.8 — use events.index not route('events.index')
        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }
}
