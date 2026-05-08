<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <title>Forgot Password | {{ config('branding.app_name') }}</title>
    <style>
        :root { font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(180deg, #eef2ff 0%, #f8fbff 100%); padding: 24px; }
        .auth-shell { width: min(100%, 420px); }
        .brand { display: flex; align-items: center; gap: 12px; justify-content: center; margin-bottom: 28px; text-decoration: none; animation: fadeSlideDown 0.5s ease both; }
        @keyframes fadeSlideDown { from { opacity: 0; transform: translateY(-16px); } to { opacity: 1; transform: translateY(0); } }
        .brand-icon { width: 44px; height: 44px; background: {{ config('branding.accent') }}; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; color: white; flex-shrink: 0; overflow: hidden; }
        .brand-icon img { width: 100%; height: 100%; object-fit: contain; }
        .brand-name { font-size: 1.5rem; font-weight: 800; color: #0f172a; letter-spacing: -0.02em; }
        .brand-tagline { font-size: 0.75rem; color: #64748b; }
        .auth-card { background: #ffffff; border-radius: 24px; padding: 36px; box-shadow: 0 22px 62px rgba(15,23,42,0.12); animation: fadeSlideUp 0.5s ease 0.1s both; }
        @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
        .auth-card h1 { font-size: 1.5rem; font-weight: 700; color: #0f172a; margin-bottom: 6px; letter-spacing: -0.02em; }
        .auth-card .subtitle { color: #64748b; font-size: 0.875rem; margin-bottom: 28px; line-height: 1.6; }
        .field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
        .field label { font-weight: 600; font-size: 0.875rem; color: #334155; }
        .field input { border-radius: 12px; border: 1px solid #cbd5e1; padding: 12px 14px; font-size: 0.9rem; font-family: inherit; transition: border-color 0.2s; }
        .field input:focus { outline: none; border-color: {{ config('branding.accent') }}; box-shadow: 0 0 0 3px {{ config('branding.accent') }}22; }
        .btn-submit { width: 100%; border: none; border-radius: 12px; padding: 13px; background: {{ config('branding.accent') }}; color: #fff; font-size: 0.9375rem; font-weight: 700; cursor: pointer; font-family: inherit; transition: background 0.2s, transform 0.1s; }
        .btn-submit:hover:not(:disabled) { opacity: 0.88; }
        .btn-submit:active:not(:disabled) { transform: translateY(1px); }
        .btn-submit:disabled { opacity: 0.5; cursor: not-allowed; }
        .error { background: #fee2e2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 0.875rem; }
        .success { background: #d1fae5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 0.875rem; }
        .note { margin-top: 20px; font-size: 0.875rem; color: #64748b; text-align: center; }
        .note a { color: {{ config('branding.accent') }}; text-decoration: none; font-weight: 600; }
        .note a:hover { text-decoration: underline; }
        .footer { text-align: center; margin-top: 24px; font-size: 0.75rem; color: #94a3b8; }
        .footer a { color: #94a3b8; text-decoration: none; }
        .footer a:hover { color: #64748b; }
    </style>
</head>
<body>
    <div class="auth-shell">
        <a href="{{ config('branding.website_url', '#') }}" class="brand">
            @if(config('branding.logo_url'))
                <img src="{{ config('branding.logo_url') }}" alt="{{ config('branding.app_name') }}"
                     style="height:80px;width:auto;object-fit:contain;">
            @else
                <div class="brand-icon">
                    {{ substr(config('branding.app_name'), 0, 1) }}
                </div>
                <div>
                    <div class="brand-name">{{ config('branding.app_name') }}</div>
                    <div class="brand-tagline">{{ config('branding.tagline') }}</div>
                </div>
            @endif
        </a>

        <div class="auth-card">
            <h1>Forgot Password?</h1>
            <p class="subtitle">Enter your email address and we'll send you a link to reset your password.</p>

            @if($errors->any())
                <div class="error">{{ $errors->first('email') }}</div>
            @endif

            @if(session('status'))
                <div class="success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           required autofocus autocomplete="email" />
                </div>
                <button type="submit" class="btn-submit">Send Reset Link</button>
            </form>

            <p class="note"><a href="{{ route('login') }}">← Back to Login</a></p>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} {{ config('branding.app_name') }}
        </div>
    </div>
</body>
</html>
