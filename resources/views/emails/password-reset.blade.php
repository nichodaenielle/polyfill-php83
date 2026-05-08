<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background: #f4f4f4; }
        .container { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header { background: {{ config('branding.accent', '#3b82f6') }}; color: #ffffff; padding: 30px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; font-weight: 700; }
        .content { padding: 40px 30px; }
        .content p { margin: 0 0 16px; color: #555; }
        .button { display: inline-block; padding: 14px 32px; background: {{ config('branding.accent', '#3b82f6') }}; color: #ffffff; text-decoration: none; border-radius: 6px; font-weight: 600; margin: 20px 0; }
        .button:hover { opacity: 0.9; }
        .footer { padding: 20px 30px; background: #f8f9fa; text-align: center; font-size: 12px; color: #888; border-top: 1px solid #e0e0e0; }
        .footer a { color: {{ config('branding.accent', '#3b82f6') }}; text-decoration: none; }
        .note { background: #f8f9fa; border-left: 4px solid {{ config('branding.accent', '#3b82f6') }}; padding: 12px 16px; margin: 20px 0; font-size: 14px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ config('branding.app_name') }}</h1>
        </div>
        <div class="content">
            <p>Hello {{ $user->name }},</p>
            <p>You recently requested to reset your password for your {{ config('branding.app_name') }} account. Click the button below to reset it:</p>
            <div style="text-align: center;">
                <a href="{{ $resetUrl }}" class="button">Reset Password</a>
            </div>
            <div class="note">
                <strong>This link will expire in 60 minutes.</strong><br>
                If you didn't request a password reset, you can safely ignore this email.
            </div>
            <p>If the button doesn't work, copy and paste this link into your browser:</p>
            <p style="word-break: break-all; color: #888; font-size: 13px;">{{ $resetUrl }}</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('branding.app_name') }}. All rights reserved.</p>
            @if(config('branding.support_url'))
                <p><a href="{{ config('branding.support_url') }}">Need help?</a></p>
            @endif
        </div>
    </div>
</body>
</html>
