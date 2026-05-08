<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\ReportExporter;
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
        $tenantId  = Auth::user()->tenant_id;
        $userRoles = Auth::user()->roles ?? [];
        $isStudentOnly = in_array('student', $userRoles) && !array_intersect(['admin', 'staff', 'instructor'], $userRoles);

        if ($isStudentOnly) {
            return $this->studentReportsPage();
        }

        $perPage  = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;
        $reports  = Report::where('tenant_id', $tenantId)
            ->with(['dynamicValues.dynamicField'])
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
        $tableSlug     = 'reports';
        $categories    = [];
        $dynamicFields = collect();
        return view('reports.index', compact('reports', 'perPage', 'tableSlug', 'categories', 'dynamicFields'));
    }


    public function create()
    {
        $tenantId    = Auth::user()->tenant_id;
        $events      = DB::table('events')->where('tenant_id', $tenantId)->orderByDesc('start_date')->get(['id', 'name']);
        $recordTypes = DB::table('records')->where('tenant_id', $tenantId)->distinct()->pluck('type');
        return view('reports.create', compact('events', 'recordTypes'));
    }

    public function store(Request $request, ReportExporter $exporter)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'type'          => 'required|in:attendance,event,record',
            'event_id'      => 'nullable|exists:events,id',
            'status'        => 'nullable|string',
            'record_type'   => 'nullable|string',
            'date_from'     => 'nullable|date',
            'date_to'       => 'nullable|date',
            'export_format' => 'nullable|in:csv,excel,pdf',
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

        $data = $this->generateReportData($request->type, $filters, $tenantId);

        if (empty($data)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['type' => 'No data found for the selected filters. Try adjusting your criteria.']);
        }

        $report = Report::create([
            'tenant_id'  => $tenantId,
            'name'       => $request->name,
            'type'       => $request->type,
            'filters'    => $filters ?: null,
            'data'       => $data,
            'created_by' => Auth::id(),
        ]);

        $this->logAudit('create', 'reports', $report->id, null, $report->toArray());

        // If export format is specified, export immediately
        if ($request->export_format) {
            $baseFilename = 'report_' . $report->id . '_' . now()->format('Y-m-d_H-i-s');
            
            switch ($request->export_format) {
                case 'excel':
                    return $exporter->toExcel($data, $baseFilename . '.xls');
                case 'pdf':
                    return $exporter->toPdf($data, $request->name, $baseFilename . '.pdf');
                case 'csv':
                    return $exporter->toCsv($data, $baseFilename . '.csv');
            }
        }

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

        return redirect()->route('reports.index')->with('success', 'Report deleted successfully.');
    }

    public function export(Report $report, Request $request, ReportExporter $exporter)
    {
        if ($report->tenant_id !== Auth::user()->tenant_id) abort(403);

        $userRoles = Auth::user()->roles ?? [];
        $isStudentOnly = in_array('student', $userRoles) && !array_intersect(['admin', 'staff', 'instructor'], $userRoles);
        if ($isStudentOnly) abort(403);

        $data = is_array($report->data) ? $report->data : [];
        $format = $request->get('format', 'csv');
        $baseFilename = 'report_' . $report->id . '_' . now()->format('Y-m-d_H-i-s');

        switch ($format) {
            case 'excel':
                return $exporter->toExcel($data, $baseFilename . '.xls');
            case 'pdf':
                return $exporter->toPdf($data, $report->name, $baseFilename . '.pdf');
            default:
                return $exporter->toCsv($data, $baseFilename . '.csv');
        }
    }

    public function studentExport(Request $request, ReportExporter $exporter)
    {
        $user          = Auth::user();
        $studentRecord = $user->studentRecord;

        if (!$studentRecord) {
            return redirect()->route('reports.index')->with('error', 'No student record linked to your account.');
        }

        $rows = DB::table('attendance')
            ->leftJoin('events', 'attendance.event_id', '=', 'events.id')
            ->where('attendance.tenant_id', $user->tenant_id)
            ->where('attendance.record_id', $studentRecord->id)
            ->select(
                'events.name as event',
                'attendance.status',
                'attendance.time_in',
                'attendance.time_out',
                'attendance.created_at as date'
            )
            ->orderByDesc('attendance.created_at')
            ->get()
            ->map(function ($row) {
                return [
                    'event'    => $row->event ?? '(No Event)',
                    'status'   => $row->status,
                    'time_in'  => $row->time_in  ? \Carbon\Carbon::parse($row->time_in)->format('Y-m-d H:i') : '',
                    'time_out' => $row->time_out ? \Carbon\Carbon::parse($row->time_out)->format('H:i') : '',
                    'date'     => $row->date     ? \Carbon\Carbon::parse($row->date)->format('Y-m-d') : '',
                ];
            })
            ->toArray();

        $format = $request->get('format', 'csv');
        $baseFilename = 'my_attendance_' . now()->format('Y-m-d_H-i-s');

        switch ($format) {
            case 'excel':
                return $exporter->toExcel($rows, $baseFilename . '.xls');
            case 'pdf':
                return $exporter->toPdf($rows, 'My Attendance Report', $baseFilename . '.pdf');
            default:
                return $exporter->toCsv($rows, $baseFilename . '.csv');
        }
    }

    private function studentReportsPage()
    {
        $user          = Auth::user();
        $studentRecord = $user->studentRecord;

        if (!$studentRecord) {
            return view('reports.student', ['studentRecord' => null, 'stats' => null, 'byEvent' => collect()]);
        }

        $tenantId = $user->tenant_id;
        $recordId = $studentRecord->id;

        $total   = DB::table('attendance')->where('tenant_id', $tenantId)->where('record_id', $recordId)->count();
        $present = DB::table('attendance')->where('tenant_id', $tenantId)->where('record_id', $recordId)->where('status', 'present')->count();
        $absent  = DB::table('attendance')->where('tenant_id', $tenantId)->where('record_id', $recordId)->where('status', 'absent')->count();
        $late    = DB::table('attendance')->where('tenant_id', $tenantId)->where('record_id', $recordId)->where('status', 'late')->count();

        $stats = [
            'total'   => $total,
            'present' => $present,
            'absent'  => $absent,
            'late'    => $late,
            'rate'    => $total > 0 ? round((($present + $late) / $total) * 100) : null,
        ];

        $byEvent = DB::table('attendance')
            ->leftJoin('events', 'attendance.event_id', '=', 'events.id')
            ->where('attendance.tenant_id', $tenantId)
            ->where('attendance.record_id', $recordId)
            ->select(
                'events.name as event_name',
                'events.start_date',
                'attendance.status',
                'attendance.time_in',
                'attendance.time_out',
                'attendance.created_at'
            )
            ->orderByDesc('attendance.created_at')
            ->get();

        return view('reports.student', compact('studentRecord', 'stats', 'byEvent'));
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
                        'name', 'type',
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
                    ->select('name', 'type', 'qr_code', 'created_at');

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
