<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('teacher_subjects', 'instructor_subjects');
    }

    public function down(): void
    {
        Schema::rename('instructor_subjects', 'teacher_subjects');
    }
};
