<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Record;
use App\Models\ScannerConfig;
use App\Traits\AppliesTenantTimezone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScannerController extends Controller
{
    use AppliesTenantTimezone;

    public function index()
    {
        $tenantId = Auth::user()->tenant_id;
        $this->applyTenantTimezone();
        $now    = now();
        $user   = Auth::user();
        $isInstructorOnly = in_array('instructor', $user->roles ?? []) && !in_array('admin', $user->roles ?? []);

        $query = Event::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->where(fn($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', $now));

        // Instructors only see their own events in the scanner
        if ($isInstructorOnly) {
            $query->where('instructor_id', $user->id);
        }

        $events = $query->orderByDesc('start_date')
            ->get(['id', 'name', 'start_date', 'end_date', 'attendance_mode']);

        return view('scanner', compact('events'));
    }

    public function scan(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255',
            'type' => 'required|in:qr,barcode,auto',
        ]);

        $this->applyTenantTimezone();

        $code     = trim($request->input('code'));
        $tenantId = Auth::user()->tenant_id;

        $record = Record::where('tenant_id', $tenantId)
            ->where(fn($q) => $q->where('qr_code', $code)->orWhere('barcode', $code))
            ->first();

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'No record found matching: "' . $code . '"',
            ], 404);
        }

        // Decode data array for JSON response
        $recordData = $record->toArray();
        if (isset($recordData['data']) && is_string($recordData['data'])) {
            $recordData['data'] = json_decode($recordData['data'], true);
        }

        try {
            $autoSubmit   = ScannerConfig::getTenantConfig($tenantId, 'scanner.auto_submit', true);
            $scanInterval = (int) ScannerConfig::getTenantConfig($tenantId, 'scanner.interval', 3);
        } catch (\Exception $e) {
            $autoSubmit   = true;
            $scanInterval = 3;
        }

        $eventId            = $request->input('event_id');
        $attendanceMode     = 'single';
        $existingAttendance = null;

        if ($eventId) {
            $event = Event::where('tenant_id', $tenantId)->find($eventId);
            if ($event) {
                $attendanceMode = $event->attendance_mode ?? 'single';
            }

            $existingAttendance = Attendance::where('tenant_id', $tenantId)
                ->where('record_id', $record->id)
                ->where('event_id', $eventId)
                ->whereDate('created_at', now()->startOfDay())
                ->first();
        }

        return response()->json([
            'success'         => true,
            'record'          => $recordData,
            'auto_submit'     => $autoSubmit,
            'scan_interval'   => $scanInterval,
            'attendance_mode' => $attendanceMode,
            'has_timed_in'    => $existingAttendance && !$existingAttendance->time_out,
            'has_timed_out'   => $existingAttendance && $existingAttendance->time_out,
            'attendance_id'   => $existingAttendance->id ?? null,
            'message'         => 'Record found successfully',
        ]);
    }

    public function markAttendance(Request $request)
    {
        $request->validate([
            'record_id' => 'required|exists:records,id',
            'event_id'  => 'nullable|exists:events,id',
            'status'    => 'required|in:present,absent,late',
            'action'    => 'nullable|in:time_in,time_out',
        ]);

        $this->applyTenantTimezone();

        $tenantId = Auth::user()->tenant_id;
        $action   = $request->input('action', 'time_in');

        // Read attendance rules from config
        $allowDuplicates = ScannerConfig::getTenantConfig($tenantId, 'attendance.allow_duplicates', false);
        $requireEvent    = ScannerConfig::getTenantConfig($tenantId, 'attendance.require_event', false);
        $gracePeriod     = (int) ScannerConfig::getTenantConfig($tenantId, 'attendance.grace_period', 0);
        $lateThreshold   = (int) ScannerConfig::getTenantConfig($tenantId, 'attendance.late_threshold', 15);

        // Enforce require_event rule
        if ($requireEvent && !$request->event_id) {
            return response()->json([
                'success' => false,
                'message' => 'An event must be selected before marking attendance.',
            ], 422);
        }

        // Auto-calculate status from event start time if event is set
        $status = $request->status;
        if ($request->event_id && $action === 'time_in') {
            $event = Event::where('tenant_id', $tenantId)->find($request->event_id);
            if ($event && $event->start_date) {
                $now         = now();
                $start       = \Carbon\Carbon::parse($event->start_date);
                $end         = $event->end_date ? \Carbon\Carbon::parse($event->end_date) : null;

                // If event has ended, cap at late — someone physically scanning is not absent
                if ($end && $now->gt($end)) {
                    $status = 'late';
                } else {
                    $minutesLate = $start->diffInMinutes($now, false); // positive = after start
                    if ($minutesLate > $gracePeriod + $lateThreshold) {
                        $status = 'late'; // late but present — they scanned in person
                    } elseif ($minutesLate > $gracePeriod) {
                        $status = 'late';
                    } else {
                        $status = 'present';
                    }
                }
            }
        }

        // time_out: update existing record
        if ($action === 'time_out') {
            $existing = Attendance::where('tenant_id', $tenantId)
                ->where('record_id', $request->record_id)
                ->where('event_id', $request->event_id)
                ->whereDate('created_at', now()->startOfDay())
                ->whereNull('time_out')
                ->first();

            if (!$existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'No open time-in found for this record today',
                ], 422);
            }

            $existing->update(['time_out' => now()]);

            return response()->json([
                'success' => true,
                'message' => 'Time out recorded for ' . now()->format('h:i A'),
            ]);
        }

        // time_in / single: check for duplicate
        $existing = Attendance::where('tenant_id', $tenantId)
            ->where('record_id', $request->record_id)
            ->where('event_id', $request->event_id)
            ->whereDate('created_at', now()->startOfDay())
            ->first();

        if ($existing) {
            if ($allowDuplicates) {
                // Allowed — fall through and create another record
            } elseif (!$existing->time_out) {
                return response()->json([
                    'success'       => false,
                    'already_in'    => true,
                    'attendance_id' => $existing->id,
                    'message'       => 'Already timed in — scan again to record time out',
                ], 422);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Attendance already completed for this record today',
                ], 422);
            }
        }

        $attendance = Attendance::create([
            'tenant_id' => $tenantId,
            'record_id' => $request->record_id,
            'event_id'  => $request->event_id,
            'status'    => $status,
            'time_in'   => now(),
            'marked_by' => Auth::id(),
        ]);

        return response()->json([
            'success'       => true,
            'attendance_id' => $attendance->id,
            'message'       => 'Time in recorded at ' . now()->format('h:i A') . ' — ' . ucfirst($status),
        ]);
    }
}
