<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'department_id',
        'code',
        'name',
        'credits',
        'semester',
    ];

    protected $casts = [
        'credits' => 'decimal:1',
        'tenant_id' => 'integer',
        'department_id' => 'integer',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function instructors()
    {
        return $this->belongsToMany(User::class, 'instructor_subjects', 'subject_id', 'instructor_id');
    }

    public function studentAssignments()
    {
        return $this->hasMany(StudentSubjectAssignment::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}

