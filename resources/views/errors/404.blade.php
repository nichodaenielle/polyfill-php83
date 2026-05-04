<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <title>404 — Page Not Found | {{ config('branding.app_name') }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; background:#f8fafc; color:#0f172a; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px; }
        .container { text-align:center; max-width:480px; }
        .code { font-size:6rem; font-weight:800; color:#e2e8f0; line-height:1; margin-bottom:16px; }
        .title { font-size:1.5rem; font-weight:700; margin-bottom:10px; }
        .message { font-size:0.9375rem; color:#64748b; margin-bottom:32px; line-height:1.6; }
        .btn { display:inline-flex; align-items:center; gap:8px; padding:12px 24px; background:#3b82f6; color:white; border-radius:10px; text-decoration:none; font-weight:600; font-size:0.9rem; transition:opacity 0.2s; }
        .btn:hover { opacity:0.88; }
        .btn-secondary { background:#f1f5f9; color:#475569; margin-left:10px; }
        .btn-secondary:hover { background:#e2e8f0; opacity:1; }
    </style>
</head>
<body>
    <div class="container">
        <div class="code">404</div>
        <h1 class="title">Page Not Found</h1>
        <p class="message">The page you're looking for doesn't exist or has been moved.</p>
        <div>
            @auth
                <a href="{{ route('dashboard') }}" class="btn">← Back to Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn">← Back to Login</a>
            @endauth
        </div>
    </div>
</body>
</html>
