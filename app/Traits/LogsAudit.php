<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

trait LogsAudit
{
    protected function logAudit(string $action, string $table, int $recordId, ?array $oldValues, ?array $newValues): void
    {
        // Resolve tenant: use the authenticated user's tenant, or fall back to the
        // affected record's tenant (for superadmin acting on tenant data)
        $tenantId = Auth::user()->tenant_id;

        if (!$tenantId) {
            $tenantId = $oldValues['tenant_id'] ?? $newValues['tenant_id'] ?? null;
        }

        // Still no tenant (e.g. superadmin managing global data) — skip
        if (!$tenantId) {
            return;
        }

        AuditLog::create([
            'tenant_id'  => $tenantId,
            'user_id'    => Auth::id(),
            'action'     => $action,
            'table_name' => $table,
            'record_id'  => $recordId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => substr(request()->userAgent() ?? '', 0, 512),
        ]);
    }
}
