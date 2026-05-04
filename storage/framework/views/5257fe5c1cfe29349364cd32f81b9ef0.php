<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <title>Terms of Service | <?php echo e(config('branding.app_name')); ?></title>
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
            <a href="<?php echo e(route('privacy')); ?>">Privacy Policy</a>
            <a href="<?php echo e(route('login')); ?>">Sign In</a>
            <a href="<?php echo e(route('register')); ?>">Register</a>
        </div>
    </div>

    <div class="container">
        <a href="<?php echo e(route('register')); ?>" class="back-link">← Back to Registration</a>

        <h1 class="page-title">Terms of Service</h1>
        <p class="last-updated">Last updated: <?php echo e(date('F j, Y')); ?></p>

        <p>Welcome to <?php echo e(config('branding.app_name')); ?>. By accessing or using our service, you agree to be bound by these Terms of Service. Please read them carefully before registering your organization.</p>

        <h2>1. Acceptance of Terms</h2>
        <p>By creating an account or using <?php echo e(config('branding.app_name')); ?>, you confirm that you are authorized to act on behalf of your organization and that your organization agrees to these terms.</p>

        <h2>2. Description of Service</h2>
        <p><?php echo e(config('branding.app_name')); ?> is a web-based attendance management and record-keeping platform designed for educational institutions and organizations. The service includes:</p>
        <ul>
            <li>Record management with custom dynamic fields</li>
            <li>QR code and barcode-based attendance tracking</li>
            <li>Event creation and management</li>
            <li>Attendance reporting and CSV export</li>
            <li>Multi-user access with role-based permissions</li>
        </ul>

        <h2>3. Account Registration</h2>
        <p>You must provide accurate and complete information when registering. Each organization is responsible for maintaining the security of its administrator credentials and for all activity that occurs under its account.</p>

        <h2>4. Acceptable Use</h2>
        <p>You agree not to:</p>
        <ul>
            <li>Use the service for any unlawful purpose</li>
            <li>Upload or transmit malicious code or content</li>
            <li>Attempt to gain unauthorized access to other accounts or systems</li>
            <li>Use the service to store or process sensitive personal data beyond what is necessary for attendance tracking</li>
            <li>Resell or sublicense access to the service without written permission</li>
        </ul>

        <h2>5. Data &amp; Privacy</h2>
        <p>Your use of the service is also governed by our <a href="<?php echo e(route('privacy')); ?>">Privacy Policy</a>, which is incorporated into these Terms by reference. You are responsible for ensuring that your collection and use of personal data complies with applicable data protection laws in your jurisdiction.</p>

        <h2>6. Data Ownership</h2>
        <p>You retain ownership of all data you upload or create within the service. We do not sell your data to third parties. You may export or delete your data at any time through the platform.</p>

        <h2>7. Service Availability</h2>
        <p>We strive to maintain high availability but do not guarantee uninterrupted access. We reserve the right to perform maintenance, updates, or modifications to the service at any time.</p>

        <h2>8. Account Suspension</h2>
        <p>We reserve the right to suspend or terminate accounts that violate these Terms, engage in abusive behavior, or fail to comply with applicable laws. You will be notified where reasonably possible.</p>

        <h2>9. Limitation of Liability</h2>
        <p>To the maximum extent permitted by law, <?php echo e(config('branding.app_name')); ?> shall not be liable for any indirect, incidental, or consequential damages arising from your use of the service.</p>

        <h2>10. Changes to Terms</h2>
        <p>We may update these Terms from time to time. Continued use of the service after changes are posted constitutes acceptance of the revised Terms.</p>

        <h2>11. Contact</h2>
        <p>
            If you have questions about these Terms, please contact us
            <?php if(config('branding.support_url')): ?>
                at <a href="<?php echo e(config('branding.support_url')); ?>">our support page</a>.
            <?php else: ?>
                through your platform administrator.
            <?php endif; ?>
        </p>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\www\RECAP\resources\views/legal/terms.blade.php ENDPATH**/ ?>