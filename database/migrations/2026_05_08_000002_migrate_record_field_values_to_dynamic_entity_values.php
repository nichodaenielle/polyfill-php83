<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('record_field_values')) {
            return; // No data to migrate
        }

        DB::transaction(function () {
            DB::table('record_field_values')->chunkById(1000, function ($oldValues) {
                foreach ($oldValues as $old) {
                    // Skip if already migrated or invalid
                    $exists = DB::table('dynamic_entity_values')
                        ->where('tenant_id', $old->tenant_id ?? null)
                        ->where('entity_type', 'App\\Models\\Record')
                        ->where('entity_id', $old->record_id)
                        ->where('dynamic_field_id', $old->dynamic_field_id)
                        ->exists();

                    if (!$exists) {
                        DB::table('dynamic_entity_values')->insert([
                            'tenant_id' => $old->tenant_id ?? DB::table('records')->where('id', $old->record_id)->value('tenant_id'),
                            'entity_type' => 'App\\Models\\Record',
                            'entity_id' => $old->record_id,
                            'dynamic_field_id' => $old->dynamic_field_id,
                            'value' => $old->value,
                            'created_at' => $old->created_at,
                            'updated_at' => $old->updated_at,
                        ]);
                    }
                }
            });
        });
    }

    public function down(): void
    {
        // Don't rollback data migration to avoid data loss
    }
};
?>

