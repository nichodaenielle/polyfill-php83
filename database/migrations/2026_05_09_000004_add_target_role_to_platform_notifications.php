<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('platform_notifications', function (Blueprint $table) {
            $table->string('target_role', 20)->nullable()->after('type')->comment('Target audience: all, superadmin, admin, instructor, staff, student');
        });
    }

    public function down(): void
    {
        Schema::table('platform_notifications', function (Blueprint $table) {
            $table->dropColumn('target_role');
        });
    }
};
