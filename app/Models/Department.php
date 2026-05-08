<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'code',
        'description',
    ];

    protected $casts = [
        'tenant_id' => 'integer',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function instructors()
    {
        return $this->hasMany(User::class)->whereJsonContains('roles', 'instructor');
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
