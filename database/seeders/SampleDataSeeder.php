<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Record;
use App\Models\Event;
use App\Models\Attendance;
use App\Models\User;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('email', 'admin@local.test')->first();
        if (!$adminUser) {
            return;
        }
        $tenantId = $adminUser->tenant_id;

        $records = [
            ['tenant_id' => $tenantId, 'type' => 'student', 'name' => 'Alice Johnson', 'data' => json_encode(['email' => 'alice@example.com', 'grade' => '10th']), 'qr_code' => 'STU-001', 'barcode' => 'STU-001'],
            ['tenant_id' => $tenantId, 'type' => 'student', 'name' => 'Bob Smith',     'data' => json_encode(['email' => 'bob@example.com',   'grade' => '11th']), 'qr_code' => 'STU-002', 'barcode' => 'STU-002'],
            ['tenant_id' => $tenantId, 'type' => 'staff',   'name' => 'Dr. Carol Williams', 'data' => json_encode(['email' => 'carol@example.com', 'department' => 'Science']), 'qr_code' => 'STF-001', 'barcode' => 'STF-001'],
            ['tenant_id' => $tenantId, 'type' => 'visitor', 'name' => 'David Brown',   'data' => json_encode(['email' => 'david@example.com', 'purpose' => 'Parent Meeting']), 'qr_code' => 'VIS-001', 'barcode' => 'VIS-001'],
        ];

        foreach ($records as $recordData) {
            Record::firstOrCreate(['tenant_id' => $tenantId, 'qr_code' => $recordData['qr_code']], $recordData);
        }

        $events = [
            ['tenant_id' => $tenantId, 'name' => 'Science Fair 2024',        'description' => 'Annual science fair',          'type' => 'academic', 'start_date' => now()->addDays(7),  'end_date' => now()->addDays(7)->addHours(4),  'status' => 'active',   'attendance_mode' => 'single'],
            ['tenant_id' => $tenantId, 'name' => 'Parent-Teacher Conference', 'description' => 'Meeting between parents and teachers', 'type' => 'meeting', 'start_date' => now()->addDays(14), 'end_date' => now()->addDays(14)->addHours(2), 'status' => 'active',   'attendance_mode' => 'single'],
            ['tenant_id' => $tenantId, 'name' => 'Sports Day',                'description' => 'Annual sports competition',    'type' => 'sports',   'start_date' => now()->addDays(21), 'end_date' => now()->addDays(21)->addHours(6), 'status' => 'upcoming', 'attendance_mode' => 'single'],
        ];

        $createdEvents = [];
        foreach ($events as $eventData) {
            $createdEvents[] = Event::firstOrCreate(['tenant_id' => $tenantId, 'name' => $eventData['name']], $eventData);
        }

        $sampleRecords = Record::where('tenant_id', $tenantId)->get();
        foreach ($createdEvents as $event) {
            foreach ($sampleRecords->random(min(3, $sampleRecords->count())) as $record) {
                Attendance::firstOrCreate(
                    ['tenant_id' => $tenantId, 'event_id' => $event->id, 'record_id' => $record->id],
                    ['status' => collect(['present', 'absent', 'late'])->random(), 'marked_by' => $adminUser->id, 'time_in' => now()]
                );
            }
        }
    }
}
