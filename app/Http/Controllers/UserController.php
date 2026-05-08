<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\LogsAudit;
use App\Traits\AppliesTenantTimezone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    use LogsAudit, AppliesTenantTimezone;
    private const ASSIGNABLE_ROLES = ['admin', 'staff', 'instructor', 'student'];

    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $perPage  = in_array((int)$request->per_page, [10, 20, 50, 100]) ? (int)$request->per_page : 20;
        $query = User::where('tenant_id', $tenantId)->where('is_superadmin', false);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->whereJsonContains('roles', $request->role);
        }

        $users = $query->orderBy('name')->paginate($perPage)->withQueryString();

        return view('users.index', compact('users', 'perPage'));
    }

    public function create()
    {
        return view('users.create', ['roles' => self::ASSIGNABLE_ROLES]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255',
                           \Illuminate\Validation\Rule::unique('users')->where(fn($q) => $q->where('tenant_id', Auth::user()->tenant_id))],
            'password' => 'required|string|min:8|confirmed',
            'roles'    => 'required|array|min:1',
            'roles.*'  => 'in:' . implode(',', self::ASSIGNABLE_ROLES),
        ]);

        $user = User::create([
            'tenant_id' => Auth::user()->tenant_id,
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => $request->password,
            'roles'     => $request->roles,
            'is_active' => true,
        ]);

        $this->logAudit('create', 'users', $user->id, null, [
            'name'  => $user->name,
            'email' => $user->email,
            'roles' => $user->roles,
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $this->authorizeUser($user);
        $tenantId = Auth::user()->tenant_id;
        $records  = in_array('student', $user->roles ?? [])
            ? \App\Models\Record::where('tenant_id', $tenantId)->where('type','student')->orderBy('name')->get(['id','name','qr_code'])
            : collect();
        return view('users.edit', ['user' => $user, 'roles' => self::ASSIGNABLE_ROLES, 'records' => $records]);
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeUser($user);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255',
                           \Illuminate\Validation\Rule::unique('users')->where(fn($q) => $q->where('tenant_id', Auth::user()->tenant_id))->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'roles'    => 'required|array|min:1',
            'roles.*'  => 'in:' . implode(',', self::ASSIGNABLE_ROLES),
            'is_active'        => 'boolean',
            'avatar'           => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'linked_record_id' => 'nullable|exists:records,id',
        ]);

        $old = ['name' => $user->name, 'email' => $user->email, 'roles' => $user->roles, 'is_active' => $user->is_active];

        $data = [
            'name'             => $request->name,
            'email'            => $request->email,
            'roles'            => $request->roles,
            'is_active'        => $request->boolean('is_active'),
            'linked_record_id' => $request->input('linked_record_id') ?: null,
        ];

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            
            // Validate actual image content
            if (!getimagesize($file->getRealPath())) {
                return back()->withErrors(['avatar' => 'File is not a valid image.'])->withInput();
            }
            
            if ($user->avatar_path && file_exists(public_path($user->avatar_path))) {
                unlink(public_path($user->avatar_path));
            }
            
            $dir = $user->tenant_id ? 'avatars/' . $user->tenant_id : 'avatars/superadmin';
            if (!is_dir(public_path($dir))) {
                mkdir(public_path($dir), 0755, true);
            }
            
            // Use hash name for security
            $filename = $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path($dir), $filename);
            $data['avatar_path'] = $dir . '/' . $filename;
        }

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $user->update($data);

        $this->logAudit('update', 'users', $user->id, $old, [
            'name'      => $user->name,
            'email'     => $user->email,
            'roles'     => $user->roles,
            'is_active' => $user->is_active,
        ]);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $this->authorizeUser($user);

        $old = ['name' => $user->name, 'email' => $user->email];
        $userId = $user->id;

        if ($user->avatar_path && file_exists(public_path($user->avatar_path))) {
            unlink(public_path($user->avatar_path));
        }

        $user->delete();

        $this->logAudit('delete', 'users', $userId, $old, null);

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $tenantId = Auth::user()->tenant_id;
        $ids = $request->ids;
        $currentUserId = Auth::id();

        try {
            $users = User::where('tenant_id', $tenantId)
                ->where('is_superadmin', false)
                ->whereIn('id', $ids)
                ->where('id', '!=', $currentUserId)
                ->get();

            $count = 0;
            foreach ($users as $user) {
                $old = ['name' => $user->name, 'email' => $user->email];
                $userId = $user->id;

                if ($user->avatar_path && file_exists(public_path($user->avatar_path))) {
                    unlink(public_path($user->avatar_path));
                }

                $user->delete();
                $this->logAudit('delete', 'users', $userId, $old, null);
                $count++;
            }

            return redirect()->route('users.index')->with('success', "Deleted {$count} user(s) successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete users: ' . $e->getMessage());
        }
    }

    public function bulkExport(Request $request)
    {
        $request->validate([
            'ids' => 'required|string',
        ]);

        $tenantId = Auth::user()->tenant_id;
        $ids = explode(',', $request->ids);

        $users = User::where('tenant_id', $tenantId)
            ->where('is_superadmin', false)
            ->whereIn('id', $ids)
            ->get();

        $filename = 'users_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($users) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Email', 'Roles', 'Status', 'Created']);

            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    implode(', ', $user->roles ?? []),
                    $user->is_active ? 'Active' : 'Inactive',
                    $user->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Fix 2.5 — redirect to profile instead of raw 403 when admin tries to edit self
    private function authorizeUser(User $user): void
    {
        if ($user->tenant_id !== Auth::user()->tenant_id) {
            abort(403);
        }

        if ($user->id === Auth::id()) {
            redirect()->route('profile.edit')->with('warning', 'Use the Profile page to edit your own account.')->send();
            exit;
        }
    }
}
