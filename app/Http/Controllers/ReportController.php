<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Traits\AppliesTenantTimezone;
use App\Traits\LogsAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReportController extends Controller
{
    use LogsAudit, AppliesTenantTimezone;

    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $perPage  = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;
        $reports  = Report::where('tenant_id', $tenantId)
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
        return view('reports.index', compact('reports', 'perPage'));
    }

    public function create()
    {
        $tenantId    = Auth::user()->tenant_id;
        $events      = DB::table('events')->where('tenant_id', $tenantId)->orderByDesc('start_date')->get(['id', 'name']);
        $recordTypes = DB::table('records')->where('tenant_id', $tenantId)->distinct()->pluck('type');
        return view('reports.create', compact('events', 'recordTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'type'        => 'required|in:attendance,event,record',
            'event_id'    => 'nullable|exists:events,id',
            'status'      => 'nullable|string',
            'record_type' => 'nullable|string',
            'date_from'   => 'nullable|date',
            'date_to'     => 'nullable|date',
        ]);

        $tenantId = Auth::user()->tenant_id;
        $this->applyTenantTimezone();

        $filters = array_filter([
            'event_id'  => $request->event_id,
            'status'    => $request->status,
            'type'      => $request->record_type,
            'date_from' => $request->date_from,
            'date_to'   => $request->date_to,
        ]);

        $report = Report::create([
            'tenant_id'  => $tenantId,
            'name'       => $request->name,
            'type'       => $request->type,
            'filters'    => $filters ?: null,
            'data'       => $this->generateReportData($request->type, $filters, $tenantId),
            'created_by' => Auth::id(),
        ]);

        $this->logAudit('create', 'reports', $report->id, null, $report->toArray());

        return redirect()->route('reports.show', $report->id)->with('success', 'Report generated successfully.');
    }

    public function show(Report $report)
    {
        if ($report->tenant_id !== Auth::user()->tenant_id) abort(403);
        return view('reports.show', compact('report'));
    }

    public function destroy(Report $report)
    {
        if ($report->tenant_id !== Auth::user()->tenant_id) abort(403);

        $oldValues = $report->toArray();
        $report->delete();
        $this->logAudit('delete', 'reports', $report->id, $oldValues, null);

        // Fix 1.9 — use reports.index not route('reports.index')
        return redirect()->route('reports.index')->with('success', 'Report deleted successfully.');
    }

    public function export(Report $report)
    {
        if ($report->tenant_id !== Auth::user()->tenant_id) abort(403);

        $data     = is_array($report->data) ? $report->data : [];
        $filename = 'report_' . $report->id . '_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            if (!empty($data)) {
                fputcsv($file, array_keys((array) $data[0]));
                foreach ($data as $row) {
                    fputcsv($file, array_values((array) $row));
                }
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function generateReportData(string $type, array $filters, int $tenantId): array
    {
        switch ($type) {
            case 'attendance':
                $hasMode = Schema::hasColumn('events', 'attendance_mode');
                $query = DB::table('attendance')
                    ->leftJoin('events', 'attendance.event_id', '=', 'events.id')
                    ->join('records', 'attendance.record_id', '=', 'records.id')
                    ->where('attendance.tenant_id', $tenantId)
                    ->select(array_filter([
                        'attendance.id',
                        DB::raw('COALESCE(events.name, "(No Event)") as event_name'),
                        $hasMode ? DB::raw('COALESCE(events.attendance_mode, "single") as attendance_mode') : null,
                        'records.name as record_name',
                        'records.type as record_type',
                        'records.qr_code as id_number',
                        'attendance.status',
                        'attendance.time_in',
                        'attendance.time_out',
                        'attendance.created_at',
                    ]));

                if (!empty($filters['event_id'])) $query->where('attendance.event_id', $filters['event_id']);
                if (!empty($filters['status']))   $query->where('attendance.status', $filters['status']);
                if (!empty($filters['date_from'])) {
                    $query->where('attendance.created_at', '>=', \Carbon\Carbon::parse($filters['date_from'])->startOfDay()->utc());
                }
                if (!empty($filters['date_to'])) {
                    $query->where('attendance.created_at', '<=', \Carbon\Carbon::parse($filters['date_to'])->endOfDay()->utc());
                }
                return $query->orderByDesc('attendance.created_at')->get()->toArray();

            case 'event':
                $hasMode = Schema::hasColumn('events', 'attendance_mode');
                $query = DB::table('events')
                    ->where('tenant_id', $tenantId)
                    ->select(array_filter([
                        'id', 'name', 'type',
                        $hasMode ? 'attendance_mode' : null,
                        'start_date', 'end_date', 'status', 'created_at',
                    ]));

                if (!empty($filters['status']))    $query->where('status', $filters['status']);
                if (!empty($filters['date_from'])) {
                    $query->where('start_date', '>=', \Carbon\Carbon::parse($filters['date_from'])->startOfDay()->utc());
                }
                if (!empty($filters['date_to'])) {
                    $query->where('start_date', '<=', \Carbon\Carbon::parse($filters['date_to'])->endOfDay()->utc());
                }
                return $query->orderByDesc('start_date')->get()->toArray();

            case 'record':
                $query = DB::table('records')
                    ->where('tenant_id', $tenantId)
                    ->select('id', 'name', 'type', 'qr_code', 'created_at');

                if (!empty($filters['type']))      $query->where('type', $filters['type']);
                if (!empty($filters['date_from'])) {
                    $query->where('created_at', '>=', \Carbon\Carbon::parse($filters['date_from'])->startOfDay()->utc());
                }
                if (!empty($filters['date_to'])) {
                    $query->where('created_at', '<=', \Carbon\Carbon::parse($filters['date_to'])->endOfDay()->utc());
                }
                return $query->orderByDesc('created_at')->get()->toArray();

            default:
                return [];
        }
    }
}
