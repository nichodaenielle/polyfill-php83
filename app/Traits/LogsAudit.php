<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

trait LogsAudit
{
    protected function logAudit(string $action, string $table, int $recordId, ?array $oldValues, ?array $newValues): void
    {
        // Superadmin has no tenant_id — skip audit logging
        if (!Auth::user()->tenant_id) {
            return;
        }

        AuditLog::create([
            'tenant_id'  => Auth::user()->tenant_id,
            'user_id'    => Auth::id(),
            'action'     => $action,
            'table_name' => $table,
            'record_id'  => $recordId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
        ]);
    }
}
