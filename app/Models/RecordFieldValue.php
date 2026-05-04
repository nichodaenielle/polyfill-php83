<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RecordFieldValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'record_id',
        'dynamic_field_id',
        'value',
    ];

    protected $casts = [
        'value' => 'string',
    ];

    public function record()
    {
        return $this->belongsTo(Record::class);
    }

    public function dynamicField()
    {
        return $this->belongsTo(DynamicField::class);
    }

    public function scopeForField($query, $fieldId)
    {
        return $query->where('dynamic_field_id', $fieldId);
    }

    public function scopeForRecord($query, $recordId)
    {
        return $query->where('record_id', $recordId);
    }
}
