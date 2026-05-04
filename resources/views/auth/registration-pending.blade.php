<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <title>Check Your Email | {{ config('branding.app_name') }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; background:#f8fafc; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px; }
        .card { background:#fff; border-radius:20px; padding:48px 40px; max-width:480px; width:100%; text-align:center; box-shadow:0 10px 40px rgba(0,0,0,0.08); }
        .icon { font-size:3.5rem; margin-bottom:20px; }
        h1 { font-size:1.5rem; font-weight:700; color:#0f172a; margin-bottom:10px; }
        .subtitle { font-size:0.9375rem; color:#64748b; line-height:1.7; margin-bottom:24px; }
        .email-box { background:#f1f5f9; border-radius:10px; padding:12px 16px; font-family:monospace; font-size:0.9rem; color:#0f172a; font-weight:600; margin-bottom:24px; }
        .steps { text-align:left; background:#f8fafc; border-radius:12px; padding:20px 24px; margin-bottom:28px; }
        .step { display:flex; gap:12px; align-items:flex-start; margin-bottom:12px; font-size:0.875rem; color:#475569; }
        .step:last-child { margin-bottom:0; }
        .step-num { width:22px; height:22px; border-radius:50%; background:#3b82f6; color:white; font-size:0.7rem; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0; margin-top:1px; }
        .note { font-size:0.8rem; color:#94a3b8; }
        a { color:#3b82f6; text-decoration:none; font-weight:600; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">📧</div>
        <h1>Check your email</h1>
        <p class="subtitle">
            We've sent a verification link to:
        </p>
        <div class="email-box">{{ session('pending_email', 'your email address') }}</div>

        <div class="steps">
            <div class="step">
                <div class="step-num">1</div>
                <div>Open the email from <strong>{{ config('branding.app_name') }}</strong> in your inbox</div>
            </div>
            <div class="step">
                <div class="step-num">2</div>
                <div>Click the <strong>Verify Email Address</strong> button</div>
            </div>
            <div class="step">
                <div class="step-num">3</div>
                @if(config('branding.registration_mode') === 'approval')
                    <div>Your registration for <strong>{{ session('pending_org', 'your organization') }}</strong> will be reviewed by our team</div>
                @else
                    <div>You'll be logged in automatically and can start using {{ config('branding.app_name') }}</div>
                @endif
            </div>
        </div>

        <p class="note">
            Didn't receive the email? Check your spam folder.<br>
            Link expires in 48 hours. <a href="{{ route('register.resend.form') }}">Resend verification email</a>
            or <a href="{{ route('register') }}">register again</a> if needed.
        </p>
    </div>
</body>
</html>
