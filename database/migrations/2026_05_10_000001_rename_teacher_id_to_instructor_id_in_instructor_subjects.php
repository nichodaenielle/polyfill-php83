<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Check if column exists before renaming
        if (Schema::hasColumn('instructor_subjects', 'teacher_id')) {
            Schema::table('instructor_subjects', function (Blueprint $table) {
                $table->renameColumn('teacher_id', 'instructor_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('instructor_subjects', 'instructor_id')) {
            Schema::table('instructor_subjects', function (Blueprint $table) {
                $table->renameColumn('instructor_id', 'teacher_id');
            });
        }
    }
};
