<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $tenantId = DB::table('tenants')->insertGetId([
            'name' => 'Default Tenant',
            'domain' => 'local',
            'database' => 'default',
            'settings' => json_encode(['locale' => 'en']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->insert([
            'tenant_id' => $tenantId,
            'name' => 'Administrator',
            'email' => 'admin@local.test',
            'password' => Hash::make('password'),
            'roles' => json_encode(['admin']),
            'remember_token' => Str::random(60),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('users')->where('email', 'admin@local.test')->delete();
        DB::table('tenants')->where('domain', 'local')->delete();
    }
};
