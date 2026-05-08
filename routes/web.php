<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Legal pages — fully public
Route::get('/terms', fn() => view('legal.terms'))->name('terms');
Route::get('/privacy', fn() => view('legal.privacy'))->name('privacy');
Route::get('/about', fn() => view('legal.about'))->name('about');

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    // Fix 6.1 — rate limit registration to 5 attempts per minute per IP
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
    // Registration flow pages
    Route::get('/register/pending', [\App\Http\Controllers\VerificationController::class, 'pending'])->name('register.pending');
    Route::get('/verify-email/{token}', [\App\Http\Controllers\VerificationController::class, 'verify'])->name('register.verify')->middleware('throttle:10,1');
    Route::get('/resend-verification', [\App\Http\Controllers\VerificationController::class, 'showResend'])->name('register.resend.form');
    Route::post('/resend-verification', [\App\Http\Controllers\VerificationController::class, 'resend'])->name('register.resend')->middleware('throttle:5,1');
    // Password reset routes
    Route::get('/forgot-password', [\App\Http\Controllers\ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\ForgotPasswordController::class, 'sendResetLink'])->name('password.email')->middleware('throttle:5,1');
    Route::get('/reset-password/{token}', [\App\Http\Controllers\ResetPasswordController::class, 'showForm'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\ResetPasswordController::class, 'reset'])->name('password.update')->middleware('throttle:5,1');
});

// Fix 1.7 — invite join routes are fully public (outside both guest and auth)
// Fix 6.2 — rate limit invite join to 10 attempts per minute per IP
Route::get('/join/{token}', [\App\Http\Controllers\InviteController::class, 'join'])->name('invite.join');
Route::post('/join/{token}', [\App\Http\Controllers\InviteController::class, 'register'])->name('invite.register')->middleware('throttle:10,1');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Stop impersonating — must be outside superadmin middleware (current auth is the tenant admin)
Route::middleware(['auth'])->post('/superadmin/stop-impersonating', [\App\Http\Controllers\SuperadminController::class, 'stopImpersonating'])->name('superadmin.stop-impersonating');

// Superadmin routes
Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/approvals', [\App\Http\Controllers\SuperadminController::class, 'approvals'])->name('approvals');
    Route::get('/', [\App\Http\Controllers\SuperadminController::class, 'dashboard'])->name('dashboard');
    Route::get('/tenants', [\App\Http\Controllers\SuperadminController::class, 'tenants'])->name('tenants.index');
    Route::get('/tenants/create', [\App\Http\Controllers\SuperadminController::class, 'createTenant'])->name('tenants.create');
    Route::post('/tenants', [\App\Http\Controllers\SuperadminController::class, 'storeTenant'])->name('tenants.store');
    Route::get('/tenants/{tenant}', [\App\Http\Controllers\SuperadminController::class, 'showTenant'])->name('tenants.show');
    Route::get('/tenants/{tenant}/edit', [\App\Http\Controllers\SuperadminController::class, 'editTenant'])->name('tenants.edit');
    Route::put('/tenants/{tenant}', [\App\Http\Controllers\SuperadminController::class, 'updateTenant'])->name('tenants.update');
    Route::delete('/tenants/{tenant}', [\App\Http\Controllers\SuperadminController::class, 'destroyTenant'])->name('tenants.destroy');
    Route::post('/tenants/{tenant}/toggle', [\App\Http\Controllers\SuperadminController::class, 'toggleTenant'])->name('tenants.toggle');
    Route::post('/tenants/{tenant}/approve', [\App\Http\Controllers\SuperadminController::class, 'approveTenant'])->name('tenants.approve');
    Route::post('/tenants/{tenant}/reject', [\App\Http\Controllers\SuperadminController::class, 'rejectTenant'])->name('tenants.reject');
    Route::post('/purge', [\App\Http\Controllers\SuperadminController::class, 'purgeTestData'])->name('purge');
    Route::get('/notifications', [\App\Http\Controllers\SuperadminController::class, 'notifications'])->name('notifications');
    Route::get('/notifications/create', [\App\Http\Controllers\SuperadminController::class, 'createNotification'])->name('notifications.create');
    Route::post('/notifications', [\App\Http\Controllers\SuperadminController::class, 'storeNotification'])->name('notifications.store');
    Route::get('/notifications/{notification}/edit', [\App\Http\Controllers\SuperadminController::class, 'editNotification'])->name('notifications.edit');
    Route::put('/notifications/{notification}', [\App\Http\Controllers\SuperadminController::class, 'updateNotification'])->name('notifications.update');
    Route::post('/notifications/{notification}/toggle', [\App\Http\Controllers\SuperadminController::class, 'toggleNotification'])->name('notifications.toggle');
    Route::delete('/notifications/{notification}', [\App\Http\Controllers\SuperadminController::class, 'destroyNotification'])->name('notifications.destroy');
    Route::post('/notifications/test', [\App\Http\Controllers\SuperadminController::class, 'testNotification'])->name('notifications.test');
    Route::post('/tenants/{tenant}/impersonate', [\App\Http\Controllers\SuperadminController::class, 'impersonate'])->name('impersonate');
});

