<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  ...$roles
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Superadmin bypasses all role checks
        if (Auth::user()->is_superadmin) {
            return $next($request);
        }

        $userRoles = Auth::user()->roles ?? [];

        $hasRole = !empty(array_intersect($roles, $userRoles));

        if (!$hasRole) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
