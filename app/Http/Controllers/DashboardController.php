<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userRoles = $user->roles ?? [];
        $tenantId = $user->tenant_id;

        // Superadmin goes to their own panel
        if ($user->is_superadmin) {
            return redirect()->route('superadmin.dashboard');
        }

        // Base data for all users
        $data = [
            'user' => $user,
            'roles' => $userRoles,
        ];

        if (in_array('admin', $userRoles)) {
            return $this->adminDashboard($tenantId, $data);
        } elseif (in_array('teacher', $userRoles)) {
            return $this->teacherDashboard($tenantId, $data);
        } elseif (in_array('staff', $userRoles)) {
            return $this->staffDashboard($tenantId, $data);
        } elseif (in_array('student', $userRoles)) {
            return $this->studentDashboard($tenantId, $data);
        } else {
            return $this->defaultDashboard($tenantId, $data);
        }
    }

    private function adminDashboard($tenantId, $data)
    {
        $data['counts'] = [
            'users'      => DB::table('users')->where('tenant_id', $tenantId)->count(),
            'records'    => DB::table('records')->where('tenant_id', $tenantId)->count(),
            'events'     => DB::table('events')->where('tenant_id', $tenantId)->count(),
            'active_events' => DB::table('events')->where('tenant_id', $tenantId)->where('status', 'active')->count(),
            'attendance' => DB::table('attendance')->where('tenant_id', $tenantId)->count(),
            'reports'    => DB::table('reports')->where('tenant_id', $tenantId)->count(),
        ];

        // Today in tenant timezone
        $todayStart = now()->startOfDay();
        $todayEnd   = now()->endOfDay();

        $data['attendance_stats'] = [
            'present_today' => DB::table('attendance')->where('tenant_id', $tenantId)
                ->whereBetween('created_at', [$todayStart, $todayEnd])->where('status', 'present')->count(),
            'absent_today'  => DB::table('attendance')->where('tenant_id', $tenantId)
                ->whereBetween('created_at', [$todayStart, $todayEnd])->where('status', 'absent')->count(),
            'late_today'    => DB::table('attendance')->where('tenant_id', $tenantId)
                ->whereBetween('created_at', [$todayStart, $todayEnd])->where('status', 'late')->count(),
        ];

        // Attendance rate this week
        $weekStart = now()->startOfWeek();
        $weekTotal = DB::table('attendance')->where('tenant_id', $tenantId)->where('created_at', '>=', $weekStart)->count();
        $weekPresent = DB::table('attendance')->where('tenant_id', $tenantId)->where('created_at', '>=', $weekStart)->where('status', 'present')->count();
        $data['week_rate'] = $weekTotal > 0 ? round(($weekPresent / $weekTotal) * 100) : null;

        $data['upcoming_events'] = DB::table('events')
            ->where('tenant_id', $tenantId)
            ->where('start_date', '>', now())
            ->whereIn('status', ['active', 'upcoming'])
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        $data['recent_audits'] = DB::table('audit_logs')
            ->where('audit_logs.tenant_id', $tenantId)
            ->leftJoin('users', 'audit_logs.user_id', '=', 'users.id')
            ->select('audit_logs.id', 'audit_logs.action', 'audit_logs.table_name',
                'audit_logs.record_id', 'audit_logs.new_values', 'audit_logs.ip_address',
                'audit_logs.created_at', 'users.name as user_name')
            ->latest('audit_logs.created_at')
            ->limit(8)
            ->get()
            ->map(function ($log) {
                $values = json_decode($log->new_values, true);
                $log->subject_name = $values['name'] ?? $values['label'] ?? $values['title'] ?? null;
                return $log;
            });

        return view('dashboard.admin', $data);
    }

    private function teacherDashboard($tenantId, $data)
    {
        $todayStart = now()->startOfDay();
        $todayEnd   = now()->endOfDay();

        $data['my_events'] = DB::table('events')
            ->where('tenant_id', $tenantId)
            ->whereIn('status', ['active', 'upcoming'])
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        $data['counts'] = [
            'students'     => DB::table('records')->where('tenant_id', $tenantId)->where('type', 'student')->count(),
            'active_events'=> DB::table('events')->where('tenant_id', $tenantId)->where('status', 'active')->count(),
            'today'        => DB::table('attendance')->where('tenant_id', $tenantId)
                ->whereBetween('created_at', [$todayStart, $todayEnd])->count(),
        ];

        $data['recent_attendance'] = DB::table('attendance')
            ->where('attendance.tenant_id', $tenantId)
            ->leftJoin('records', 'attendance.record_id', '=', 'records.id')
            ->leftJoin('events', 'attendance.event_id', '=', 'events.id')
            ->select('attendance.*',
                DB::raw('COALESCE(records.name, records.type) as record_name'),
                'events.name as event_title')
            ->latest('attendance.created_at')
            ->limit(10)
            ->get();

        return view('dashboard.teacher', $data);
    }

    private function staffDashboard($tenantId, $data)
    {
        $todayStart = now()->startOfDay();
        $todayEnd   = now()->endOfDay();

        $data['recent_events'] = DB::table('events')
            ->where('tenant_id', $tenantId)
            ->whereIn('status', ['active', 'upcoming'])
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        $data['attendance_summary'] = [
            'total_marked' => DB::table('attendance')->where('tenant_id', $tenantId)->count(),
            'today_marked' => DB::table('attendance')->where('tenant_id', $tenantId)
                ->whereBetween('created_at', [$todayStart, $todayEnd])->count(),
        ];

        return view('dashboard.staff', $data);
    }

    private function studentDashboard($tenantId, $data)
    {
        // Match student record by email stored in data JSON
        $studentRecord = DB::table('records')
            ->where('tenant_id', $tenantId)
            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.email')) = ?", [Auth::user()->email])
            ->first();

        if ($studentRecord) {
            $total   = DB::table('attendance')->where('tenant_id', $tenantId)->where('record_id', $studentRecord->id)->count();
            $present = DB::table('attendance')->where('tenant_id', $tenantId)->where('record_id', $studentRecord->id)->where('status', 'present')->count();
            $absent  = DB::table('attendance')->where('tenant_id', $tenantId)->where('record_id', $studentRecord->id)->where('status', 'absent')->count();
            $late    = DB::table('attendance')->where('tenant_id', $tenantId)->where('record_id', $studentRecord->id)->where('status', 'late')->count();

            $data['attendance_stats'] = [
                'present' => $present,
                'absent'  => $absent,
                'late'    => $late,
                'rate'    => $total > 0 ? round((($present + $late) / $total) * 100) : null,
            ];

            $data['my_attendance'] = DB::table('attendance')
                ->where('attendance.tenant_id', $tenantId)
                ->where('attendance.record_id', $studentRecord->id)
                ->leftJoin('events', 'attendance.event_id', '=', 'events.id')
                ->select('attendance.*', 'events.name as event_name', 'events.start_date')
                ->latest('attendance.created_at')
                ->limit(10)
                ->get();
        }

        $data['upcoming_events'] = DB::table('events')
            ->where('tenant_id', $tenantId)
            ->where('start_date', '>', now())
            ->whereIn('status', ['active', 'upcoming'])
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        return view('dashboard.student', $data);
    }

    private function defaultDashboard($tenantId, $data)
    {
        $data['basic_stats'] = [
            'events' => DB::table('events')
                ->where('tenant_id', $tenantId)
                ->where('status', 'active')
                ->count(),
            'attendance' => DB::table('attendance')
                ->where('tenant_id', $tenantId)
                ->whereDate('created_at', today())
                ->count(),
        ];

        return view('dashboard.default', $data);
    }
}
