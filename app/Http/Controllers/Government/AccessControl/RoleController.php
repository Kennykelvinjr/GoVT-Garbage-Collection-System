<?php

namespace App\Http\Controllers\Government\AccessControl;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        return view('government.access_control.roles.index', compact('roles', 'permissions') + ['title' => 'Roles']);
    }

    public function update(Request $request, Role $role)
    {
        // Only allow updating permissions, not role names for now to avoid breaking seeders
        $request->validate([
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->permissions()->sync($request->permissions ?? []);

        return back()->with('flash_success', 'Role permissions updated successfully.');
    }
}
