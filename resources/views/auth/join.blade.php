<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <title>Join Organization | RECAP</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; background:#f8fafc; color:#0f172a; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px; }
        .card { background:#fff; border-radius:16px; border:1px solid #e2e8f0; padding:40px; width:100%; max-width:440px; box-shadow:0 10px 25px rgba(0,0,0,0.08); }
        .logo { text-align:center; margin-bottom:28px; }
        .logo-icon { width:52px; height:52px; background:linear-gradient(135deg,#3b82f6,#60a5fa); border-radius:14px; display:inline-flex; align-items:center; justify-content:center; font-size:1.5rem; font-weight:800; color:white; margin-bottom:12px; }
        h1 { font-size:1.5rem; font-weight:700; text-align:center; margin-bottom:6px; }
        .subtitle { font-size:0.875rem; color:#64748b; text-align:center; margin-bottom:28px; }
        .invite-info { background:#f0f9ff; border:1px solid #bae6fd; border-radius:10px; padding:14px 16px; margin-bottom:24px; font-size:0.875rem; }
        .invite-info strong { color:#0369a1; }
        .form-group { display:flex; flex-direction:column; gap:6px; margin-bottom:16px; }
        label { font-size:0.875rem; font-weight:500; color:#0f172a; }
        input { padding:10px 14px; border:1px solid #e2e8f0; border-radius:8px; font-size:0.875rem; font-family:inherit; background:#fff; width:100%; transition:border-color 0.2s; }
        input:focus { outline:none; border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,0.1); }
        input[readonly] { background:#f8fafc; color:#64748b; }
        .btn { width:100%; padding:12px; background:linear-gradient(135deg,#2563eb,#3b82f6); color:white; border:none; border-radius:8px; font-size:0.9rem; font-weight:600; cursor:pointer; margin-top:8px; transition:all 0.2s; }
        .btn:hover { background:linear-gradient(135deg,#1d4ed8,#2563eb); transform:translateY(-1px); }
        .error { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; padding:12px 14px; border-radius:8px; font-size:0.875rem; margin-bottom:16px; }
        .login-link { text-align:center; margin-top:20px; font-size:0.875rem; color:#64748b; }
        .login-link a { color:#3b82f6; text-decoration:none; font-weight:500; }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">
        <div class="logo-icon">R</div>
        <h1>You're Invited!</h1>
        <p class="subtitle">Complete your registration to join the organization</p>
    </div>

    <div class="invite-info">
        You've been invited to join <strong>{{ $invite->tenant->settings['org_name'] ?? $invite->tenant->name }}</strong>
        as a <strong>{{ ucfirst($invite->role) }}</strong>.
        <br><small style="color:#0369a1;">This invite expires {{ $invite->expires_at->diffForHumans() }}.</small>
    </div>

    @if($errors->any())
        <div class="error">
            <ul style="margin:0;padding-left:16px;">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('invite.register', $invite->token) }}">
        @csrf

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" value="{{ $invite->email }}" readonly>
        </div>

        <div class="form-group">
            <label for="name">Full Name *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                   placeholder="Your full name" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password *</label>
            <input type="password" id="password" name="password"
                   placeholder="Minimum 8 characters" required>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password *</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <button type="submit" class="btn">Create Account</button>
    </form>

    <div class="login-link">
        Already have an account? <a href="{{ route('login') }}">Sign in</a>
    </div>
</div>
</body>
</html>
