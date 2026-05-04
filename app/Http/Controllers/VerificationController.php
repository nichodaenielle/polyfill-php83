<?php

namespace App\Http\Controllers;

use App\Mail\NewTenantApprovalMail;
use App\Mail\RegistrationVerificationMail;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class VerificationController extends Controller
{
    // Token is valid for 48 hours
    private const TOKEN_EXPIRY_HOURS = 48;

    public function verify(string $token)
    {
        $tenant = Tenant::where('email_verification_token', $token)
            ->where('status', Tenant::STATUS_PENDING_VERIFICATION)
            ->first();

        // Token not found or already used
        if (!$tenant) {
            return view('auth.verification-invalid', ['reason' => 'used']);
        }

        // Check token expiry — sent_at + 48h (falls back to created_at for old records)
        $sentAt = $tenant->email_verification_sent_at ?? $tenant->created_at;
        if ($sentAt->addHours(self::TOKEN_EXPIRY_HOURS)->isPast()) {
            return view('auth.verification-invalid', ['reason' => 'expired', 'email' => $tenant->users()->value('email')]);
        }

        $mode = config('branding.registration_mode', 'approval');

        if ($mode === 'auto') {
            $tenant->update([
                'status'                   => Tenant::STATUS_ACTIVE,
                'is_active'                => true,
                'email_verified_at'        => now(),
                'email_verification_token' => null,
            ]);

            $user = $tenant->users()->first();
            if ($user) {
                $user->update(['is_active' => true]);
                Auth::login($user);
                return redirect()->route('dashboard')
                    ->with('success', 'Email verified! Welcome to ' . config('branding.app_name') . '.');
            }
        } else {
            // Approval mode — move to pending_approval
            $tenant->update([
                'status'                   => Tenant::STATUS_PENDING_APPROVAL,
                'email_verified_at'        => now(),
                'email_verification_token' => null,
            ]);

            $this->notifySuperadmins($tenant);

            return view('auth.verification-success', compact('tenant'));
        }

        return redirect()->route('login');
    }

    public function pending()
    {
        return view('auth.registration-pending');
    }

    // Show resend form
    public function showResend(Request $request)
    {
        return view('auth.resend-verification', [
            'prefillEmail' => $request->query('email', ''),
        ]);
    }

    // Resend verification email
    public function resend(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !$user->tenant) {
            // Don't reveal whether email exists — show success regardless
            return redirect()->route('register.pending')
                ->with('pending_email', $request->email);
        }

        $tenant = $user->tenant;

        // Only resend if still pending verification
        if ($tenant->status !== Tenant::STATUS_PENDING_VERIFICATION) {
            return redirect()->route('login')
                ->withErrors(['email' => 'This account is no longer pending verification. Try logging in.']);
        }

        // Generate a fresh token and reset the created_at clock
        $newToken = Str::random(48);
        $tenant->update([
            'email_verification_token'   => $newToken,
            'email_verification_sent_at' => now(),
        ]);

        $verificationUrl = route('register.verify', ['token' => $newToken]);

        try {
            Mail::to($user->email)->send(new RegistrationVerificationMail($tenant, $user, $verificationUrl));
        } catch (\Exception $e) {
            \Log::error('Failed to resend verification email: ' . $e->getMessage());
        }

        return redirect()->route('register.pending')
            ->with('pending_email', $user->email)
            ->with('pending_org', $tenant->settings['org_name'] ?? $tenant->name);
    }

    private function notifySuperadmins(Tenant $tenant): void
    {
        try {
            $superadmins = User::where('is_superadmin', true)->get();
            foreach ($superadmins as $superadmin) {
                Mail::to($superadmin->email)->send(new NewTenantApprovalMail($tenant, $superadmin));
            }
        } catch (\Exception $e) {
            \Log::error('Failed to notify superadmins of new tenant: ' . $e->getMessage());
        }
    }
}
