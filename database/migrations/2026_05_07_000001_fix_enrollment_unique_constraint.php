<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::statement('ALTER TABLE student_subject_assignments DROP INDEX ssa_record_subject_teacher_unique');
        DB::statement('ALTER TABLE student_subject_assignments ADD UNIQUE ssa_record_subject_unique (student_record_id, subject_id)');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::statement('ALTER TABLE student_subject_assignments DROP INDEX ssa_record_subject_unique');
        DB::statement('ALTER TABLE student_subject_assignments ADD UNIQUE ssa_record_subject_teacher_unique (student_record_id, subject_id, teacher_id)');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};
