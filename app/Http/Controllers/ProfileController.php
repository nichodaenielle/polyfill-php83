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

        $old = ['name' => $user->name, 'email' => $user->email];

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        $this->logAudit('update', 'users', $user->id, $old, ['name' => $user->name, 'email' => $user->email]);

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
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