Route::middleware('auth')->group(function () {
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'history'])->name('notifications.history');
    
    Route::post('/notifications/{notification}/read', function (\App\Models\PlatformNotification $notification) {
        \App\Models\PlatformNotificationRead::firstOrCreate([
            'notification_id' => $notification->id,
            'user_id'         => auth()->id(),
        ], ['read_at' => now()]);
        return response()->json(['success' => true]);
    })->name('notifications.read');

    Route::post('/notifications/{notification}/preview', [\App\Http\Controllers\SuperadminController::class, 'previewNotification'])->name('notifications.preview');

    Route::get('/sse/notifications', [\App\Http\Controllers\SseController::class, 'notifications'])->name('sse.notifications');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile routes — all authenticated users
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/avatar', [\App\Http\Controllers\ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
    Route::put('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');

    // Scanner routes — all authenticated users
    Route::get('/scanner', [\App\Http\Controllers\ScannerController::class, 'index'])->name('scanner');
    Route::post('/scanner/scan', [\App\Http\Controllers\ScannerController::class, 'scan'])->name('scanner.scan');
    Route::post('/scanner/attendance', [\App\Http\Controllers\ScannerController::class, 'markAttendance'])->name('scanner.attendance');
    // Fix 6.3 — debug route restricted to admin only
    Route::middleware('role:admin')->get('/scanner/debug/{code}', function ($code) {
        $tenantId = auth()->user()->tenant_id;
        $rows = DB::table('records')
            ->where('tenant_id', $tenantId)
            ->select('id', 'name', 'qr_code', 'barcode')
            ->get()
            ->map(fn($r) => [
                'id'       => $r->id,
                'name'     => $r->name,
                'qr_code'  => $r->qr_code,
                'barcode'  => $r->barcode,
                'qr_hex'   => bin2hex((string)$r->qr_code),
                'search'   => $code,
                'srch_hex' => bin2hex($code),
                'match'    => strtolower(trim((string)$r->qr_code)) === strtolower(trim($code)),
            ]);
        return response()->json($rows);
    });

    // Dynamic fields API — used by column toggle JS (session auth)
    Route::get('/api/dynamic-fields', [\App\Http\Controllers\ConfigurationController::class, 'apiDynamicFields'])->name('api.dynamic-fields');

    // Admin-only routes
    Route::middleware('role:admin')->group(function () {
        // Fix 1.1 — invite routes BEFORE resource to prevent {user} wildcard swallowing /invite
        Route::get('/users/invite', [\App\Http\Controllers\InviteController::class, 'create'])->name('invite.create');
        Route::post('/users/invite', [\App\Http\Controllers\InviteController::class, 'store'])->name('invite.store');

        Route::resource('users', \App\Http\Controllers\UserController::class);
        Route::post('/users/bulk-delete', [\App\Http\Controllers\UserController::class, 'bulkDelete'])->name('users.bulk-delete');
        Route::get('/users/bulk-export', [\App\Http\Controllers\UserController::class, 'bulkExport'])->name('users.bulk-export');

        // Department hierarchy — admin only for CRUD
        Route::resource('departments', \App\Http\Controllers\DepartmentsController::class)->except(['index', 'show']);
        Route::post('/departments/{department}/assign-instructor', [\App\Http\Controllers\DepartmentsController::class, 'assignInstructor'])->name('departments.assign-instructor');
        Route::delete('/departments/{department}/instructors/{instructor}', [\App\Http\Controllers\DepartmentsController::class, 'removeInstructor'])->name('departments.remove-instructor');
        Route::resource('subjects', \App\Http\Controllers\SubjectsController::class)->except(['index', 'show']);
        Route::post('/subjects/{subject}/assign-instructor', [\App\Http\Controllers\SubjectsController::class, 'assignInstructor'])->name('subjects.assign-instructor');
        Route::delete('/subjects/{subject}/instructors/{instructor}', [\App\Http\Controllers\SubjectsController::class, 'removeInstructor'])->name('subjects.remove-instructor');
        // enrollments destroy/update — admin only
        Route::resource('enrollments', \App\Http\Controllers\EnrollmentController::class)->only(['destroy', 'update']);

        // events edit/update/destroy handled in role:admin,staff,teacher group below

        // Fix 1.6 — attendance edit/update/destroy restricted to admin only
        Route::resource('attendance', \App\Http\Controllers\AttendanceController::class)->only(['edit', 'update', 'destroy']);

        // Configuration
        Route::get('/admin/configuration', [\App\Http\Controllers\ConfigurationController::class, 'index'])->name('admin.configuration');
        Route::get('/admin/config/tenant', [\App\Http\Controllers\ConfigurationController::class, 'getTenantInfo'])->name('admin.config.tenant');
        Route::post('/admin/config/appearance', [\App\Http\Controllers\ConfigurationController::class, 'saveAppearance'])->name('admin.config.appearance');
        Route::get('/admin/config/scanner', [\App\Http\Controllers\ConfigurationController::class, 'getScannerConfigs'])->name('admin.config.scanner');
        Route::post('/admin/config/scanner', [\App\Http\Controllers\ConfigurationController::class, 'saveScannerConfigs'])->name('admin.config.scanner.save');
        Route::post('/admin/config/mail', [\App\Http\Controllers\ConfigurationController::class, 'saveMailConfig'])->name('admin.config.mail.save');
        Route::post('/admin/config/mail/test', [\App\Http\Controllers\ConfigurationController::class, 'testMail'])->name('admin.config.mail.test');
        Route::get('/admin/config/fields', [\App\Http\Controllers\ConfigurationController::class, 'getDynamicFields'])->name('admin.config.fields');
        Route::get('/admin/config/fields/{category}', [\App\Http\Controllers\ConfigurationController::class, 'getDynamicFields'])->name('admin.config.fields.category');
        Route::post('/admin/config/fields', [\App\Http\Controllers\ConfigurationController::class, 'saveDynamicField'])->name('admin.config.fields.save');
        Route::put('/admin/config/fields/{id}', [\App\Http\Controllers\ConfigurationController::class, 'updateDynamicField'])->name('admin.config.fields.update');
        Route::patch('/admin/config/fields/{id}/restore', [\App\Http\Controllers\ConfigurationController::class, 'restoreDynamicField'])->name('admin.config.fields.restore');
        Route::delete('/admin/config/fields/{id}', [\App\Http\Controllers\ConfigurationController::class, 'deleteDynamicField'])->name('admin.config.fields.delete');
        Route::post('/admin/config/seed', [\App\Http\Controllers\ConfigurationController::class, 'seedTestData'])->name('admin.config.seed');
        Route::post('/admin/config/fields/reorder', [\App\Http\Controllers\ConfigurationController::class, 'reorderFields'])->name('admin.config.fields.reorder');
    });

    // Admin & Staff — records, reports CRUD, audit logs
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/audit-logs', [\App\Http\Controllers\AuditLogController::class, 'index'])->name('audit-logs');
        Route::get('/records/fields/{category}', [\App\Http\Controllers\ConfigurationController::class, 'getDynamicFields'])->name('records.fields');
        Route::resource('records', \App\Http\Controllers\RecordController::class)->except(['index', 'show']);
        Route::post('/records/bulk-delete', [\App\Http\Controllers\RecordController::class, 'bulkDelete'])->name('records.bulk-delete');
        Route::get('/records/bulk-export', [\App\Http\Controllers\RecordController::class, 'bulkExport'])->name('records.bulk-export');
        Route::resource('reports', \App\Http\Controllers\ReportController::class)->except(['index', 'show', 'edit', 'update']);
        Route::get('/reports/{report}/export', [\App\Http\Controllers\ReportController::class, 'export'])->name('reports.export');
    });

    // Admin, Staff & Instructor — attendance create/store, dept/subject/enrollment read-only
    Route::middleware('role:admin,staff,instructor')->group(function () {
        Route::resource('attendance', \App\Http\Controllers\AttendanceController::class)->only(['create', 'store']);
        // Dept / subject / enrollment read-only
        Route::get('/departments', [\App\Http\Controllers\DepartmentsController::class, 'index'])->name('departments.index');
        Route::get('/departments/{department}', [\App\Http\Controllers\DepartmentsController::class, 'show'])->name('departments.show');
        Route::get('/subjects', [\App\Http\Controllers\SubjectsController::class, 'index'])->name('subjects.index');
        Route::get('/subjects/{subject}', [\App\Http\Controllers\SubjectsController::class, 'show'])->name('subjects.show');
        Route::get('/enrollments', [\App\Http\Controllers\EnrollmentController::class, 'index'])->name('enrollments.index');
        Route::get('/subjects/{subject}/instructors', [\App\Http\Controllers\EnrollmentController::class, 'instructorsForSubject'])->name('subjects.instructors');
        Route::get('/subjects/{subject}/enrolled-records', [\App\Http\Controllers\EnrollmentController::class, 'enrolledRecordsForSubject'])->name('subjects.enrolled-records');
        // stubcode — instructor can create/store/edit/update/destroy own events (ownership enforced in controller)
        Route::resource('events', \App\Http\Controllers\EventController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    });

    // Admin & Staff — event bulk actions
    Route::middleware('role:admin,staff')->group(function () {
        Route::post('/events/bulk-delete', [\App\Http\Controllers\EventController::class, 'bulkDelete'])->name('events.bulk-delete');
        Route::get('/events/bulk-export', [\App\Http\Controllers\EventController::class, 'bulkExport'])->name('events.bulk-export');
        Route::post('/events/bulk-status', [\App\Http\Controllers\EventController::class, 'bulkStatus'])->name('events.bulk-status');
    });

    // Admin & Staff — enrollment create/store
    Route::middleware('role:admin,staff')->group(function () {
        Route::resource('enrollments', \App\Http\Controllers\EnrollmentController::class)->only(['create', 'store']);
    });

    // Shared read-only routes — all authenticated roles
    Route::middleware('role:student,staff,instructor,admin')->group(function () {
        Route::get('/events', [\App\Http\Controllers\EventController::class, 'index'])->name('events.index');
        Route::get('/events/{event}', [\App\Http\Controllers\EventController::class, 'show'])->name('events.show');

        // Fix 7.1 — records index/show accessible to teacher (read-only)
        Route::get('/records', [\App\Http\Controllers\RecordController::class, 'index'])->name('records.index');
        Route::get('/records/{record}', [\App\Http\Controllers\RecordController::class, 'show'])->name('records.show');

        Route::get('/attendance', [\App\Http\Controllers\AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/attendance/{attendance}', [\App\Http\Controllers\AttendanceController::class, 'show'])->name('attendance.show');

        Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/my-attendance', [\App\Http\Controllers\ReportController::class, 'studentExport'])->name('reports.student.export');
        Route::get('/reports/{report}', [\App\Http\Controllers\ReportController::class, 'show'])->name('reports.show');
    });
});
