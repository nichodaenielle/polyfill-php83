<?php

namespace App\Http\View\Composers;

use App\Models\PlatformNotification;
use App\Models\PlatformNotificationRead;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationComposer
{
    public function compose(View $view): void
    {
        if (!Auth::check()) {
            $view->with('_platformNotifications', collect());
            $view->with('_platformUnread', collect());
            $view->with('_platformNotificationCount', 0);
            return;
        }

        $userId = Auth::id();
        $user = Auth::user();

        $readIds = PlatformNotificationRead::where('user_id', $userId)
            ->pluck('notification_id')
            ->toArray();

        // Determine user role for filtering
        $userRole = $user->is_superadmin ? 'superadmin' : ($user->roles[0] ?? 'user');

        $notifications = PlatformNotification::visible()
            ->forRole($userRole)
            ->latest()->get();

        $unread = $notifications->whereNotIn('id', $readIds)->values();

        $view->with('_platformNotifications', $notifications);
        $view->with('_platformUnread', $unread);
        $view->with('_platformNotificationCount', $unread->count());
    }
}
