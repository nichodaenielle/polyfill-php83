@extends('layouts.app')

@section('title', 'System Configuration')
@push('page-hint')
<x-page-hint icon="⚙️" dismiss-key="configuration">
    Configure scanner behaviour, custom record fields, localization, attendance rules, and branding.
    <strong>Dynamic Fields</strong> let you add extra fields to student, staff, or general records.
    Changes take effect immediately — no restart needed.
</x-page-hint>
@endpush
@section('content')
<div class="config-container">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
        <div>
            <h1 style="font-size:1.125rem;font-weight:700;color:var(--text-primary);line-height:1.2;">Configuration</h1>
            <p style="font-size:0.75rem;color:var(--text-secondary);margin-top:2px;">Scanner, fields, appearance &amp; localization</p>
        </div>
    </div>

    <div class="config-tabs">
        <nav class="tab-nav">
            <button class="tab-btn active" data-tab="scanner">⚙️ Scanner</button>
            <button class="tab-btn" data-tab="fields">📝 Dynamic Fields</button>
            <button class="tab-btn" data-tab="general">🌐 General</button>
            <button class="tab-btn" data-tab="attendance-rules">📋 Attendance Rules</button>
            <button class="tab-btn" data-tab="appearance">🎨 Appearance</button>
            <button class="tab-btn" data-tab="testdata">🧪 Test Data</button>
        </nav>

        <div class="tab-content">

            {{-- Scanner Settings Tab --}}
            <div class="tab-pane active" id="scanner-tab">
                <div class="config-section">
                    <form id="scannerForm">
                        <div class="config-grid">
                            <div class="config-card">
                                <div class="config-card-header">
                                    <h4 class="config-title">Scan Settings</h4>
                                    <p class="config-description">Scanning behaviour &amp; feedback</p>
                                </div>
                                <div class="config-form">
                                    <div class="form-group">
                                        <label class="form-label">Scan Interval (seconds)</label>
                                        <input type="number" name="config_scanner.interval" class="form-input" id="config_scanner.interval" value="2" min="1" max="10">
                                        <small class="form-help">Time between scan attempts</small>
                                    </div>
                                    <div class="toggle-row">
                                        <div class="toggle-row-info">
                                            <div class="toggle-row-label">Auto-submit</div>
                                            <div class="toggle-row-help">Automatically submit after successful scan</div>
                                        </div>
                                        <div class="toggle-switch">
                                            <input type="checkbox" name="config_scanner.auto_submit" id="config_scanner.auto_submit" checked>
                                            <label for="config_scanner.auto_submit" class="toggle-label"></label>
                                        </div>
                                    </div>
                                    <div class="toggle-row">
                                        <div class="toggle-row-info">
                                            <div class="toggle-row-label">Sound Feedback</div>
                                            <div class="toggle-row-help">Play sound on successful scan</div>
                                        </div>
                                        <div class="toggle-switch">
                                            <input type="checkbox" name="config_scanner.sound_feedback" id="config_scanner.sound_feedback" checked>
                                            <label for="config_scanner.sound_feedback" class="toggle-label"></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="config-card">
                                <div class="config-card-header">
                                    <h4 class="config-title">Camera Settings</h4>
                                    <p class="config-description">Camera behaviour &amp; zoom</p>
                                </div>
                                <div class="config-form">
                                    <div class="form-group">
                                        <label class="form-label">Default Camera</label>
                                        <select name="config_scanner.default_camera" class="form-select" id="config_scanner.default_camera">
                                            <option value="back">Back Camera</option>
                                            <option value="front">Front Camera</option>
                                            <option value="auto">Auto Select</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Scan Timeout (seconds)</label>
                                        <input type="number" name="config_scanner.timeout" class="form-input" id="config_scanner.timeout" value="30" min="10" max="120">
                                        <small class="form-help">Maximum time to wait for a scan</small>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Zoom Level <span style="color:var(--text-muted);font-weight:400;">(1–5)</span></label>
                                        <input type="range" name="config_scanner.zoom_level" class="form-range" id="config_scanner.zoom_level" min="1" max="5" value="1">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="config-actions">
                            <button type="submit" class="btn btn-primary btn-sm">💾 Save Scanner Settings</button>
                            <button type="button" class="btn btn-secondary btn-sm" id="resetScannerBtn">🔄 Reset Defaults</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Dynamic Fields Tab --}}
            <div class="tab-pane" id="fields-tab">
                <div class="config-section">
                    <div class="section-header">
                        <h3 class="section-title" style="margin-bottom:0;">Dynamic Fields</h3>
                        <button class="btn btn-primary btn-sm" id="addFieldBtn">➕ Add Field</button>
                    </div>
                    <div class="field-categories">
                        <div class="category-tabs">
                            <button class="category-btn active" data-category="student">Student</button>
                            <button class="category-btn" data-category="staff">Staff</button>
                            <button class="category-btn" data-category="general">General</button>
                        </div>
                        <div class="fields-list" id="fieldsList"></div>
                    </div>
                </div>
            </div>

            {{-- General Settings Tab --}}
            <div class="tab-pane" id="general-tab">
                <div class="config-section">

                    {{-- Org Info (read-only) --}}
                    <div class="config-grid" style="margin-bottom:16px;">
                        <div class="config-card" style="border-left:3px solid var(--accent);">
                            <div class="config-card-header">
                                <h4 class="config-title">Organization Info</h4>
                                <p class="config-description">Registered details — contact superadmin to change</p>
                            </div>
                            <div style="display:flex;flex-direction:column;gap:10px;">
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <div id="orgLogoPreview" style="width:44px;height:44px;border-radius:8px;background:var(--background);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:1.25rem;font-weight:700;color:var(--accent);flex-shrink:0;overflow:hidden;">
                                        {{ substr($tenant->settings['org_name'] ?? $tenant->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div style="font-size:0.9375rem;font-weight:700;color:var(--text-primary);" id="orgNameDisplay">{{ $tenant->settings['org_name'] ?? $tenant->name }}</div>
                                        <div style="font-size:0.75rem;color:var(--text-secondary);" id="orgTaglineDisplay">{{ $tenant->settings['org_tagline'] ?? 'Attendance System' }}</div>
                                    </div>
                                </div>
                                <div style="display:flex;flex-direction:column;gap:6px;padding-top:8px;border-top:1px solid var(--border);">
                                    <div style="display:flex;justify-content:space-between;font-size:0.75rem;">
                                        <span style="color:var(--text-secondary);">Domain</span>
                                        <span style="font-family:monospace;color:var(--text-primary);">{{ $tenant->domain }}</span>
                                    </div>
                                    <div style="display:flex;justify-content:space-between;font-size:0.75rem;">
                                        <span style="color:var(--text-secondary);">Member Since</span>
                                        <span style="color:var(--text-primary);">{{ $tenant->created_at->format('M d, Y') }}</span>
                                    </div>
                                    <div style="display:flex;justify-content:space-between;font-size:0.75rem;">
                                        <span style="color:var(--text-secondary);">Status</span>
                                        <span style="color:var(--success);font-weight:600;">{{ $tenant->is_active ? 'Active' : 'Suspended' }}</span>
                                    </div>
                                </div>
                                <p style="font-size:0.7rem;color:var(--text-muted);padding:6px 8px;background:var(--background);border-radius:6px;border:1px solid var(--border);">
                                    ℹ️ To rename your organization, contact your platform administrator.
                                </p>
                            </div>
                        </div>

                        {{-- Mail Configuration --}}
                        <div class="config-card">
                            <div class="config-card-header">
                                <h4 class="config-title">📧 Mail Configuration</h4>
                                <p class="config-description">SMTP settings for sending emails</p>
                            </div>
                            <form id="mailForm">
                                <div class="config-form">
                                    <div class="form-group">
                                        <label class="form-label">SMTP Host *</label>
                                        <input type="text" name="mail_host" id="mail_host" class="form-input" 
                                               value="{{ $tenant->mail_host ?? '' }}" placeholder="smtp.gmail.com" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">SMTP Port *</label>
                                        <input type="number" name="mail_port" id="mail_port" class="form-input" 
                                               value="{{ $tenant->mail_port ?? 587 }}" placeholder="587" required>
                                        <small class="form-help">Common: 587 (TLS), 465 (SSL), 25 (unencrypted)</small>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Encryption</label>
                                        <select name="mail_encryption" id="mail_encryption" class="form-select">
                                            <option value="" {{ empty($tenant->mail_encryption) ? 'selected' : '' }}>None</option>
                                            <option value="tls" {{ ($tenant->mail_encryption ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS</option>
                                            <option value="ssl" {{ ($tenant->mail_encryption ?? '') === 'ssl' ? 'selected' : '' }}>SSL</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Username (Email) *</label>
                                        <input type="email" name="mail_username" id="mail_username" class="form-input" 
                                               value="{{ $tenant->mail_username ?? '' }}" placeholder="your-email@gmail.com" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Password / App Password *</label>
                                        <input type="password" name="mail_password" id="mail_password" class="form-input" 
                                               value="{{ $tenant->mail_password ?? '' }}" placeholder="••••••••••••••••" required>
                                        <small class="form-help">For Gmail, use an <a href="https://myaccount.google.com/apppasswords" target="_blank" style="color:var(--accent);">App Password</a></small>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">From Address *</label>
                                        <input type="email" name="mail_from_address" id="mail_from_address" class="form-input" 
                                               value="{{ $tenant->mail_from_address ?? '' }}" placeholder="noreply@yourdomain.com" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">From Name</label>
                                        <input type="text" name="mail_from_name" id="mail_from_name" class="form-input" 
                                               value="{{ $tenant->mail_from_name ?? $tenant->name }}" placeholder="{{ $tenant->name }}">
                                    </div>
                                    <div class="config-actions">
                                        <button type="submit" class="btn btn-primary btn-sm">💾 Save Mail Settings</button>
                                        <button type="button" class="btn btn-secondary btn-sm" id="testMailBtn">📤 Send Test Email</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- Localization --}}
                        <div class="config-card">
                            <div class="config-card-header">
                                <h4 class="config-title">Localization</h4>
                                <p class="config-description">Date, time and regional settings</p>
                            </div>
                            <form id="generalForm">
                                <div class="config-form">
                                    <div class="form-group">
                                        <label class="form-label">Default Attendance Mode</label>
                                        <select name="config_general.default_attendance_mode" id="config_general.default_attendance_mode" class="form-select">
                                            <option value="single">Single scan (mark present)</option>
                                            <option value="time_in_out">Time In / Time Out</option>
                                        </select>
                                        <small class="form-help">Applied as default when creating new events</small>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Timezone</label>
                                        <select name="config_general.timezone" id="config_general.timezone" class="form-select">
                                            <optgroup label="Asia">
                                                <option value="Asia/Manila">Asia/Manila (PHT, UTC+8)</option>
                                                <option value="Asia/Singapore">Asia/Singapore (SGT, UTC+8)</option>
                                                <option value="Asia/Tokyo">Asia/Tokyo (JST, UTC+9)</option>
                                                <option value="Asia/Shanghai">Asia/Shanghai (CST, UTC+8)</option>
                                                <option value="Asia/Kolkata">Asia/Kolkata (IST, UTC+5:30)</option>
                                                <option value="Asia/Dubai">Asia/Dubai (GST, UTC+4)</option>
                                                <option value="Asia/Bangkok">Asia/Bangkok (ICT, UTC+7)</option>
                                                <option value="Asia/Jakarta">Asia/Jakarta (WIB, UTC+7)</option>
                                                <option value="Asia/Seoul">Asia/Seoul (KST, UTC+9)</option>
                                                <option value="Asia/Karachi">Asia/Karachi (PKT, UTC+5)</option>
                                            </optgroup>
                                            <optgroup label="Americas">
                                                <option value="America/New_York">America/New_York (ET, UTC-5/-4)</option>
                                                <option value="America/Chicago">America/Chicago (CT, UTC-6/-5)</option>
                                                <option value="America/Denver">America/Denver (MT, UTC-7/-6)</option>
                                                <option value="America/Los_Angeles">America/Los_Angeles (PT, UTC-8/-7)</option>
                                                <option value="America/Sao_Paulo">America/Sao_Paulo (BRT, UTC-3)</option>
                                                <option value="America/Mexico_City">America/Mexico_City (CST, UTC-6)</option>
                                            </optgroup>
                                            <optgroup label="Europe">
                                                <option value="Europe/London">Europe/London (GMT/BST, UTC+0/+1)</option>
                                                <option value="Europe/Paris">Europe/Paris (CET, UTC+1/+2)</option>
                                                <option value="Europe/Berlin">Europe/Berlin (CET, UTC+1/+2)</option>
                                                <option value="Europe/Moscow">Europe/Moscow (MSK, UTC+3)</option>
                                            </optgroup>
                                            <optgroup label="Pacific &amp; Other">
                                                <option value="Australia/Sydney">Australia/Sydney (AEST, UTC+10/+11)</option>
                                                <option value="Pacific/Auckland">Pacific/Auckland (NZST, UTC+12/+13)</option>
                                                <option value="UTC">UTC (UTC+0)</option>
                                            </optgroup>
                                        </select>
                                        <small class="form-help">Server timezone: <strong>{{ config('app.timezone') }}</strong></small>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Date Format</label>
                                        <select name="config_general.date_format" id="config_general.date_format" class="form-select">
                                            <option value="M d, Y">Jan 15, 2025</option>
                                            <option value="m/d/Y">01/15/2025</option>
                                            <option value="d/m/Y">15/01/2025</option>
                                            <option value="Y-m-d">2025-01-15</option>
                                            <option value="d-m-Y">15-01-2025</option>
                                            <option value="F d, Y">January 15, 2025</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Time Format</label>
                                        <select name="config_general.time_format" id="config_general.time_format" class="form-select">
                                            <option value="h:i A">12-hour (02:30 PM)</option>
                                            <option value="H:i">24-hour (14:30)</option>
                                        </select>
                                    </div>
                                    <div class="config-actions">
                                        <button type="submit" class="btn btn-primary btn-sm">💾 Save Localization</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Attendance Rules Tab --}}
            <div class="tab-pane" id="attendance-rules-tab">
                <div class="config-section">
                    <form id="attendanceRulesForm">
                        <div class="config-grid">
                            <div class="config-card">
                                <div class="config-card-header">
                                    <h4 class="config-title">Late &amp; Grace Period</h4>
                                    <p class="config-description">Define thresholds for attendance status</p>
                                </div>
                                <div class="config-form">
                                    <div class="form-group">
                                        <label class="form-label">Grace Period (minutes)</label>
                                        <input type="number" name="config_attendance.grace_period" class="form-input" id="config_attendance.grace_period" value="0" min="0" max="60">
                                        <small class="form-help">Minutes after event start before marking Late</small>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Late Threshold (minutes)</label>
                                        <input type="number" name="config_attendance.late_threshold" class="form-input" id="config_attendance.late_threshold" value="15" min="1" max="120">
                                        <small class="form-help">Minutes past grace period to mark as Late</small>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Absent After (minutes)</label>
                                        <input type="number" name="config_attendance.absent_after" class="form-input" id="config_attendance.absent_after" value="60" min="1" max="480">
                                        <small class="form-help">Minutes after event start to auto-mark Absent</small>
                                    </div>
                                </div>
                            </div>
                            <div class="config-card">
                                <div class="config-card-header">
                                    <h4 class="config-title">Duplicate &amp; Override Rules</h4>
                                    <p class="config-description">Control how duplicate scans are handled</p>
                                </div>
                                <div class="config-form">
                                    <div class="toggle-row">
                                        <div class="toggle-row-info">
                                            <div class="toggle-row-label">Allow Duplicate Scans</div>
                                            <div class="toggle-row-help">Same person can be scanned more than once per event</div>
                                        </div>
                                        <div class="toggle-switch">
                                            <input type="checkbox" name="config_attendance.allow_duplicates" id="config_attendance.allow_duplicates">
                                            <label for="config_attendance.allow_duplicates" class="toggle-label"></label>
                                        </div>
                                    </div>
                                    <div class="toggle-row">
                                        <div class="toggle-row-info">
                                            <div class="toggle-row-label">Allow Manual Override</div>
                                            <div class="toggle-row-help">Staff can change attendance status after scanning</div>
                                        </div>
                                        <div class="toggle-switch">
                                            <input type="checkbox" name="config_attendance.allow_override" id="config_attendance.allow_override" checked>
                                            <label for="config_attendance.allow_override" class="toggle-label"></label>
                                        </div>
                                    </div>
                                    <div class="toggle-row">
                                        <div class="toggle-row-info">
                                            <div class="toggle-row-label">Require Event Selection</div>
                                            <div class="toggle-row-help">Scanner must have an event selected before marking</div>
                                        </div>
                                        <div class="toggle-switch">
                                            <input type="checkbox" name="config_attendance.require_event" id="config_attendance.require_event">
                                            <label for="config_attendance.require_event" class="toggle-label"></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="config-actions">
                            <button type="submit" class="btn btn-primary btn-sm">💾 Save Attendance Rules</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Appearance Tab --}}
            <div class="tab-pane" id="appearance-tab">
                <div class="config-section">
                    <div class="config-grid">
                        <div class="config-card">
                            <div class="config-card-header">
                                <h4 class="config-title">Branding</h4>
                                <p class="config-description">Colors, logo and tagline</p>
                            </div>
                            <form id="appearanceForm" enctype="multipart/form-data">
                                @csrf
                                <div class="config-form">
                                    <div class="form-group">
                                        <label class="form-label">Tagline</label>
                                        <input type="text" name="org_tagline" id="org_tagline" class="form-input"
                                               value="{{ $tenant->settings['org_tagline'] ?? '' }}"
                                               placeholder="e.g. Attendance System" maxlength="100"
                                               oninput="document.getElementById('tagline_count').textContent=this.value.length">
                                        <small class="form-help" style="display:flex;justify-content:space-between;">
                                            <span>Shown below the org name in the header</span>
                                            <span id="tagline_count" style="color:var(--text-muted);">{{ strlen($tenant->settings['org_tagline'] ?? '') }}</span><span style="color:var(--text-muted);">/100</span>
                                        </small>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Primary Color</label>
                                        <div style="display:flex;gap:8px;align-items:center;">
                                            <input type="color" name="primary_color" id="primary_color"
                                                   value="{{ $tenant->settings['primary_color'] ?? '#3b82f6' }}"
                                                   style="width:38px;height:32px;padding:2px;border:1px solid var(--border);border-radius:6px;cursor:pointer;">
                                            <input type="text" id="primary_color_hex" class="form-input"
                                                   value="{{ $tenant->settings['primary_color'] ?? '#3b82f6' }}"
                                                   placeholder="#3b82f6" maxlength="7"
                                                   style="font-family:monospace;width:100px;">
                                            <span style="font-size:0.7rem;color:var(--text-secondary);">Accent &amp; sidebar</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Sidebar Color</label>
                                        @php $sidebarVal = $tenant->settings['sidebar_color'] ?? 'auto'; @endphp
                                        <div style="display:flex;flex-direction:column;gap:6px;">
                                            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:0.8125rem;">
                                                <input type="radio" name="sidebar_color_mode" value="auto" id="sidebar_auto" {{ $sidebarVal === 'auto' || !$sidebarVal ? 'checked' : '' }}>
                                                Auto <span style="color:var(--text-muted);font-size:0.75rem;">(derived from primary)</span>
                                            </label>
                                            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:0.8125rem;">
                                                <input type="radio" name="sidebar_color_mode" value="manual" id="sidebar_manual" {{ $sidebarVal !== 'auto' && $sidebarVal ? 'checked' : '' }}>
                                                Custom color
                                            </label>
                                            <div id="sidebarColorPicker" style="display:{{ ($sidebarVal !== 'auto' && $sidebarVal) ? 'flex' : 'none' }};gap:8px;align-items:center;margin-left:20px;">
                                                <input type="color" name="sidebar_color" id="sidebar_color"
                                                       value="{{ ($sidebarVal !== 'auto' && $sidebarVal) ? $sidebarVal : '#1e293b' }}"
                                                       style="width:38px;height:32px;padding:2px;border:1px solid var(--border);border-radius:6px;cursor:pointer;">
                                                <input type="text" id="sidebar_color_hex" class="form-input"
                                                       value="{{ ($sidebarVal !== 'auto' && $sidebarVal) ? $sidebarVal : '#1e293b' }}"
                                                       placeholder="#1e293b" maxlength="7"
                                                       style="font-family:monospace;width:100px;">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Organization Logo</label>
                                        <div style="display:flex;gap:10px;align-items:flex-start;">
                                            <div id="logoPreviewBox" style="width:52px;height:52px;border-radius:8px;border:2px dashed var(--border);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0;background:var(--background);">
                                                @if(!empty($tenant->settings['logo_path']))
                                                    <img src="{{ asset($tenant->settings['logo_path']) }}" style="width:100%;height:100%;object-fit:contain;">
                                                @else
                                                    <span style="font-size:1.25rem;">🏢</span>
                                                @endif
                                            </div>
                                            <div style="flex:1;">
                                                <input type="file" name="logo" id="logoInput" accept="image/png,image/jpeg,image/svg+xml" style="display:none;">
                                                <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('logoInput').click()">Upload Logo</button>
                                                <small class="form-help" style="display:block;margin-top:4px;">PNG, JPG or SVG · Max 512KB</small>
                                                <div id="logoFileName" style="font-size:0.7rem;color:var(--text-secondary);margin-top:2px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="config-actions">
                                        <button type="submit" class="btn btn-primary btn-sm">💾 Save Appearance</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="danger-zone" style="margin-top:16px;">
                        <div class="danger-zone-title">⚠️ Danger Zone</div>
                        <div class="danger-item">
                            <div class="danger-item-info">
                                <div class="danger-item-label">Remove Organization Logo</div>
                                <div class="danger-item-desc">Removes the uploaded logo and reverts to the initial letter avatar</div>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm" id="removeLogoBtn" {{ empty($tenant->settings['logo_path']) ? 'disabled' : '' }}>Remove Logo</button>
                        </div>
                        <div class="danger-item">
                            <div class="danger-item-info">
                                <div class="danger-item-label">Reset All Dynamic Fields</div>
                                <div class="danger-item-desc">Deactivates all custom fields. Existing record data is preserved.</div>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm" id="resetFieldsBtn">Reset Fields</button>
                        </div>
                        <div class="danger-item">
                            <div class="danger-item-info">
                                <div class="danger-item-label">Reset Appearance to Defaults</div>
                                <div class="danger-item-desc">Clears custom colors and logo, restoring the platform default theme</div>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm" id="resetAppearanceBtn">Reset Appearance</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Test Data Tab --}}
            <div class="tab-pane" id="testdata-tab">
                <div class="config-section">
                    <div class="config-grid">
                        <div class="config-card">
                            <div class="config-card-header">
                                <h4 class="config-title">Seed Test Data</h4>
                                <p class="config-description">Populate with initial test users. Safe to run multiple times &mdash; uses firstOrCreate.</p>
                            </div>
                            <div class="config-form">
                                <div class="danger-item" style="border:none;padding:0;">
                                    <div class="danger-item-info">
                                        <div class="danger-item-label">Seed 20 Instructors</div>
                                        <div class="danger-item-desc">Creates 20 instructor accounts with role instructor, password: password, no associations.</div>
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-sm" id="seedInstructorsBtn">Seed Instructors</button>
                                </div>
                                <div class="danger-item" style="border:none;padding:0;margin-top:8px;">
                                    <div class="danger-item-info">
                                        <div class="danger-item-label">Seed 30 Students</div>
                                        <div class="danger-item-desc">Creates 30 student accounts with role student, password: password, no associations.</div>
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-sm" id="seedStudentsBtn">Seed Students</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Test Data Tab --}}

