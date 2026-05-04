<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            // Rename title to name to match ReportController expectations
            $table->renameColumn('title', 'name');
            
            // Add missing fields expected by ReportController
            $table->string('type')->default('attendance')->change();
            $table->json('filters')->nullable()->after('type');
            $table->foreignId('created_by')->nullable()->after('tenant_id');
            
            // Add indexes for better performance
            $table->index(['tenant_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'type']);
            $table->dropColumn(['filters', 'created_by']);
            $table->renameColumn('name', 'title');
        });
    }
};
