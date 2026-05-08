<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Traits\LogsAudit;
use App\Traits\AppliesTenantTimezone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    use LogsAudit, AppliesTenantTimezone;

    public function index(Request $request)
    {
        $this->applyTenantTimezone();
        $tenantId  = Auth::user()->tenant_id;
        $perPage   = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;
        $user      = Auth::user();
        $isInstructor = in_array('instructor', $user->roles ?? []) && !in_array('admin', $user->roles ?? []);
        $isStudent = in_array('student', $user->roles ?? []) && !array_intersect(['admin','staff','instructor'], $user->roles ?? []);

        // For instructors: default to their own events, toggle to see all
        $myEventsOnly = $isInstructor && $request->input('scope', 'mine') === 'mine';

        $query = Event::where('tenant_id', $tenantId);

        // Students only see public events OR enrolled events where their record is in expected_attendees
        if ($isStudent) {
            $studentRecord = $user->studentRecord;
            $recordId = $studentRecord?->id;
            $query->where(function ($q) use ($recordId) {
                $q->where('visibility', 'public');
                if ($recordId) {
                    $q->orWhere(function ($q2) use ($recordId) {
                        $q2->where('visibility', 'enrolled')
                           ->whereJsonContains('expected_attendees', $recordId);
                    });
                }
            });
        }

        if ($myEventsOnly) {
            $query->where('instructor_id', $user->id);
        }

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
        return view('events.index', compact('events', 'perPage', 'tableSlug', 'categories', 'dynamicFields', 'isInstructor', 'myEventsOnly', 'isStudent'));
    }


    public function create()
    {
        $this->applyTenantTimezone();
        $defaultMode = 'single';
        try {
            $saved = \App\Models\ScannerConfig::where('tenant_id', Auth::user()->tenant_id)
                ->where('config_key', 'general.default_attendance_mode')
                ->value('config_value');
            if ($saved) $defaultMode = $saved;
        } catch (\Exception $e) {}

        $tenantId    = Auth::user()->tenant_id;
        $departments = \App\Models\Department::where('tenant_id', $tenantId)->orderBy('name')->get(['id','name']);
        $instructors    = \App\Models\User::where('tenant_id', $tenantId)->whereJsonContains('roles','instructor')->orderBy('name')->get(['id','name']);
        $isInstructor   = in_array('instructor', Auth::user()->roles ?? []) && !in_array('admin', Auth::user()->roles ?? []);

        return view('events.create', compact('defaultMode', 'departments', 'instructors', 'isInstructor'));
    }

    public function store(Request $request)
    {
        $this->applyTenantTimezone();
        $request->validate([
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'type'            => 'required|string|max:50',
            'start_date'      => 'required|date',
            'end_date'        => 'required|date|after:start_date',
            'status'          => 'required|in:active,inactive,upcoming,completed',
            'attendance_mode' => 'required|in:single,time_in_out',
            'visibility'      => 'required|in:public,enrolled',
            'department_id'        => 'nullable|exists:departments,id',
            'subject_id'           => 'nullable|exists:subjects,id',
            'instructor_id'           => 'nullable|exists:users,id',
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

        // Instructors auto-assign themselves
        $instructorId = $request->instructor_id;
        if (in_array('instructor', Auth::user()->roles ?? []) && !in_array('admin', Auth::user()->roles ?? [])) {
            $instructorId = Auth::id();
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
            'visibility'         => $request->visibility ?? 'public',
            'subject_id'         => $request->subject_id,
            'instructor_id'         => $instructorId,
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
        $this->applyTenantTimezone();
        if ($event->tenant_id !== Auth::user()->tenant_id) abort(403);
        $this->authorizeEventMutation($event);
        $tenantId    = Auth::user()->tenant_id;
        $departments = \App\Models\Department::where('tenant_id', $tenantId)->orderBy('name')->get(['id','name']);
        $instructors    = \App\Models\User::where('tenant_id', $tenantId)->whereJsonContains('roles','instructor')->orderBy('name')->get(['id','name']);
        $subjects    = \App\Models\Subject::where('tenant_id', $tenantId)->orderBy('name')->get(['id','name','department_id']);
        $isInstructor   = in_array('instructor', Auth::user()->roles ?? []) && !in_array('admin', Auth::user()->roles ?? []);
        return view('events.edit', compact('event', 'departments', 'instructors', 'subjects', 'isInstructor'));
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
            'visibility'      => 'required|in:public,enrolled',
            'department_id'   => 'nullable|exists:departments,id',
            'subject_id'      => 'nullable|exists:subjects,id',
            'instructor_id'      => 'nullable|exists:users,id',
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

        $instructorId = $request->instructor_id;
        if (in_array('instructor', Auth::user()->roles ?? []) && !in_array('admin', Auth::user()->roles ?? [])) {
            $instructorId = Auth::id();
        }

        $oldValues = $event->toArray();
        $event->update(array_merge(
            $request->only(['name', 'description', 'type', 'start_date', 'end_date', 'status', 'attendance_mode', 'visibility', 'department_id', 'subject_id']),
            ['instructor_id' => $instructorId, 'expected_attendees' => $expectedAttendees]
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

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $tenantId = Auth::user()->tenant_id;
        $ids = $request->ids;

        try {
            $events = Event::where('tenant_id', $tenantId)
                ->whereIn('id', $ids)
                ->get();

            $count = 0;
            foreach ($events as $event) {
                // Check authorization
                if (in_array('admin', Auth::user()->roles ?? []) || $event->instructor_id === Auth::id()) {
                    $oldValues = $event->toArray();
                    $event->delete();
                    $this->logAudit('delete', 'events', $event->id, $oldValues, null);
                    $count++;
                }
            }

            return redirect()->route('events.index')->with('success', "Deleted {$count} event(s) successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete events: ' . $e->getMessage());
        }
    }

    public function bulkExport(Request $request)
    {
        $request->validate([
            'ids' => 'required|string',
        ]);

        $tenantId = Auth::user()->tenant_id;
        $ids = explode(',', $request->ids);

        $events = Event::where('tenant_id', $tenantId)
            ->whereIn('id', $ids)
            ->get();

        $filename = 'events_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($events) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Type', 'Status', 'Mode', 'Start Date', 'End Date', 'Visibility']);

            foreach ($events as $event) {
                fputcsv($file, [
                    $event->id,
                    $event->name,
                    $event->type,
                    $event->status,
                    $event->attendance_mode ?? 'single',
                    $event->start_date,
                    $event->end_date,
                    $event->visibility ?? 'public',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function bulkStatus(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
            'status' => 'required|in:active,inactive,upcoming,completed',
        ]);

        $tenantId = Auth::user()->tenant_id;
        $ids = $request->ids;
        $status = $request->status;

        try {
            $events = Event::where('tenant_id', $tenantId)
                ->whereIn('id', $ids)
                ->get();

            $count = 0;
            foreach ($events as $event) {
                // Check authorization
                if (in_array('admin', Auth::user()->roles ?? []) || $event->instructor_id === Auth::id()) {
                    $oldValues = $event->toArray();
                    $event->update(['status' => $status]);
                    $this->logAudit('update', 'events', $event->id, $oldValues, $event->toArray());
                    $count++;
                }
            }

            return redirect()->route('events.index')->with('success', "Updated {$count} event(s) to {$status}.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update events: ' . $e->getMessage());
        }
    }

    private function authorizeEventMutation(Event $event): void
    {
        $user = Auth::user();
        if (in_array('admin', $user->roles ?? [])) return;
        if ($event->instructor_id !== $user->id) abort(403);
    }
}