{{-- Field Modal — uses field-modal-* classes to avoid colliding with global .modal system --}}
<div class="field-modal-overlay" id="fieldModal">
    <div class="field-modal-box">
        <div class="field-modal-header">
            <h3 class="field-modal-title" id="fieldModalTitle">Add Dynamic Field</h3>
            <button class="field-modal-close" id="fieldModalClose" aria-label="Close">&times;</button>
        </div>
        <div class="field-modal-body">
            <form id="fieldForm">
                <div class="form-group">
                    <label class="form-label">Field Name *</label>
                    <input type="text" class="form-input" id="fieldName" required>
                    <small class="form-help">Unique identifier (snake_case, e.g. student_id)</small>
                </div>
                <div class="form-group">
                    <label class="form-label">Display Label *</label>
                    <input type="text" class="form-input" id="fieldLabel" required>
                    <small class="form-help">Label shown to users</small>
                </div>
                <div class="form-group">
                    <label class="form-label">Field Type *</label>
                    <select class="form-select" id="fieldType" required>
                        <option value="">Select type</option>
                        <option value="text">Text Input</option>
                        <option value="email">Email</option>
                        <option value="number">Number</option>
                        <option value="date">Date</option>
                        <option value="select">Dropdown</option>
                        <option value="checkbox">Checkbox</option>
                        <option value="textarea">Text Area</option>
                        <option value="file">File Upload</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select class="form-select" id="fieldCategory" required>
                        <option value="student">Student</option>
                        <option value="staff">Staff</option>
                        <option value="general">General (also used for Visitor &amp; Other)</option>
                    </select>
                    <small class="form-help">Records of type "visitor" and "other" use General fields.</small>
                </div>
                <div class="form-group" id="optionsGroup" style="display:none;">
                    <label class="form-label">Options (comma-separated)</label>
                    <textarea class="form-textarea" id="fieldOptions" rows="3"></textarea>
                    <small class="form-help">For dropdown fields, enter options separated by commas</small>
                </div>
                <div class="form-group">
                    <label class="form-label">Placeholder</label>
                    <input type="text" class="form-input" id="fieldPlaceholder">
                </div>
                <div class="form-group">
                    <label class="form-label">Help Text</label>
                    <textarea class="form-textarea" id="fieldHelpText" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" id="fieldRequired">
                        <span class="form-label" style="margin:0;">Required Field</span>
                    </label>
                </div>
            </form>
        </div>
        <div class="field-modal-footer">
            <button class="btn btn-secondary" id="fieldModalCancel">Cancel</button>
            <button class="btn btn-primary" id="fieldModalSave">Save Field</button>
        </div>
    </div>
