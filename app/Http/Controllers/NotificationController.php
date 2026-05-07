<?php

namespace App\Http\Controllers;

use App\Models\PlatformNotification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function history()
    {
        $user = auth()->user();
        $userRole = $user->is_superadmin ? 'superadmin' : ($user->roles[0] ?? 'user');

        $notifications = PlatformNotification::visible()
            ->forRole($userRole)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        if (request()->wantsJson() || request()->header('Accept') === 'text/html') {
            return view('notifications.history', compact('notifications'));
        }

        $view = $user->is_superadmin ? 'superadmin.notifications.history' : 'notifications.history';
        return view($view, compact('notifications'));
    }
}
