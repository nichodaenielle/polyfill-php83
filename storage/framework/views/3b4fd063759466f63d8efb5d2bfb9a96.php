<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <link rel="preload" href="/images/recap-logo-sidebar.svg" as="image" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', isset($currentTenant) && isset($currentTenant->settings['org_name']) ? $currentTenant->settings['org_name'] : config('branding.app_name')); ?> | <?php echo e(isset($currentTenant) && isset($currentTenant->settings['org_name']) ? $currentTenant->settings['org_name'] : config('branding.app_name')); ?></title>
    <?php if(isset($currentTenant) && isset($currentTenant->settings['primary_color'])): ?>
    <?php $accentColor = $currentTenant->settings['primary_color']; $tenantSettings = $currentTenant->settings ?? []; ?>
    <?php elseif(auth()->check() && !auth()->user()->is_superadmin && !empty(optional(auth()->user()->tenant)->settings['primary_color'])): ?>
    <?php $accentColor = auth()->user()->tenant->settings['primary_color']; $tenantSettings = auth()->user()->tenant->settings ?? []; ?>
    <?php else: ?>
    <?php $accentColor = null; $tenantSettings = []; ?>
    <?php endif; ?>
    <?php
        // Derive dark sidebar gradient from a hex color
        function hexToHsl(string $hex): array {
            $hex = ltrim($hex, '#');
            $r = hexdec(substr($hex,0,2))/255;
            $g = hexdec(substr($hex,2,2))/255;
            $b = hexdec(substr($hex,4,2))/255;
            $max = max($r,$g,$b); $min = min($r,$g,$b);
            $l = ($max+$min)/2;
            if ($max === $min) { $h = $s = 0; }
            else {
                $d = $max - $min;
                $s = $l > 0.5 ? $d/(2-$max-$min) : $d/($max+$min);
                $h = match($max) {
                    $r => (($g-$b)/$d + ($g<$b?6:0))/6,
                    $g => (($b-$r)/$d + 2)/6,
                    default => (($r-$g)/$d + 4)/6,
                };
            }
            return [round($h*360), round($s*100), round($l*100)];
        }

        $sidebarManual = $tenantSettings['sidebar_color'] ?? null;
        if ($sidebarManual && $sidebarManual !== 'auto') {
            // Manual: use the chosen color darkened for top, darker for bottom
            [$h,$s,$l] = hexToHsl($sidebarManual);
            $sidebarTop    = "hsl({$h},{$s}%,18%)";
            $sidebarBottom = "hsl({$h},{$s}%,10%)";
        } elseif ($accentColor) {
            // Auto: derive from primary color
            [$h,$s,$l] = hexToHsl($accentColor);
            $sidebarTop    = "hsl({$h}," . min($s,40) . "%,18%)";
            $sidebarBottom = "hsl({$h}," . min($s,40) . "%,10%)";
        } else {
            // Default dark slate
            $sidebarTop    = '#1e293b';
            $sidebarBottom = '#0f172a';
        }
    ?>
    <style>
        :root {
            --primary: #0f172a;
            --primary-light: #1e293b;
            --secondary: #64748b;
            --accent: <?php echo e($accentColor ?? '#3b82f6'); ?>;
            --accent-light: <?php echo e($accentColor ?? '#60a5fa'); ?>;
            --accent-rgb: <?php echo e($accentColor ? implode(',', array_map(fn($v) => hexdec(substr($accentColor, $v, 2)) / 255 * 255, [1, 3, 5])) : '59, 130, 246'); ?>;
            --sidebar-top: <?php echo e($sidebarTop); ?>;
            --sidebar-bottom: <?php echo e($sidebarBottom); ?>;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --background: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --radius: 12px;
            --radius-lg: 16px;
            --shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
            --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: var(--background);
            color: var(--text-primary);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background: linear-gradient(180deg, var(--sidebar-top) 0%, var(--sidebar-bottom) 100%);
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 2px 0 16px rgba(0, 0, 0, 0.12);
        }

        .sidebar-logo {
            padding: 12px 16px 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-logo a {
            display: block;
        }

        .sidebar-logo a:hover { opacity: 1; }

        .sidebar-nav {
            flex: 1;
            padding: 8px 0;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-nav::-webkit-scrollbar { width: 3px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 2px; }

        .sidebar-footer {
            padding: 12px 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            flex-shrink: 0;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 8px;
            text-decoration: none;
            transition: background 0.2s ease;
        }

        .sidebar-user:hover { background: rgba(255,255,255,0.08); }

        .sidebar-user-info {
            flex: 1;
            min-width: 0;
        }

        .sidebar-user-name {
            font-size: 0.8125rem;
            font-weight: 600;
            color: rgba(255,255,255,0.95);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-user-role {
            font-size: 0.6875rem;
            color: rgba(255,255,255,0.45);
            line-height: 1;
            margin-top: 2px;
        }

        .nav-section {
            margin-bottom: 2px;
        }

        .nav-title {
            padding: 8px 16px 3px;
            font-size: 0.6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255,255,255,0.3);
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 6px 10px;
            color: rgba(255, 255, 255, 0.62);
            text-decoration: none;
            transition: all 0.15s ease;
            position: relative;
            margin: 1px 7px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.8rem;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: rgba(255,255,255,0.95);
        }

        .nav-link.active {
            background: rgba(255,255,255,0.11);
            color: white;
            border-left: 2px solid var(--accent);
            padding-left: 8px;
        }

        .nav-icon {
            width: 16px;
            height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            flex-shrink: 0;
            opacity: 0.75;
        }

        .nav-link.active .nav-icon,
        .nav-link:hover .nav-icon { opacity: 1; }

        .nav-badge {
            margin-left: auto;
            background: rgba(255, 255, 255, 0.1);
            color: rgba(255,255,255,0.6);
            padding: 1px 5px;
            border-radius: 8px;
            font-size: 0.58rem;
            font-weight: 600;
            letter-spacing: 0.03em;
        }

        .nav-link.active .nav-badge {
            background: rgba(255, 255, 255, 0.18);
            color: white;
        }

        .nav-divider {
            height: 1px;
            background: rgba(255,255,255,0.06);
            margin: 4px 18px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 240px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header */
        .header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 20px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .org-branding {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .org-info {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .org-name {
            font-size: 0.8125rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
        }

        .org-tagline {
            font-size: 0.6875rem;
            color: var(--text-muted);
            line-height: 1;
        }

        .header-right {
            display: flex;
            align-items: center;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--accent);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.8125rem;
            flex-shrink: 0;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .user-name {
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1.2;
        }

        .user-role {
            font-size: 0.6875rem;
            color: var(--text-muted);
            line-height: 1;
        }

        /* Content Area */
        .content {
            flex: 1;
            padding: 24px;
            width: 100%;
        }

        /* Cards */
        .card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            padding: 24px;
            margin-bottom: 24px;
            transition: var(--transition);
        }

        .card:hover {
            box-shadow: var(--shadow-lg);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .card-subtitle {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-top: 4px;
        }

        /* Grid System */
        .grid {
            display: grid;
            gap: 24px;
        }

        .grid-cols-1 { grid-template-columns: 1fr; }
        .grid-cols-2 { grid-template-columns: repeat(2, 1fr); }
        .grid-cols-3 { grid-template-columns: repeat(3, 1fr); }
        .grid-cols-4 { grid-template-columns: repeat(4, 1fr); }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 24px;
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .stat-icon.primary { background: rgba(59, 130, 246, 0.1); color: var(--accent); }
        .stat-icon.success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .stat-icon.warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .stat-icon.danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1;
        }

        .stat-label {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-top: 4px;
        }

        /* Modern Minimal Button System */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
            position: relative;
            overflow: hidden;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            letter-spacing: 0.025em;
            line-height: 1.2;
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .btn-lg {
            padding: 16px 28px;
            font-size: 0.9375rem;
            font-weight: 600;
        }

        /* Primary Button */
        .btn-primary {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            color: white;
            border: none;
            box-shadow: 0 1px 3px rgba(37, 99, 235, 0.3), 0 1px 2px rgba(37, 99, 235, 0.2);
        }

        .btn-primary:hover:not(:disabled) {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.3), 0 2px 4px rgba(37, 99, 235, 0.2);
            transform: translateY(-1px);
        }

        .btn-primary:active:not(:disabled) {
            background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 100%);
            transform: translateY(0);
            box-shadow: 0 1px 2px rgba(37, 99, 235, 0.3);
        }

        /* Secondary Button */
        .btn-secondary {
            background: #ffffff;
            color: #374151;
            border: 1px solid #d1d5db;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .btn-secondary:hover:not(:disabled) {
            background: #f9fafb;
            border-color: #9ca3af;
            color: #111827;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 2px 4px rgba(0, 0, 0, 0.06);
        }

        .btn-secondary:active:not(:disabled) {
            background: #f3f4f6;
            border-color: #6b7280;
            transform: translateY(0);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        /* Ghost Button */
        .btn-ghost {
            background: transparent;
            color: #6b7280;
            border: 1px solid transparent;
        }

        .btn-ghost:hover:not(:disabled) {
            background: #f9fafb;
            color: #374151;
            border-color: #e5e7eb;
        }

        .btn-ghost:active:not(:disabled) {
            background: #f3f4f6;
            color: #111827;
        }

        /* Success Button */
        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
            color: white;
            border: none;
            box-shadow: 0 2px 4px rgba(16, 185, 129, 0.1);
        }

        .btn-success:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }

        /* Warning Button */
        .btn-warning {
            background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%);
            color: white;
            border: none;
            box-shadow: 0 2px 4px rgba(245, 158, 11, 0.1);
        }

        .btn-warning:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
        }

        /* Danger Button */
        .btn-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%);
            color: white;
            border: none;
            box-shadow: 0 2px 4px rgba(239, 68, 68, 0.1);
        }

        .btn-danger:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }

        /* Icon Button */
        .btn-icon {
            padding: 10px;
            border-radius: 8px;
            min-width: 40px;
            justify-content: center;
        }

        .btn-icon.btn-sm {
            padding: 6px;
            min-width: 32px;
        }

        .btn-icon.btn-lg {
            padding: 14px;
            min-width: 48px;
        }

        /* Button Group */
        .btn-group {
            display: inline-flex;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .btn-group .btn {
            border-radius: 0;
            border-right: 1px solid var(--border);
        }

        .btn-group .btn:first-child {
            border-top-left-radius: 8px;
            border-bottom-left-radius: 8px;
        }

        .btn-group .btn:last-child {
            border-top-right-radius: 8px;
            border-bottom-right-radius: 8px;
            border-right: none;
        }

        .btn-group .btn:hover {
            z-index: 1;
        }

        /* Modern Minimal Link System */
        .link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            border-bottom: 1px solid transparent;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            letter-spacing: 0.025em;
            line-height: 1.4;
        }

        .link:hover {
            color: #1d4ed8;
            border-bottom-color: #2563eb;
        }

        .link:active {
            color: #1e40af;
            transform: translateY(1px);
        }

        .link-external {
            color: #6b7280;
        }

        .link-external:hover {
            color: #374151;
            border-bottom-color: #9ca3af;
        }

        .link-muted {
            color: #9ca3af;
        }

        .link-muted:hover {
            color: #6b7280;
            border-bottom-color: #d1d5db;
        }

        .link-success {
            color: #059669;
        }

        .link-success:hover {
            color: #047857;
            border-bottom-color: #059669;
        }

        .link-danger {
            color: #dc2626;
        }

        .link-danger:hover {
            color: #b91c1c;
            border-bottom-color: #dc2626;
        }

        .link-warning {
            color: #d97706;
        }

        .link-warning:hover {
            color: #b45309;
            border-bottom-color: #d97706;
        }

        .link-sm {
            font-size: 0.8rem;
            gap: 4px;
            font-weight: 500;
        }

        .link-lg {
            font-size: 0.9375rem;
            gap: 8px;
            font-weight: 600;
        }

        .link-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 16px;
            height: 16px;
            font-size: 0.875rem;
            flex-shrink: 0;
        }

        .link-sm .link-icon {
            width: 14px;
            height: 14px;
            font-size: 0.8rem;
        }

        .link-lg .link-icon {
            width: 18px;
            height: 18px;
            font-size: 1rem;
        }

        /* Link Group */
        .link-group {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
        }

        .link-group-vertical {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        /* Link Card */
        .link-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 20px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            text-decoration: none;
            color: #111827;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .link-card:hover {
            background: #f9fafb;
            border-color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.15), 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .link-card-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .link-card-content {
            flex: 1;
            min-width: 0;
        }

        .link-card-title {
            font-weight: 600;
            font-size: 0.9375rem;
            margin-bottom: 4px;
            color: #111827;
            line-height: 1.3;
            letter-spacing: 0.025em;
        }

        .link-card-description {
            font-size: 0.8125rem;
            color: #6b7280;
            line-height: 1.5;
            letter-spacing: 0.025em;
        }

        .link-card-arrow {
            color: #9ca3af;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 1.125rem;
            flex-shrink: 0;
        }

        .link-card:hover .link-card-arrow {
            color: #3b82f6;
            transform: translateX(4px);
        }

        /* Link Pills */
        .link-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: var(--background);
            border: 1px solid var(--border);
            border-radius: 9999px;
            text-decoration: none;
            color: var(--text-primary);
            font-size: 0.75rem;
            font-weight: 500;
            transition: all 0.15s ease;
        }

        .link-pill:hover {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
            transform: translateY(-1px);
        }

        .link-pill-primary {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
        }

        .link-pill-primary:hover {
            background: var(--accent-light);
            border-color: var(--accent-light);
        }

        .link-pill-success {
            background: var(--success);
            color: white;
            border-color: var(--success);
        }

        .link-pill-success:hover {
            background: #059669;
            border-color: #059669;
        }

        /* Link Underline Animation */
        .link-animated {
            position: relative;
            text-decoration: none;
            color: var(--accent);
            font-weight: 500;
        }

        .link-animated::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: width 0.15s ease;
        }

        .link-animated:hover::after {
            width: 100%;
        }

        /* Tables */
        .table-container {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background: var(--background);
            padding: 12px 16px;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-secondary);
            border-bottom: 1px solid var(--border);
        }

        .table td {
            padding: 16px;
            border-bottom: 1px solid var(--border);
        }

        .table tr:hover td {
            background: var(--background);
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .badge-success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .badge-warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .badge-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .badge-primary { background: rgba(59, 130, 246, 0.1); color: var(--accent); }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: var(--text-secondary);
        }

        .empty-state-icon {
            font-size: 3rem;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .empty-state-title {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-primary);
        }

        .empty-state-description {
            font-size: 0.875rem;
            max-width: 400px;
            margin: 0 auto;
        }

        /* Modal System */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal {
            background: var(--surface);
            border-radius: var(--radius-lg);
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            transform: scale(0.9);
            transition: var(--transition);
        }

        .modal-overlay.active .modal {
            transform: scale(1);
        }

        .modal-header {
            padding: 24px 24px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .modal-close {
            width: 32px;
            height: 32px;
            border-radius: var(--radius);
            border: none;
            background: transparent;
            color: var(--text-secondary);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .modal-close:hover {
            background: var(--background);
            color: var(--text-primary);
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            padding: 0 24px 24px;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        /* Toast Notifications */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10000;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .toast {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 16px;
            min-width: 300px;
            max-width: 400px;
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 12px;
            transform: translateX(100%);
            transition: var(--transition);
        }

        .toast.show {
            transform: translateX(0);
        }

        .toast-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .toast.success { border-left: 4px solid var(--success); }
        .toast.success .toast-icon { color: var(--success); }

        .toast.error { border-left: 4px solid var(--danger); }
        .toast.error .toast-icon { color: var(--danger); }

        .toast.warning { border-left: 4px solid var(--warning); }
        .toast.warning .toast-icon { color: var(--warning); }

        .toast.info { border-left: 4px solid var(--accent); }
        .toast.info .toast-icon { color: var(--accent); }

        .toast-content {
            flex: 1;
        }

        .toast-title {
            font-weight: 600;
            margin-bottom: 2px;
        }

        .toast-message {
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .toast-close {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 4px;
            border-radius: 4px;
            transition: var(--transition);
        }

        .toast-close:hover {
            background: var(--background);
            color: var(--text-secondary);
        }

        /* Mobile Menu */
        .mobile-menu-toggle {
            display: none;
            width: 40px;
            height: 40px;
            border: none;
            background: transparent;
            color: var(--text-primary);
            cursor: pointer;
            border-radius: var(--radius);
            transition: var(--transition);
        }

        .mobile-menu-toggle:hover {
            background: var(--background);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 240px;
            }

            .org-info {
                display: none;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-menu-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .header {
                padding: 0 16px;
            }

            .content {
                padding: 16px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .grid-cols-2,
            .grid-cols-3,
            .grid-cols-4 {
                grid-template-columns: 1fr;
            }

            .modal {
                width: 95%;
                margin: 20px;
            }

            .toast-container {
                left: 16px;
                right: 16px;
            }

            .toast {
                min-width: auto;
                max-width: none;
            }

            .table-container {
                overflow-x: auto;
            }

            .table {
                min-width: 600px;
            }
        }

        @media (max-width: 480px) {
            .header-right {
                gap: 8px;
            }

            .user-info {
                display: none;
            }

            .btn {
                padding: 10px 16px;
                font-size: 0.8rem;
            }

            .card {
                padding: 16px;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-value {
                font-size: 1.5rem;
            }
        }

        /* Utility Classes */
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .font-bold { font-weight: 600; }
        .font-semibold { font-weight: 500; }
        .text-sm { font-size: 0.875rem; }
        .text-xs { font-size: 0.75rem; }
        .text-muted { color: var(--text-muted); }
        .text-secondary { color: var(--text-secondary); }
        .mb-0 { margin-bottom: 0; }
        .mb-1 { margin-bottom: 8px; }
        .mb-2 { margin-bottom: 16px; }
        .mb-3 { margin-bottom: 24px; }
        .mt-0 { margin-top: 0; }
        .mt-1 { margin-top: 8px; }
        .mt-2 { margin-top: 16px; }
        .mt-3 { margin-top: 24px; }
        .hidden { display: none; }
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }
        .gap-4 { gap: 16px; }
        .w-full { width: 100%; }
        .h-full { height: 100%; }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-logo">
                <a href="<?php echo e(route('dashboard')); ?>" style="display:block;width:186px;height:84px;background:url('/images/recap-logo-sidebar.svg') no-repeat;background-size:202px auto;background-position:-10px -48px;filter:drop-shadow(0 0 0px #fff) drop-shadow(0 0 0px #fff) drop-shadow(1px 0 0 #fff) drop-shadow(-1px 0 0 #fff) drop-shadow(0 1px 0 #fff) drop-shadow(0 -1px 0 #fff);opacity:0.95;transition:opacity 0.2s ease;" aria-label="RECAP Home"></a>
            </div>

            <nav class="sidebar-nav">














                <div class="nav-section">
                    <div class="nav-title">Main</div>
                    <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                        <span class="nav-icon">&#x1F3E0;</span>
                        <span>Dashboard</span>
                    </a>
                </div>

                
                <?php if(in_array('admin', auth()->user()->roles ?? [])): ?>
                    <div class="nav-section">
                        <div class="nav-title">Management</div>
                        <a href="<?php echo e(route('records.index')); ?>" class="nav-link <?php echo e(request()->routeIs('records*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F465;</span>
                            <span>Records</span>
                            <span class="nav-badge">Mgmt</span>
                        </a>
                        <a href="<?php echo e(route('users.index')); ?>" class="nav-link <?php echo e(request()->routeIs('users*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F9D1;&#x200D;&#x1F4BC;</span>
                            <span>Users</span>
                        </a>
                        <a href="<?php echo e(route('invite.create')); ?>" class="nav-link <?php echo e(request()->routeIs('invite*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x2709;</span>
                            <span>Invite User</span>
                        </a>
                        <a href="<?php echo e(route('events.index')); ?>" class="nav-link <?php echo e(request()->routeIs('events*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F4C5;</span>
                            <span>Events</span>
                        </a>
                        <a href="<?php echo e(route('attendance.index')); ?>" class="nav-link <?php echo e(request()->routeIs('attendance*') && !request()->routeIs('attendance.create') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x2713;</span>
                            <span>Attendance</span>
                        </a>
                        <a href="<?php echo e(route('reports.index')); ?>" class="nav-link <?php echo e(request()->routeIs('reports*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F4CA;</span>
                            <span>Reports</span>
                        </a>
                        <a href="<?php echo e(route('audit-logs')); ?>" class="nav-link <?php echo e(request()->routeIs('audit-logs') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F50D;</span>
                            <span>Audit Logs</span>
                        </a>
                        <a href="<?php echo e(route('departments.index')); ?>" class="nav-link <?php echo e(request()->routeIs('departments*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F3EB;</span>
                            <span>Departments</span>
                        </a>
                        <a href="<?php echo e(route('subjects.index')); ?>" class="nav-link <?php echo e(request()->routeIs('subjects*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F4D6;</span>
                            <span>Subjects</span>
                        </a>
                        <a href="<?php echo e(route('enrollments.index')); ?>" class="nav-link <?php echo e(request()->routeIs('enrollments*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F393;</span>
                            <span>Enrollments</span>
                        </a>
                    </div>

                    <div class="nav-section">
                        <div class="nav-title">System</div>
                        <a href="<?php echo e(route('scanner')); ?>" class="nav-link <?php echo e(request()->routeIs('scanner*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F4F7;</span>
                            <span>Scanner</span>
                            <span class="nav-badge">New</span>
                        </a>
                        <a href="<?php echo e(route('admin.configuration')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.configuration*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x2699;&#xFE0F;</span>
                            <span>Configuration</span>
                            <span class="nav-badge">Admin</span>
                        </a>
                    </div>
                <?php endif; ?>

                
                <?php if(in_array('instructor', auth()->user()->roles ?? [])): ?>
                    <div class="nav-section">
                        <div class="nav-title">Teaching</div>
                        <a href="<?php echo e(route('records.index')); ?>" class="nav-link <?php echo e(request()->routeIs('records*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F465;</span>
                            <span>Students</span>
                        </a>
                        <a href="<?php echo e(route('events.index')); ?>" class="nav-link <?php echo e(request()->routeIs('events*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F4C5;</span>
                            <span>Events</span>
                        </a>
                        <a href="<?php echo e(route('attendance.index')); ?>" class="nav-link <?php echo e(request()->routeIs('attendance*') && !request()->routeIs('attendance.create') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x2713;</span>
                            <span>Attendance</span>
                        </a>
                        <a href="<?php echo e(route('reports.index')); ?>" class="nav-link <?php echo e(request()->routeIs('reports*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F4CA;</span>
                            <span>Reports</span>
                        </a>
                        <a href="<?php echo e(route('departments.index')); ?>" class="nav-link <?php echo e(request()->routeIs('departments*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F3EB;</span>
                            <span>Departments</span>
                        </a>
                        <a href="<?php echo e(route('subjects.index')); ?>" class="nav-link <?php echo e(request()->routeIs('subjects*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F4D6;</span>
                            <span>Subjects</span>
                        </a>
                        <a href="<?php echo e(route('enrollments.index')); ?>" class="nav-link <?php echo e(request()->routeIs('enrollments*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F393;</span>
                            <span>Enrollments</span>
                        </a>
                    </div>

                    <div class="nav-section">
                        <div class="nav-title">Tools</div>
                        <a href="<?php echo e(route('attendance.create')); ?>" class="nav-link <?php echo e(request()->routeIs('attendance.create') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x2713;</span>
                            <span>Mark Attendance</span>
                        </a>
                        <a href="<?php echo e(route('events.create')); ?>" class="nav-link <?php echo e(request()->routeIs('events.create') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x2795;</span>
                            <span>Schedule Class</span>
                        </a>
                        <a href="<?php echo e(route('scanner')); ?>" class="nav-link <?php echo e(request()->routeIs('scanner*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F4F7;</span>
                            <span>Scanner</span>
                            <span class="nav-badge">Quick</span>
                        </a>
                    </div>
                <?php endif; ?>

                
                <?php if(in_array('staff', auth()->user()->roles ?? [])): ?>
                    <div class="nav-section">
                        <div class="nav-title">Management</div>
                        <a href="<?php echo e(route('records.index')); ?>" class="nav-link <?php echo e(request()->routeIs('records*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F465;</span>
                            <span>Records</span>
                            <span class="nav-badge">Mgmt</span>
                        </a>
                        <a href="<?php echo e(route('events.index')); ?>" class="nav-link <?php echo e(request()->routeIs('events*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F4C5;</span>
                            <span>Events</span>
                        </a>
                        <a href="<?php echo e(route('attendance.index')); ?>" class="nav-link <?php echo e(request()->routeIs('attendance*') && !request()->routeIs('attendance.create') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x2713;</span>
                            <span>Attendance</span>
                        </a>
                        <a href="<?php echo e(route('reports.index')); ?>" class="nav-link <?php echo e(request()->routeIs('reports*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F4CA;</span>
                            <span>Reports</span>
                        </a>
                        <a href="<?php echo e(route('audit-logs')); ?>" class="nav-link <?php echo e(request()->routeIs('audit-logs') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F50D;</span>
                            <span>Audit Logs</span>
                        </a>
                        <a href="<?php echo e(route('departments.index')); ?>" class="nav-link <?php echo e(request()->routeIs('departments*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F3EB;</span>
                            <span>Departments</span>
                        </a>
                        <a href="<?php echo e(route('subjects.index')); ?>" class="nav-link <?php echo e(request()->routeIs('subjects*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F4D6;</span>
                            <span>Subjects</span>
                        </a>
                        <a href="<?php echo e(route('enrollments.index')); ?>" class="nav-link <?php echo e(request()->routeIs('enrollments*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F393;</span>
                            <span>Enrollments</span>
                        </a>
                    </div>

                    <div class="nav-section">
                        <div class="nav-title">System</div>
                        <a href="<?php echo e(route('scanner')); ?>" class="nav-link <?php echo e(request()->routeIs('scanner*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F4F7;</span>
                            <span>Scanner</span>
                            <span class="nav-badge">New</span>
                        </a>
                    </div>
                <?php endif; ?>

                
                <?php if(in_array('student', auth()->user()->roles ?? [])): ?>
                    <div class="nav-section">
                        <div class="nav-title">Student</div>
                        <a href="<?php echo e(route('events.index')); ?>" class="nav-link <?php echo e(request()->routeIs('events*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F4C5;</span>
                            <span>My Events</span>
                        </a>
                        <a href="<?php echo e(route('attendance.index')); ?>" class="nav-link <?php echo e(request()->routeIs('attendance*') && !request()->routeIs('attendance.create') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F4CA;</span>
                            <span>My Attendance</span>
                        </a>
                        <a href="<?php echo e(route('reports.index')); ?>" class="nav-link <?php echo e(request()->routeIs('reports*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F4C4;</span>
                            <span>Reports</span>
                        </a>
                    </div>
                <?php endif; ?>

                
                <?php if(count(array_intersect(['admin', 'instructor'], auth()->user()->roles ?? [])) > 1): ?>
                    <div class="nav-section">
                        <div class="nav-title">Quick Actions</div>
                        <a href="<?php echo e(route('attendance.create')); ?>" class="nav-link <?php echo e(request()->routeIs('attendance.create') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x2713;</span>
                            <span>Quick Attendance</span>
                        </a>
                        <a href="<?php echo e(route('events.create')); ?>" class="nav-link <?php echo e(request()->routeIs('events.create') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x2795;</span>
                            <span>Create Event</span>
                        </a>
                    </div>
                <?php endif; ?>

                
                <?php if(auth()->user()->is_superadmin && !session('impersonating_as')): ?>
                    <div class="nav-section">
                        <div class="nav-title">Superadmin</div>
                        <a href="<?php echo e(route('superadmin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('superadmin.dashboard') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F3E0;</span>
                            <span>SA Dashboard</span>
                        </a>
                        <a href="<?php echo e(route('superadmin.tenants.index')); ?>" class="nav-link <?php echo e(request()->routeIs('superadmin.tenants*') ? 'active' : ''); ?>">
                            <span class="nav-icon">&#x1F3E2;</span>
                            <span>Tenants</span>
                        </a>
                    </div>
                <?php endif; ?>
            </nav>

        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="header">
                <div class="header-left">
                    <button class="mobile-menu-toggle" id="mobileMenuToggle">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="3" y1="12" x2="21" y2="12"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <line x1="3" y1="18" x2="21" y2="18"/>
                        </svg>
                    </button>
                    <a href="<?php echo e(route('dashboard')); ?>" class="org-branding">
                        <?php if(!empty(optional(auth()->user()->tenant)->settings['logo_path'])): ?>
                            <img src="<?php echo e(asset(auth()->user()->tenant->settings['logo_path'])); ?>" style="height:32px;width:auto;object-fit:contain;border-radius:4px;flex-shrink:0;">
                        <?php elseif(config('branding.logo_icon_url')): ?>
                            <img src="<?php echo e(config('branding.logo_icon_url')); ?>" style="height:32px;width:auto;object-fit:contain;flex-shrink:0;">
                        <?php endif; ?>
                        <div class="org-info">
                            <div class="org-name"><?php echo e(auth()->check() && !empty(optional(auth()->user()->tenant)->settings['org_name']) ? auth()->user()->tenant->settings['org_name'] : config('branding.app_name')); ?></div>
                            <div class="org-tagline"><?php echo e(auth()->check() && !empty(optional(auth()->user()->tenant)->settings['org_tagline']) ? auth()->user()->tenant->settings['org_tagline'] : config('branding.tagline')); ?></div>
                        </div>
                    </a>
                </div>
                <div class="header-right">
                    <?php if(session('impersonating_as')): ?>
                        <div style="display:flex;align-items:center;gap:8px;background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.3);border-radius:8px;padding:4px 10px;margin-right:8px;font-size:0.75rem;color:var(--warning);font-weight:600;">
                            <span>&#x26A0; Impersonating</span>
                            <form method="POST" action="<?php echo e(route('superadmin.stop-impersonating')); ?>" style="display:inline;margin:0;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" style="background:none;border:none;color:var(--warning);font-size:0.75rem;font-weight:700;cursor:pointer;padding:0;text-decoration:underline;">Stop</button>
                            </form>
                        </div>
                    <?php endif; ?>
                    <div class="user-menu">
                        <?php echo $__env->make('layouts.notification-toast-stack', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php if (isset($component)) { $__componentOriginal7cfd8f8baef738949d4b6a5e8528bcb4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7cfd8f8baef738949d4b6a5e8528bcb4 = $attributes; } ?>
<?php $component = App\View\Components\Avatar::resolve(['user' => auth()->user(),'size' => 32] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Avatar::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7cfd8f8baef738949d4b6a5e8528bcb4)): ?>
<?php $attributes = $__attributesOriginal7cfd8f8baef738949d4b6a5e8528bcb4; ?>
<?php unset($__attributesOriginal7cfd8f8baef738949d4b6a5e8528bcb4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7cfd8f8baef738949d4b6a5e8528bcb4)): ?>
<?php $component = $__componentOriginal7cfd8f8baef738949d4b6a5e8528bcb4; ?>
<?php unset($__componentOriginal7cfd8f8baef738949d4b6a5e8528bcb4); ?>
<?php endif; ?>
                        <div class="user-info">
                            <div class="user-name"><?php echo e(auth()->user()->name); ?></div>
                            <div class="user-role"><?php echo e(ucfirst(implode(', ', auth()->user()->roles ?? []))); ?></div>
                        </div>
                        <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-ghost btn-sm">Profile</a>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline;margin:0;" data-confirm="Are you sure you want to log out?">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-ghost btn-sm">Logout</button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="content">
                <?php if(session('success')): ?>
                    <div data-success="<?php echo e(session('success')); ?>"></div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <div data-error="<?php echo e(session('error')); ?>"></div>
                <?php endif; ?>
                <?php if(session('warning')): ?>
                    <div data-warning="<?php echo e(session('warning')); ?>"></div>
                <?php endif; ?>
                <?php echo $__env->yieldPushContent('page-hint'); ?>
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>

    <!-- Modal System -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal">
            <div class="modal-header">
                <h2 class="modal-title" id="modalTitle">Modal Title</h2>
                <button class="modal-close" id="modalClose">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body" id="modalBody">
                Modal content goes here
            </div>
            <div class="modal-footer" id="modalFooter">
                <button class="btn btn-secondary" id="modalCancel">Cancel</button>
                <button class="btn btn-primary" id="modalConfirm">Confirm</button>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>window._tenantId = <?php echo e(auth()->user()->tenant_id ?? 0); ?>;</script>
    <script>
        // Modal System
        class ModalSystem {
            constructor() {
                this.overlay = document.getElementById('modalOverlay');
                this.title = document.getElementById('modalTitle');
                this.body = document.getElementById('modalBody');
                this.footer = document.getElementById('modalFooter');
                this.closeBtn = document.getElementById('modalClose');
                this.cancelBtn = document.getElementById('modalCancel');
                this.confirmBtn = document.getElementById('modalConfirm');
                
                this.currentResolve = null;
                this.currentReject = null;
                
                this.init();
            }
            
            init() {
                this.closeBtn.addEventListener('click', () => {
                    if (this.currentResolve) this.currentResolve(false);
                    this.close();
                });
                this.cancelBtn.addEventListener('click', () => {
                    if (this.currentResolve) this.currentResolve(false);
                    this.close();
                });
                this.overlay.addEventListener('click', (e) => {
                    if (e.target === this.overlay) {
                        if (this.currentResolve) this.currentResolve(false);
                        this.close();
                    }
                });
                
                // Handle escape key
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && this.overlay.classList.contains('active')) {
                        if (this.currentResolve) this.currentResolve(false);
                        this.close();
                    }
                });
            }
            
            show(options = {}) {
                return new Promise((resolve, reject) => {
                    this.currentResolve = resolve;
                    this.currentReject = reject;
                    
                    this.title.textContent = options.title || 'Confirm';
                    this.body.innerHTML = options.message || 'Are you sure?';
                    
                    if (options.type === 'confirm') {
                        this.footer.style.display = 'flex';
                        this.confirmBtn.textContent = options.confirmText || 'Confirm';
                        this.confirmBtn.onclick = () => {
                            const res = this.currentResolve;
                            this.close();
                            if (res) res(true);
                        };
                        this.cancelBtn.onclick = () => {
                            const res = this.currentResolve;
                            this.close();
                            if (res) res(false);
                        };
                    } else if (options.type === 'alert') {
                        this.footer.style.display = 'flex';
                        this.cancelBtn.style.display = 'none';
                        this.confirmBtn.textContent = 'OK';
                        this.confirmBtn.onclick = () => {
                            const res = this.currentResolve;
                            this.close();
                            if (res) res(true);
                        };
                    } else {
                        this.footer.style.display = 'none';
                    }
                    
                    this.overlay.classList.add('active');
                    document.body.style.overflow = 'hidden';
                });
            }
            
            close() {
                this.overlay.classList.remove('active');
                document.body.style.overflow = '';
                this.currentResolve = null;
                this.currentReject = null;
            }
        }
        
        // Toast System
        class ToastSystem {
            constructor() {
                this.container = document.getElementById('toastContainer');
            }
            
            show(message, type = 'info', options = {}) {
                const toast = document.createElement('div');
                toast.className = `toast ${type}`;
                
                const icons = {
                    success: '&#x2713;',
                    error: '&#x2715;',
                    warning: '&#x26A0;',
                    info: '&#x2139;'
                };
                
                toast.innerHTML = `
                    <div class="toast-icon">${icons[type] || icons.info}</div>
                    <div class="toast-content">
                        ${options.title ? `<div class="toast-title">${options.title}</div>` : ''}
                        <div class="toast-message">${message}</div>
                    </div>
                    <button class="toast-close">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="4" y1="4" x2="12" y2="12"/>
                            <line x1="12" y1="4" x2="4" y2="12"/>
                        </svg>
                    </button>
                `;
                
                const closeBtn = toast.querySelector('.toast-close');
                closeBtn.addEventListener('click', () => this.remove(toast));
                
                this.container.appendChild(toast);
                
                // Trigger animation
                setTimeout(() => toast.classList.add('show'), 10);
                
                // Auto remove
                const duration = options.duration || 5000;
                setTimeout(() => this.remove(toast), duration);
                
                return toast;
            }
            
            remove(toast) {
                toast.classList.remove('show');
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 300);
            }
        }
        
        // Mobile Menu
        class MobileMenu {
            constructor() {
                this.toggle = document.getElementById('mobileMenuToggle');
                this.sidebar = document.getElementById('sidebar');
                this.init();
            }
            
            init() {
                this.toggle.addEventListener('click', () => this.toggleMenu());
                
                // Close menu when clicking outside
                document.addEventListener('click', (e) => {
                    if (window.innerWidth <= 768) {
                        if (!this.sidebar.contains(e.target) && !this.toggle.contains(e.target)) {
                            this.closeMenu();
                        }
                    }
                });
                
                // Handle window resize
                window.addEventListener('resize', () => {
                    if (window.innerWidth > 768) {
                        this.closeMenu();
                    }
                });
            }
            
            toggleMenu() {
                this.sidebar.classList.toggle('active');
            }
            
            closeMenu() {
                this.sidebar.classList.remove('active');
            }
        }
        
        // Initialize systems
        const modal = new ModalSystem();
        const toast = new ToastSystem();
        const mobileMenu = new MobileMenu();
        
        // Global functions for easy access
        window.modal = modal;
        window.toast = toast;
        
        // Handle flash messages
        document.addEventListener('DOMContentLoaded', () => {
            // Convert any existing alerts to toasts
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const message = alert.textContent.trim();
                const type = alert.classList.contains('alert-success') ? 'success' :
                           alert.classList.contains('alert-error') || alert.classList.contains('alert-danger') ? 'error' :
                           alert.classList.contains('alert-warning') ? 'warning' : 'info';
                
                toast.show(message, type);
                alert.remove();
            });
            
            // Handle success messages from redirects
            const successMessages = document.querySelectorAll('[data-success]');
            successMessages.forEach(elem => {
                toast.show(elem.dataset.success, 'success');
                elem.remove();
            });
            
            // Handle error messages
            const errorMessages = document.querySelectorAll('[data-error]');
            errorMessages.forEach(elem => {
                toast.show(elem.dataset.error, 'error');
                elem.remove();
            });
            
            // Handle warning messages
            const warningMessages = document.querySelectorAll('[data-warning]');
            warningMessages.forEach(elem => {
                toast.show(elem.dataset.warning, 'warning');
                elem.remove();
            });
        });
        
        // Form submission handlers
        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (form.dataset.confirm) {
                e.preventDefault();
                const isLogout = form.action && form.action.includes('logout');
                modal.show({
                    title: isLogout ? 'Log Out' : 'Confirm Action',
                    message: form.dataset.confirm,
                    type: 'confirm',
                    confirmText: isLogout ? 'Log Out' : 'Continue'
                }).then(confirmed => {
                    if (confirmed) {
                        form.submit();
                    }
                });
            }
        });
        
        // Delete confirmation
        document.addEventListener('click', (e) => {
            if (e.target.matches('[data-delete]') || e.target.closest('[data-delete]')) {
                e.preventDefault();
                const elem = e.target.matches('[data-delete]') ? e.target : e.target.closest('[data-delete]');
                const message = elem.dataset.delete || 'Are you sure you want to delete this item?';
                
                modal.show({
                    title: 'Delete Confirmation',
                    message: message,
                    type: 'confirm',
                    confirmText: 'Delete'
                }).then(confirmed => {
                    if (confirmed) {
                        if (elem.tagName === 'A') {
                            window.location.href = elem.href;
                        } else if (elem.tagName === 'BUTTON') {
                            elem.form.submit();
                        }
                    }
                });
            }
        });
    </script>
    <style>
    .select2-container--default .select2-selection--single{height:44px;border:1.5px solid var(--border);border-radius:8px;background:var(--surface);display:flex;align-items:center;}
    .select2-container--default .select2-selection--single .select2-selection__rendered{line-height:44px;padding-left:14px;font-size:0.875rem;color:var(--text-primary);}
    .select2-container--default .select2-selection--single .select2-selection__arrow{height:44px;right:10px;}
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single{border-color:var(--accent);box-shadow:0 0 0 3px color-mix(in srgb,var(--accent) 15%,transparent);outline:none;}
    .select2-dropdown{border:1.5px solid var(--border);border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,0.1);font-size:0.875rem;}
    .select2-container--default .select2-search--dropdown .select2-search__field{border:1px solid var(--border);border-radius:6px;padding:8px 12px;font-size:0.875rem;font-family:inherit;}
    .select2-container--default .select2-results__option--highlighted[aria-selected]{background-color:var(--accent);}
    .select2-container--default .select2-results__option[aria-selected=true]{background-color:rgba(59,130,246,0.08);color:var(--text-primary);}
    .select2-results__option{padding:9px 14px;}
    .select2-container{width:100% !important;}
    .select2-container--default .select2-selection--single .select2-selection__placeholder{color:var(--text-muted);}
    </style>
    <style>
    .col-toggle-wrap{position:relative;display:inline-block;}
    .col-toggle-dropdown{position:fixed;background:var(--surface);border:1px solid var(--border);border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,0.12);min-width:180px;max-height:320px;overflow-y:auto;z-index:9000;padding:6px 0;display:none;}
    .col-toggle-dropdown.open{display:block;}
    .col-toggle-item{display:flex;align-items:center;gap:8px;padding:7px 14px;font-size:0.8rem;color:var(--text-primary);cursor:pointer;user-select:none;white-space:nowrap;}
    .col-toggle-item:hover{background:var(--background);}
    .col-toggle-item input{accent-color:var(--accent);width:14px;height:14px;cursor:pointer;flex-shrink:0;}
    </style>
    <script>
    window.initDynamicColumns = function(tableSlug, categories, opts) {
        opts = opts || {};
        var defaultCols = opts.defaultCols || [];
        var lsKey = 'REC_' + (window._tenantId || 0) + '_' + tableSlug + '_cols';
        var lsOk = false;
        try { localStorage.setItem('__t','1'); localStorage.removeItem('__t'); lsOk = true; } catch(e) {}
        var saved = {};
        if (lsOk) { try { saved = JSON.parse(localStorage.getItem(lsKey) || '{}'); } catch(e) {} }

        // Collect all column keys from the table
        var allCols = [];
        document.querySelectorAll('[data-col]').forEach(function(el) {
            var k = el.dataset.col;
            if (k && allCols.indexOf(k) === -1) allCols.push(k);
        });
        if (categories) {
            categories.forEach(function(c) {
                if (c.name && allCols.indexOf(c.name) === -1) allCols.push(c.name);
            });
        }
        document.querySelectorAll('[data-dyn-field]').forEach(function(el) {
            var k = el.dataset.dynField;
            if (k && allCols.indexOf(k) === -1) allCols.push(k);
        });

        // Labels map
        var labels = {};
        document.querySelectorAll('th[data-col]').forEach(function(th) {
            labels[th.dataset.col] = th.textContent.trim() || th.dataset.col;
        });
        document.querySelectorAll('th[data-dyn-field]').forEach(function(th) {
            labels[th.dataset.dynField] = th.textContent.trim() || th.dataset.dynField;
        });

        function isVisible(col) {
            if (col in saved) return !!saved[col];
            return defaultCols.length ? defaultCols.indexOf(col) !== -1 : true;
        }

        function applyVisibility(col, visible) {
            document.querySelectorAll('[data-col="'+col+'"],[data-dyn-field="'+col+'"]').forEach(function(el) {
                el.style.display = visible ? '' : 'none';
            });
        }

        // Apply saved/default visibility
        allCols.forEach(function(col) {
            applyVisibility(col, isVisible(col));
        });

        // Build dropdown for each toggle button on this table
        document.querySelectorAll('.col-toggle-btn[data-table="'+tableSlug+'"]').forEach(function(btn) {
            var dropdown = btn.parentElement.querySelector('.col-toggle-dropdown[data-table="'+tableSlug+'"]');
            if (!dropdown) return;

            // Populate dropdown items (skip 'actions' column)
            dropdown.innerHTML = '';
            allCols.filter(function(c){ return c !== 'actions'; }).forEach(function(col) {
                var item = document.createElement('label');
                item.className = 'col-toggle-item';
                var cb = document.createElement('input');
                cb.type = 'checkbox';
                cb.checked = isVisible(col);
                cb.addEventListener('change', function() {
                    saved[col] = cb.checked;
                    if (lsOk) localStorage.setItem(lsKey, JSON.stringify(saved));
                    applyVisibility(col, cb.checked);
                });
                var span = document.createElement('span');
                span.textContent = labels[col] || col.replace(/_/g,' ');
                item.appendChild(cb);
                item.appendChild(span);
                dropdown.appendChild(item);
            });

            // Toggle open/close
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                var isOpen = dropdown.classList.contains('open');
                // Close all others first
                document.querySelectorAll('.col-toggle-dropdown.open').forEach(function(d) {
                    d.classList.remove('open');
                    var b = d.parentElement.querySelector('.col-toggle-btn');
                    if (b) b.setAttribute('aria-expanded','false');
                });
                if (!isOpen) {
                    var rect = btn.getBoundingClientRect();
                    dropdown.style.top  = (rect.bottom + 4) + 'px';
                    dropdown.style.left = (rect.right - 180) + 'px';
                    dropdown.classList.add('open');
                    btn.setAttribute('aria-expanded', 'true');
                }
            });
        });

        // Close on outside click
        document.addEventListener('click', function() {
            document.querySelectorAll('.col-toggle-dropdown.open').forEach(function(d) {
                d.classList.remove('open');
                var b = d.parentElement.querySelector('.col-toggle-btn');
                if (b) b.setAttribute('aria-expanded','false');
            });
        });

        return Promise.resolve();
    };
    </script>
    <?php echo $__env->yieldPushContent('select2'); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>


<?php /**PATH C:\xampp\www\RECAP\resources\views/layouts/app.blade.php ENDPATH**/ ?>