<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')
            ->withCount('users')
            ->orderBy('name')
            ->get();

        $permissions = Permission::orderBy('name')->get();

        $users = User::with('roles')
            ->orderBy('name')
            ->get();

        return view('roles.index', compact(
            'roles',
            'permissions',
            'users'
        ));
    }

    public function edit(Role $role)
    {
        $permissions = Permission::orderBy('name')->get();

        $role->load('permissions');

        return view('roles.edit', compact(
            'role',
            'permissions'
        ));
    }

    public function updatePermissions(Request $request, Role $role)
    {
        $validated = $request->validate([
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => [
                'required',
                'string',
                'exists:permissions,name',
            ],
        ]);

        $role->syncPermissions(
            $validated['permissions'] ?? []
        );

        return redirect()
            ->route('roles.edit', $role)
            ->with('success', 'Permissions updated successfully.');
    }

    public function assignUser(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'role' => ['required', 'exists:roles,name'],
        ]);

        $user = User::findOrFail($validated['user_id']);

        $role = Role::where('name', $validated['role'])
            ->where('guard_name', 'web')
            ->firstOrFail();

        $user->syncRoles([$role]);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role assigned successfully.');
    }
}
