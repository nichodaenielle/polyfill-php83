<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <style>
        body { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; background:#f8fafc; margin:0; padding:40px 20px; }
        .container { max-width:560px; margin:0 auto; background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,0.08); }
        .header { background:linear-gradient(135deg,#64748b,#475569); padding:32px; text-align:center; color:white; }
        .header-title { font-size:1.25rem; font-weight:700; }
        .body { padding:36px 32px; }
        .text { font-size:0.9375rem; color:#475569; line-height:1.7; margin-bottom:16px; }
        .reason-box { background:#fef2f2; border-left:4px solid #ef4444; border-radius:8px; padding:14px 16px; margin:20px 0; font-size:0.875rem; color:#7f1d1d; }
        .footer { background:#f8fafc; padding:16px 32px; text-align:center; font-size:0.75rem; color:#94a3b8; border-top:1px solid #e2e8f0; }
        a { color:#3b82f6; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-title">Update on Your Registration</div>
        </div>
        <div class="body">
            <p class="text">Hi {{ $admin->name }},</p>
            <p class="text">
                Thank you for your interest in {{ config('branding.app_name') }}. After reviewing your registration for
                <strong>{{ $tenant->settings['org_name'] ?? $tenant->name }}</strong>, we were unable to approve it at this time.
            </p>
            @if($reason)
            <div class="reason-box">
                <strong>Reason:</strong><br>{{ $reason }}
            </div>
            @endif
            <p class="text">
                If you believe this is a mistake or would like to provide more information, please contact us
                @if(config('branding.support_url'))
                    at <a href="{{ config('branding.support_url') }}">support</a>.
                @else
                    at your platform administrator.
                @endif
            </p>
        </div>
        <div class="footer">&copy; {{ date('Y') }} {{ config('branding.app_name') }}</div>
    </div>
</body>
</html>
