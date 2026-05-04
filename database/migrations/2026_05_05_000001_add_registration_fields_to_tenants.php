<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            // Rich status replaces the boolean is_active for registration flow
            // pending_verification → pending_approval → active (or rejected/suspended)
            $table->string('status')->default('active')->after('is_active');

            // Email verification for the registering admin
            $table->string('email_verification_token', 64)->nullable()->after('status');
            $table->timestamp('email_verified_at')->nullable()->after('email_verification_token');

            // Optional message from registrant to superadmin
            $table->text('registration_notes')->nullable()->after('email_verified_at');

            // Who approved and when
            $table->unsignedBigInteger('approved_by')->nullable()->after('registration_notes');
            $table->timestamp('approved_at')->nullable()->after('approved_by');

            $table->index('status');
            $table->index('email_verification_token');
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['email_verification_token']);
            $table->dropColumn([
                'status',
                'email_verification_token',
                'email_verified_at',
                'registration_notes',
                'approved_by',
                'approved_at',
            ]);
        });
    }
};
