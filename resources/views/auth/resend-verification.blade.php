<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <title>Resend Verification | {{ config('branding.app_name') }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; background:linear-gradient(180deg,#eef2ff 0%,#f8fbff 100%); min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px; }
        .card { background:#fff; border-radius:20px; padding:40px; max-width:420px; width:100%; box-shadow:0 10px 40px rgba(0,0,0,0.08); }
        h1 { font-size:1.375rem; font-weight:700; color:#0f172a; margin-bottom:8px; }
        .subtitle { font-size:0.875rem; color:#64748b; margin-bottom:24px; line-height:1.6; }
        .field { display:flex; flex-direction:column; gap:6px; margin-bottom:16px; }
        .field label { font-size:0.8125rem; font-weight:600; color:#334155; }
        .field input { padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:10px; font-size:0.875rem; font-family:inherit; }
        .field input:focus { outline:none; border-color:#3b82f6; box-shadow:0 0 0 3px #3b82f620; }
        .error { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; padding:12px 14px; border-radius:10px; margin-bottom:16px; font-size:0.875rem; }
        button { width:100%; padding:12px; background:#3b82f6; color:white; border:none; border-radius:10px; font-weight:700; font-size:0.9rem; cursor:pointer; font-family:inherit; }
        button:hover { opacity:0.88; }
        .note { margin-top:16px; font-size:0.875rem; color:#64748b; text-align:center; }
        .note a { color:#3b82f6; text-decoration:none; font-weight:600; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Resend verification email</h1>
        <p class="subtitle">Enter the email address you used to register and we'll send you a new verification link.</p>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.resend') }}">
            @csrf
            <div class="field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email', $prefillEmail ?? '') }}"
                       required autofocus placeholder="admin@organization.com">
            </div>
            <button type="submit">Send New Link</button>
        </form>

        <p class="note">
            <a href="{{ route('login') }}">← Back to login</a>
        </p>
    </div>
</body>
</html>