</div>

<style>
.config-container {
    max-width: 1100px;
    margin: 0 auto;
}

.config-tabs {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    overflow: hidden;
}

.tab-nav {
    display: flex;
    border-bottom: 1px solid var(--border);
    background: var(--background);
}

.tab-btn {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 12px 16px;
    background: transparent;
    border: none;
    border-bottom: 2px solid transparent;
    color: var(--text-secondary);
    cursor: pointer;
    transition: all 0.15s ease;
    font-weight: 500;
    font-size: 0.8125rem;
    font-family: inherit;
    margin-bottom: -1px;
}

.tab-btn:hover {
    color: var(--text-primary);
    background: var(--surface);
}

.tab-btn.active {
    color: var(--accent);
    border-bottom-color: var(--accent);
    background: var(--surface);
    font-weight: 600;
}

.tab-content {
    padding: 20px;
}

.tab-pane { display: none; }
.tab-pane.active { display: block; }

.config-section { margin-bottom: 24px; }

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.section-title {
    font-size: 0.9375rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 16px;
}

.config-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 16px;
    margin-bottom: 16px;
}

.config-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 16px;
}

.config-card-header { margin-bottom: 14px; }

.config-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 2px;
}

.config-description {
    font-size: 0.75rem;
    color: var(--text-secondary);
}

