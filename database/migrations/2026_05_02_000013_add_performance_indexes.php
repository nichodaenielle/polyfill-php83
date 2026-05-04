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
        Schema::table('attendance', function (Blueprint $table) {
            // Composite indexes for common queries
            $table->index(['tenant_id', 'event_id', 'record_id']);
            $table->index(['tenant_id', 'status']);
            $table->index(['record_id', 'event_id']);
        });

        Schema::table('records', function (Blueprint $table) {
            $table->index(['tenant_id', 'type']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index(['tenant_id', 'email']);
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index(['tenant_id', 'user_id']);
            $table->index(['tenant_id', 'table_name']);
            $table->index(['created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'event_id', 'record_id']);
            $table->dropIndex(['tenant_id', 'status']);
            $table->dropIndex(['record_id', 'event_id']);
        });

        Schema::table('records', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'type']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'email']);
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'user_id']);
            $table->dropIndex(['tenant_id', 'table_name']);
            $table->dropIndex(['created_at']);
        });
    }
};
