<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $perPage  = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;

        $query = AuditLog::with(['dynamicValues.dynamicField'])
            ->leftJoin('users', 'audit_logs.user_id', '=', 'users.id')
            ->where('audit_logs.tenant_id', $tenantId)
            ->select('audit_logs.*', 'users.name as user_name');

        if ($request->filled('action'))     $query->where('audit_logs.action', $request->action);
        if ($request->filled('table_name')) $query->where('audit_logs.table_name', $request->table_name);
        if ($request->filled('search'))     $query->where('users.name', 'like', '%' . $request->search . '%');

        $auditLogs = $query->latest('audit_logs.created_at')->paginate($perPage)->withQueryString();
        $tables    = DB::table('audit_logs')->where('tenant_id', $tenantId)->distinct()->pluck('table_name');

        $tableSlug     = 'audit-logs';
        $categories    = [];
        $dynamicFields = collect();
        return view('audit-logs', compact('auditLogs', 'perPage', 'tables', 'tableSlug', 'categories', 'dynamicFields'));
    }
}
