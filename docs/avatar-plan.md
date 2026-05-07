# RECAP — Avatar & Profile Photo Upload Plan

## Status Legend
- [ ] Not started
- [~] In progress
- [x] Done

---

## Overview

Add per-user avatar support so every user has a profile photo displayed in the
sidebar header, profile pages, attendance records, audit logs, and user management.

**Storage:** `public/avatars/{tenant_id}/{user_id}.{ext}` — served directly via
`/avatars/...` URL. No Laravel filesystem abstraction needed for this use case.

**Fallback:** When no avatar is uploaded, show an auto-generated initials avatar
(already used in the sidebar — just formalize it as a shared Blade component).

**Max file size:** 2 MB  
**Allowed types:** jpg, jpeg, png, webp, gif  
**Output:** Stored as-is (no server-side resize — keep it simple, no GD/Imagick dependency)

---

## PART 1 — DATABASE

### Migration: `add_avatar_to_users_table`

```php
$table->string('avatar_path')->nullable()->after('is_superadmin');
```

- Stores the relative path: `avatars/1/42.jpg`
- Nullable — no avatar = use initials fallback
- Old path deleted from disk on update/delete

**File:** `database/migrations/2026_05_06_000001_add_avatar_to_users_table.php`

---

## PART 2 — MODEL

### `User` model updates

Add to `$fillable`:
```php
'avatar_path',
```

Add accessor for the public URL:
```php
public function getAvatarUrlAttribute(): ?string
{
    return $this->avatar_path ? asset($this->avatar_path) : null;
}
```

Add helper for views:
```php
public function getInitialsAttribute(): string
{
    $parts = explode(' ', trim($this->name));
    return strtoupper(
        count($parts) >= 2
            ? substr($parts[0], 0, 1) . substr(end($parts), 0, 1)
            : substr($parts[0], 0, 2)
    );
}
```

---

## PART 3 — BLADE COMPONENT

### `resources/views/components/avatar.blade.php`

A single reusable component used everywhere an avatar appears.

**Usage:**
```blade
<x-avatar :user="$user" size="36" />
<x-avatar :user="$user" size="48" />
<x-avatar :user="auth()->user()" size="80" />
```

**Component logic:**
- If `$user->avatar_path` exists → show `<img>`
- Otherwise → show initials div with accent color background
- `size` prop controls width/height in px
- Circular by default (`border-radius: 50%`)

**File:** `app/View/Components/Avatar.php` + `resources/views/components/avatar.blade.php`

---

## PART 4 — CONTROLLER

### `ProfileController` updates

#### `update()` — add avatar upload handling

```php
// Validate
'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',

// Process
if ($request->hasFile('avatar')) {
    // Delete old file
    if ($user->avatar_path && file_exists(public_path($user->avatar_path))) {
        unlink(public_path($user->avatar_path));
    }

    $dir  = 'avatars/' . $user->tenant_id;
    $ext  = $request->file('avatar')->getClientOriginalExtension();
    $name = $user->id . '.' . $ext;

    if (!is_dir(public_path($dir))) {
        mkdir(public_path($dir), 0755, true);
    }

    $request->file('avatar')->move(public_path($dir), $name);
    $user->avatar_path = $dir . '/' . $name;
}
```

#### `removeAvatar()` — new method

```php
public function removeAvatar()
{
    $user = Auth::user();
    if ($user->avatar_path && file_exists(public_path($user->avatar_path))) {
        unlink(public_path($user->avatar_path));
    }
    $user->update(['avatar_path' => null]);
    return redirect()->route('profile.edit')->with('success', 'Avatar removed.');
}
```

---

## PART 5 — ROUTES

```php
// In the auth middleware group, alongside existing profile routes:
Route::delete('/profile/avatar', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
```

The upload itself goes through the existing `PUT /profile` route — no new upload route needed.

---

## PART 6 — VIEWS

### 6.1 — `profile/edit.blade.php`

Add avatar upload section above the Account Details form:

```html
<!-- Current avatar display -->
<div style="display:flex;align-items:center;gap:20px;margin-bottom:24px;">
    <x-avatar :user="$user" size="80" />
    <div>
        <div style="font-weight:600;margin-bottom:4px;">Profile Photo</div>
        <div style="font-size:0.8rem;color:var(--text-secondary);">
            JPG, PNG, WEBP or GIF · Max 2 MB
        </div>
        @if($user->avatar_path)
            <form method="POST" action="{{ route('profile.avatar.remove') }}" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" style="...">Remove photo</button>
            </form>
        @endif
    </div>
</div>

<!-- Upload input (inside the existing profile update form) -->
<div class="form-field">
    <label class="form-label">Upload New Photo</label>
    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif">
    <small>Leave blank to keep current photo</small>
</div>
```

