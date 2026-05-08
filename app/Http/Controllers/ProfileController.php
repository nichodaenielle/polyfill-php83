<?php

namespace App\Http\Controllers;

use App\Traits\LogsAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    use LogsAudit;
    public function show()
    {
        return view('profile.show', ['user' => Auth::user()]);
    }

    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'current_password' => 'required_if:email,' . ($user->email !== $request->email ? $request->email : '__same__') . '|nullable|string',
        ]);

        // If email is changing, verify current password
        if ($request->email !== $user->email) {
            if (!$request->filled('current_password') || !Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is required to change your email.'])->withInput();
            }
        }

        $request->validate([
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);

        $old = ['name' => $user->name, 'email' => $user->email];

        $data = ['name' => $request->name, 'email' => $request->email];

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

        $user->update($data);

        $this->logAudit('update', 'users', $user->id, $old, ['name' => $user->name, 'email' => $user->email]);

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    }

    public function removeAvatar()
    {
        $user = Auth::user();
        if ($user->avatar_path && file_exists(public_path($user->avatar_path))) {
            unlink(public_path($user->avatar_path));
        }
        $user->update(['avatar_path' => null]);
        return redirect()->route('profile.edit')->with('success', 'Avatar removed.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'      => 'required|string',
            'password'              => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => $request->password]);

        $this->logAudit('update', 'users', $user->id, ['password' => '(changed)'], ['password' => '(changed)']);

        return redirect()->route('profile.show')->with('success', 'Password updated successfully.');
    }
}
