<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <title>Email Verified | {{ config('branding.app_name') }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; background:#f8fafc; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px; }
        .card { background:#fff; border-radius:20px; padding:48px 40px; max-width:480px; width:100%; text-align:center; box-shadow:0 10px 40px rgba(0,0,0,0.08); }
        .icon { font-size:3.5rem; margin-bottom:20px; }
        h1 { font-size:1.5rem; font-weight:700; color:#0f172a; margin-bottom:10px; }
        .subtitle { font-size:0.9375rem; color:#64748b; line-height:1.7; margin-bottom:24px; }
        .status-box { background:#fef9c3; border:1px solid #fde68a; border-radius:12px; padding:16px 20px; margin-bottom:24px; font-size:0.875rem; color:#92400e; line-height:1.6; }
        .org-name { font-weight:700; color:#0f172a; }
        .note { font-size:0.8rem; color:#94a3b8; }
        a { color:#3b82f6; text-decoration:none; font-weight:600; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">✅</div>
        <h1>Email verified!</h1>
        <p class="subtitle">
            Your email has been confirmed for
            <span class="org-name">{{ $tenant->settings['org_name'] ?? $tenant->name }}</span>.
        </p>

        <div class="status-box">
            ⏳ <strong>Pending approval</strong><br>
            Your registration is now being reviewed by our team. This usually takes 1–2 business days.
            You'll receive an email notification once your organization is approved and ready to use.
        </div>

        <p class="note">
            Questions? Contact us at
            @if(config('branding.support_url'))
                <a href="{{ config('branding.support_url') }}">support</a>.
            @else
                your platform administrator.
            @endif
        </p>
    </div>
</body>
</html>
