<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InstructorSubject extends Pivot
{
    use HasFactory;

    protected $table = 'instructor_subjects';
}
