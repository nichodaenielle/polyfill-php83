<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationVerificationMail;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'org_name'              => ['required', 'string', 'max:255'],
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
            'registration_notes'    => ['nullable', 'string', 'max:1000'],
            'terms'                 => ['accepted'],
        ]);

        DB::beginTransaction();
        try {
            $verificationToken = Str::random(48);

            $tenant = Tenant::create([
                'name'                      => $request->org_name,
                'slug'                      => Str::slug($request->org_name) . '-' . uniqid(),
                'domain'                    => Str::slug($request->org_name) . '-' . uniqid() . '.example.com',
                'database'                  => 'tenant_' . uniqid(),
                'is_active'                 => false,
                'status'                    => Tenant::STATUS_PENDING_VERIFICATION,
                'email_verification_token'  => $verificationToken,
                'email_verification_sent_at'=> now(),
                'registration_notes'        => $request->registration_notes,
                'settings'                  => [
                    'org_name'      => $request->org_name,
                    'org_tagline'   => config('branding.tagline'),
                    'primary_color' => '#3b82f6',
                ],
            ]);

            $user = User::create([
                'tenant_id'  => $tenant->id,
                'name'       => $request->name,
                'email'      => $request->email,
                'password'   => $request->password,
                'roles'      => ['admin'],
                'is_active'  => false,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Registration failed. Please try again.');
        }

        // Send verification email
        $verificationUrl = route('register.verify', ['token' => $verificationToken]);
        try {
            Mail::to($user->email)->send(new RegistrationVerificationMail($tenant, $user, $verificationUrl));
        } catch (\Exception $e) {
            // Log but don't fail — admin can resend from superadmin panel
            \Log::error('Failed to send verification email: ' . $e->getMessage());
        }

        return redirect()->route('register.pending')
            ->with('pending_email', $user->email)
            ->with('pending_org', $request->org_name);
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }

        $user   = Auth::user();
        $tenant = $user->tenant;

        // Check tenant/user state before allowing in
        if (!$user->is_superadmin) {
            $block = null;

            if ($tenant) {
                $block = match ($tenant->status) {
                    Tenant::STATUS_PENDING_VERIFICATION => [
                        'message' => 'Please verify your email address first. Check your inbox for the verification link.',
                        'resend'  => true,
                        'email'   => $user->email,
                    ],
                    Tenant::STATUS_PENDING_APPROVAL => [
                        'message' => 'Your organization is pending approval. You will be notified by email once approved.',
                        'resend'  => false,
                    ],
                    Tenant::STATUS_REJECTED => [
                        'message' => 'Your organization registration was not approved. Please contact support.',
                        'resend'  => false,
                    ],
                    Tenant::STATUS_SUSPENDED => [
                        'message' => 'Your organization account has been suspended. Please contact support.',
                        'resend'  => false,
                    ],
                    default => !$tenant->is_active ? [
                        'message' => 'Your organization account is inactive. Please contact support.',
                        'resend'  => false,
                    ] : null,
                };
            }

            if (!$block && !$user->is_active) {
                $block = [
                    'message' => 'Your account has been deactivated. Please contact your administrator.',
                    'resend'  => false,
                ];
            }

            if ($block) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $extra = $block['resend']
                    ? ' <a href="' . route('register.resend.form') . '?email=' . urlencode($block['email'] ?? '') . '">Resend verification email</a>.'
                    : '';

                return back()
                    ->withErrors(['email' => $block['message'] . $extra])
                    ->onlyInput('email');
            }
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
