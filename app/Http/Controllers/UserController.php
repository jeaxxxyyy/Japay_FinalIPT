<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function create()
    {
        return redirect()->route('users.index');
    }

    public function index()
    {
        $users = User::query()
            ->with('roles')
            ->latest()
            ->get()
            ->map(function (User $user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->roles->pluck('name')->implode(', ') ?: 'user',
                    'status' => 'Active',
                ];
            });

        return view('admin.users.index', [
            'users' => $users,
            'roles' => Role::query()->orderBy('name')->pluck('name'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'nullable|string|min:8',
            'role' => 'nullable|string|exists:roles,name',
        ]);

        if (!empty($validated['role']) && !$request->user()?->can('assign_roles')) {
            abort(403, 'You do not have permission to assign roles.');
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password'] ?? 'password123'),
        ]);

        if (!empty($validated['role'])) {
            $user->assignRole($validated['role']);
        }

        return back()->with('success', 'User "' . $user->name . '" added!');
    }

    public function show(User $user)
    {
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->roles()->pluck('name'),
        ]);
    }

    public function edit(User $user)
    {
        return $this->show($user);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'nullable|string|exists:roles,name',
        ]);

        if (array_key_exists('role', $validated) && !$request->user()?->can('assign_roles')) {
            abort(403, 'You do not have permission to assign roles.');
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            ...(!empty($validated['password']) ? ['password' => Hash::make($validated['password'])] : []),
        ]);

        if (array_key_exists('role', $validated)) {
            $user->syncRoles($validated['role'] ? [$validated['role']] : []);
        }

        return back()->with('success', 'User updated!');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('error', 'User deleted');
    }
}
