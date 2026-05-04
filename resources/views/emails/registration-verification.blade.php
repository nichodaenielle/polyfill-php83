<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Verify your registration</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f8fafc; margin: 0; padding: 40px 20px; color: #0f172a; }
        .container { max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); padding: 32px; text-align: center; }
        .header img { height: 48px; width: auto; object-fit: contain; }
        .header-text { color: white; font-size: 1.25rem; font-weight: 700; margin-top: 12px; }
        .body { padding: 36px 32px; }
        .greeting { font-size: 1.1rem; font-weight: 600; margin-bottom: 16px; }
        .text { font-size: 0.9375rem; color: #475569; line-height: 1.7; margin-bottom: 16px; }
        .org-box { background: #f1f5f9; border-left: 4px solid #3b82f6; border-radius: 8px; padding: 14px 16px; margin: 20px 0; font-size: 0.875rem; color: #334155; }
        .org-box strong { display: block; font-size: 1rem; color: #0f172a; margin-bottom: 4px; }
        .btn { display: block; width: fit-content; margin: 28px auto; padding: 14px 32px; background: #3b82f6; color: white; text-decoration: none; border-radius: 10px; font-weight: 700; font-size: 0.9375rem; text-align: center; }
        .expiry { font-size: 0.8rem; color: #94a3b8; text-align: center; margin-top: 8px; }
        .divider { border: none; border-top: 1px solid #e2e8f0; margin: 24px 0; }
        .url-fallback { font-size: 0.75rem; color: #94a3b8; word-break: break-all; }
        .footer { background: #f8fafc; padding: 20px 32px; text-align: center; font-size: 0.75rem; color: #94a3b8; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            @if(config('branding.logo_white_url'))
                <img src="{{ config('branding.logo_white_url') }}" alt="{{ config('branding.app_name') }}">
            @else
                <div class="header-text">{{ config('branding.app_name') }}</div>
            @endif
            <div class="header-text">Verify Your Email</div>
        </div>

        <div class="body">
            <div class="greeting">Hi {{ $user->name }},</div>

            <p class="text">
                Thank you for registering <strong>{{ $tenant->settings['org_name'] ?? $tenant->name }}</strong> on {{ config('branding.app_name') }}.
                Please verify your email address to continue.
            </p>

            <div class="org-box">
                <strong>{{ $tenant->settings['org_name'] ?? $tenant->name }}</strong>
                Registered by: {{ $user->email }}
            </div>

            <a href="{{ $verificationUrl }}" class="btn">Verify Email Address</a>
            <p class="expiry">This link expires in 48 hours.</p>

            @if(config('branding.registration_mode') === 'approval')
            <p class="text" style="font-size:0.875rem;background:#fef9c3;border:1px solid #fde68a;border-radius:8px;padding:12px 14px;color:#92400e;">
                ⏳ After verifying your email, your registration will be reviewed by our team. You will receive another email once your organization is approved.
            </p>
            @endif

            <hr class="divider">
            <p class="url-fallback">If the button doesn't work, copy and paste this link into your browser:<br>{{ $verificationUrl }}</p>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} {{ config('branding.app_name') }} &nbsp;·&nbsp;
            If you did not register, you can safely ignore this email.
        </div>
    </div>
</body>
</html>
