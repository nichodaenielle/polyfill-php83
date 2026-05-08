<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Get the first active tenant
        $tenant = \App\Models\Tenant::where('is_active', true)->first();
        
        if (!$tenant) {
            $this->command->error('No active tenant found. Please create a tenant first.');
            return;
        }

        $students = [
            ['name' => 'Emma Thompson', 'email' => 'emma.thompson@student.test'],
            ['name' => 'Liam Parker', 'email' => 'liam.parker@student.test'],
            ['name' => 'Olivia Davis', 'email' => 'olivia.davis@student.test'],
            ['name' => 'Noah Miller', 'email' => 'noah.miller@student.test'],
            ['name' => 'Ava Wilson', 'email' => 'ava.wilson@student.test'],
            ['name' => 'Ethan Moore', 'email' => 'ethan.moore@student.test'],
            ['name' => 'Sophia Taylor', 'email' => 'sophia.taylor@student.test'],
            ['name' => 'Mason Anderson', 'email' => 'mason.anderson@student.test'],
            ['name' => 'Isabella Thomas', 'email' => 'isabella.thomas@student.test'],
            ['name' => 'Lucas Jackson', 'email' => 'lucas.jackson@student.test'],
            ['name' => 'Mia White', 'email' => 'mia.white@student.test'],
            ['name' => 'Aiden Harris', 'email' => 'aiden.harris@student.test'],
            ['name' => 'Charlotte Martin', 'email' => 'charlotte.martin@student.test'],
            ['name' => 'Jackson Garcia', 'email' => 'jackson.garcia@student.test'],
            ['name' => 'Amelia Martinez', 'email' => 'amelia.martinez@student.test'],
            ['name' => 'Logan Robinson', 'email' => 'logan.robinson@student.test'],
            ['name' => 'Harper Clark', 'email' => 'harper.clark@student.test'],
            ['name' => 'Sebastian Rodriguez', 'email' => 'sebastian.rodriguez@student.test'],
            ['name' => 'Evelyn Lewis', 'email' => 'evelyn.lewis@student.test'],
            ['name' => 'Jack Lee', 'email' => 'jack.lee@student.test'],
            ['name' => 'Abigail Walker', 'email' => 'abigail.walker@student.test'],
            ['name' => 'Alexander Hall', 'email' => 'alexander.hall@student.test'],
            ['name' => 'Emily Allen', 'email' => 'emily.allen@student.test'],
            ['name' => 'Benjamin Young', 'email' => 'benjamin.young@student.test'],
            ['name' => 'Elizabeth Hernandez', 'email' => 'elizabeth.hernandez@student.test'],
            ['name' => 'Henry King', 'email' => 'henry.king@student.test'],
            ['name' => 'Sofia Wright', 'email' => 'sofia.wright@student.test'],
            ['name' => 'Samuel Lopez', 'email' => 'samuel.lopez@student.test'],
            ['name' => 'Avery Hill', 'email' => 'avery.hill@student.test'],
            ['name' => 'Daniel Scott', 'email' => 'daniel.scott@student.test'],
        ];

        foreach ($students as $student) {
            User::firstOrCreate(
                ['email' => $student['email']],
                [
                    'tenant_id' => $tenant->id,
                    'name' => $student['name'],
                    'password' => Hash::make('password'),
                    'roles' => ['student'],
                    'is_active' => true,
                    'is_superadmin' => false,
                ]
            );
        }

        $this->command->info('30 students seeded successfully for tenant: ' . $tenant->name);
    }
}
