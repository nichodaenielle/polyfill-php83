<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendance';

    protected $fillable = ['tenant_id', 'record_id', 'event_id', 'time_in', 'time_out', 'qr_code', 'barcode', 'status', 'marked_by'];

    protected $casts = [
        'time_in' => 'datetime',
        'time_out' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function record()
    {
        return $this->belongsTo(Record::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    // Fix 4.1 — add markedBy relationship
    public function markedBy()
    {
        return $this->belongsTo(User::class, 'marked_by');
    }

    public function dynamicValues()
    {
        return $this->morphMany(DynamicEntityValue::class, 'entity');
    }
}

