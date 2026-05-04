<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Subject;
use App\Models\User;
use App\Models\Record;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        // Assume tenant_id = 1 (local tenant from samples)
        $tenantId = 1;

        // Create Department
        $csDept = Department::firstOrCreate([
            'tenant_id' => $tenantId,
            'code' => 'CS',
            'name' => 'Computer Science',
            'description' => 'Computer Science Department',
        ]);

        $mathDept = Department::firstOrCreate([
            'tenant_id' => $tenantId,
            'code' => 'MATH',
            'name' => 'Mathematics',
            'description' => 'Mathematics Department',
        ]);

        // Subjects
        $algorithms = $csDept->subjects()->firstOrCreate([
            'tenant_id' => $tenantId,
            'code' => 'CS101',
            'name' => 'Algorithms',
            'credits' => 4,
            'semester' => 'Fall',
        ]);

        $calculus = $mathDept->subjects()->firstOrCreate([
            'tenant_id' => $tenantId,
            'code' => 'MATH201',
            'name' => 'Calculus II',
            'credits' => 3,
            'semester' => 'Spring',
        ]);

        // Assign teacher (sample teacher@local.test)
        $teacher = User::where('email', 'teacher@local.test')->first();
        if ($teacher) {
            $teacher->subjects()->attach($algorithms->id);
            $teacher->subjects()->attach($calculus->id);
        }

        // Sample student enrollment
        $studentRecord = Record::where('type', 'student')->first();
        if ($studentRecord && $teacher) {
            StudentSubjectAssignment::firstOrCreate([
                'student_record_id' => $studentRecord->id,
                'subject_id' => $algorithms->id,
                'teacher_id' => $teacher->id,
                'status' => 'enrolled',
            ]);
        }
    }
}

