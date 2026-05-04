<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('records', function (Blueprint $table) {
            // Columns already handled by migration 019 with hasColumn guards.
            // Add indexes for scan performance if columns exist.
            if (Schema::hasColumn('records', 'qr_code')) {
                $table->index('qr_code', 'records_qr_code_index');
            }
            if (Schema::hasColumn('records', 'barcode')) {
                $table->index('barcode', 'records_barcode_index');
            }
        });
    }

    public function down(): void
    {
        Schema::table('records', function (Blueprint $table) {
            try { $table->dropIndex('records_qr_code_index'); } catch (\Exception $e) {}
            try { $table->dropIndex('records_barcode_index'); } catch (\Exception $e) {}
        });
    }
};
