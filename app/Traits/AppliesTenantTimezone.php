<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

trait AppliesTenantTimezone
{
    protected function applyTenantTimezone(): void
    {
        try {
            if (!Schema::hasTable('scanner_configs')) return;
            $tz = DB::table('scanner_configs')
                ->where('tenant_id', Auth::user()->tenant_id)
                ->where('config_key', 'general.timezone')
                ->value('config_value');
            if ($tz && in_array($tz, timezone_identifiers_list())) {
                config(['app.timezone' => $tz]);
                date_default_timezone_set($tz);
            }
        } catch (\Throwable $e) {}
    }
}
