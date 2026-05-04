<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dynamic_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('label');
            $table->string('type'); // text, email, number, date, select, checkbox, textarea, file
            $table->json('options')->nullable(); // For select fields
            $table->boolean('required')->default(false);
            $table->string('category')->default('student'); // student, staff, general
            $table->integer('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->json('validation_rules')->nullable();
            $table->text('placeholder')->nullable();
            $table->text('help_text')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'name']);
        });

        Schema::create('record_field_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('record_id')->constrained()->onDelete('cascade');
            $table->foreignId('dynamic_field_id')->constrained()->onDelete('cascade');
            $table->text('value')->nullable();
            $table->timestamps();

            $table->unique(['record_id', 'dynamic_field_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('record_field_values');
        Schema::dropIfExists('dynamic_fields');
    }
};