.config-form {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.form-label {
    font-size: 0.8125rem;
    font-weight: 500;
    color: var(--text-primary);
}

.form-input,
.form-select,
.form-textarea {
    padding: 8px 12px;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 0.8125rem;
    font-family: inherit;
    background: var(--surface);
    color: var(--text-primary);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
}

.form-textarea { resize: vertical; }

.form-help {
    font-size: 0.7rem;
    color: var(--text-muted);
}

.toggle-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid var(--border);
}
.toggle-row:last-child { border-bottom: none; }

.toggle-row-info { flex: 1; }
.toggle-row-label {
    font-size: 0.8125rem;
    font-weight: 500;
    color: var(--text-primary);
    line-height: 1.3;
}
.toggle-row-help {
    font-size: 0.7rem;
    color: var(--text-muted);
    margin-top: 1px;
}

.toggle-switch {
    position: relative;
    display: inline-block;
    flex-shrink: 0;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
    position: absolute;
}

.toggle-label {
    position: relative;
    display: inline-block;
    width: 40px;
    height: 22px;
    background: var(--border);
    border-radius: 22px;
    cursor: pointer;
    transition: background 0.2s ease;
}

.toggle-label::after {
    content: '';
    position: absolute;
    top: 2px;
    left: 2px;
    width: 18px;
    height: 18px;
    background: white;
    border-radius: 50%;
    transition: transform 0.2s ease;
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}

.toggle-switch input:checked + .toggle-label { background: var(--accent); }
.toggle-switch input:checked + .toggle-label::after { transform: translateX(18px); }

