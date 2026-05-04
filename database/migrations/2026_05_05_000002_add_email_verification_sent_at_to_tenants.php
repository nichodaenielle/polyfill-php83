<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->timestamp('email_verification_sent_at')->nullable()->after('email_verification_token');
        });

        // Backfill: set sent_at = created_at for existing pending tenants
        DB::table('tenants')
            ->whereNotNull('email_verification_token')
            ->update(['email_verification_sent_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn('email_verification_sent_at');
        });
    }
};
