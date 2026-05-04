<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('records', function (Blueprint $table) {
            if (!Schema::hasColumn('records', 'name')) {
                $table->string('name')->nullable()->after('type');
            }
            if (!Schema::hasColumn('records', 'qr_code')) {
                $table->string('qr_code')->nullable()->after('data');
            }
            if (!Schema::hasColumn('records', 'barcode')) {
                $table->string('barcode')->nullable()->after('qr_code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('records', function (Blueprint $table) {
            $columns = array_filter(['name', 'qr_code', 'barcode'], fn($col) => Schema::hasColumn('records', $col));
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
