<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <title>Invalid Invite | RECAP</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; background:#f8fafc; color:#0f172a; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px; }
        .card { background:#fff; border-radius:16px; border:1px solid #e2e8f0; padding:40px; width:100%; max-width:420px; text-align:center; box-shadow:0 10px 25px rgba(0,0,0,0.08); }
        .icon { font-size:3rem; margin-bottom:16px; }
        h1 { font-size:1.375rem; font-weight:700; margin-bottom:10px; }
        p { font-size:0.875rem; color:#64748b; margin-bottom:24px; line-height:1.6; }
        a { display:inline-block; padding:10px 24px; background:linear-gradient(135deg,#2563eb,#3b82f6); color:white; border-radius:8px; text-decoration:none; font-size:0.875rem; font-weight:600; }
    </style>
</head>
<body>
<div class="card">
    <div class="icon">🔗</div>
    <h1>Invite Link Invalid</h1>
    <p>This invite link has either expired, already been used, or does not exist.<br>Please ask your administrator to send a new invite.</p>
    <a href="{{ route('login') }}">Go to Login</a>
</div>
</body>
</html>
