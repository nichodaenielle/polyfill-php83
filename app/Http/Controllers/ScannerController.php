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
        $events   = Event::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->orderByDesc('start_date')
            ->get(['id', 'name', 'start_date', 'attendance_mode']);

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
            $autoSubmit = ScannerConfig::getTenantConfig($tenantId, 'scanner.auto_submit', true);
        } catch (\Exception $e) {
            $autoSubmit = true;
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
                ->whereDate('created_at', today())
                ->first();
        }

        return response()->json([
            'success'         => true,
            'record'          => $recordData,
            'auto_submit'     => $autoSubmit,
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

        // time_out: update existing record
        if ($action === 'time_out') {
            $existing = Attendance::where('tenant_id', $tenantId)
                ->where('record_id', $request->record_id)
                ->where('event_id', $request->event_id)
                ->whereDate('created_at', today())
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
            ->whereDate('created_at', today())
            ->first();

        if ($existing) {
            if (!$existing->time_out) {
                return response()->json([
                    'success'       => false,
                    'already_in'    => true,
                    'attendance_id' => $existing->id,
                    'message'       => 'Already timed in — scan again to record time out',
                ], 422);
            }
            return response()->json([
                'success' => false,
                'message' => 'Attendance already completed for this record today',
            ], 422);
        }

        // Fix 2.4 — use Eloquent instead of raw DB::table insert
        $attendance = Attendance::create([
            'tenant_id' => $tenantId,
            'record_id' => $request->record_id,
            'event_id'  => $request->event_id,
            'status'    => $request->status,
            'time_in'   => now(),
            'marked_by' => Auth::id(),
        ]);

        return response()->json([
            'success'       => true,
            'attendance_id' => $attendance->id,
            'message'       => 'Time in recorded at ' . now()->format('h:i A'),
        ]);
    }
}
