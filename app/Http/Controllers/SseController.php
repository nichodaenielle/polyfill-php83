<?php

namespace App\Http\Controllers;

use App\Models\PlatformNotification;
use App\Models\PlatformNotificationRead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SseController extends Controller
{
    /**
     * Polling endpoint — returns any new unread notifications since $after timestamp.
     * Client calls this every 5s. No persistent connection, fully compatible with artisan serve.
     */
    public function notifications(Request $request)
    {
        $userId = Auth::id();
        $user = Auth::user();
        $after  = $request->input('after'); // ISO timestamp from client

        $readIds = PlatformNotificationRead::where('user_id', $userId)
            ->pluck('notification_id')
            ->toArray();

        // Determine user role for filtering
        $userRole = $user->is_superadmin ? 'superadmin' : ($user->roles[0] ?? 'user');

        $query = PlatformNotification::visible()
            ->forRole($userRole)
            ->whereNotIn('id', $readIds);

        if ($after) {
            $query->where('created_at', '>', $after);
        }

        $notifications = $query->latest()->get()->map(fn($n) => [
            'id'        => $n->id,
            'title'     => $n->title,
            'body'      => $n->body,
            'type'      => $n->type,
            'typeIcon'  => $n->typeIcon(),
            'typeColor' => $n->typeColor(),
            'createdAt' => $n->created_at->format('M d, Y H:i'),
        ]);

        return response()->json([
            'notifications' => $notifications,
            'serverTime'    => now()->toISOString(),
        ]);
    }
}
