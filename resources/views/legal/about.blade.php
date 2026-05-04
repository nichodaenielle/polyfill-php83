<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico">
    <title>About | {{ config('branding.app_name') }}</title>
    <style>
        :root {
            --blue:    #004aad;
            --blue-lt: #1a6fd4;
            --accent:  #3b82f6;
            --dark:    #0f172a;
            --mid:     #1e293b;
            --text:    #0f172a;
            --muted:   #64748b;
            --border:  #e2e8f0;
            --bg:      #f8fafc;
            --white:   #ffffff;
            --radius:  12px;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; background:var(--bg); color:var(--text); line-height:1.7; }
        a { color:var(--blue); text-decoration:none; }
        a:hover { text-decoration:underline; }

        /* ── Top bar ── */
        .topbar {
            background:var(--white); border-bottom:1px solid var(--border);
            padding:14px 32px; display:flex; align-items:center; justify-content:space-between;
            position:sticky; top:0; z-index:100;
        }
        .topbar-brand { display:flex; align-items:center; gap:10px; font-weight:800; font-size:1.1rem; color:var(--dark); }
        .topbar-brand .icon { width:34px; height:34px; background:var(--blue); border-radius:8px; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:800; font-size:1rem; flex-shrink:0; }
        .topbar-nav { display:flex; align-items:center; gap:8px; }
        .topbar-nav a { font-size:0.875rem; color:var(--muted); padding:7px 14px; border-radius:8px; transition:background 0.15s,color 0.15s; }
        .topbar-nav a:hover { background:#f1f5f9; color:var(--dark); text-decoration:none; }
        .topbar-nav .btn-login { background:var(--blue); color:#fff; font-weight:600; }
        .topbar-nav .btn-login:hover { background:var(--blue-lt); }

        /* ── Hero ── */
        .hero {
            background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 60%,#004aad 100%);
            color:#fff; padding:96px 32px 80px; text-align:center;
        }
        .hero-badge {
            display:inline-flex; align-items:center; gap:8px;
            background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.2);
            border-radius:9999px; padding:6px 16px; font-size:0.8rem; font-weight:600;
            letter-spacing:0.05em; text-transform:uppercase; margin-bottom:28px;
        }
        .hero h1 { font-size:clamp(2.2rem,5vw,3.5rem); font-weight:800; letter-spacing:-0.03em; line-height:1.15; margin-bottom:20px; }
        .hero h1 span { color:#60a5fa; }
        .hero p { font-size:1.125rem; color:rgba(255,255,255,0.75); max-width:640px; margin:0 auto 36px; line-height:1.8; }
        .hero-actions { display:flex; gap:12px; justify-content:center; flex-wrap:wrap; }
        .btn { display:inline-flex; align-items:center; gap:8px; padding:13px 26px; border-radius:10px; font-weight:600; font-size:0.9375rem; transition:all 0.2s; cursor:pointer; border:none; }
        .btn-white { background:#fff; color:var(--blue); }
        .btn-white:hover { background:#f0f7ff; text-decoration:none; }
        .btn-outline { background:transparent; color:#fff; border:1.5px solid rgba(255,255,255,0.4); }
        .btn-outline:hover { background:rgba(255,255,255,0.1); text-decoration:none; }

        /* ── Section wrapper ── */
        .section { padding:72px 32px; }
        .section-inner { max-width:1100px; margin:0 auto; }
        .section-label { font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.1em; color:var(--blue); margin-bottom:10px; }
        .section-title { font-size:clamp(1.5rem,3vw,2.25rem); font-weight:800; letter-spacing:-0.02em; margin-bottom:14px; }
        .section-sub { font-size:1rem; color:var(--muted); max-width:600px; line-height:1.8; }
        .section-alt { background:var(--white); }

        /* ── Stats strip ── */
        .stats-strip { background:var(--blue); color:#fff; padding:48px 32px; }
        .stats-grid { max-width:1100px; margin:0 auto; display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:32px; text-align:center; }
        .stat-num { font-size:2.5rem; font-weight:800; line-height:1; }
        .stat-lbl { font-size:0.875rem; opacity:0.75; margin-top:6px; }

        /* ── Feature grid ── */
        .feature-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:24px; margin-top:48px; }
        .feature-card {
            background:var(--white); border:1px solid var(--border); border-radius:var(--radius);
            padding:28px; transition:box-shadow 0.2s,transform 0.2s;
        }
        .feature-card:hover { box-shadow:0 8px 32px rgba(0,0,0,0.08); transform:translateY(-2px); }
        .feature-icon { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.4rem; margin-bottom:16px; }
        .feature-icon.blue   { background:rgba(0,74,173,0.1); }
        .feature-icon.green  { background:rgba(16,185,129,0.1); }
        .feature-icon.orange { background:rgba(245,158,11,0.1); }
        .feature-icon.purple { background:rgba(124,58,237,0.1); }
        .feature-icon.red    { background:rgba(239,68,68,0.1); }
        .feature-icon.teal   { background:rgba(20,184,166,0.1); }
        .feature-icon.indigo { background:rgba(99,102,241,0.1); }
        .feature-icon.pink   { background:rgba(236,72,153,0.1); }
        .feature-title { font-size:1rem; font-weight:700; margin-bottom:8px; }
        .feature-desc { font-size:0.875rem; color:var(--muted); line-height:1.7; }
        .feature-list { margin-top:10px; padding-left:16px; }
        .feature-list li { font-size:0.8125rem; color:var(--muted); margin-bottom:4px; }

        /* ── Role table ── */
        .role-table-wrap { overflow-x:auto; margin-top:40px; }
        .role-table { width:100%; border-collapse:collapse; font-size:0.875rem; }
        .role-table th { background:var(--dark); color:#fff; padding:12px 16px; text-align:left; font-weight:600; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.05em; }
        .role-table th:first-child { border-radius:10px 0 0 0; }
        .role-table th:last-child  { border-radius:0 10px 0 0; }
        .role-table td { padding:13px 16px; border-bottom:1px solid var(--border); vertical-align:middle; }
        .role-table tr:last-child td { border-bottom:none; }
        .role-table tr:hover td { background:#f8fafc; }
        .check { color:#10b981; font-size:1rem; }
        .cross { color:#cbd5e1; font-size:1rem; }
        .role-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 10px; border-radius:9999px; font-size:0.75rem; font-weight:600; }
        .role-admin   { background:rgba(0,74,173,0.1);   color:#004aad; }
        .role-staff   { background:rgba(16,185,129,0.1); color:#059669; }
        .role-teacher { background:rgba(245,158,11,0.1); color:#d97706; }
        .role-student { background:rgba(124,58,237,0.1); color:#7c3aed; }

        /* ── Tech stack ── */
        .tech-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:16px; margin-top:40px; }
        .tech-card { background:var(--bg); border:1px solid var(--border); border-radius:var(--radius); padding:20px 16px; text-align:center; }
        .tech-card .tech-icon { font-size:2rem; margin-bottom:8px; }
        .tech-card .tech-name { font-weight:700; font-size:0.9rem; }
        .tech-card .tech-ver  { font-size:0.75rem; color:var(--muted); margin-top:2px; }

        /* ── Developer card ── */
        .dev-section { background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%); color:#fff; padding:72px 32px; }
        .dev-inner { max-width:800px; margin:0 auto; display:flex; gap:48px; align-items:center; flex-wrap:wrap; }
        .dev-avatar {
            width:120px; height:120px; border-radius:50%; flex-shrink:0;
            background:linear-gradient(135deg,#004aad,#60a5fa);
            display:flex; align-items:center; justify-content:center;
            font-size:2.5rem; font-weight:800; color:#fff;
            border:4px solid rgba(255,255,255,0.2);
        }
        .dev-info { flex:1; min-width:260px; }
        .dev-label { font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:0.1em; color:#60a5fa; margin-bottom:8px; }
        .dev-name  { font-size:1.75rem; font-weight:800; letter-spacing:-0.02em; margin-bottom:6px; }
        .dev-title { font-size:0.9375rem; color:rgba(255,255,255,0.65); margin-bottom:16px; }
        .dev-desc  { font-size:0.875rem; color:rgba(255,255,255,0.6); line-height:1.8; }
        .dev-tags  { display:flex; flex-wrap:wrap; gap:8px; margin-top:16px; }
        .dev-tag   { background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.15); border-radius:9999px; padding:4px 12px; font-size:0.75rem; color:rgba(255,255,255,0.8); }

        /* ── Footer ── */
        .footer { background:var(--dark); color:rgba(255,255,255,0.5); padding:32px; text-align:center; font-size:0.8125rem; }
        .footer a { color:rgba(255,255,255,0.6); }
        .footer a:hover { color:#fff; }
        .footer-links { display:flex; gap:20px; justify-content:center; margin-bottom:12px; flex-wrap:wrap; }

        @media(max-width:640px) {
            .topbar { padding:12px 16px; }
            .topbar-nav a:not(.btn-login) { display:none; }
            .hero { padding:64px 20px 56px; }
            .section { padding:48px 20px; }
            .dev-inner { flex-direction:column; text-align:center; }
            .dev-tags { justify-content:center; }
        }
    </style>
</head>
<body>

{{-- Top bar --}}
<nav class="topbar">
    <div class="topbar-brand">
        <div class="icon">R</div>
        {{ config('branding.app_name') }}
    </div>
    <div class="topbar-nav">
        <a href="{{ route('terms') }}">Terms</a>
        <a href="{{ route('privacy') }}">Privacy</a>
        @auth
            <a href="{{ route('dashboard') }}" class="btn-login">Dashboard →</a>
        @else
            <a href="{{ route('login') }}" class="btn-login">Sign In →</a>
        @endauth
    </div>
</nav>

{{-- Hero --}}
<section class="hero">
    <div class="hero-badge">📋 SaaS · Multi-Tenant · PHP Laravel</div>
    <h1>{{ config('branding.app_name') }}<br><span>Records &amp; Attendance</span><br>Management System</h1>
    <p>
        A comprehensive web platform for educational institutions and organizations to manage
        records, track attendance via QR &amp; barcode scanning, and plan events — all in one place.
    </p>
    <div class="hero-actions">
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-white">Go to Dashboard →</a>
        @else
            <a href="{{ route('register') }}" class="btn btn-white">Register Your Organization →</a>
            <a href="{{ route('login') }}" class="btn btn-outline">Sign In</a>
        @endauth
    </div>
</section>

{{-- Stats --}}
<div class="stats-strip">
    <div class="stats-grid">
        <div><div class="stat-num">4</div><div class="stat-lbl">User Roles</div></div>
        <div><div class="stat-num">8</div><div class="stat-lbl">Core Modules</div></div>
        <div><div class="stat-num">∞</div><div class="stat-lbl">Organizations Supported</div></div>
        <div><div class="stat-num">100%</div><div class="stat-lbl">Tenant Isolated</div></div>
        <div><div class="stat-num">CSV</div><div class="stat-lbl">Export Format</div></div>
    </div>
</div>

{{-- Core Features --}}
<section class="section">
    <div class="section-inner">
        <div class="section-label">Core Features</div>
        <h2 class="section-title">Everything your organization needs</h2>
        <p class="section-sub">
            {{ config('branding.app_name') }} covers the full lifecycle of attendance management —
            from onboarding your organization to exporting detailed reports.
        </p>

        <div class="feature-grid">

            <div class="feature-card">
                <div class="feature-icon blue">👥</div>
                <div class="feature-title">Record Management</div>
                <div class="feature-desc">
                    Full CRUD for person and entity records with advanced search, filtering, and pagination.
                    Each record carries a unique ID number synced to both QR code and barcode fields.
                </div>
                <ul class="feature-list">
                    <li>Create, edit, delete records per organization</li>
                    <li>Unique ID number per tenant (QR + barcode sync)</li>
                    <li>Search by name, type, or ID number</li>
                    <li>Per-page selector (10 / 20 / 50 / 100)</li>
                    <li>Role-based visibility (teacher read-only)</li>
                </ul>
            </div>

            <div class="feature-card">
                <div class="feature-icon green">📷</div>
                <div class="feature-title">QR &amp; Barcode Scanner</div>
                <div class="feature-desc">
                    Dedicated scanner page with live camera feed, manual input fallback, and
                    two attendance modes. Session state is persisted per event across page reloads.
                </div>
                <ul class="feature-list">
                    <li>BarcodeDetector API + jsQR fallback (Firefox/Safari)</li>
                    <li>Single scan mode — one scan marks present</li>
                    <li>Time In / Time Out mode — two-scan flow</li>
                    <li>Manual ID number lookup</li>
                    <li>Per-event session counters (scanned / marked)</li>
                    <li>Camera flip (front / rear)</li>
                </ul>
            </div>

            <div class="feature-card">
                <div class="feature-icon orange">📅</div>
                <div class="feature-title">Event Management</div>
                <div class="feature-desc">
                    Create and manage events with full lifecycle status tracking.
                    Each event can be linked to a department, subject, and teacher for academic hierarchy support.
                </div>
                <ul class="feature-list">
                    <li>Status: Active, Upcoming, Completed, Inactive</li>
                    <li>Attendance mode per event (single / time in-out)</li>
                    <li>Department → Subject → Teacher hierarchy</li>
                    <li>Start &amp; end date/time with validation</li>
                    <li>Admin-only create/edit/delete</li>
                </ul>
            </div>

            <div class="feature-card">
                <div class="feature-icon teal">✓</div>
                <div class="feature-title">Attendance Tracking</div>
                <div class="feature-desc">
                    Mark attendance manually or via scanner. Duplicate prevention per event per day.
                    Full time-in and time-out recording with status badges.
                </div>
                <ul class="feature-list">
                    <li>Status: Present, Late, Absent</li>
                    <li>Time-in and time-out timestamps</li>
                    <li>Duplicate prevention per person + event + day</li>
                    <li>Filter by event, status, or person name</li>
                    <li>Admin-only edit and delete</li>
                </ul>
            </div>

            <div class="feature-card">
                <div class="feature-icon purple">📊</div>
                <div class="feature-title">Reports &amp; Export</div>
                <div class="feature-desc">
                    Generate attendance, event, and record reports with flexible filters.
                    Export any report as a CSV file for use in Excel or Google Sheets.
                </div>
                <ul class="feature-list">
                    <li>Report types: Attendance, Event, Record</li>
                    <li>Filter by event, status, date range, record type</li>
                    <li>CSV export with timestamped filename</li>
                    <li>Report history stored per organization</li>
                    <li>Admin and staff access only</li>
                </ul>
            </div>

            <div class="feature-card">
                <div class="feature-icon indigo">⚙️</div>
                <div class="feature-title">Dynamic Custom Fields</div>
                <div class="feature-desc">
                    Admins can define custom fields per record category (student, staff, general)
                    using an EAV pattern. Fields are ordered, typed, and can be deactivated without data loss.
                </div>
                <ul class="feature-list">
                    <li>Field types: text, email, number, date, select, checkbox, textarea, file</li>
                    <li>Per-category: student / staff / general</li>
                    <li>Drag-to-reorder sort order</li>
                    <li>Deactivate instead of delete (preserves data)</li>
                    <li>Required / optional toggle</li>
                </ul>
            </div>

            <div class="feature-card">
                <div class="feature-icon red">🔍</div>
                <div class="feature-title">Audit Logging</div>
                <div class="feature-desc">
                    Every create, update, and delete action is logged with old and new values,
                    the acting user, IP address, and timestamp. Filterable by action type and table.
                </div>
                <ul class="feature-list">
                    <li>Logs: create / update / delete</li>
                    <li>Old values and new values (JSON diff)</li>
                    <li>User name, IP address, timestamp</li>
                    <li>Filter by action type and table name</li>
                    <li>Admin and staff access</li>
                </ul>
            </div>

            <div class="feature-card">
                <div class="feature-icon pink">🏢</div>
                <div class="feature-title">Multi-Tenant SaaS</div>
                <div class="feature-desc">
                    Each organization is fully isolated by tenant ID. A superadmin panel manages
                    all organizations, approvals, and can impersonate any tenant admin for support.
                </div>
                <ul class="feature-list">
                    <li>Tenant isolation via <code>tenant_id</code> on every table</li>
                    <li>Self-service registration with email verification</li>
                    <li>Superadmin approval flow (auto or manual)</li>
                    <li>Suspend / activate / impersonate tenants</li>
                    <li>Custom branding per tenant (logo, color, tagline)</li>
                </ul>
            </div>

        </div>
    </div>
</section>

{{-- Role Matrix --}}
<section class="section section-alt">
    <div class="section-inner">
        <div class="section-label">Access Control</div>
        <h2 class="section-title">Role-Based Permissions</h2>
        <p class="section-sub">
            Four roles with distinct access levels enforced at both the route and UI layer.
            Roles are stored as a JSON array — a user can hold multiple roles simultaneously.
        </p>

        <div class="role-table-wrap">
            <table class="role-table">
                <thead>
                    <tr>
                        <th>Feature</th>
                        <th><span class="role-badge role-admin">Admin</span></th>
                        <th><span class="role-badge role-staff">Staff</span></th>
                        <th><span class="role-badge role-teacher">Teacher</span></th>
                        <th><span class="role-badge role-student">Student</span></th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>View Records</td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="cross">—</span></td></tr>
                    <tr><td>Create / Edit / Delete Records</td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td></tr>
                    <tr><td>View Events</td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td></tr>
                    <tr><td>Create / Edit / Delete Events</td><td><span class="check">✓</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td></tr>
                    <tr><td>Mark Attendance</td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="cross">—</span></td></tr>
                    <tr><td>Edit / Delete Attendance</td><td><span class="check">✓</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td></tr>
                    <tr><td>View Attendance</td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td></tr>
                    <tr><td>Generate Reports</td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td></tr>
                    <tr><td>View Reports</td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td></tr>
                    <tr><td>Export CSV</td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td></tr>
                    <tr><td>Use Scanner</td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="cross">—</span></td></tr>
                    <tr><td>Manage Users</td><td><span class="check">✓</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td></tr>
                    <tr><td>Invite Users</td><td><span class="check">✓</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td></tr>
                    <tr><td>Configuration &amp; Dynamic Fields</td><td><span class="check">✓</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td></tr>
                    <tr><td>View Audit Logs</td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td></tr>
                    <tr><td>Manage Departments &amp; Subjects</td><td><span class="check">✓</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td><td><span class="cross">—</span></td></tr>
                    <tr><td>Edit Own Profile</td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td><td><span class="check">✓</span></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- Tech Stack --}}
<section class="section">
    <div class="section-inner">
        <div class="section-label">Technology</div>
        <h2 class="section-title">Built with modern, proven tools</h2>
        <p class="section-sub">
            No unnecessary complexity — a clean PHP Laravel stack with MySQL, pure Blade templates,
            and zero frontend build pipeline.
        </p>
        <div class="tech-grid">
            <div class="tech-card"><div class="tech-icon">🐘</div><div class="tech-name">PHP</div><div class="tech-ver">8.2+</div></div>
            <div class="tech-card"><div class="tech-icon">🔴</div><div class="tech-name">Laravel</div><div class="tech-ver">12.x</div></div>
            <div class="tech-card"><div class="tech-icon">🐬</div><div class="tech-name">MySQL</div><div class="tech-ver">5.7 / 8.0+</div></div>
            <div class="tech-card"><div class="tech-icon">🎨</div><div class="tech-name">Blade</div><div class="tech-ver">Pure templates</div></div>
            <div class="tech-card"><div class="tech-icon">🔍</div><div class="tech-name">Select2</div><div class="tech-ver">4.1.0-rc.0</div></div>
            <div class="tech-card"><div class="tech-icon">📷</div><div class="tech-name">jsQR</div><div class="tech-ver">1.4.0</div></div>
            <div class="tech-card"><div class="tech-icon">🔒</div><div class="tech-name">CSRF + RBAC</div><div class="tech-ver">Built-in</div></div>
            <div class="tech-card"><div class="tech-icon">📦</div><div class="tech-name">No npm / Vite</div><div class="tech-ver">Zero build step</div></div>
        </div>
    </div>
</section>

{{-- Security --}}
<section class="section section-alt">
    <div class="section-inner">
        <div class="section-label">Security</div>
        <h2 class="section-title">Security by design</h2>
        <p class="section-sub">Security is enforced at every layer — from route middleware to database queries.</p>
        <div class="feature-grid" style="margin-top:40px;">
            <div class="feature-card">
                <div class="feature-icon blue">🛡️</div>
                <div class="feature-title">CSRF Protection</div>
                <div class="feature-desc">Every form submission is protected by Laravel's built-in CSRF token verification. All state-changing routes require a valid token.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon green">🔐</div>
                <div class="feature-title">Role Middleware</div>
                <div class="feature-desc">Routes are protected at the middleware level — not just hidden in the UI. Unauthorized direct URL access returns a 403 response.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon orange">🏢</div>
                <div class="feature-title">Tenant Isolation</div>
                <div class="feature-desc">Every query is scoped by <code>tenant_id</code>. Ownership is verified on every show, edit, update, and destroy action before processing.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon purple">⏱️</div>
                <div class="feature-title">Rate Limiting</div>
                <div class="feature-desc">Login, registration, email verification, invite join, and resend endpoints are all throttled to prevent brute-force and spam attacks.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon teal">🔑</div>
                <div class="feature-title">Password Hashing</div>
                <div class="feature-desc">All passwords are hashed using bcrypt via Laravel's <code>hashed</code> model cast. Plain-text passwords are never stored or logged.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon red">🚪</div>
                <div class="feature-title">Session Security</div>
                <div class="feature-desc">Sessions are regenerated on login and invite registration. Inactive or suspended accounts are logged out on the next request via middleware.</div>
            </div>
        </div>
    </div>
</section>

{{-- Developer --}}
<section class="dev-section">
    <div class="dev-inner">
        <div class="dev-avatar">N</div>
        <div class="dev-info">
            <div class="dev-label">Developer</div>
            <div class="dev-name">Nicholas Daenielle C. Daypuyart</div>
            <div class="dev-title">Full-Stack Developer &nbsp;&middot;&nbsp; {{ config('branding.app_name') }} {{ date('Y') }}</div>
            <div class="dev-desc">
                Designed and built {{ config('branding.app_name') }} as a complete SaaS attendance management
                platform — from database schema and multi-tenant architecture to role-based access control,
                QR/barcode scanning, dynamic custom fields, and a full superadmin panel.
                Built entirely with PHP Laravel, MySQL, and vanilla Blade templates with no frontend build pipeline.
            </div>
            <div class="dev-tags">
                <span class="dev-tag">PHP Laravel 12</span>
                <span class="dev-tag">MySQL</span>
                <span class="dev-tag">Multi-Tenant SaaS</span>
                <span class="dev-tag">RBAC</span>
                <span class="dev-tag">QR / Barcode</span>
                <span class="dev-tag">Blade Templates</span>
                <span class="dev-tag">REST API</span>
                <span class="dev-tag">Audit Logging</span>
            </div>
        </div>
    </div>
</section>

{{-- Footer --}}
<footer class="footer">
    <div class="footer-links">
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('terms') }}">Terms of Service</a>
        <a href="{{ route('privacy') }}">Privacy Policy</a>
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
        @else
            <a href="{{ route('login') }}">Sign In</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </div>
    <div>&copy; {{ date('Y') }} {{ config('branding.app_name') }} &nbsp;&middot;&nbsp; Built by Nicholas Daenielle C. Daypuyart</div>
</footer>

</body>
</html>
