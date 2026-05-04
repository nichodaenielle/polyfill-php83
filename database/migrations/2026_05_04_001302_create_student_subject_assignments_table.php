<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('student_subject_assignments');
        Schema::create('student_subject_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_record_id')->constrained('records')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            // Fix: nullable() required for onDelete('set null') to work
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->foreign('teacher_id')->references('id')->on('users')->onDelete('set null');
            $table->string('status')->default('enrolled');
            $table->timestamps();
            $table->unique(['student_record_id', 'subject_id', 'teacher_id'], 'ssa_record_subject_teacher_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_subject_assignments');
    }
};
