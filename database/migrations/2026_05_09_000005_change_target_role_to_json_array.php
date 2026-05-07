<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Migrate existing single role values to JSON array format
        DB::statement("UPDATE platform_notifications SET target_role = JSON_ARRAY(target_role) WHERE target_role IS NOT NULL AND JSON_VALID(target_role) = 0");
        
        // Change column name and type
        Schema::table('platform_notifications', function (Blueprint $table) {
            $table->renameColumn('target_role', 'target_roles');
        });
        
        Schema::table('platform_notifications', function (Blueprint $table) {
            $table->json('target_roles')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Convert JSON arrays back to single string
        DB::statement("UPDATE platform_notifications SET target_roles = JSON_UNQUOTE(JSON_EXTRACT(target_roles, '$[0]')) WHERE target_roles IS NOT NULL");
        
        Schema::table('platform_notifications', function (Blueprint $table) {
            $table->renameColumn('target_roles', 'target_role');
        });
        
        Schema::table('platform_notifications', function (Blueprint $table) {
            $table->string('target_role', 20)->nullable()->change();
        });
    }
};
