<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class InstructorSeeder extends Seeder
{
    public function run(): void
    {
        // Get the first active tenant
        $tenant = \App\Models\Tenant::where('is_active', true)->first();
        
        if (!$tenant) {
            $this->command->error('No active tenant found. Please create a tenant first.');
            return;
        }

        $instructors = [
            ['name' => 'John Anderson', 'email' => 'john.anderson@instructor.test'],
            ['name' => 'Sarah Martinez', 'email' => 'sarah.martinez@instructor.test'],
            ['name' => 'Michael Chen', 'email' => 'michael.chen@instructor.test'],
            ['name' => 'Emily Johnson', 'email' => 'emily.johnson@instructor.test'],
            ['name' => 'David Williams', 'email' => 'david.williams@instructor.test'],
            ['name' => 'Jessica Brown', 'email' => 'jessica.brown@instructor.test'],
            ['name' => 'Robert Garcia', 'email' => 'robert.garcia@instructor.test'],
            ['name' => 'Maria Rodriguez', 'email' => 'maria.rodriguez@instructor.test'],
            ['name' => 'James Wilson', 'email' => 'james.wilson@instructor.test'],
            ['name' => 'Linda Taylor', 'email' => 'linda.taylor@instructor.test'],
            ['name' => 'Christopher Lee', 'email' => 'christopher.lee@instructor.test'],
            ['name' => 'Patricia White', 'email' => 'patricia.white@instructor.test'],
            ['name' => 'Daniel Harris', 'email' => 'daniel.harris@instructor.test'],
            ['name' => 'Jennifer Clark', 'email' => 'jennifer.clark@instructor.test'],
            ['name' => 'Matthew Lewis', 'email' => 'matthew.lewis@instructor.test'],
            ['name' => 'Nancy Walker', 'email' => 'nancy.walker@instructor.test'],
            ['name' => 'Anthony Hall', 'email' => 'anthony.hall@instructor.test'],
            ['name' => 'Karen Allen', 'email' => 'karen.allen@instructor.test'],
            ['name' => 'Mark Young', 'email' => 'mark.young@instructor.test'],
            ['name' => 'Betty King', 'email' => 'betty.king@instructor.test'],
        ];

        foreach ($instructors as $instructor) {
            User::firstOrCreate(
                ['email' => $instructor['email']],
                [
                    'tenant_id' => $tenant->id,
                    'name' => $instructor['name'],
                    'password' => Hash::make('password'),
                    'roles' => ['instructor'],
                    'is_active' => true,
                    'is_superadmin' => false,
                ]
            );
        }

        $this->command->info('20 instructors seeded successfully for tenant: ' . $tenant->name);
    }
}
