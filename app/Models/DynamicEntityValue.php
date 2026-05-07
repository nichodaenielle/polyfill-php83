<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DynamicEntityValue extends Model
{
    use HasFactory;

    protected $table = 'dynamic_entity_values';

    protected $fillable = [
        'tenant_id',
        'entity_type',
        'entity_id', 
        'dynamic_field_id',
        'value',
    ];

    protected $casts = [
        'value' => 'string',
    ];

    public function dynamicField(): BelongsTo
    {
        return $this->belongsTo(DynamicField::class);
    }

    public function entity(): \Illuminate\Database\Eloquent\Relations\MorphTo
    {
        return $this->morphTo();
    }

    public function scopeForTenant($query, $tenantId)
    {
        return $query->where('tenant_id', $tenantId);
    }

    public function scopeForEntity($query, $entityType, $entityId)
    {
        return $query->where('entity_type', $entityType)
                     ->where('entity_id', $entityId);
    }
}
?>

