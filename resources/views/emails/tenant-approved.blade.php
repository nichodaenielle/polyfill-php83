<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <style>
        body { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; background:#f8fafc; margin:0; padding:40px 20px; }
        .container { max-width:560px; margin:0 auto; background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,0.08); }
        .header { background:linear-gradient(135deg,#059669,#047857); padding:32px; text-align:center; color:white; }
        .header-icon { font-size:2.5rem; margin-bottom:8px; }
        .header-title { font-size:1.25rem; font-weight:700; }
        .body { padding:36px 32px; }
        .text { font-size:0.9375rem; color:#475569; line-height:1.7; margin-bottom:16px; }
        .org-box { background:#f0fdf4; border-left:4px solid #10b981; border-radius:8px; padding:14px 16px; margin:20px 0; font-size:0.875rem; }
        .org-box strong { display:block; font-size:1rem; color:#0f172a; margin-bottom:4px; }
        .btn { display:block; width:fit-content; margin:24px auto; padding:14px 32px; background:#10b981; color:white; text-decoration:none; border-radius:10px; font-weight:700; font-size:0.9375rem; }
        .footer { background:#f8fafc; padding:16px 32px; text-align:center; font-size:0.75rem; color:#94a3b8; border-top:1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-icon">🎉</div>
            <div class="header-title">Registration Approved!</div>
        </div>
        <div class="body">
            <p class="text">Hi {{ $admin->name }},</p>
            <p class="text">Great news! Your organization has been approved and your {{ config('branding.app_name') }} workspace is ready to use.</p>
            <div class="org-box">
                <strong>{{ $tenant->settings['org_name'] ?? $tenant->name }}</strong>
                You can now log in and start managing attendance and records.
            </div>
            <a href="{{ url('/login') }}" class="btn">Log In Now →</a>
        </div>
        <div class="footer">&copy; {{ date('Y') }} {{ config('branding.app_name') }}</div>
    </div>
</body>
</html>
