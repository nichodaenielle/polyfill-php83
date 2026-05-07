<?php

namespace App\Http\Controllers;

use App\Traits\AppliesTenantTimezone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    use AppliesTenantTimezone;
    public function index()
    {
        $this->applyTenantTimezone();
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
        } elseif (in_array('instructor', $userRoles)) {
            return $this->instructorDashboard($tenantId, $data);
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
        $todayStart = now()->startOfDay();
        $todayEnd   = now()->endOfDay();

        $data['counts'] = [
            'records'       => DB::table('records')->where('tenant_id', $tenantId)->count(),
            'active_events' => DB::table('events')->where('tenant_id', $tenantId)->where('status', 'active')->count(),
            'total_events'  => DB::table('events')->where('tenant_id', $tenantId)->count(),
            'users'         => DB::table('users')->where('tenant_id', $tenantId)->count(),
        ];

        $data['attendance_today'] = [
            'present' => DB::table('attendance')->where('tenant_id', $tenantId)->whereBetween('created_at', [$todayStart, $todayEnd])->where('status', 'present')->count(),
            'late'    => DB::table('attendance')->where('tenant_id', $tenantId)->whereBetween('created_at', [$todayStart, $todayEnd])->where('status', 'late')->count(),
            'absent'  => DB::table('attendance')->where('tenant_id', $tenantId)->whereBetween('created_at', [$todayStart, $todayEnd])->where('status', 'absent')->count(),
        ];

        $data['upcoming_events'] = DB::table('events')
            ->where('tenant_id', $tenantId)
            ->whereIn('status', ['active', 'upcoming'])
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        $data['recent_audits'] = DB::table('audit_logs')
            ->where('audit_logs.tenant_id', $tenantId)
            ->leftJoin('users', 'audit_logs.user_id', '=', 'users.id')
            ->select('audit_logs.id', 'audit_logs.action', 'audit_logs.table_name',
                'audit_logs.record_id', 'audit_logs.old_values', 'audit_logs.new_values',
                'audit_logs.created_at', 'users.name as user_name')
            ->latest('audit_logs.created_at')
            ->limit(5)
            ->get()
            ->map(function ($log) {
                $new = json_decode($log->new_values, true);
                $old = json_decode($log->old_values, true);
                $values = $new ?: $old ?: [];
                $log->subject_name = $values['name'] ?? $values['label'] ?? $values['title'] ?? null;
                return $log;
            });

        return view('dashboard.admin', $data);
    }

    private function instructorDashboard($tenantId, $data)
    {
        $userId     = $data['user']->id;
        $todayStart = now()->startOfDay();
        $todayEnd   = now()->endOfDay();

        // Events scoped to this instructor
        $myEventIds = DB::table('events')
            ->where('tenant_id', $tenantId)
            ->where('instructor_id', $userId)
            ->pluck('id');

        $data['counts'] = [
            'my_events'      => $myEventIds->count(),
            'active_events'  => DB::table('events')->where('tenant_id', $tenantId)->where('instructor_id', $userId)->where('status', 'active')->count(),
            'marked_today'   => DB::table('attendance')->where('tenant_id', $tenantId)->whereBetween('created_at', [$todayStart, $todayEnd])->count(),
        ];

        $data['my_events'] = DB::table('events')
            ->where('tenant_id', $tenantId)
            ->where('instructor_id', $userId)
            ->whereIn('status', ['active', 'upcoming'])
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        $data['recent_attendance'] = DB::table('attendance')
            ->where('attendance.tenant_id', $tenantId)
            ->leftJoin('records', 'attendance.record_id', '=', 'records.id')
            ->leftJoin('events', 'attendance.event_id', '=', 'events.id')
            ->select('attendance.status', 'attendance.created_at',
                DB::raw('COALESCE(records.name, records.type) as record_name'),
                'events.name as event_title')
            ->latest('attendance.created_at')
            ->limit(8)
            ->get();

        return view('dashboard.instructor', $data);
    }

    private function staffDashboard($tenantId, $data)
    {
        $todayStart = now()->startOfDay();
        $todayEnd   = now()->endOfDay();

        $data['counts'] = [
            'records'       => DB::table('records')->where('tenant_id', $tenantId)->count(),
            'active_events' => DB::table('events')->where('tenant_id', $tenantId)->where('status', 'active')->count(),
            'marked_today'  => DB::table('attendance')->where('tenant_id', $tenantId)->whereBetween('created_at', [$todayStart, $todayEnd])->count(),
        ];

        $data['attendance_today'] = [
            'present' => DB::table('attendance')->where('tenant_id', $tenantId)->whereBetween('created_at', [$todayStart, $todayEnd])->where('status', 'present')->count(),
            'late'    => DB::table('attendance')->where('tenant_id', $tenantId)->whereBetween('created_at', [$todayStart, $todayEnd])->where('status', 'late')->count(),
            'absent'  => DB::table('attendance')->where('tenant_id', $tenantId)->whereBetween('created_at', [$todayStart, $todayEnd])->where('status', 'absent')->count(),
        ];

        $data['upcoming_events'] = DB::table('events')
            ->where('tenant_id', $tenantId)
            ->whereIn('status', ['active', 'upcoming'])
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        $data['recent_attendance'] = DB::table('attendance')
            ->where('attendance.tenant_id', $tenantId)
            ->leftJoin('records', 'attendance.record_id', '=', 'records.id')
            ->leftJoin('events', 'attendance.event_id', '=', 'events.id')
            ->select('attendance.status', 'attendance.created_at',
                DB::raw('COALESCE(records.name, records.type) as record_name'),
                'events.name as event_title')
            ->latest('attendance.created_at')
            ->limit(8)
            ->get();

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
            ->where(function ($q) use ($studentRecord) {
                $q->where('visibility', 'public');
                if ($studentRecord) {
                    $q->orWhere(function ($q2) use ($studentRecord) {
                        $q2->where('visibility', 'enrolled')
                           ->whereJsonContains('expected_attendees', $studentRecord->id);
                    });
                }
            })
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
