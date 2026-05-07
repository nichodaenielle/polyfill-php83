<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dynamic_entity_values', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->string('entity_type'); // App\Models\Record, App\Models\Attendance, etc.
            $table->unsignedBigInteger('entity_id');
            $table->unsignedBigInteger('dynamic_field_id');
            $table->text('value');
            $table->timestamps();

            $table->index(['tenant_id', 'entity_type', 'entity_id']);
            $table->index('dynamic_field_id');
            $table->index(['entity_type', 'entity_id']);

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('dynamic_field_id')->references('id')->on('dynamic_fields')->onDelete('cascade');
            
            $table->unique(['tenant_id', 'entity_type', 'entity_id', 'dynamic_field_id'], 'dynamic_entity_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dynamic_entity_values');
    }
};
?>

