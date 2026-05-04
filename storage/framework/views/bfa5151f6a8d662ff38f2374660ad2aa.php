<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <title>Register | <?php echo e(config('branding.app_name')); ?></title>
    <style>
        :root { font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(180deg, #eef2ff 0%, #f8fbff 100%); padding: 32px 24px; }
        .auth-shell { width: min(100%, 500px); }

        /* Brand */
        .brand { display: flex; align-items: center; justify-content: center; margin-bottom: 28px; text-decoration: none; animation: fadeSlideDown 0.5s ease both; }
        @keyframes fadeSlideDown { from { opacity:0; transform:translateY(-16px); } to { opacity:1; transform:translateY(0); } }

        /* Card */
        .auth-card { background: #ffffff; border-radius: 24px; padding: 36px; box-shadow: 0 22px 62px rgba(15,23,42,0.12); animation: fadeSlideUp 0.5s ease 0.1s both; }
        @keyframes fadeSlideUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
        .auth-card h1 { font-size: 1.375rem; font-weight: 700; color: #0f172a; margin-bottom: 6px; letter-spacing: -0.02em; }
        .auth-card .subtitle { color: #64748b; font-size: 0.875rem; margin-bottom: 24px; line-height: 1.6; }

        /* Section labels */
        .section-label { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: #94a3b8; margin-bottom: 12px; margin-top: 4px; }
        .divider { border: none; border-top: 1px solid #f1f5f9; margin: 20px 0; }

        /* Fields */
        .field { display: flex; flex-direction: column; gap: 5px; margin-bottom: 14px; }
        .field label { font-weight: 600; font-size: 0.8125rem; color: #334155; }
        .field input, .field textarea {
            border-radius: 10px; border: 1.5px solid #e2e8f0; padding: 11px 14px;
            font-size: 0.875rem; font-family: inherit; transition: border-color 0.2s, box-shadow 0.2s;
            background: #fafafa; color: #0f172a; width: 100%;
        }
        .field input:focus, .field textarea:focus {
            outline: none; border-color: <?php echo e(config('branding.accent')); ?>;
            box-shadow: 0 0 0 3px <?php echo e(config('branding.accent')); ?>20; background: #fff;
        }
        .field textarea { resize: vertical; min-height: 80px; }
        .field .hint { font-size: 0.75rem; color: #94a3b8; }

        /* Password strength */
        .pw-strength { height: 3px; border-radius: 2px; margin-top: 6px; transition: all 0.3s; background: #e2e8f0; }
        .pw-strength.weak   { background: #ef4444; width: 33%; }
        .pw-strength.medium { background: #f59e0b; width: 66%; }
        .pw-strength.strong { background: #10b981; width: 100%; }

        /* Terms */
        .terms-row { display: flex; align-items: flex-start; gap: 10px; margin: 16px 0 14px; cursor: pointer; }
        .terms-row input[type=checkbox] { width: 16px; height: 16px; margin-top: 2px; flex-shrink: 0; accent-color: <?php echo e(config('branding.accent')); ?>; cursor: pointer; }
        .terms-row span { font-size: 0.8125rem; color: #475569; line-height: 1.5; }
        .terms-row a { color: <?php echo e(config('branding.accent')); ?>; text-decoration: none; font-weight: 600; }
        .terms-row a:hover { text-decoration: underline; }

        /* Submit button */
        .btn-submit {
            width: 100%; border: none; border-radius: 12px; padding: 13px;
            background: #94a3b8; color: #fff; font-size: 0.9375rem; font-weight: 700;
            cursor: not-allowed; font-family: inherit; margin-top: 4px;
            transition: background 0.2s, transform 0.1s; -webkit-appearance: none; appearance: none;
        }
        .btn-submit:not(:disabled) { background: <?php echo e(config('branding.accent')); ?>; cursor: pointer; }
        .btn-submit:not(:disabled):hover { opacity: 0.88; }
        .btn-submit:not(:disabled):active { transform: translateY(1px); }

        /* Error */
        .error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 0.875rem; }
        .field-error { font-size: 0.75rem; color: #ef4444; margin-top: 2px; }

        /* Note / footer */
        .note { margin-top: 18px; font-size: 0.875rem; color: #64748b; text-align: center; }
        .note a { color: <?php echo e(config('branding.accent')); ?>; text-decoration: none; font-weight: 600; }
        .note a:hover { text-decoration: underline; }
        .footer { text-align: center; margin-top: 20px; font-size: 0.75rem; color: #94a3b8; }
        .footer a { color: #94a3b8; text-decoration: none; }
        .footer a:hover { color: #64748b; }
    </style>
</head>
<body>
    <div class="auth-shell">

        
        <a href="<?php echo e(config('branding.website_url', '#')); ?>" class="brand">
            <?php if(config('branding.logo_url')): ?>
                <img src="<?php echo e(config('branding.logo_url')); ?>" alt="<?php echo e(config('branding.app_name')); ?>"
                     style="height:72px;width:auto;object-fit:contain;">
            <?php else: ?>
                <div style="width:44px;height:44px;background:<?php echo e(config('branding.accent')); ?>;border-radius:12px;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1.1rem;color:white;margin-right:10px;">
                    <?php echo e(substr(config('branding.app_name'), 0, 1)); ?>

                </div>
                <div>
                    <div style="font-size:1.5rem;font-weight:800;color:#0f172a;letter-spacing:-0.02em;"><?php echo e(config('branding.app_name')); ?></div>
                    <div style="font-size:0.75rem;color:#64748b;"><?php echo e(config('branding.tagline')); ?></div>
                </div>
            <?php endif; ?>
        </a>

        <div class="auth-card">
            <h1>Create your workspace</h1>
            <p class="subtitle">Register your organization to start managing attendance and records.</p>

            <?php if($errors->any()): ?>
                <div class="error"><?php echo e($errors->first()); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('register')); ?>" id="registerForm">
                <?php echo csrf_field(); ?>

                
                <div class="section-label">Organization</div>
                <div class="field">
                    <label for="org_name">Organization Name *</label>
                    <input id="org_name" type="text" name="org_name" value="<?php echo e(old('org_name')); ?>"
                           required autofocus placeholder="e.g. Springfield High School" />
                    <?php $__errorArgs = ['org_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <hr class="divider">

                
                <div class="section-label">Administrator Account</div>
                <div class="field">
                    <label for="name">Your Name *</label>
                    <input id="name" type="text" name="name" value="<?php echo e(old('name')); ?>"
                           required placeholder="e.g. John Doe" />
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field">
                    <label for="email">Email Address *</label>
                    <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>"
                           required autocomplete="email" placeholder="admin@organization.com" />
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field">
                    <label for="password">Password *</label>
                    <input id="password" type="password" name="password"
                           required autocomplete="new-password" placeholder="Minimum 8 characters" />
                    <div class="pw-strength" id="pwStrength"></div>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field">
                    <label for="password_confirmation">Confirm Password *</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           required autocomplete="new-password" placeholder="Re-enter your password" />
                    <div class="field-error" id="pwMatchError" style="display:none;">Passwords do not match.</div>
                </div>

                <hr class="divider">

                
                <div class="section-label">Tell us about your organization <span style="font-weight:400;text-transform:none;letter-spacing:0;">(optional)</span></div>
                <div class="field">
                    <textarea id="registration_notes" name="registration_notes"
                              placeholder="Describe your organization, intended use case, number of users, or any questions for our team..."><?php echo e(old('registration_notes')); ?></textarea>
                    <div class="hint">This message will be reviewed by our team before approving your account.</div>
                </div>

                
                <label class="terms-row">
                    <input type="checkbox" name="terms" id="termsCheck" value="1" <?php echo e(old('terms') ? 'checked' : ''); ?>>
                    <span>I agree to the <a href="<?php echo e(route('terms')); ?>" target="_blank">Terms of Service</a> and <a href="<?php echo e(route('privacy')); ?>" target="_blank">Privacy Policy</a></span>
                </label>
                <?php $__errorArgs = ['terms'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="field-error" style="margin-top:-10px;margin-bottom:10px;"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                <button type="submit" class="btn-submit" id="submitBtn" disabled>
                    Register Organization
                </button>
            </form>

            <p class="note">Already have an account? <a href="<?php echo e(route('login')); ?>">Sign in here</a>.</p>
        </div>

        <div class="footer">
            &copy; <?php echo e(date('Y')); ?> <?php echo e(config('branding.app_name')); ?>

            <?php if(config('branding.support_url')): ?>
                &nbsp;·&nbsp; <a href="<?php echo e(config('branding.support_url')); ?>">Support</a>
            <?php endif; ?>
        </div>
    </div>

<script>
    const fields    = ['org_name', 'name', 'email', 'password', 'password_confirmation'];
    const submitBtn = document.getElementById('submitBtn');
    const termsCheck = document.getElementById('termsCheck');
    const pwInput   = document.getElementById('password');
    const pwConfirm = document.getElementById('password_confirmation');
    const pwStrength = document.getElementById('pwStrength');
    const pwMatchError = document.getElementById('pwMatchError');

    function checkForm() {
        const allFilled = fields.every(id => document.getElementById(id)?.value.trim());
        const termsOk   = termsCheck.checked;
        const pwMatch   = pwInput.value === pwConfirm.value;
        submitBtn.disabled = !(allFilled && termsOk && pwMatch);
    }

    // Password strength indicator
    pwInput.addEventListener('input', () => {
        const v = pwInput.value;
        pwStrength.className = 'pw-strength';
        if (v.length === 0) { pwStrength.style.width = '0'; return; }
        const strong = v.length >= 10 && /[A-Z]/.test(v) && /[0-9]/.test(v) && /[^A-Za-z0-9]/.test(v);
        const medium = v.length >= 8 && (/[A-Z]/.test(v) || /[0-9]/.test(v));
        pwStrength.classList.add(strong ? 'strong' : medium ? 'medium' : 'weak');
        checkForm();
    });

    // Password match indicator
    pwConfirm.addEventListener('input', () => {
        pwMatchError.style.display = (pwConfirm.value && pwInput.value !== pwConfirm.value) ? 'block' : 'none';
        checkForm();
    });

    // Watch all required fields + terms
    fields.forEach(id => {
        document.getElementById(id)?.addEventListener('input', checkForm);
        document.getElementById(id)?.addEventListener('change', checkForm);
    });
    termsCheck.addEventListener('change', checkForm);

    // Check on load (handles browser autofill)
    document.addEventListener('DOMContentLoaded', () => {
        checkForm();
        setTimeout(checkForm, 300);
        setTimeout(checkForm, 600);
    });

    // Prevent double submit
    document.getElementById('registerForm').addEventListener('submit', () => {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Registering...';
    });
</script>
</body>
</html>
<?php /**PATH C:\xampp\www\RECAP\resources\views/auth/register.blade.php ENDPATH**/ ?>