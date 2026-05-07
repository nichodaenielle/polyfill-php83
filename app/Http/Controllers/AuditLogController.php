<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Traits\AppliesTenantTimezone;

class AuditLogController extends Controller
{
    use AppliesTenantTimezone;

    public function index(Request $request)
    {
        $this->applyTenantTimezone();
        $tenantId = Auth::user()->tenant_id;
        $perPage  = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;

        $query = AuditLog::with('user')
            ->where('audit_logs.tenant_id', $tenantId);

        if ($request->filled('action'))     $query->where('action', $request->action);
        if ($request->filled('table_name')) $query->where('table_name', $request->table_name);
        if ($request->filled('date_from'))  $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to'))    $query->whereDate('created_at', '<=', $request->date_to);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%"))
                  ->orWhere('ip_address', 'like', "%$s%");
            });
        }

        $auditLogs = $query->latest('created_at')->paginate($perPage)->withQueryString();
        $tables    = DB::table('audit_logs')->where('tenant_id', $tenantId)->distinct()->pluck('table_name');
        $timezone  = date_default_timezone_get();

        return view('audit-logs', compact('auditLogs', 'perPage', 'tables', 'timezone'));
    }
}
