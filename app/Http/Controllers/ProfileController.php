<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        if ($request->wantsJson()) {
            return response()->json($user);
        }
        return view('profile.show', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'profile_picture' => 'nullable|string',
        ]);
        $user->update($data);
        if ($request->wantsJson()) {
            return response()->json(['message' => 'Profile updated', 'user' => $user]);
        }
        return redirect()->route('profile.show')->with('status', 'Profile updated');
    }

    public function changePassword(Request $request)
    {
        // Support both 'password' and 'new_password' field names
        $validated = $request->validate([
            'old_password' => ['required','string'],
            'password' => ['nullable','confirmed', Password::min(8)],
            'new_password' => ['nullable','confirmed', Password::min(8)],
        ]);

        $newPassword = $validated['password'] ?? $validated['new_password'] ?? null;
        if (!$newPassword) {
            $message = 'New password is required.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }
            return back()->withErrors(['password' => $message])->withInput();
        }

        $user = $request->user();
        if (!$user || !Hash::check($validated['old_password'], $user->password)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Old password incorrect'], 422);
            }
            return back()->withErrors(['old_password' => 'Old password incorrect'])->withInput();
        }

        $user->password = Hash::make($newPassword);
        $user->save();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Password changed']);
        }
        return back()->with('status', 'Password changed');
    }

    // Admin user management
    public function listUsers()
    {
        $users = User::paginate(20);
        if (request()->wantsJson()) {
            return response()->json($users);
        }
        return view('admin.users.index', compact('users'));
    }

    public function createUser(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => ['required', Password::min(8)],
            'role' => 'required|in:Admin,User,Seller',
        ]);
        $user = User::create([
            'name' => $data['first_name'].' '.$data['last_name'],
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
        ]);
        $user->syncRoles([$data['role']]);
        if ($request->wantsJson()) {
            return response()->json(['message' => 'User created', 'user' => $user]);
        }
        return redirect()->route('admin.users.index')->with('status', 'User created');
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:20',
            'password' => ['nullable', Password::min(8)],
            'role' => 'nullable|in:Admin,User,Seller',
        ]);
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user->update($data);
        if (!empty($data['role'])) {
            $user->syncRoles([$data['role']]);
        }
        if ($request->wantsJson()) {
            return response()->json(['message' => 'User updated', 'user' => $user]);
        }
        return redirect()->route('admin.users.index')->with('status', 'User updated');
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        if ($request->wantsJson()) {
            return response()->json(['message' => 'User deleted']);
        }
        return redirect()->route('admin.users.index')->with('status', 'User deleted');
    }

    public function assignRole(Request $request, User $user)
    {
        $data = $request->validate(['role' => 'required|in:Admin,User,Seller']);
        $user->syncRoles([$data['role']]);
        if ($request->wantsJson()) {
            return response()->json(['message' => 'Role updated']);
        }
        return redirect()->route('admin.users.index')->with('status', 'Role updated');
    }
}
