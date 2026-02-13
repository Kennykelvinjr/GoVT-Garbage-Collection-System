<?php

namespace App\Http\Controllers\Government\AccessControl;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['roles', 'company'])->get();
        $roles = Role::all();
        $companies = Company::all();
        return view('government.access_control.users.index', compact('users', 'roles', 'companies') + ['title' => 'Users']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:roles,id',
            'company_id' => 'nullable|exists:companies,id',
        ]);

        $data = $request->except(['role_id', 'password']);
        $data['password'] = Hash::make($request->password);
        
        $user = User::create($data);
        $user->roles()->attach($request->role_id);

        return back()->with('flash_success', 'User created successfully.');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'company_id' => 'nullable|exists:companies,id',
        ]);

        $data = $request->except(['role_id', 'password']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $user->roles()->sync([$request->role_id]);

        return back()->with('flash_success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('flash_success', 'User deleted successfully.');
    }
}
