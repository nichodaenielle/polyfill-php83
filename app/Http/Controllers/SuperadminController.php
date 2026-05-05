<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SuperadminController extends Controller
{
    public function approvals()
    {
        $tenants = Tenant::where('status', Tenant::STATUS_PENDING_APPROVAL)
            ->with(['users' => fn($q) => $q->limit(1)])
            ->oldest('email_verified_at')
            ->paginate(20);

        return view('superadmin.approvals', compact('tenants'));
    }

    public function dashboard()
    {
        $stats = [
            'total_tenants'    => Tenant::count(),
            'active_tenants'   => Tenant::where('status', Tenant::STATUS_ACTIVE)->count(),
            'pending_approval' => Tenant::where('status', Tenant::STATUS_PENDING_APPROVAL)->count(),
            'total_users'      => User::where('is_superadmin', false)->count(),
        ];

        $recent_tenants = Tenant::withCount('users')->latest()->limit(5)->get();
        $pending_tenants = Tenant::where('status', Tenant::STATUS_PENDING_APPROVAL)
            ->with(['users' => fn($q) => $q->limit(1)])
            ->withCount('users')
            ->latest()
            ->get();

        return view('superadmin.dashboard', compact('stats', 'recent_tenants', 'pending_tenants'));
    }

    public function tenants(Request $request)
    {
        $query = Tenant::withCount('users');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tenants = $query->latest()->paginate(20)->withQueryString();

        return view('superadmin.tenants.index', compact('tenants'));
    }

    public function createTenant()
    {
        return view('superadmin.tenants.create');
    }

    public function storeTenant(Request $request)
    {
        $request->validate([
            'org_name'       => 'required|string|max:255',
            'admin_name'     => 'required|string|max:255',
            'admin_email'    => 'required|email|max:255|unique:users,email',
            'admin_password' => 'required|string|min:8|confirmed',
        ]);

        DB::beginTransaction();
        try {
            $slug = Str::slug($request->org_name) . '-' . uniqid();

            $tenant = Tenant::create([
                'name'      => $request->org_name,
                'slug'      => $slug,
                'domain'    => $slug . '.example.com',
                'database'  => 'tenant_' . uniqid(),
                'is_active' => true,
                'status'    => Tenant::STATUS_ACTIVE,
                'email_verified_at' => now(),
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'settings'  => [
                    'org_name'     => $request->org_name,
                    'org_tagline'  => config('branding.tagline', 'Attendance System'),
                    'primary_color'=> '#3b82f6',
                ],
            ]);

            User::create([
                'tenant_id'  => $tenant->id,
                'name'       => $request->admin_name,
                'email'      => $request->admin_email,
                'password'   => $request->admin_password,
                'roles'      => ['admin'],
                'is_active'  => true,
                'is_superadmin' => false,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to create tenant: ' . $e->getMessage())->withInput();
        }

        return redirect()->route('superadmin.tenants.index')->with('success', "Tenant \"{$request->org_name}\" created successfully.");
    }

    public function editTenant(Tenant $tenant)
    {
        return view('superadmin.tenants.edit', compact('tenant'));
    }

    public function updateTenant(Request $request, Tenant $tenant)
    {
        $request->validate([
            'org_name'  => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $settings = $tenant->settings ?? [];
        $settings['org_name'] = $request->org_name;

        $tenant->update([
            'name'      => $request->org_name,
            'is_active' => $request->boolean('is_active'),
            'settings'  => $settings,
        ]);

        return redirect()->route('superadmin.tenants.index')->with('success', 'Tenant updated successfully.');
    }

    public function approveTenant(Tenant $tenant)
    {
        if (!in_array($tenant->status, [Tenant::STATUS_PENDING_APPROVAL, Tenant::STATUS_REJECTED])) {
            return redirect()->back()->with('error', 'Tenant is not pending approval.');
        }

        $tenant->update([
            'status'      => Tenant::STATUS_ACTIVE,
            'is_active'   => true,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        // Activate only the admin user — don't re-activate manually deactivated users
        $tenant->users()->whereJsonContains('roles', 'admin')->update(['is_active' => true]);

        // Notify the admin
        try {
            $admin = $tenant->users()->whereJsonContains('roles', 'admin')->first();
            if ($admin) {
                \Mail::to($admin->email)->send(new \App\Mail\TenantApprovedMail($tenant, $admin));
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send approval email: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', "\"" . ($tenant->settings['org_name'] ?? $tenant->name) . "\" has been approved and activated.");
    }

    public function rejectTenant(Request $request, Tenant $tenant)
    {
        $request->validate(['reason' => 'nullable|string|max:500']);

        $tenant->update([
            'status'    => Tenant::STATUS_REJECTED,
            'is_active' => false,
        ]);

        // Notify the admin
        try {
            $admin = $tenant->users()->whereJsonContains('roles', 'admin')->first();
            if ($admin) {
                \Mail::to($admin->email)->send(new \App\Mail\TenantRejectedMail($tenant, $admin, $request->reason));
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send rejection email: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', "Registration for \"" . ($tenant->settings['org_name'] ?? $tenant->name) . "\" has been rejected.");
    }

    public function destroyTenant(Tenant $tenant)
    {
        if ($tenant->users()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete a tenant that has users. Deactivate it instead.');
        }

        $avatarDir = public_path('avatars/' . $tenant->id);
        if (is_dir($avatarDir)) {
            array_map('unlink', glob($avatarDir . '/*.*'));
            rmdir($avatarDir);
        }

        $tenant->delete();

        return redirect()->route('superadmin.tenants.index')->with('success', 'Tenant deleted.');
    }

    public function toggleTenant(Tenant $tenant)
    {
        $tenant->update(['is_active' => !$tenant->is_active]);

        $status = $tenant->is_active ? 'activated' : 'suspended';

        return redirect()->back()->with('success', "Tenant \"{$tenant->name}\" {$status}.");
    }

    public function impersonate(Tenant $tenant)
    {
        $admin = $tenant->users()->whereJsonContains('roles', 'admin')->first();

        if (!$admin) {
            return redirect()->back()->with('error', 'No admin user found for this tenant.');
        }

        // Store original superadmin ID in session
        session(['impersonating_as' => $admin->id, 'impersonator_id' => Auth::id()]);

        Auth::login($admin);

        return redirect()->route('dashboard')->with('success', "Now impersonating {$admin->name} ({$tenant->name}).");
    }

    public function stopImpersonating()
    {
        $superadminId = session('impersonator_id');

        if (!$superadminId) {
            return redirect()->route('dashboard');
        }

        $superadmin = User::find($superadminId);

        session()->forget(['impersonating_as', 'impersonator_id']);

        if ($superadmin) {
            Auth::login($superadmin);
        }

        return redirect()->route('superadmin.dashboard')->with('success', 'Stopped impersonating. Back as superadmin.');
    }
}
