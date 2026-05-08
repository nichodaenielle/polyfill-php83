<?php

namespace App\Http\Controllers;

use App\Mail\InviteUserMail;
use App\Models\User;
use App\Models\UserInvite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class InviteController extends Controller
{
    private const VALID_ROLES = ['admin', 'staff', 'instructor', 'student'];

    // Admin: show invite generation form (GET /users/invite)
    public function create()
    {
        $tenantId = Auth::user()->tenant_id;
        $invites  = UserInvite::where('tenant_id', $tenantId)
            ->latest()
            ->limit(20)
            ->get();

        return view('users.invite', [
            'roles'   => self::VALID_ROLES,
            'invites' => $invites,
        ]);
    }

    // Admin: generate invite token (POST /users/invite)
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'role'  => 'required|in:' . implode(',', self::VALID_ROLES),
        ]);

        $tenantId = Auth::user()->tenant_id;

        // Check email not already a user in this tenant
        if (User::where('tenant_id', $tenantId)->where('email', $request->email)->exists()) {
            return back()->withErrors(['email' => 'This email already has an account in your organization.'])->withInput();
        }

        // Invalidate any existing unused invite for same email+tenant
        UserInvite::where('tenant_id', $tenantId)
            ->where('email', $request->email)
            ->whereNull('used_at')
            ->delete();

        $invite = UserInvite::create([
            'tenant_id'  => $tenantId,
            'email'      => $request->email,
            'role'       => $request->role,
            'token'      => Str::random(48),
            'expires_at' => now()->addHours(48),
        ]);

        $joinUrl = route('invite.join', $invite->token);

        return back()->with('success', 'Invite created successfully.')->with('invite_url', $joinUrl);
    }

    // Public: show join form (GET /join/{token})
    public function join(string $token)
    {
        $invite = UserInvite::where('token', $token)->first();

        if (!$invite || !$invite->isValid()) {
            return view('auth.invite-invalid');
        }

        return view('auth.join', compact('invite'));
    }

    // Public: process join form (POST /join/{token})
    public function register(Request $request, string $token)
    {
        $invite = UserInvite::where('token', $token)->first();

        if (!$invite || !$invite->isValid()) {
            return redirect()->route('login')->withErrors(['email' => 'This invite link is invalid or has expired.']);
        }

        $request->validate([
            'name'     => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Check email not already taken
        if (User::where('email', $invite->email)->exists()) {
            return redirect()->route('login')->withErrors(['email' => 'An account with this email already exists.']);
        }

        $user = User::create([
            'tenant_id'         => $invite->tenant_id,
            'name'              => $request->name,
            'email'             => $invite->email,
            'password'          => $request->password,
            'roles'             => [$invite->role],
            'is_active'         => true,
            'email_verified_at' => now(), // Auto-verify invited users
        ]);

        // Mark invite as used
        $invite->update(['used_at' => now()]);

        Auth::login($user);
        request()->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Welcome! Your account has been created.');
    }
}
