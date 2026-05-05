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
        $studentRecord = $data['user']->studentRecord;
        $data['student_record'] = $studentRecord;

        if ($studentRecord) {
            $recordId = $studentRecord->id;

            $total   = DB::table('attendance')->where('tenant_id', $tenantId)->where('record_id', $recordId)->count();
            $present = DB::table('attendance')->where('tenant_id', $tenantId)->where('record_id', $recordId)->where('status', 'present')->count();
            $absent  = DB::table('attendance')->where('tenant_id', $tenantId)->where('record_id', $recordId)->where('status', 'absent')->count();
            $late    = DB::table('attendance')->where('tenant_id', $tenantId)->where('record_id', $recordId)->where('status', 'late')->count();

            $data['attendance_stats'] = [
                'total'   => $total,
                'present' => $present,
                'absent'  => $absent,
                'late'    => $late,
                'rate'    => $total > 0 ? round((($present + $late) / $total) * 100) : null,
            ];

            // Per-event breakdown (latest 10)
            $data['my_attendance'] = DB::table('attendance')
                ->where('attendance.tenant_id', $tenantId)
                ->where('attendance.record_id', $recordId)
                ->leftJoin('events', 'attendance.event_id', '=', 'events.id')
                ->select('attendance.id', 'attendance.status', 'attendance.time_in',
                    'attendance.time_out', 'attendance.created_at',
                    'events.name as event_name', 'events.start_date')
                ->latest('attendance.created_at')
                ->limit(10)
                ->get();

            // Monthly stats — last 6 months
            $monthly = [];
            for ($i = 5; $i >= 0; $i--) {
                $month      = now()->subMonths($i);
                $monthStart = $month->copy()->startOfMonth();
                $monthEnd   = $month->copy()->endOfMonth();
                $mTotal   = DB::table('attendance')->where('tenant_id', $tenantId)->where('record_id', $recordId)
                    ->whereBetween('created_at', [$monthStart, $monthEnd])->count();
                $mPresent = DB::table('attendance')->where('tenant_id', $tenantId)->where('record_id', $recordId)
                    ->whereBetween('created_at', [$monthStart, $monthEnd])->whereIn('status', ['present', 'late'])->count();
                $monthly[] = [
                    'label' => $month->format('M'),
                    'total' => $mTotal,
                    'rate'  => $mTotal > 0 ? round(($mPresent / $mTotal) * 100) : null,
                ];
            }
            $data['monthly_stats'] = $monthly;

            // Streak — consecutive present/late days
            $recentDays = DB::table('attendance')
                ->where('tenant_id', $tenantId)
                ->where('record_id', $recordId)
                ->orderByDesc('created_at')
                ->pluck('status')
                ->toArray();
            $streak = 0;
            foreach ($recentDays as $s) {
                if (in_array($s, ['present', 'late'])) $streak++;
                else break;
            }
            $data['streak'] = $streak;
        }

        $data['upcoming_events'] = DB::table('events')
            ->where('tenant_id', $tenantId)
            ->where('start_date', '>', now())
            ->whereIn('status', ['active', 'upcoming'])
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        // Mark which upcoming events the student already has attendance for
        if ($studentRecord && $data['upcoming_events']->isNotEmpty()) {
            $eventIds = $data['upcoming_events']->pluck('id');
            $markedEvents = DB::table('attendance')
                ->where('tenant_id', $tenantId)
                ->where('record_id', $studentRecord->id)
                ->whereIn('event_id', $eventIds)
                ->pluck('status', 'event_id');
            $data['marked_events'] = $markedEvents;
        } else {
            $data['marked_events'] = collect();
        }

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
