@extends('layouts.app')

@section('title', 'QR/Barcode Scanner')
@push('page-hint')
<x-page-hint icon="📷" dismiss-key="scanner">
    Select an <strong>event</strong> first, then scan using the camera or plug in a hardware barcode scanner.
    The hardware scanner input is always active — just scan and it auto-submits.
    <strong>Single scan</strong> mode marks present once; <strong>Time In/Out</strong> mode requires two scans per person.
</x-page-hint>
@endpush
@section('content')
{{-- jsQR fallback for browsers without BarcodeDetector (Firefox, Brave, Safari) --}}
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
<div class="scanner-container">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
        <div>
            <h1 style="font-size:1.25rem;font-weight:700;color:var(--text-primary);line-height:1.2;">QR/Barcode Scanner</h1>
            <p style="font-size:0.8rem;color:var(--text-secondary);margin-top:2px;">Scan an ID to mark attendance</p>
        </div>
    </div>

    {{-- Event selector --}}
    <div class="event-bar">
        <label class="form-label" style="margin:0;white-space:nowrap;">Event</label>
        <select id="eventSelect" class="form-select">
            <option value="">— Lookup only (no attendance) —</option>
            @foreach($events as $event)
                <option value="{{ $event->id }}"
                    data-mode="{{ $event->attendance_mode ?? 'single' }}"
                    data-end="{{ $event->end_date ? $event->end_date->timestamp * 1000 : '' }}">
                    {{ $event->name }}
                    ({{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y') }}
                    @if($event->end_date) — {{ \Carbon\Carbon::parse($event->end_date)->format('M d h:i A') }}@endif)
                </option>
            @endforeach
        </select>
        <select id="statusSelect" class="form-select" style="max-width:140px;" title="Manual status override — auto-calculated when event has time rules">
            <option value="present">Present</option>
            <option value="late">Late</option>
            <option value="absent">Absent</option>
        </select>
        <span id="noEventHint" style="font-size:0.8rem;color:var(--warning);white-space:nowrap;">⚠ No event selected — scans will look up records only</span>
    </div>

    {{-- Hardware scanner input (always visible, auto-focused) --}}
    <div style="display:flex;align-items:center;gap:8px;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:10px 14px;margin-bottom:16px;">
        <span style="font-size:1rem;">🔌</span>
        <div style="flex:1;">
            <div style="font-size:0.75rem;font-weight:600;color:var(--text-secondary);margin-bottom:2px;">HARDWARE SCANNER / MANUAL INPUT</div>
            <input type="text" id="manualInput" class="form-input"
                   placeholder="Focus here, then scan barcode or type ID + Enter"
                   style="width:100%;border:none;padding:0;font-size:0.875rem;background:transparent;outline:none;"
                   autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false">
        </div>
        <button id="manualBtn" class="btn btn-secondary btn-sm">Lookup</button>
        <span id="hwScannerStatus" style="font-size:0.7rem;color:var(--success);display:none;">⚡ Scanner active</span>
        <span id="cooldownIndicator" style="font-size:0.7rem;font-weight:600;color:var(--warning);display:none;">⏳ <span id="cooldownSecs"></span>s</span>
    </div>

    <div class="scanner-main">
        {{-- Camera panel --}}
        <div class="scanner-card">
            <div class="scanner-viewport" id="viewport">
                <video id="cameraFeed" autoplay playsinline muted></video>
                <canvas id="scanCanvas" style="display:none;"></canvas>
                <div class="scan-overlay">
                    <div class="scan-corners">
                        <div class="corner tl"></div><div class="corner tr"></div>
                        <div class="corner bl"></div><div class="corner br"></div>
                    </div>
                    <div class="scan-line" id="scanLine"></div>
                </div>
                <div class="viewport-placeholder" id="placeholder">
                    <div style="font-size:3rem;">📷</div>
                    <div style="margin-top:8px;font-weight:500;">Camera not started</div>
                </div>
            </div>

            <div class="scanner-controls">
                <div class="control-group">
                    <button id="startBtn" class="btn btn-primary"><span>▶</span> Start Camera</button>
                    <button id="stopBtn"  class="btn btn-secondary" disabled><span>⏹</span> Stop</button>
                    <button id="flipBtn"  class="btn btn-ghost"><span>🔄</span> Flip</button>
                </div>
            </div>

            {{-- Result card --}}
            <div id="resultCard" class="result-card" style="display:none;">
                <div class="result-header">
                    <span id="resultIcon">✅</span>
                    <span id="resultTitle">Record Found</span>
                </div>
                <div id="resultBody" class="result-body"></div>
                <div id="resultActions" class="result-actions"></div>
            </div>
        </div>

        {{-- Side panel --}}
        <div class="scanner-info">
            <span id="scanCount" style="display:none;">0</span>
            <span id="markedCount" style="display:none;">0</span>
            <span id="sessionTime" style="display:none;">00:00</span>

            <div class="recent-scans">
                <h3 class="info-title">Recent Scans</h3>
                <div id="recentList">
                    <div class="empty-state" style="padding:16px 0;">
                        <div class="empty-state-icon">📋</div>
                        <div class="empty-state-title">No scans yet</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.scanner-container { max-width: 1100px; margin: 0 auto; padding: 24px; }
.scanner-header    { text-align: center; margin-bottom: 24px; }

.event-bar {
    display: flex; align-items: center; gap: 12px;
    background: var(--surface); border: 1px solid var(--border);
    border-radius: var(--radius); padding: 12px 16px;
    margin-bottom: 20px; flex-wrap: wrap;
}

.scanner-main {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 20px;
}

.scanner-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.scanner-viewport {
    position: relative;
    width: 100%;
    aspect-ratio: 4/3;
    background: #000;
    border-radius: var(--radius);
    overflow: hidden;
}

#cameraFeed {
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
}

.scan-overlay {
    position: absolute; inset: 0;
    pointer-events: none;
}

.scan-corners { position: absolute; inset: 18%; }
.corner {
    position: absolute; width: 22px; height: 22px;
    border: 3px solid #3b82f6;
}
.corner.tl { top:0; left:0;  border-right:none; border-bottom:none; }
.corner.tr { top:0; right:0; border-left:none;  border-bottom:none; }
.corner.bl { bottom:0; left:0;  border-right:none; border-top:none; }
.corner.br { bottom:0; right:0; border-left:none;  border-top:none; }

.scan-line {
    position: absolute;
    left: 18%; right: 18%;
    height: 2px;
    background: linear-gradient(90deg, transparent, #3b82f6, transparent);
    animation: scanMove 2s linear infinite;
    display: none;
}
.scan-line.active { display: block; }
@keyframes scanMove {
    0%   { top: 18%; }
    50%  { top: 82%; }
    100% { top: 18%; }
}

.corner.cooldown { border-color: var(--warning) !important; transition: border-color 0.2s; }

.viewport-placeholder {
    position: absolute; inset: 0;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    color: #9ca3af;
    background: #111;
}

.scanner-controls { display: flex; flex-direction: column; gap: 10px; }
.control-group    { display: flex; gap: 10px; flex-wrap: wrap; }
.manual-row       { display: flex; gap: 8px; }
.manual-row .form-input { flex: 1; }

/* Result card */
.result-card {
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
}
.result-header {
    display: flex; align-items: center; gap: 10px;
    padding: 12px 16px;
    font-weight: 600; font-size: 1rem;
    background: var(--background);
    border-bottom: 1px solid var(--border);
}
.result-body {
    padding: 14px 16px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px 20px;
    font-size: 0.875rem;
}
.result-field-label {
    font-size: 0.7rem; font-weight: 600; text-transform: uppercase;
    letter-spacing: 0.05em; color: var(--text-secondary); margin-bottom: 2px;
}
.result-field-value { font-weight: 500; color: var(--text-primary); }
.result-actions {
    display: flex; gap: 10px;
    padding: 12px 16px;
    border-top: 1px solid var(--border);
    background: var(--background);
}

/* Side panel */
.scanner-info  { display: flex; flex-direction: column; gap: 16px; }
.info-card, .recent-scans {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 16px;
}
.info-title   { font-size: 0.9rem; font-weight: 600; margin-bottom: 12px; color: var(--text-primary); }
.info-content { display: flex; flex-direction: column; gap: 8px; }
.info-item    { display: flex; justify-content: space-between; align-items: center; }
.info-label   { font-size: 0.8rem; color: var(--text-secondary); }
.info-value   { font-size: 0.875rem; font-weight: 600; color: var(--text-primary); }

.scan-log-item {
    display: flex; justify-content: space-between; align-items: flex-start;
    padding: 8px 0;
    border-bottom: 1px solid var(--border);
    font-size: 0.8rem;
    gap: 8px;
}
.scan-log-item:last-child { border-bottom: none; }
.scan-log-name  { font-weight: 500; color: var(--text-primary); }
.scan-log-meta  { color: var(--text-secondary); font-size: 0.72rem; }
.scan-log-badge { flex-shrink: 0; }

@media (max-width: 768px) {
    .scanner-main { grid-template-columns: 1fr; }
}
</style>

<script>
const SCANNER_USER_ID = {{ auth()->id() }};

// attendance mode: 'single' | 'time_in_out'
class ScannerApp {
    constructor() {
        this.stream        = null;
        this.detector      = null;
        this.useJsQr       = false;
        this.rafId         = null;
        this.facingMode    = 'environment';
        this.pendingRecord    = null;
        this.pendingScanData  = null;
        this.csrf             = document.querySelector('meta[name="csrf-token"]')?.content;
        this.scanIntervalMs   = 3000; // default; overridden by config on first scan
        this.lastScanTime     = 0;    // global cooldown across all input methods

        // Per-session state (persisted)
        this.scanCount    = 0;
        this.markedCount  = 0;
        this.sessionStart = Date.now();
        this.recentLog    = [];
        this.lastEventId  = '';

        this.init();
    }

    // ── sessionStorage helpers ──────────────────────────────────────────────
    sessionKey(eventId) {
        return 'scanner_' + SCANNER_USER_ID + '_' + (eventId || 'none');
    }

    saveSession() {
        const eventId = document.getElementById('eventSelect').value;
        const data = {
            scanCount:    this.scanCount,
            markedCount:  this.markedCount,
            sessionStart: this.sessionStart,
            recentLog:    this.recentLog,
            savedAt:      Date.now(),
        };
        try { sessionStorage.setItem(this.sessionKey(eventId), JSON.stringify(data)); } catch (_) {}
    }

    loadSession(eventId) {
        try {
            const raw = sessionStorage.getItem(this.sessionKey(eventId));
            if (!raw) return null;
            return JSON.parse(raw);
        } catch (_) { return null; }
    }

    applySession(eventId) {
        const saved = this.loadSession(eventId);
        if (saved) {
            this.scanCount    = saved.scanCount    || 0;
            this.markedCount  = saved.markedCount  || 0;
            this.sessionStart = saved.sessionStart || Date.now();
            this.recentLog    = saved.recentLog    || [];
        } else {
            this.scanCount    = 0;
            this.markedCount  = 0;
            this.sessionStart = Date.now();
            this.recentLog    = [];
        }
        document.getElementById('scanCount').textContent   = this.scanCount;
        document.getElementById('markedCount').textContent = this.markedCount;
        if (this.recentLog.length) this.renderLog();
        else document.getElementById('recentList').innerHTML =
            '<div class="empty-state" style="padding:16px 0;"><div class="empty-state-icon">📋</div><div class="empty-state-title">No scans yet</div></div>';
    }
    // ───────────────────────────────────────────────────────────────────────

    init() {
        document.getElementById('startBtn').addEventListener('click', () => this.startCamera());
        document.getElementById('stopBtn').addEventListener('click',  () => this.stopCamera());
        document.getElementById('flipBtn').addEventListener('click',  () => this.flipCamera());
        document.getElementById('manualBtn').addEventListener('click', () => this.manualLookup());

        // HID barcode scanner support — debounced keydown on manualInput
        // Hardware scanners type fast then send Enter; debounce prevents partial lookups
        const manualInput = document.getElementById('manualInput');
        let hwBuffer = '';
        let hwTimer  = null;
        manualInput.addEventListener('keydown', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(hwTimer);
                this.manualLookup();
                return;
            }
            // Detect rapid input (HID scanner fires chars < 30ms apart)
            clearTimeout(hwTimer);
            hwTimer = setTimeout(() => {
                // If input has value after 80ms of silence and no Enter, it's manual typing — do nothing
            }, 80);
        });

        // Auto-focus after Select2 init — use setTimeout to run after Select2 steals focus
        manualInput.focus();
        setTimeout(() => manualInput.focus(), 100);

        // Show ⚡ active indicator when input is focused
        const hwStatus = document.getElementById('hwScannerStatus');
        manualInput.addEventListener('focus', () => { if (hwStatus) hwStatus.style.display = ''; });
        manualInput.addEventListener('blur',  () => { if (hwStatus) hwStatus.style.display = 'none'; });

        // Re-focus after result card is dismissed so next scan goes straight in
        document.addEventListener('click', e => {
            if (e.target.id === 'dismissBtn') setTimeout(() => manualInput.focus(), 50);
        });

        // Global click refocus — only active when camera is NOT running.
        // When camera is active, the user is using camera scanning and we must not
        // steal focus from camera controls (Start/Stop/Flip buttons).
        // When camera is off, any click on non-interactive elements restores scanner focus
        // so a HID barcode scanner always fires into the input without manual clicking.
        document.addEventListener('click', e => {
            if (this.stream) return; // camera running — do not interfere
            const tag = e.target.tagName;
            const skip = ['BUTTON', 'SELECT', 'INPUT', 'TEXTAREA', 'A', 'OPTION'];
            if (skip.includes(tag)) return;
            if (e.target.closest('#resultActions')) return;
            if (e.target.closest('.select2-container')) return;
            setTimeout(() => manualInput.focus(), 0);
        });

        // Re-focus after Select2 closes its dropdown (event selection)
        // Safe in both camera and non-camera mode — selecting an event is intentional
        // and the user expects to scan immediately after, regardless of input method.
        if (window.$) {
            $(document).on('select2:close', () => setTimeout(() => manualInput.focus(), 50));
        }

        setInterval(() => this.tickTimer(), 1000);
        setInterval(() => this.pruneExpiredEvents(), 30000);

        const eventSelect  = document.getElementById('eventSelect');
        const statusSelect = document.getElementById('statusSelect');
        const noEventHint  = document.getElementById('noEventHint');

        const syncEventUI = () => {
            const hasEvent = !!eventSelect.value;
            const selOpt   = eventSelect.options[eventSelect.selectedIndex];
            const evtMode  = selOpt ? (selOpt.dataset.mode || 'single') : 'single';
            // Hide status select entirely for time_in_out — status is time-based, not manual
            statusSelect.style.display = (hasEvent && evtMode !== 'time_in_out') ? '' : 'none';
            noEventHint.style.display  = hasEvent ? 'none' : '';
            // Show mode badge on event bar
            let modeBadge = document.getElementById('eventModeBadge');
            if (!modeBadge) {
                modeBadge = document.createElement('span');
                modeBadge.id = 'eventModeBadge';
                modeBadge.style.cssText = 'font-size:0.7rem;font-weight:600;padding:2px 8px;border-radius:10px;white-space:nowrap;';
                eventSelect.parentNode.insertBefore(modeBadge, statusSelect.nextSibling);
            }
            if (hasEvent) {
                modeBadge.style.display = '';
                if (evtMode === 'time_in_out') {
                    modeBadge.textContent = '⏱ Time In / Out';
                    modeBadge.style.background = 'rgba(139,92,246,0.12)';
                    modeBadge.style.color = '#8b5cf6';
                } else {
                    modeBadge.textContent = '✔ Single Scan';
                    modeBadge.style.background = 'rgba(16,185,129,0.12)';
                    modeBadge.style.color = '#10b981';
                }
            } else {
                modeBadge.style.display = 'none';
            }
        };

        // When event changes, save current session then load the new one, reset timer
        eventSelect.addEventListener('change', () => {
            syncEventUI();
            this.sessionStart = Date.now();
            this.applySession(eventSelect.value);
            this.lastEventId = eventSelect.value;
        });

        syncEventUI();
        this.applySession(eventSelect.value);
        this.lastEventId = eventSelect.value;

        if ('BarcodeDetector' in window) {
            this.detector = new BarcodeDetector({ formats: [
                'qr_code','code_128','code_39','ean_13','ean_8','upc_a','upc_e','itf','data_matrix','pdf417','aztec'
            ]});
        } else if (typeof jsQR !== 'undefined') {
            this.useJsQr = true;
        } else {
            this.showToast('Camera scanning unavailable — use manual input', 'error');
            document.getElementById('startBtn').disabled = true;
        }
    }

    async startCamera() {
        try {
            this.stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: this.facingMode, width: { ideal: 1280 }, height: { ideal: 720 } }
            });
            const video = document.getElementById('cameraFeed');
            video.srcObject = this.stream;
            await video.play();
            document.getElementById('placeholder').style.display = 'none';
            document.getElementById('scanLine').classList.add('active');
            document.getElementById('startBtn').disabled = true;
            document.getElementById('stopBtn').disabled  = false;
            this.lastCode     = null;
            this.lastCodeTime = 0;
            this.scanLoop();
        } catch (err) {
            this.showToast('Camera error: ' + err.message, 'error');
        }
    }

    stopCamera() {
        cancelAnimationFrame(this.rafId);
        this.stream?.getTracks().forEach(t => t.stop());
        this.stream = null;
        const video = document.getElementById('cameraFeed');
        video.srcObject = null;
        document.getElementById('placeholder').style.display = 'flex';
        document.getElementById('scanLine').classList.remove('active');
        document.getElementById('startBtn').disabled = false;
        document.getElementById('stopBtn').disabled  = true;
    }

    async flipCamera() {
        this.facingMode = this.facingMode === 'environment' ? 'user' : 'environment';
        if (this.stream) { this.stopCamera(); await this.startCamera(); }
    }

    scanLoop() {
        const video  = document.getElementById('cameraFeed');
        const canvas = document.getElementById('scanCanvas');
        const ctx    = canvas.getContext('2d');
        this.lastCode     = this.lastCode     || null;
        this.lastCodeTime = this.lastCodeTime || 0;
        const detect = async () => {
            if (!this.stream) return;
            if (video.readyState === video.HAVE_ENOUGH_DATA) {
                try {
                    let code = null;
                    if (this.detector) {
                        const results = await this.detector.detect(video);
                        if (results.length > 0) code = results[0].rawValue;
                    } else if (this.useJsQr) {
                        canvas.width  = video.videoWidth;
                        canvas.height = video.videoHeight;
                        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                        const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                        const result = jsQR(imageData.data, imageData.width, imageData.height, { inversionAttempts: 'dontInvert' });
                        if (result) code = result.data;
                    }
                    if (code) {
                        const now = Date.now();
                        if (code !== this.lastCode || now - this.lastCodeTime > this.scanIntervalMs) {
                            this.lastCode     = code;
                            this.lastCodeTime = now;
                            await this.processCode(code);
                        }
                    }
                } catch (_) {}
            }
            this.rafId = requestAnimationFrame(detect);
        };
        this.rafId = requestAnimationFrame(detect);
    }

    async manualLookup() {
        const input = document.getElementById('manualInput');
        const code  = input.value.trim().replace(/\s+/g, '');
        if (!code) return;
        await this.processCode(code);
        input.value = '';
    }

    async processCode(code) {
        // Global scan cooldown — applies to both HID and camera input
        const now = Date.now();
        const remaining = this.scanIntervalMs - (now - this.lastScanTime);
        if (remaining > 0) {
            this.showCooldown(remaining);
            return;
        }
        this.lastScanTime = now;

        const eventId = document.getElementById('eventSelect').value;
        try {
            const res = await fetch('/scanner/scan', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf },
                body: JSON.stringify({ code, type: 'auto', event_id: eventId || null })
            });
            let data;
            const ct = res.headers.get('content-type') || '';
            if (ct.includes('application/json')) {
                data = await res.json();
            } else {
                const text = await res.text();
                console.error('Non-JSON:', res.status, text.substring(0, 200));
                this.showToast('Server error (' + res.status + ') — check console', 'error');
                return;
            }

            // Only count as scanned when the API returns a valid record
            if (!data.success) {
                this.showResultCard(false, code, null, null);
                this.showToast(data.message || 'Record not found', 'error');
                this.addToLog(null, 'not found', false, code);
                return;
            }

            this.scanCount++;
            document.getElementById('scanCount').textContent = this.scanCount;
            this.pendingRecord   = data.record;
            this.pendingScanData = data;
            // Update interval from config on every successful scan
            if (data.scan_interval) this.scanIntervalMs = data.scan_interval * 1000;
            this.saveSession();

            const status      = document.getElementById('statusSelect').value;
            const mode        = data.attendance_mode || 'single';
            const hasTimedIn  = !!data.has_timed_in;
            const hasTimedOut = !!data.has_timed_out;
            const autoSubmit  = !!data.auto_submit;

            // Auto-submit: skip result card and mark immediately
            if (autoSubmit && eventId) {
                if (hasTimedOut) {
                    this.showToast('Attendance already complete for ' + this.esc(data.record.name), 'warning');
                    setTimeout(() => document.getElementById('manualInput')?.focus(), 50);
                    return;
                }
                const action = (mode === 'time_in_out' && hasTimedIn) ? 'time_out' : 'time_in';
                await this.markAttendance(data.record.id, eventId, status, action, mode);
                return;
            }

            this.showResultCard(true, code, data.record, data);
        } catch (err) {
            this.showToast('Network error: ' + err.message, 'error');
        }
    }

    showResultCard(found, code, record, scanData) {
        const card    = document.getElementById('resultCard');
        const icon    = document.getElementById('resultIcon');
        const title   = document.getElementById('resultTitle');
        const body    = document.getElementById('resultBody');
        const actions = document.getElementById('resultActions');
        card.style.display = 'block';

        if (!found) {
            icon.textContent  = '❌';
            title.textContent = 'Not Found';
            body.innerHTML    = '<div style="grid-column:1/-1;color:var(--text-secondary);">No record matched: <code>' + this.esc(code) + '</code></div>';
            actions.innerHTML = '';
            return;
        }

        const mode        = scanData && scanData.attendance_mode ? scanData.attendance_mode : 'single';
        const hasTimedIn  = !!(scanData && scanData.has_timed_in);
        const hasTimedOut = !!(scanData && scanData.has_timed_out);

        icon.textContent  = hasTimedOut ? '✅' : (hasTimedIn ? '⏳' : '✅');
        title.textContent = hasTimedOut ? 'Already Completed' : (hasTimedIn ? 'Awaiting Time Out' : 'Record Found');

        body.innerHTML =
            '<div><div class="result-field-label">Name</div><div class="result-field-value">' + this.esc(record.name) + '</div></div>' +
            '<div><div class="result-field-label">Type</div><div class="result-field-value">' + this.esc(record.type) + '</div></div>' +
            '<div><div class="result-field-label">ID Number</div><div class="result-field-value" style="font-family:monospace;">' + this.esc(record.qr_code || '—') + '</div></div>' +
            '<div><div class="result-field-label">Attendance Mode</div><div class="result-field-value">' + (mode === 'time_in_out' ? '⏱ Time In / Out' : '✔ Single scan') + '</div></div>';

        const eventId = document.getElementById('eventSelect').value;
        const status  = document.getElementById('statusSelect').value;

        if (!eventId) {
            actions.innerHTML = '<div style="display:flex;align-items:center;gap:10px;width:100%;"><span style="font-size:0.8rem;color:var(--warning);">⚠ Select an event above to mark attendance.</span><button class="btn btn-secondary btn-sm" id="dismissBtn" style="margin-left:auto;">Dismiss</button></div>';
        } else if (hasTimedOut) {
            actions.innerHTML = '<span style="font-size:0.8rem;color:var(--success);">✔ Attendance complete for today.</span><button class="btn btn-secondary btn-sm" id="dismissBtn" style="margin-left:auto;">Dismiss</button>';
        } else if (mode === 'time_in_out' && hasTimedIn) {
            actions.innerHTML = '<button class="btn btn-warning" id="confirmAttBtn">⏱ Record Time Out</button><button class="btn btn-secondary" id="dismissBtn">Dismiss</button>';
            document.getElementById('confirmAttBtn').addEventListener('click', () => this.markAttendance(record.id, eventId, status, 'time_out', mode));
        } else if (mode === 'time_in_out') {
            actions.innerHTML = '<button class="btn btn-primary" id="confirmAttBtn">⏱ Record Time In</button><button class="btn btn-secondary" id="dismissBtn">Dismiss</button>';
            document.getElementById('confirmAttBtn').addEventListener('click', () => this.markAttendance(record.id, eventId, status, 'time_in', mode));
        } else {
            actions.innerHTML = '<button class="btn btn-primary" id="confirmAttBtn">✔ Mark ' + this.esc(status) + '</button><button class="btn btn-secondary" id="dismissBtn">Dismiss</button>';
            document.getElementById('confirmAttBtn').addEventListener('click', () => this.markAttendance(record.id, eventId, status, 'time_in', mode));
        }

        document.getElementById('dismissBtn').addEventListener('click', () => {
            card.style.display = 'none';
            this.pendingRecord   = null;
            this.pendingScanData = null;
        });
    }

    async markAttendance(recordId, eventId, status, action, mode) {
        try {
            const res = await fetch('/scanner/attendance', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf },
                body: JSON.stringify({ record_id: recordId, event_id: eventId, status, action })
            });
            let data;
            const ct = res.headers.get('content-type') || '';
            if (ct.includes('application/json')) {
                data = await res.json();
            } else {
                const text = await res.text();
                console.error('Non-JSON:', res.status, text.substring(0, 200));
                this.showToast('Server error (' + res.status + ') — check console', 'error');
                return;
            }
            this.showToast(data.message, data.success ? 'success' : 'error');
            if (data.success) {
                // For time_in_out: only count time_in as a new person marked; time_out is a completion
                if (action !== 'time_out') {
                    this.markedCount++;
                    document.getElementById('markedCount').textContent = this.markedCount;
                }
                // Log label: use action for time_in_out, status for single
                const logLabel = (mode === 'time_in_out') ? (action === 'time_out' ? 'time-out' : 'time-in') : status;
                this.addToLog(this.pendingRecord, logLabel, true, null);
                this.saveSession();
            } else {
                this.addToLog(this.pendingRecord, 'rejected', false, null);
            }
            document.getElementById('resultCard').style.display = 'none';
            this.pendingRecord   = null;
            this.pendingScanData = null;
            // Re-focus hardware scanner input
            setTimeout(() => document.getElementById('manualInput')?.focus(), 50);
        } catch (err) {
            this.showToast('Network error: ' + err.message, 'error');
        }
    }

    showCooldown(remainingMs) {
        const secs = Math.ceil(remainingMs / 1000);
        // HID bar indicator
        const ind  = document.getElementById('cooldownIndicator');
        const secsEl = document.getElementById('cooldownSecs');
        if (ind && secsEl) {
            secsEl.textContent = secs;
            ind.style.display = '';
            clearTimeout(this._cooldownHideTimer);
            this._cooldownHideTimer = setTimeout(() => { ind.style.display = 'none'; }, remainingMs + 100);
        }
        // Camera corner flash
        document.querySelectorAll('.corner').forEach(c => {
            c.classList.add('cooldown');
            clearTimeout(c._cooldownTimer);
            c._cooldownTimer = setTimeout(() => c.classList.remove('cooldown'), remainingMs + 100);
        });
    }

    addToLog(record, label, success, fallbackCode) {
        this.recentLog.unshift({ record, label, success, fallbackCode, time: new Date().toLocaleTimeString() });
        if (this.recentLog.length > 10) this.recentLog.pop();
        this.renderLog();
        this.saveSession();
    }

    renderLog() {
        const el = document.getElementById('recentList');
        const colors = { present: '#22c55e', late: '#f59e0b', absent: '#ef4444', 'time-in': '#3b82f6', 'time-out': '#8b5cf6', rejected: '#f59e0b', 'not found': '#ef4444' };
        el.innerHTML = this.recentLog.map(entry => {
            const name = entry.record && entry.record.name ? entry.record.name : (entry.fallbackCode ? entry.fallbackCode : '—');
            const sub  = entry.record && entry.record.type ? entry.record.type : (entry.success ? '' : 'unrecognized');
            return '<div class="scan-log-item">' +
                '<div><div class="scan-log-name">' + this.esc(name) + '</div>' +
                '<div class="scan-log-meta">' + entry.time + (sub ? ' · ' + this.esc(sub) : '') + '</div></div>' +
                '<span class="scan-log-badge badge" style="background:' + (colors[entry.label] || '#6b7280') + ';color:#fff;font-size:0.7rem;">' + this.esc(entry.label) + '</span>' +
                '</div>';
        }).join('');
    }

    pruneExpiredEvents() {
        const now = Date.now();
        const select = document.getElementById('eventSelect');
        const currentVal = select.value;
        let removedCurrent = false;
        Array.from(select.options).forEach(opt => {
            if (!opt.dataset.end) return;
            if (parseInt(opt.dataset.end) < now) {
                if (opt.value === currentVal) removedCurrent = true;
                opt.remove();
                if (window.$) $('#eventSelect').trigger('change.select2');
            }
        });
        if (removedCurrent) {
            select.value = '';
            if (window.$) $('#eventSelect').val('').trigger('change');
            this.showToast('The selected event has ended and was removed from the list.', 'warning');
            const eventSelect = document.getElementById('eventSelect');
            this.sessionStart = Date.now();
            this.applySession(eventSelect.value);
        }
    }

    tickTimer() {
        const s  = Math.floor((Date.now() - this.sessionStart) / 1000);
        const mm = String(Math.floor(s / 60)).padStart(2, '0');
        const ss = String(s % 60).padStart(2, '0');
        document.getElementById('sessionTime').textContent = mm + ':' + ss;
    }

    esc(str) {
        return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    showToast(msg, type) { window.toast && window.toast.show(msg, type); }
}

document.addEventListener('DOMContentLoaded', () => {
    // Init Select2 on event dropdown before ScannerApp so native change events still fire
    if (window.$) {
        $('#eventSelect').select2({
            placeholder: '\u2014 Lookup only (no attendance) \u2014',
            allowClear: true,
            width: '100%',
        });
    }
    new ScannerApp();
});
</script>
@endsection
