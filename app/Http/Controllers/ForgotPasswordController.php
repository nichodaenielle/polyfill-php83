<?php

namespace App\Http\Controllers;

use App\Mail\PasswordResetMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function showForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No account found with that email address.']);
        }

        // Delete old tokens for this email
        DB::table('password_resets')->where('email', $request->email)->delete();

        // Generate token
        $token = Str::random(64);

        // Store token
        DB::table('password_resets')->insert([
            'email' => $request->email,
            'token' => Hash::make($token),
            'created_at' => now(),
        ]);

        // Configure mail from tenant settings
        if ($user->tenant) {
            $tenant = $user->tenant;
            if ($tenant->mail_host && $tenant->mail_username) {
                config([
                    'mail.mailers.smtp.host' => $tenant->mail_host,
                    'mail.mailers.smtp.port' => $tenant->mail_port,
                    'mail.mailers.smtp.encryption' => $tenant->mail_encryption,
                    'mail.mailers.smtp.username' => $tenant->mail_username,
                    'mail.mailers.smtp.password' => $tenant->mail_password,
                    'mail.from.address' => $tenant->mail_from_address,
                    'mail.from.name' => $tenant->mail_from_name ?? $tenant->name,
                ]);
            }
        }

        // Send email
        try {
            $resetUrl = route('password.reset', ['token' => $token, 'email' => $request->email]);
            Mail::to($user->email)->send(new PasswordResetMail($user, $resetUrl));
        } catch (\Exception $e) {
            Log::error('Failed to send password reset email: ' . $e->getMessage());
            return back()->withErrors(['email' => 'Failed to send reset email. Please contact your administrator to configure mail settings.']);
        }

        return back()->with('status', 'Password reset link sent! Check your email.');
    }
}
