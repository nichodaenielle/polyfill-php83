<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <title>Privacy Policy | <?php echo e(config('branding.app_name')); ?></title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; background:#f8fafc; color:#0f172a; line-height:1.7; }
        .top-bar { background:#fff; border-bottom:1px solid #e2e8f0; padding:16px 24px; display:flex; align-items:center; justify-content:space-between; }
        .brand { display:flex; align-items:center; gap:10px; text-decoration:none; color:#0f172a; font-weight:800; font-size:1.1rem; }
        .brand-icon { width:32px; height:32px; background:#004aad; border-radius:8px; display:flex; align-items:center; justify-content:center; color:white; font-weight:800; font-size:0.9rem; }
        .nav-links { display:flex; gap:16px; font-size:0.875rem; }
        .nav-links a { color:#64748b; text-decoration:none; }
        .nav-links a:hover { color:#004aad; }
        .container { max-width:760px; margin:48px auto; padding:0 24px 80px; }
        .page-title { font-size:2rem; font-weight:800; margin-bottom:8px; }
        .last-updated { font-size:0.875rem; color:#64748b; margin-bottom:40px; }
        h2 { font-size:1.125rem; font-weight:700; margin:32px 0 12px; }
        p { color:#475569; margin-bottom:14px; font-size:0.9375rem; }
        ul { color:#475569; padding-left:20px; margin-bottom:14px; font-size:0.9375rem; }
        ul li { margin-bottom:6px; }
        .back-link { display:inline-flex; align-items:center; gap:6px; color:#004aad; text-decoration:none; font-size:0.875rem; font-weight:600; margin-bottom:32px; }
        .back-link:hover { text-decoration:underline; }
        a { color:#004aad; }
    </style>
</head>
<body>
    <div class="top-bar">
        <a href="<?php echo e(config('branding.website_url', '/')); ?>" class="brand">
            <div class="brand-icon">R</div>
            <?php echo e(config('branding.app_name')); ?>

        </a>
        <div class="nav-links">
            <a href="<?php echo e(route('terms')); ?>">Terms of Service</a>
            <a href="<?php echo e(route('login')); ?>">Sign In</a>
            <a href="<?php echo e(route('register')); ?>">Register</a>
        </div>
    </div>

    <div class="container">
        <a href="<?php echo e(route('register')); ?>" class="back-link">← Back to Registration</a>

        <h1 class="page-title">Privacy Policy</h1>
        <p class="last-updated">Last updated: <?php echo e(date('F j, Y')); ?></p>

        <p>This Privacy Policy explains how <?php echo e(config('branding.app_name')); ?> collects, uses, and protects information when you use our service. We are committed to protecting the privacy of your organization and its members.</p>

        <h2>1. Information We Collect</h2>
        <p>We collect the following types of information:</p>
        <ul>
            <li><strong>Account information:</strong> Organization name, administrator name, email address, and password (hashed)</li>
            <li><strong>Record data:</strong> Names, ID numbers, QR/barcode codes, and any custom fields your organization configures</li>
            <li><strong>Attendance data:</strong> Time-in/time-out records, event associations, and attendance status</li>
            <li><strong>Usage data:</strong> IP addresses, action logs (audit trail), and session information</li>
        </ul>

        <h2>2. How We Use Your Information</h2>
        <p>We use the information collected to:</p>
        <ul>
            <li>Provide and operate the <?php echo e(config('branding.app_name')); ?> service</li>
            <li>Authenticate users and enforce role-based access control</li>
            <li>Generate attendance reports and exports</li>
            <li>Maintain audit logs for compliance and accountability</li>
            <li>Send transactional emails (account verification, approval notifications)</li>
            <li>Improve the service and diagnose technical issues</li>
        </ul>

        <h2>3. Data Storage &amp; Security</h2>
        <p>All data is stored in a secured database. We implement the following security measures:</p>
        <ul>
            <li>Passwords are hashed using bcrypt and never stored in plain text</li>
            <li>All web traffic is served over HTTPS</li>
            <li>CSRF protection on all form submissions</li>
            <li>Role-based access control limits data access to authorized users</li>
            <li>Tenant isolation ensures each organization's data is logically separated</li>
        </ul>

        <h2>4. Data Sharing</h2>
        <p>We do not sell, rent, or share your organization's data with third parties except:</p>
        <ul>
            <li>When required by law or valid legal process</li>
            <li>With service providers who assist in operating the platform (under confidentiality agreements)</li>
        </ul>

        <h2>5. Data Retention</h2>
        <p>We retain your data for as long as your account is active. If you request account deletion, we will remove your organization's data within 30 days, except where retention is required by law.</p>

        <h2>6. Your Rights</h2>
        <p>As an organization administrator, you have the right to:</p>
        <ul>
            <li>Access and export all data stored for your organization</li>
            <li>Correct inaccurate records</li>
            <li>Delete records and attendance data</li>
            <li>Request full account deletion</li>
        </ul>

        <h2>7. Cookies &amp; Sessions</h2>
        <p>We use session cookies to maintain your login state. These are essential for the service to function and are not used for tracking or advertising purposes.</p>

        <h2>8. Children's Privacy</h2>
        <p><?php echo e(config('branding.app_name')); ?> is intended for use by organizations managing their own members. If your organization manages records for minors, you are responsible for obtaining appropriate consent from parents or guardians as required by applicable law.</p>

        <h2>9. Changes to This Policy</h2>
        <p>We may update this Privacy Policy from time to time. We will notify registered administrators of significant changes via email.</p>

        <h2>10. Contact</h2>
        <p>
            If you have questions about this Privacy Policy or wish to exercise your data rights, please contact us
            <?php if(config('branding.support_url')): ?>
                at <a href="<?php echo e(config('branding.support_url')); ?>">our support page</a>.
            <?php else: ?>
                through your platform administrator.
            <?php endif; ?>
        </p>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\www\RECAP\resources\views/legal/privacy.blade.php ENDPATH**/ ?>