<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tenant_id',
        'department_id',
        'linked_record_id',
        'name',
        'email',
        'email_verified_at',
        'password',
        'roles',
        'is_active',
        'is_superadmin',
        'avatar_path',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'roles'             => 'array',
            'is_active'         => 'boolean',
            'is_superadmin'     => 'boolean',
            'department_id'     => 'integer',
        ];
    }

    public function getStudentRecordAttribute()
    {
        if (!$this->tenant_id) return null;
        // Explicit link takes priority
        if ($this->linked_record_id) {
            return \App\Models\Record::where('tenant_id', $this->tenant_id)
                ->find($this->linked_record_id);
        }
        // Fall back to email-based matching
        return \App\Models\Record::where('tenant_id', $this->tenant_id)
            ->where(function ($q) {
                $q->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.email')) = ?", [$this->email])
                  ->orWhere('qr_code', $this->email)
                  ->orWhere('barcode', $this->email);
            })
            ->first();
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar_path ? asset($this->avatar_path) : null;
    }

    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', trim($this->name));
        return strtoupper(
            count($parts) >= 2
                ? substr($parts[0], 0, 1) . substr(end($parts), 0, 1)
                : substr($parts[0], 0, 2)
        );
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class)->withDefault();
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    // Fix 4.4 — add invites() relationship
    public function invites()
    {
        return $this->hasMany(UserInvite::class, 'email', 'email');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'instructor_subjects', 'instructor_id', 'subject_id');
    }

    public function studentAssignments()
    {
        return $this->hasMany(StudentSubjectAssignment::class, 'teacher_id');
    }
}