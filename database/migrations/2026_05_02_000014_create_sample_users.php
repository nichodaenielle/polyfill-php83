<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // Get the default tenant
        $tenantId = DB::table('tenants')->where('domain', 'local')->value('id');

        if (!$tenantId) {
            return;
        }

        // Create sample users with different roles
        $users = [
            [
                'tenant_id' => $tenantId,
                'name' => 'John Teacher',
                'email' => 'teacher@local.test',
                'password' => Hash::make('password'),
                'roles' => json_encode(['teacher']),
                'remember_token' => Str::random(60),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tenant_id' => $tenantId,
                'name' => 'Jane Staff',
                'email' => 'staff@local.test',
                'password' => Hash::make('password'),
                'roles' => json_encode(['staff']),
                'remember_token' => Str::random(60),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tenant_id' => $tenantId,
                'name' => 'Mike Student',
                'email' => 'student@local.test',
                'password' => Hash::make('password'),
                'roles' => json_encode(['student']),
                'remember_token' => Str::random(60),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('users')->insert($users);
    }

    public function down(): void
    {
        $emails = ['teacher@local.test', 'staff@local.test', 'student@local.test'];
        DB::table('users')->whereIn('email', $emails)->delete();
    }
};
