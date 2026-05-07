<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Record extends Model
{
    use HasFactory;

    protected $fillable = ['tenant_id', 'type', 'data', 'name', 'qr_code', 'barcode'];

    protected $casts = [
        'data' => 'array',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function fieldValues()
    {
        return $this->hasMany(RecordFieldValue::class);
    }

    public function studentAssignments()
    {
        return $this->hasMany(StudentSubjectAssignment::class, 'student_record_id');
    }

    public function dynamicValues()
    {
        return $this->morphMany(DynamicEntityValue::class, 'entity');
    }

    public function scopeStudents($query)
    {
        return $query->where('type', 'student');
    }
}

