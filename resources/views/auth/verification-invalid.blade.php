<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <title>Verification Link Invalid | {{ config('branding.app_name') }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; background:#f8fafc; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px; }
        .card { background:#fff; border-radius:20px; padding:48px 40px; max-width:460px; width:100%; text-align:center; box-shadow:0 10px 40px rgba(0,0,0,0.08); }
        .icon { font-size:3rem; margin-bottom:16px; }
        h1 { font-size:1.375rem; font-weight:700; color:#0f172a; margin-bottom:10px; }
        .subtitle { font-size:0.9rem; color:#64748b; margin-bottom:28px; line-height:1.6; }
        .btn { display:inline-block; padding:12px 28px; background:#3b82f6; color:white; border-radius:10px; text-decoration:none; font-weight:700; font-size:0.9rem; margin-bottom:12px; }
        .divider { border:none; border-top:1px solid #e2e8f0; margin:20px 0; }
        .resend-form { text-align:left; }
        .resend-form label { font-size:0.8125rem; font-weight:600; color:#334155; display:block; margin-bottom:6px; }
        .resend-form input { width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:10px; font-size:0.875rem; font-family:inherit; }
        .resend-form input:focus { outline:none; border-color:#3b82f6; box-shadow:0 0 0 3px #3b82f620; }
        .resend-form button { width:100%; margin-top:10px; padding:12px; background:#3b82f6; color:white; border:none; border-radius:10px; font-weight:700; font-size:0.9rem; cursor:pointer; font-family:inherit; }
        .resend-form button:hover { opacity:0.88; }
        .note { font-size:0.8rem; color:#94a3b8; margin-top:16px; }
        a.link { color:#3b82f6; text-decoration:none; font-weight:600; }
    </style>
</head>
<body>
    <div class="card">
        @if(($reason ?? '') === 'expired')
            <div class="icon">⏰</div>
            <h1>Verification link expired</h1>
            <p class="subtitle">Your verification link has expired (links are valid for 48 hours). Enter your email below to receive a new one.</p>
        @else
            <div class="icon">🔗</div>
            <h1>Link already used or invalid</h1>
            <p class="subtitle">This verification link has already been used or does not exist. If you need a new link, enter your email below.</p>
        @endif

        <div class="divider"></div>

        <form method="POST" action="{{ route('register.resend') }}" class="resend-form">
            @csrf
            <label for="email">Your registration email</label>
            <input type="email" id="email" name="email"
                   value="{{ $email ?? '' }}"
                   placeholder="admin@organization.com" required>
            <button type="submit">Resend Verification Email</button>
        </form>

        <p class="note">
            Already approved? <a href="{{ route('login') }}" class="link">Sign in here</a>.<br>
            Need to start over? <a href="{{ route('register') }}" class="link">Register again</a>.
        </p>
    </div>
</body>
</html>
