<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformNotificationRead extends Model
{
    public $timestamps = false;

    protected $fillable = ['notification_id', 'user_id', 'read_at'];

    protected $casts = ['read_at' => 'datetime'];

    public function notification()
    {
        return $this->belongsTo(PlatformNotification::class, 'notification_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
