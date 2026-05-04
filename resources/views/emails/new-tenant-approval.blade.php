<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f8fafc; margin: 0; padding: 40px 20px; color: #0f172a; }
        .container { max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #1e1b4b 0%, #0f0a2e 100%); padding: 28px 32px; }
        .header-title { color: white; font-size: 1.1rem; font-weight: 700; }
        .header-sub { color: rgba(255,255,255,0.6); font-size: 0.8rem; margin-top: 4px; }
        .body { padding: 32px; }
        .text { font-size: 0.9375rem; color: #475569; line-height: 1.7; margin-bottom: 16px; }
        .info-table { width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 0.875rem; }
        .info-table td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; }
        .info-table td:first-child { font-weight: 600; color: #334155; width: 40%; background: #f8fafc; }
        .notes-box { background: #fef9c3; border: 1px solid #fde68a; border-radius: 8px; padding: 14px 16px; margin: 16px 0; font-size: 0.875rem; color: #92400e; }
        .btn { display: block; width: fit-content; margin: 24px auto; padding: 13px 28px; background: #7c3aed; color: white; text-decoration: none; border-radius: 10px; font-weight: 700; font-size: 0.9rem; }
        .footer { background: #f8fafc; padding: 16px 32px; text-align: center; font-size: 0.75rem; color: #94a3b8; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-title">{{ config('branding.app_name') }} — New Registration</div>
            <div class="header-sub">Superadmin notification</div>
        </div>
        <div class="body">
            <p class="text">Hi {{ $superadmin->name }}, a new organization has verified their email and is awaiting your approval.</p>

            <table class="info-table">
                <tr><td>Organization</td><td>{{ $tenant->settings['org_name'] ?? $tenant->name }}</td></tr>
                <tr><td>Admin Name</td><td>{{ $tenant->users->first()->name ?? '—' }}</td></tr>
                <tr><td>Admin Email</td><td>{{ $tenant->users->first()->email ?? '—' }}</td></tr>
                <tr><td>Registered</td><td>{{ $tenant->created_at->format('M d, Y H:i') }}</td></tr>
                <tr><td>Email Verified</td><td>{{ $tenant->email_verified_at?->format('M d, Y H:i') ?? '—' }}</td></tr>
            </table>

            @if($tenant->registration_notes)
            <div class="notes-box">
                <strong>Message from registrant:</strong><br>
                {{ $tenant->registration_notes }}
            </div>
            @endif

            <a href="{{ url('/superadmin/tenants/' . $tenant->id . '/edit') }}" class="btn">Review & Approve →</a>
        </div>
        <div class="footer">&copy; {{ date('Y') }} {{ config('branding.app_name') }}</div>
    </div>
</body>
</html>
