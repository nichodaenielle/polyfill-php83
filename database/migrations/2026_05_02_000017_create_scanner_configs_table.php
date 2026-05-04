<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scanner_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->string('config_key');
            $table->text('config_value');
            $table->string('type'); // string, number, boolean, json
            $table->string('category')->default('scanner');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'config_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scanner_configs');
    }
};