**Note:** The existing form needs `enctype="multipart/form-data"` added.

### 6.2 — `profile/show.blade.php`

Replace the initials div with `<x-avatar :user="$user" size="64" />`.

### 6.3 — `layouts/app.blade.php` sidebar header

Replace the `.user-avatar` div with `<x-avatar :user="auth()->user()" size="36" />`.

### 6.4 — `users/index.blade.php`

Add a small avatar column to the users table:
```blade
<x-avatar :user="$user" size="32" />
```

### 6.5 — `users/edit.blade.php` (admin editing a user)

Admin can also upload/remove a user's avatar when editing them via the users panel.
Same upload field pattern as profile/edit.

---

## PART 7 — SUPERADMIN

Superadmin's avatar is stored without a `tenant_id` prefix:
`avatars/superadmin/{user_id}.{ext}`

The `ProfileController::update()` should handle this:
```php
$dir = $user->tenant_id
    ? 'avatars/' . $user->tenant_id
    : 'avatars/superadmin';
```

---

## PART 8 — SECURITY

| Concern | Mitigation |
|---------|-----------|
| File type spoofing | `mimes:` validation checks MIME type, not just extension |
| Oversized uploads | `max:2048` (2 MB) enforced by Laravel validation |
| Path traversal | Filename is always `{user_id}.{ext}` — never user-supplied |
| Serving PHP as image | Files stored in `public/avatars/` — Apache/Nginx serves them as static files, not executed |
| Old file cleanup | Previous avatar deleted from disk before saving new one |
| Tenant isolation | Directory is `avatars/{tenant_id}/` — users cannot access other tenants' files |

---

## PART 9 — EDGE CASES

| Case | Handling |
|------|---------|
| User has no avatar | Show initials component (auto-colored by user ID) |
| User uploads same file twice | Overwrites — same filename `{user_id}.{ext}` |
| User changes extension (jpg → png) | Old file deleted, new file saved with new ext |
| Admin deletes a user | `UserController::destroy()` should also delete avatar file |
| Tenant deleted | `SuperadminController::destroyTenant()` should delete `avatars/{tenant_id}/` directory |
| File upload fails mid-request | DB not updated if file move fails (try/catch) |

---

## PART 10 — BUILD ORDER

| Step | Task | File(s) |
|------|------|---------|
| 1 | Migration — add `avatar_path` to users | `database/migrations/` |
| 2 | Model — add fillable, accessor, initials helper | `app/Models/User.php` |
| 3 | Blade component — `<x-avatar>` | `app/View/Components/Avatar.php` + view |
| 4 | ProfileController — upload + remove | `app/Http/Controllers/ProfileController.php` |
| 5 | Route — `DELETE /profile/avatar` | `routes/web.php` |
| 6 | View — `profile/edit.blade.php` | Add upload field + enctype |
| 7 | View — `profile/show.blade.php` | Use `<x-avatar>` |
| 8 | View — `layouts/app.blade.php` | Replace sidebar initials with `<x-avatar>` |
| 9 | View — `users/index.blade.php` | Add avatar column |
| 10 | View — `users/edit.blade.php` | Admin avatar upload |
| 11 | Controller — `UserController::destroy()` | Delete avatar file on user delete |
| 12 | Controller — `SuperadminController::destroyTenant()` | Delete avatar dir on tenant delete |

---

## PART 11 — FILES TO CREATE / MODIFY

| File | Action |
|------|--------|
| `database/migrations/2026_05_06_000001_add_avatar_to_users_table.php` | Create |
| `app/Models/User.php` | Modify — fillable, accessors |
| `app/View/Components/Avatar.php` | Create |
| `resources/views/components/avatar.blade.php` | Create |
| `app/Http/Controllers/ProfileController.php` | Modify — upload, removeAvatar |
| `routes/web.php` | Modify — add avatar.remove route |
| `resources/views/profile/edit.blade.php` | Modify — upload field, enctype |
| `resources/views/profile/show.blade.php` | Modify — use component |
| `resources/views/layouts/app.blade.php` | Modify — sidebar avatar |
| `resources/views/users/index.blade.php` | Modify — avatar column |
| `resources/views/users/edit.blade.php` | Modify — admin upload field |
| `app/Http/Controllers/UserController.php` | Modify — delete avatar on destroy |
| `app/Http/Controllers/SuperadminController.php` | Modify — delete avatar dir on tenant destroy |
| `public/avatars/.gitkeep` | Already created |

---

*Last updated: auto-generated by Amazon Q*
*Project: RECAP — `c:\xampp\www\RECAP`*
