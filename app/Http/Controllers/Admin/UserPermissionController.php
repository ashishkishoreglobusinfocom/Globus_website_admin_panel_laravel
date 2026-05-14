<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class UserPermissionController extends Controller
{
     public function index()
    {
        $users = User::with('roles', 'permissions')->get();
        return view('admin.permissions.index', compact('users'));
    }

    public function edit(User $user)
    {
        $allPermissions = Permission::all()->groupBy(function ($p) {
            return explode('-', $p->name)[1];
        });
        $roles = Role::all();
        $userPermissions = $user->permissions->pluck('name')->toArray();
        $userRole = $user->roles->first()?->name;
        return view('admin.permissions.edit', compact('user', 'allPermissions', 'userPermissions', 'roles', 'userRole'));
    }

    public function update(Request $request, User $user)
    {
        // Role assign karo
        if ($request->role) {
            $user->syncRoles([$request->role]);
        }

        // Permissions assign karo
        $user->syncPermissions($request->permissions ?? []);

        return back()->with('success', $user->name . ' permissions successfully updated !');
    }
}