.config-actions {
    display: flex;
    gap: 8px;
    padding-top: 4px;
}

.category-tabs {
    display: flex;
    gap: 4px;
    margin-bottom: 14px;
    background: var(--background);
    padding: 4px;
    border-radius: 8px;
    border: 1px solid var(--border);
    width: fit-content;
}

.category-btn {
    padding: 6px 14px;
    background: transparent;
    border: none;
    border-radius: 6px;
    color: var(--text-secondary);
    cursor: pointer;
    font-size: 0.8125rem;
    font-family: inherit;
    font-weight: 500;
    transition: all 0.15s ease;
}

.category-btn:hover { color: var(--text-primary); }

.category-btn.active {
    background: var(--surface);
    color: var(--accent);
    font-weight: 600;
    box-shadow: 0 1px 3px rgba(0,0,0,0.08);
}

.fields-list { display: flex; flex-direction: column; gap: 6px; }

.field-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 8px;
    transition: box-shadow 0.15s ease;
}

.field-item:hover { box-shadow: 0 1px 4px rgba(0,0,0,0.06); }

.field-item.inactive {
    opacity: 0.55;
    border-style: dashed;
    background: var(--background);
}

.field-drag-handle {
    color: var(--text-muted);
    cursor: grab;
    font-size: 0.9rem;
    padding: 0 2px;
    user-select: none;
    flex-shrink: 0;
}
.field-drag-handle:active { cursor: grabbing; }

.field-type-badge {
    display: inline-flex;
    align-items: center;
    padding: 1px 6px;
    background: var(--background);
    border: 1px solid var(--border);
    border-radius: 4px;
    font-size: 0.65rem;
    font-weight: 600;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    flex-shrink: 0;
}

.field-info { flex: 1; min-width: 0; }

.field-name {
    font-weight: 600;
    color: var(--text-primary);
    font-size: 0.8125rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.field-meta {
    font-size: 0.7rem;
    color: var(--text-secondary);
    margin-top: 1px;
}

.field-actions { display: flex; gap: 6px; flex-shrink: 0; }

.danger-zone {
    border: 1px solid rgba(239,68,68,0.3);
    border-radius: var(--radius);
    padding: 16px;
    background: rgba(239,68,68,0.02);
}

.danger-zone-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--danger);
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.danger-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid rgba(239,68,68,0.1);
    gap: 16px;
}
.danger-item:last-child { border-bottom: none; padding-bottom: 0; }

.danger-item-info { flex: 1; }
.danger-item-label {
    font-size: 0.8125rem;
    font-weight: 500;
    color: var(--text-primary);
}
.danger-item-desc {
    font-size: 0.7rem;
    color: var(--text-secondary);
    margin-top: 1px;
}

/* ─── Field Modal ─── */
.field-modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.45);
    z-index: 10000;
    align-items: center;
    justify-content: center;
}

.field-modal-overlay.open { display: flex; }

.field-modal-box {
    background: var(--surface);
    border-radius: var(--radius-lg);
    max-width: 480px;
    width: 92%;
    max-height: 88vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    animation: fieldModalIn 0.18s ease;
}

@keyframes fieldModalIn {
    from { transform: scale(0.94); opacity: 0; }
    to   { transform: scale(1);    opacity: 1; }
}

.field-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 20px;
    border-bottom: 1px solid var(--border);
}

.field-modal-title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin: 0;
}

.field-modal-close {
    background: none;
    border: none;
    font-size: 1.25rem;
    line-height: 1;
    cursor: pointer;
    color: var(--text-secondary);
    padding: 4px 6px;
    border-radius: 4px;
    transition: all 0.15s ease;
}

.field-modal-close:hover { background: var(--background); color: var(--text-primary); }

.field-modal-body {
    padding: 16px 20px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.field-modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 12px 20px;
    border-top: 1px solid var(--border);
}

@media (max-width: 768px) {
    .config-grid { grid-template-columns: 1fr; }
    .tab-nav { flex-wrap: wrap; }
    .section-header { flex-direction: column; align-items: flex-start; gap: 10px; }
    .category-tabs { flex-wrap: wrap; width: auto; }
}
</style>

<script>
const APP_BASE = '{{ rtrim(url("/"), "/") }}';
class ConfigurationManager {
    constructor() {
        this.currentCategory = 'student';
        this.dynamicFields   = [];
        this.init();
    }

    init() {
        this.bindTabEvents();
        this.bindCategoryEvents();
        this.bindScannerForm();
        this.bindGeneralForm();
        this.bindAppearanceForm();
        this.bindAttendanceRulesForm();
        this.bindDangerZone();
        this.bindFieldTypeChange();
        this.bindFieldModalButtons();
        this.bindSeedButtons();
        this.loadDynamicFields();
        this.loadScannerConfigs();
        this.loadGeneralConfigs();
    }

