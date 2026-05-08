<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasFactory;

    // Status constants
    const STATUS_PENDING_VERIFICATION = 'pending_verification';
    const STATUS_PENDING_APPROVAL     = 'pending_approval';
    const STATUS_ACTIVE               = 'active';
    const STATUS_REJECTED             = 'rejected';
    const STATUS_SUSPENDED            = 'suspended';

    protected $fillable = [
        'name',
        'slug',
        'domain',
        'database',
        'settings',
        'is_active',
        'status',
        'email_verification_token',
        'email_verification_sent_at',
        'email_verified_at',
        'registration_notes',
        'approved_by',
        'approved_at',
        'mail_host',
        'mail_port',
        'mail_username',
        'mail_password',
        'mail_encryption',
        'mail_from_address',
        'mail_from_name',
    ];

    protected $casts = [
        'settings'           => 'array',
        'is_active'                  => 'boolean',
        'email_verified_at'          => 'datetime',
        'email_verification_sent_at' => 'datetime',
        'approved_at'                => 'datetime',
    ];

    // Status helpers
    public function isPendingVerification(): bool
    {
        return $this->status === self::STATUS_PENDING_VERIFICATION;
    }

    public function isPendingApproval(): bool
    {
        return $this->status === self::STATUS_PENDING_APPROVAL;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE && $this->is_active;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isSuspended(): bool
    {
        return $this->status === self::STATUS_SUSPENDED;
    }

    public function isEmailVerified(): bool
    {
        return $this->email_verified_at !== null;
    }

    // Relationships
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function records()
    {
        return $this->hasMany(Record::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function invites()
    {
        return $this->hasMany(UserInvite::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
