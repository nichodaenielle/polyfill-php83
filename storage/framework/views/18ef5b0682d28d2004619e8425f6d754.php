<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <title>Login | <?php echo e(config('branding.app_name')); ?></title>
    <style>
        :root { font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(180deg, #eef2ff 0%, #f8fbff 100%); padding: 24px; }
        .auth-shell { width: min(100%, 420px); }
        .brand { display: flex; align-items: center; gap: 12px; justify-content: center; margin-bottom: 28px; text-decoration: none; animation: fadeSlideDown 0.5s ease both; }
        @keyframes fadeSlideDown { from { opacity: 0; transform: translateY(-16px); } to { opacity: 1; transform: translateY(0); } }
        .brand-icon { width: 44px; height: 44px; background: <?php echo e(config('branding.accent')); ?>; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; color: white; flex-shrink: 0; overflow: hidden; }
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
        .field input:focus { outline: none; border-color: <?php echo e(config('branding.accent')); ?>; box-shadow: 0 0 0 3px <?php echo e(config('branding.accent')); ?>22; }
        .checkbox-row { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; color: #475569; font-size: 0.875rem; cursor: pointer; user-select: none; }
        .checkbox-row input[type=checkbox] { width: 16px; height: 16px; accent-color: <?php echo e(config('branding.accent')); ?>; cursor: pointer; }
        .btn-submit { width: 100%; border: none; border-radius: 12px; padding: 13px; background: #94a3b8; color: #fff; font-size: 0.9375rem; font-weight: 700; cursor: not-allowed; font-family: inherit; transition: background 0.2s, transform 0.1s; -webkit-appearance: none; appearance: none; }
        .btn-submit:not(:disabled) { background: <?php echo e(config('branding.accent')); ?>; cursor: pointer; }
        .btn-submit:not(:disabled):hover { opacity: 0.88; }
        .btn-submit:not(:disabled):active { transform: translateY(1px); }
        .error { background: #fee2e2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 0.875rem; }
        .note { margin-top: 20px; font-size: 0.875rem; color: #64748b; text-align: center; }
        .note a { color: <?php echo e(config('branding.accent')); ?>; text-decoration: none; font-weight: 600; }
        .note a:hover { text-decoration: underline; }
        .footer { text-align: center; margin-top: 24px; font-size: 0.75rem; color: #94a3b8; }
        .footer a { color: #94a3b8; text-decoration: none; }
        .footer a:hover { color: #64748b; }
    </style>
</head>
<body>
    <div class="auth-shell">

        
        <a href="<?php echo e(config('branding.website_url', '#')); ?>" class="brand">
            <?php if(config('branding.logo_url')): ?>
                <img src="<?php echo e(config('branding.logo_url')); ?>" alt="<?php echo e(config('branding.app_name')); ?>"
                     style="height:80px;width:auto;object-fit:contain;">
            <?php else: ?>
                <div class="brand-icon">
                    <?php echo e(substr(config('branding.app_name'), 0, 1)); ?>

                </div>
                <div>
                    <div class="brand-name"><?php echo e(config('branding.app_name')); ?></div>
                    <div class="brand-tagline"><?php echo e(config('branding.tagline')); ?></div>
                </div>
            <?php endif; ?>
        </a>

        <div class="auth-card">
            <h1>Welcome back</h1>
            <p class="subtitle">Sign in to manage records, attendance, events, and reports.</p>

            <?php if($errors->any()): ?>
                <div class="error"><?php echo e($errors->first('email')); ?></div>
                <?php if(session('resend_url')): ?>
                    <div style="margin-top: 8px; font-size: 0.875rem;">
                        <a href="<?php echo e(session('resend_url')); ?>" style="color: <?php echo e(config('branding.accent')); ?>; text-decoration: underline;">Resend verification email</a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="error"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <?php if(session('status')): ?>
                <div style="background:#d1fae5;border:1px solid #a7f3d0;color:#065f46;padding:12px 14px;border-radius:10px;margin-bottom:16px;font-size:0.875rem;"><?php echo e(session('status')); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>"
                           required autofocus autocomplete="email" />
                </div>
                <div class="field">
                    <label for="password" style="display:flex;justify-content:space-between;align-items:center;">
                        <span>Password</span>
                        <a href="<?php echo e(route('password.request')); ?>" style="font-size:0.75rem;font-weight:400;color:<?php echo e(config('branding.accent')); ?>;text-decoration:none;">Forgot?</a>
                    </label>
                    <input id="password" type="password" name="password"
                           required autocomplete="current-password" />
                </div>
                <label class="checkbox-row">
                    <input type="checkbox" name="remember" />
                    Remember me
                </label>
                <button type="submit" class="btn-submit" id="submitBtn" disabled>Sign in</button>
            </form>

            <p class="note">Don't have an organization? <a href="<?php echo e(route('register')); ?>">Register here</a>.</p>
        </div>

        <div class="footer">
            &copy; <?php echo e(date('Y')); ?> <?php echo e(config('branding.app_name')); ?>

            &nbsp;·&nbsp; <a href="<?php echo e(route('about')); ?>">About</a>
            &nbsp;·&nbsp; <a href="<?php echo e(route('terms')); ?>">Terms</a>
            &nbsp;·&nbsp; <a href="<?php echo e(route('privacy')); ?>">Privacy</a>
            <?php if(config('branding.support_url')): ?>
                &nbsp;·&nbsp; <a href="<?php echo e(config('branding.support_url')); ?>">Support</a>
            <?php endif; ?>
        </div>
    </div>

<script>
    const emailInput = document.getElementById('email');
    const passInput  = document.getElementById('password');
    const submitBtn  = document.getElementById('submitBtn');

    function checkFields() {
        submitBtn.disabled = !(emailInput.value.trim() && passInput.value.trim());
    }

    emailInput.addEventListener('input', checkFields);
    passInput.addEventListener('input', checkFields);

    // Handle browser autofill — browsers fire 'change' or 'animationstart' on autofill
    emailInput.addEventListener('change', checkFields);
    passInput.addEventListener('change', checkFields);

    // Check on load in case browser already filled the fields (e.g. after back navigation)
    document.addEventListener('DOMContentLoaded', () => {
        checkFields();
        // Some browsers autofill after a short delay
        setTimeout(checkFields, 300);
        setTimeout(checkFields, 600);
    });
</script>
</body>
</html>
<?php /**PATH C:\xampp\www\RECAP\resources\views/auth/login.blade.php ENDPATH**/ ?>