    // Tab switching — attach to the button element, not e.target, so inner <span> clicks work
    bindTabEvents() {
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => this.switchTab(btn.dataset.tab));
        });
    }

    switchTab(tabName) {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
        document.querySelector('[data-tab="' + tabName + '"]').classList.add('active');
        document.getElementById(tabName + '-tab').classList.add('active');
    }

    // Category switching — same fix
    bindCategoryEvents() {
        document.querySelectorAll('.category-btn').forEach(btn => {
            btn.addEventListener('click', () => this.switchCategory(btn.dataset.category));
        });
    }

    switchCategory(category) {
        this.currentCategory = category;
        document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
        document.querySelector('[data-category="' + category + '"]').classList.add('active');
        this.renderFieldsForCategory(category);
    }

    // Appearance form (tagline, color, logo)
    bindAppearanceForm() {
        // Sync color picker <-> hex input
        const colorPicker = document.getElementById('primary_color');
        const colorHex    = document.getElementById('primary_color_hex');
        if (colorPicker && colorHex) {
            colorPicker.addEventListener('input', () => {
                colorHex.value = colorPicker.value;
                document.documentElement.style.setProperty('--accent', colorPicker.value);
                document.documentElement.style.setProperty('--accent-light', colorPicker.value);
            });
            colorHex.addEventListener('input', () => {
                if (/^#[0-9A-Fa-f]{6}$/.test(colorHex.value)) {
                    colorPicker.value = colorHex.value;
                    document.documentElement.style.setProperty('--accent', colorHex.value);
                    document.documentElement.style.setProperty('--accent-light', colorHex.value);
                }
            });
        }

        // Sidebar color radio toggle
        const sidebarAuto   = document.getElementById('sidebar_auto');
        const sidebarManual = document.getElementById('sidebar_manual');
        const sidebarPicker = document.getElementById('sidebarColorPicker');
        const sidebarColor  = document.getElementById('sidebar_color');
        const sidebarHex    = document.getElementById('sidebar_color_hex');

        const updateSidebarGradient = (hex) => {
            document.documentElement.style.setProperty('--sidebar-top', hex);
            document.documentElement.style.setProperty('--sidebar-bottom', hex);
        };

        if (sidebarAuto && sidebarManual) {
            sidebarAuto.addEventListener('change', () => {
                sidebarPicker.style.display = 'none';
                // Revert to auto (derived from accent)
                const accent = document.getElementById('primary_color_hex')?.value || '#3b82f6';
                document.documentElement.style.removeProperty('--sidebar-top');
                document.documentElement.style.removeProperty('--sidebar-bottom');
            });
            sidebarManual.addEventListener('change', () => {
                sidebarPicker.style.display = 'flex';
                if (sidebarColor?.value) updateSidebarGradient(sidebarColor.value);
            });
        }

        if (sidebarColor && sidebarHex) {
            sidebarColor.addEventListener('input', () => {
                sidebarHex.value = sidebarColor.value;
                updateSidebarGradient(sidebarColor.value);
            });
            sidebarHex.addEventListener('input', () => {
                if (/^#[0-9A-Fa-f]{6}$/.test(sidebarHex.value)) {
                    sidebarColor.value = sidebarHex.value;
                    updateSidebarGradient(sidebarHex.value);
                }
            });
        }

        // Logo file preview
        const logoInput = document.getElementById('logoInput');
        if (logoInput) {
            logoInput.addEventListener('change', () => {
                const file = logoInput.files[0];
                if (!file) return;
                document.getElementById('logoFileName').textContent = file.name;
                const reader = new FileReader();
                reader.onload = (e) => {
                    const box = document.getElementById('logoPreviewBox');
                    box.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:contain;">`;
                    // Also update the org info card preview
                    const orgPreview = document.getElementById('orgLogoPreview');
                    if (orgPreview) orgPreview.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:contain;border-radius:10px;">`;
                };
                reader.readAsDataURL(file);
            });
        }

        // Submit
        const form = document.getElementById('appearanceForm');
        if (form) {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                await this.saveAppearance();
            });
        }
    }

    async saveAppearance() {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const formData = new FormData(document.getElementById('appearanceForm'));
        // Sync hex input value into the hidden color field
        const hexVal = document.getElementById('primary_color_hex')?.value;
        if (hexVal && /^#[0-9A-Fa-f]{6}$/.test(hexVal)) {
            formData.set('primary_color', hexVal);
        }
        try {
            const res = await fetch(APP_BASE + '/admin/config/appearance', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf },
                body: formData,
            });
            const result = await res.json();
            if (!res.ok) throw new Error(result.message || 'Server error');
            this.showToast(result.message || 'Appearance saved', 'success');
            // Apply primary color live to CSS variables
            if (result.color && /^#[0-9A-Fa-f]{6}$/.test(result.color)) {
                document.documentElement.style.setProperty('--accent', result.color);
                document.documentElement.style.setProperty('--accent-light', result.color);
            }
            // Apply sidebar color — remove inline override so CSS var takes effect on next load
            // For live preview, the picker already updated it; just remove if auto
            if (result.sidebar_color === 'auto') {
                document.documentElement.style.removeProperty('--sidebar-top');
                document.documentElement.style.removeProperty('--sidebar-bottom');
            }
            // Update tagline display live
            const tagline = document.getElementById('org_tagline')?.value;
            const taglineDisplay = document.getElementById('orgTaglineDisplay');
            if (taglineDisplay && tagline !== undefined) taglineDisplay.textContent = tagline;
            // Update logo in org info card if returned
            if (result.logo_url) {
                const orgPreview = document.getElementById('orgLogoPreview');
                if (orgPreview) orgPreview.innerHTML = `<img src="${result.logo_url}" style="width:100%;height:100%;object-fit:contain;border-radius:10px;">`;
            }
        } catch (err) {
            this.showToast('Error saving appearance: ' + err.message, 'error');
        }
    }

    // Attendance Rules form
    bindAttendanceRulesForm() {
        const form = document.getElementById('attendanceRulesForm');
        if (!form) return;
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const config = {};
            document.querySelectorAll('#attendanceRulesForm input[type="checkbox"]').forEach(cb => {
                config[cb.name.replace('config_', '')] = false;
            });
            const formData = new FormData(form);
            for (const [key, value] of formData.entries()) {
                if (key.startsWith('config_')) {
                    config[key.replace('config_', '')] = value === 'on' ? true : value;
                }
            }
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            try {
            const res = await fetch(APP_BASE + '/admin/config/scanner', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify(config)
                });
                const result = await res.json();
                if (!res.ok) throw new Error(result.message || 'Server error');
                this.showToast(result.message || 'Attendance rules saved', 'success');
            } catch (err) {
                this.showToast('Error: ' + err.message, 'error');
            }
        });
    }

    // Danger Zone buttons
    bindDangerZone() {
        document.getElementById('removeLogoBtn')?.addEventListener('click', async () => {
            const confirmed = await window.modal.show({ title: 'Remove Logo', message: 'Remove the organization logo?', type: 'confirm', confirmText: 'Remove' });
            if (!confirmed) return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const fd = new FormData();
            fd.append('remove_logo', '1');
            fd.append('_token', csrf);
            try {
                const res = await fetch(APP_BASE + '/admin/config/appearance', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf }, body: fd });
                const result = await res.json();
                if (!res.ok) throw new Error(result.message);
                document.getElementById('logoPreviewBox').innerHTML = '<span style="font-size:1.25rem">🏢</span>';
                document.getElementById('removeLogoBtn').disabled = true;
                this.showToast('Logo removed', 'success');
            } catch (err) { this.showToast('Error: ' + err.message, 'error'); }
        });

        document.getElementById('resetFieldsBtn')?.addEventListener('click', async () => {
            const confirmed = await window.modal.show({ title: 'Reset All Fields', message: 'Deactivate all dynamic fields? Record data is preserved.', type: 'confirm', confirmText: 'Deactivate All' });
            if (!confirmed) return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const deactivations = this.dynamicFields.filter(f => f.active).map(f =>
                fetch(APP_BASE + `/admin/config/fields/${f.id}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ label: f.label, type: f.type, category: f.category, required: f.required ?? false, active: false })
                })
            );
            await Promise.all(deactivations);
            await this.loadDynamicFields();
            this.showToast('All fields deactivated', 'success');
        });

        document.getElementById('resetAppearanceBtn')?.addEventListener('click', async () => {
            const confirmed = await window.modal.show({ title: 'Reset Appearance', message: 'Reset all appearance settings to platform defaults?', type: 'confirm', confirmText: 'Reset' });
            if (!confirmed) return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const fd = new FormData();
            fd.append('reset_appearance', '1');
            try {
                const res = await fetch(APP_BASE + '/admin/config/appearance', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf }, body: fd });
                const result = await res.json();
                if (!res.ok) throw new Error(result.message);
                this.showToast('Appearance reset to defaults', 'success');
                setTimeout(() => location.reload(), 1000);
            } catch (err) { this.showToast('Error: ' + err.message, 'error'); }
        });
    }

    // General Settings form (localization only)
    bindGeneralForm() {
        document.getElementById('generalForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            await this.saveGeneralConfig();
        });
        
        // Mail form
        document.getElementById('mailForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            await this.saveMailConfig();
        });
        
        document.getElementById('testMailBtn')?.addEventListener('click', async () => {
            await this.sendTestEmail();
        });
    }

    async saveGeneralConfig() {
        const config = {};
        const formData = new FormData(document.getElementById('generalForm'));
        for (const [key, value] of formData.entries()) {
            if (key.startsWith('config_')) {
                config[key.replace('config_', '')] = value;
            }
        }
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        try {
            const res = await fetch(APP_BASE + '/admin/config/scanner', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify(config)
            });
            if (!res.ok) throw new Error('Server error ' + res.status);
            const result = await res.json();
            this.showToast(result.message || 'General settings saved', 'success');
        } catch (err) {
            this.showToast('Error saving settings: ' + err.message, 'error');
        }
    }

    async saveMailConfig() {
        const formData = new FormData(document.getElementById('mailForm'));
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        try {
            const res = await fetch(APP_BASE + '/admin/config/mail', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf },
                body: formData
            });
            if (!res.ok) throw new Error('Server error ' + res.status);
            const result = await res.json();
            this.showToast(result.message || 'Mail settings saved', 'success');
        } catch (err) {
            this.showToast('Error saving mail settings: ' + err.message, 'error');
        }
    }

    async sendTestEmail() {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const btn = document.getElementById('testMailBtn');
        btn.disabled = true;
        btn.textContent = 'Sending...';
        try {
            const res = await fetch(APP_BASE + '/admin/config/mail/test', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf }
            });
            const result = await res.json();
            if (!res.ok) throw new Error(result.message || 'Server error ' + res.status);
            this.showToast(result.message || 'Test email sent', 'success');
        } catch (err) {
            this.showToast('Error: ' + err.message, 'error');
        } finally {
            btn.disabled = false;
            btn.textContent = '📤 Send Test Email';
        }
    }

    async loadGeneralConfigs() {
        const appTimezone = '{{ config("app.timezone") }}';
        // Default timezone select to app timezone before loading saved value
        const tzSelect = document.getElementById('config_general.timezone');
        if (tzSelect) {
            // Try to select the app timezone; fall back to UTC
            const match = Array.from(tzSelect.options).find(o => o.value === appTimezone);
            tzSelect.value = match ? appTimezone : 'UTC';
        }

        try {
            const res = await fetch(APP_BASE + '/admin/config/scanner');
            if (!res.ok) return;
            const configs = await res.json();
            Object.keys(configs).forEach(key => {
                const input = document.getElementById('config_' + key);
                if (!input) return;
                input.value = configs[key].config_value;
            });
        } catch (err) {
            console.error('Could not load general configs:', err);
        }
    }

    // Scanner form
    bindScannerForm() {
        document.getElementById('scannerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            await this.saveScannerConfig();
        });

        document.getElementById('resetScannerBtn').addEventListener('click', async () => {
            const confirmed = await window.modal.show({
                title: 'Reset Scanner Settings',
                message: 'Reset all scanner settings to defaults?',
                type: 'confirm',
                confirmText: 'Reset'
            });
            if (!confirmed) return;
            document.getElementById('config_scanner.interval').value         = 2;
            document.getElementById('config_scanner.auto_submit').checked    = true;
            document.getElementById('config_scanner.sound_feedback').checked = true;
            document.getElementById('config_scanner.default_camera').value   = 'back';
            document.getElementById('config_scanner.timeout').value          = 30;
            document.getElementById('config_scanner.zoom_level').value       = 1;
            this.showToast('Settings reset to defaults', 'info');
        });
    }

    async saveScannerConfig() {
        const config = {};
        // Pre-set all checkboxes to false — unchecked ones are absent from FormData
        document.querySelectorAll('#scannerForm input[type="checkbox"]').forEach(cb => {
            if (cb.name.startsWith('config_')) {
                config[cb.name.replace('config_', '')] = false;
            }
        });
        const formData = new FormData(document.getElementById('scannerForm'));
        for (const [key, value] of formData.entries()) {
            if (key.startsWith('config_')) {
                config[key.replace('config_', '')] = (value === 'on') ? true : value;
            }
        }
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (!csrf) { this.showToast('Security token missing', 'error'); return; }
        try {
            const res = await fetch(APP_BASE + '/admin/config/scanner', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify(config)
            });
            if (!res.ok) throw new Error('Server error ' + res.status);
            const result = await res.json();
            this.showToast(result.message || 'Scanner settings saved', 'success');
        } catch (err) {
            this.showToast('Error saving scanner settings: ' + err.message, 'error');
        }
    }

    async loadScannerConfigs() {
        try {
            const res = await fetch(APP_BASE + '/admin/config/scanner');
            if (!res.ok) return;
            const configs = await res.json();
            // configs keyed by config_key e.g. 'scanner.interval'
            // input IDs are prefixed 'config_' e.g. 'config_scanner.interval'
            Object.keys(configs).forEach(key => {
                const input = document.getElementById('config_' + key);
                if (!input) return;
                if (input.type === 'checkbox') {
                    const v = configs[key].config_value;
                    input.checked = v === 'true' || v === '1' || v === true;
                } else {
                    input.value = configs[key].config_value;
                }
            });
        } catch (err) {
            console.error('Could not load scanner configs:', err);
        }
    }

    // Dynamic fields
    bindFieldTypeChange() {
        document.getElementById('fieldType').addEventListener('change', (e) => {
            document.getElementById('optionsGroup').style.display =
                e.target.value === 'select' ? 'block' : 'none';
        });
    }

    bindSeedButtons() {
        const csrf = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const seed = async (type, btn) => {
            btn.disabled = true;
            btn.textContent = 'Seeding...';
            try {
                const res = await fetch(APP_BASE + '/admin/config/seed', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf() },
                    body: JSON.stringify({ type })
                });
                const result = await res.json();
                if (!res.ok) throw new Error(result.message || 'Server error');
                this.showToast(result.message, 'success');
            } catch (err) {
                this.showToast('Error: ' + err.message, 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = type === 'instructors' ? 'Seed Instructors' : 'Seed Students';
            }
        };
        document.getElementById('seedInstructorsBtn')?.addEventListener('click', (e) => seed('instructors', e.currentTarget));
        document.getElementById('seedStudentsBtn')?.addEventListener('click', (e) => seed('students', e.currentTarget));
    }

    bindFieldModalButtons() {
        document.getElementById('addFieldBtn').addEventListener('click', () => {
            this.openFieldModal();
        });
        document.getElementById('fieldModalClose').addEventListener('click', () => {
            this.closeFieldModal();
        });
        document.getElementById('fieldModalCancel').addEventListener('click', () => {
            this.closeFieldModal();
        });
        document.getElementById('fieldModalSave').addEventListener('click', async () => {
            await this.saveField();
        });
        // Close on backdrop click
        document.getElementById('fieldModal').addEventListener('click', (e) => {
            if (e.target === document.getElementById('fieldModal')) {
                this.closeFieldModal();
            }
        });
        // Close on Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && document.getElementById('fieldModal').classList.contains('open')) {
                this.closeFieldModal();
            }
        });
    }

    async loadDynamicFields() {
        try {
            const res = await fetch(APP_BASE + '/admin/config/fields?include_inactive=1');
            if (!res.ok) throw new Error('Failed to load fields');
            this.dynamicFields = await res.json();
            this.renderFieldsForCategory(this.currentCategory);
        } catch (err) {
            this.showToast('Error loading dynamic fields', 'error');
        }
    }

    renderFieldsForCategory(category) {
        const list   = document.getElementById('fieldsList');
        const fields = this.dynamicFields.filter(f => f.category === category);

        if (fields.length === 0) {
            list.innerHTML = `
                <div class="empty-state">
                    <div class="empty-state-icon">📝</div>
                    <div class="empty-state-title">No fields configured</div>
                    <div class="empty-state-description">Add your first dynamic field to get started</div>
                </div>`;
            return;
        }

        list.innerHTML = fields.map(field => `
            <div class="field-item${field.active ? '' : ' inactive'}" data-id="${field.id}">
                ${field.active ? '<span class="field-drag-handle" title="Drag to reorder">☰</span>' : ''}
                <span class="field-type-badge">${this.esc(field.type)}</span>
                <div class="field-info">
                    <div class="field-name">${this.esc(field.label)}</div>
                    <div class="field-meta">${this.esc(field.name)}${field.required ? ' · required' : ''}${field.active ? '' : ' · <span style="color:var(--danger,#ef4444)">deactivated</span>'}</div>
                </div>
                <div class="field-actions">
                    ${field.active
                        ? `<button class="btn btn-sm btn-secondary" data-edit-id="${field.id}">Edit</button>
                           <button class="btn btn-sm btn-danger" data-delete-id="${field.id}">Delete</button>`
                        : `<button class="btn btn-sm btn-success" data-restore-id="${field.id}">Restore</button>`
                    }
                </div>
            </div>`).join('');

        list.querySelectorAll('[data-edit-id]').forEach(btn => {
            btn.addEventListener('click', () => this.openEditModal(parseInt(btn.dataset.editId)));
        });
        list.querySelectorAll('[data-delete-id]').forEach(btn => {
            btn.addEventListener('click', () => this.deleteField(parseInt(btn.dataset.deleteId)));
        });
        list.querySelectorAll('[data-restore-id]').forEach(btn => {
            btn.addEventListener('click', () => this.restoreField(parseInt(btn.dataset.restoreId)));
        });
    }

    esc(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;').replace(/</g, '&lt;')
            .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    showToast(message, type = 'info') {
        window.toast?.show(message, type);
    }

    openFieldModal() {
        document.getElementById('fieldModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    closeFieldModal() {
        const overlay = document.getElementById('fieldModal');
        overlay.classList.remove('open');
        delete overlay.dataset.editId;
        document.body.style.overflow = '';
        document.getElementById('fieldModalTitle').textContent = 'Add Dynamic Field';
        document.getElementById('fieldName').readOnly = false;
        document.getElementById('fieldForm').reset();
        document.getElementById('optionsGroup').style.display = 'none';
    }

    openEditModal(fieldId) {
        const field = this.dynamicFields.find(f => f.id === fieldId);
        if (!field) return;
        document.getElementById('fieldName').value        = field.name;
        document.getElementById('fieldName').readOnly     = true;
        document.getElementById('fieldLabel').value       = field.label;
        document.getElementById('fieldType').value        = field.type;
        document.getElementById('fieldCategory').value    = field.category;
        document.getElementById('fieldRequired').checked  = !!field.required;
        document.getElementById('fieldPlaceholder').value = field.placeholder || '';
        document.getElementById('fieldHelpText').value    = field.help_text   || '';
        document.getElementById('fieldOptions').value     = field.options ? field.options.join(', ') : '';
        document.getElementById('optionsGroup').style.display = field.type === 'select' ? 'block' : 'none';
        document.getElementById('fieldModal').dataset.editId  = fieldId;
        document.getElementById('fieldModalTitle').textContent = 'Edit Dynamic Field';
        this.openFieldModal();
    }

    async saveField() {
        const fieldData = {
            name:        document.getElementById('fieldName').value.trim(),
            label:       document.getElementById('fieldLabel').value.trim(),
            type:        document.getElementById('fieldType').value,
            category:    document.getElementById('fieldCategory').value,
            required:    document.getElementById('fieldRequired').checked,
            placeholder: document.getElementById('fieldPlaceholder').value.trim(),
            help_text:   document.getElementById('fieldHelpText').value.trim(),
            options:     document.getElementById('fieldOptions').value
                ? document.getElementById('fieldOptions').value.split(',').map(o => o.trim()).filter(Boolean)
                : null
        };

        if (!fieldData.name || !fieldData.label || !fieldData.type) {
            this.showToast('Please fill in all required fields', 'error');
            return;
        }

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (!csrf) { this.showToast('Security token missing', 'error'); return; }

        const editId = document.getElementById('fieldModal').dataset.editId;
        const url    = editId ? APP_BASE + `/admin/config/fields/${editId}` : APP_BASE + '/admin/config/fields';
        const method = editId ? 'PUT' : 'POST';

        try {
            const res = await fetch(url, {
                method,
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify(fieldData)
            });
            if (!res.ok) throw new Error('Server error ' + res.status);
            const result = await res.json();
            this.closeFieldModal();
            this.showToast(result.message || 'Field saved', 'success');
            await this.loadDynamicFields();
        } catch (err) {
            this.showToast('Error saving field: ' + err.message, 'error');
        }
    }

    async deleteField(fieldId) {
        const confirmed = await window.modal.show({
            title: 'Delete Field',
            message: 'Are you sure you want to delete this field? This cannot be undone.',
            type: 'confirm',
            confirmText: 'Delete'
        });
        if (!confirmed) return;

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        try {
            const res = await fetch(APP_BASE + `/admin/config/fields/${fieldId}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrf }
            });

            const result = await res.json();

            if (res.status === 422 && result.blocked) {
                // Field has data — offer to deactivate instead
                const deactivate = await window.modal.show({
                    title: 'Cannot Delete',
                    message: result.message + '<br><br>Would you like to <strong>deactivate</strong> it instead? Deactivated fields are hidden from forms but their data is preserved.',
                    type: 'confirm',
                    confirmText: 'Deactivate'
                });
                if (!deactivate) return;
                await this.deactivateField(fieldId, result.field_label);
                return;
            }

            if (!res.ok) throw new Error(result.message || 'Server error ' + res.status);

            this.showToast(result.message || 'Field deleted', 'success');
            await this.loadDynamicFields();
        } catch (err) {
            this.showToast('Error: ' + err.message, 'error');
        }
    }

    async restoreField(fieldId) {
        const field = this.dynamicFields.find(f => f.id === fieldId);
        const label = field?.label ?? 'Field';
        const confirmed = await window.modal.show({
            title: 'Restore Field',
            message: `Restore <strong>${this.esc(label)}</strong>? It will appear on forms again.`,
            type: 'confirm',
            confirmText: 'Restore'
        });
        if (!confirmed) return;

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        try {
            const res = await fetch(APP_BASE + `/admin/config/fields/${fieldId}/restore`, {
                method: 'PATCH',
                headers: { 'X-CSRF-TOKEN': csrf }
            });
            const result = await res.json();
            if (!res.ok) throw new Error(result.message || 'Server error ' + res.status);
            this.showToast(result.message || 'Field restored', 'success');
            await this.loadDynamicFields();
        } catch (err) {
            this.showToast('Error restoring field: ' + err.message, 'error');
        }
    }

    async deactivateField(fieldId, label) {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        // We need the full field data to send a valid PUT — fetch it from our cached list
        const field = this.dynamicFields.find(f => f.id === fieldId);
        if (!field) { this.showToast('Field not found in cache', 'error'); return; }

        try {
            const res = await fetch(APP_BASE + `/admin/config/fields/${fieldId}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({
                    label:    field.label,
                    type:     field.type,
                    category: field.category,
                    required: field.required ?? false,
                    active:   false
                })
            });
            const result = await res.json();
            if (!res.ok) throw new Error(result.message || 'Server error ' + res.status);
            this.showToast(`'${label}' has been deactivated.`, 'success');
            await this.loadDynamicFields();
        } catch (err) {
            this.showToast('Error deactivating field: ' + err.message, 'error');
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.configManager = new ConfigurationManager();
});
</script>

@endsection
