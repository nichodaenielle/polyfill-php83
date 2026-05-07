<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class PlatformNotification extends Model
{
    protected $fillable = ['created_by', 'title', 'body', 'type', 'active', 'scheduled_at', 'expires_at', 'target_roles'];

    protected $casts = [
        'active'       => 'boolean',
        'scheduled_at' => 'datetime',
        'expires_at'   => 'datetime',
        'target_roles' => 'array',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reads()
    {
        return $this->hasMany(PlatformNotificationRead::class, 'notification_id');
    }

    // Scope: currently visible notifications
    public function scopeVisible($query)
    {
        return $query->where('active', true)
            ->where(fn($q) => $q->whereNull('scheduled_at')->orWhere('scheduled_at', '<=', now()))
            ->where(fn($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    // Scope: filter by target role
    public function scopeForRole($query, $role)
    {
        // Check if column exists before filtering
        try {
            if (!Schema::hasColumn('platform_notifications', 'target_roles')) {
                return $query; // Skip filtering if column doesn't exist yet
            }
        } catch (\Exception $e) {
            return $query; // Skip filtering on any error
        }
        
        return $query->where(function($q) use ($role) {
            $q->whereNull('target_roles')
              ->orWhereJsonContains('target_roles', 'all')
              ->orWhereJsonContains('target_roles', $role);
        });
    }

    // Unread by a specific user
    public function scopeUnreadBy($query, int $userId)
    {
        return $query->whereDoesntHave('reads', fn($q) => $q->where('user_id', $userId));
    }

    public function typeIcon(): string
    {
        return match($this->type) {
            'warning'     => '⚠️',
            'maintenance' => '🔧',
            'update'      => '🚀',
            default       => 'ℹ️',
        };
    }

    public function typeColor(): string
    {
        return match($this->type) {
            'warning'     => '#f59e0b',
            'maintenance' => '#ef4444',
            'update'      => '#10b981',
            default       => '#3b82f6',
        };
    }
}
