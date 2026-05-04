<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckTenantActive
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // Superadmin is not tenant-scoped
        if ($user->is_superadmin) {
            return $next($request);
        }

        $tenant = $user->tenant;

        if ($tenant) {
            // Block based on tenant status
            if ($tenant->status === Tenant::STATUS_PENDING_VERIFICATION) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('login')
                    ->withErrors(['email' => 'Please verify your email address before logging in. Check your inbox for the verification link.']);
            }

            if ($tenant->status === Tenant::STATUS_PENDING_APPROVAL) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('login')
                    ->withErrors(['email' => 'Your organization registration is pending approval. You will be notified once approved.']);
            }

            if ($tenant->status === Tenant::STATUS_REJECTED) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('login')
                    ->withErrors(['email' => 'Your organization registration was not approved. Please contact support.']);
            }

            if ($tenant->status === Tenant::STATUS_SUSPENDED || !$tenant->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('login')
                    ->withErrors(['email' => 'Your organization account has been suspended. Please contact support.']);
            }
        }

        // Block deactivated users
        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')
                ->withErrors(['email' => 'Your account has been deactivated. Please contact your administrator.']);
        }

        return $next($request);
    }
}
