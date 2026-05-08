<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Subject;
use App\Models\StudentSubjectAssignment;
use App\Models\User;
use App\Models\Record;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $tenantId = \Illuminate\Support\Facades\DB::table('tenants')->where('domain', 'local')->value('id');
        if (!$tenantId) return;

        $csDept = Department::firstOrCreate(
            ['tenant_id' => $tenantId, 'code' => 'CS'],
            ['name' => 'Computer Science', 'description' => 'Computer Science Department']
        );

        $mathDept = Department::firstOrCreate(
            ['tenant_id' => $tenantId, 'code' => 'MATH'],
            ['name' => 'Mathematics', 'description' => 'Mathematics Department']
        );

        $algorithms = Subject::firstOrCreate(
            ['code' => 'CS101'],
            ['tenant_id' => $tenantId, 'department_id' => $csDept->id, 'name' => 'Algorithms', 'credits' => 4, 'semester' => 'Fall']
        );

        $calculus = Subject::firstOrCreate(
            ['code' => 'MATH201'],
            ['tenant_id' => $tenantId, 'department_id' => $mathDept->id, 'name' => 'Calculus II', 'credits' => 3, 'semester' => 'Spring']
        );

        $teacher = User::where('email', 'teacher@local.test')->first();
        if ($teacher) {
            $teacher->update(['department_id' => $csDept->id]);
            $algorithms->instructors()->syncWithoutDetaching([$teacher->id]);
            $calculus->instructors()->syncWithoutDetaching([$teacher->id]);
        }

        $studentRecord = Record::where('tenant_id', $tenantId)->where('type', 'student')->first();
        if ($studentRecord && $teacher) {
            StudentSubjectAssignment::firstOrCreate([
                'student_record_id' => $studentRecord->id,
                'subject_id'        => $algorithms->id,
                'teacher_id'        => $teacher->id,
            ], ['status' => 'enrolled']);
        }
    }
}
