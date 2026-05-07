<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = ['tenant_id', 'name', 'description', 'type', 'start_date', 'end_date', 'expected_attendees', 'status', 'attendance_mode', 'department_id', 'subject_id', 'teacher_id'];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'expected_attendees' => 'array',
    ];

    public function isTimeInOut(): bool
    {
        return $this->attendance_mode === 'time_in_out';
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function dynamicValues()
    {
        return $this->morphMany(DynamicEntityValue::class, 'entity');
    }
}

