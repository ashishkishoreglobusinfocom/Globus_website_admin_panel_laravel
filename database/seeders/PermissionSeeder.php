<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;  // LaravelPermission nahi, sirf Permission
use Spatie\Permission\Models\Role;        // LaravelPermission nahi, sirf Permission
use App\Models\User;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // PermissionRegistrar wali line bilkul hata do
        // seeders me zarurat nahi hai

        $permissions = [
            'view-dashboard',
            'view-users', 'create-users', 'edit-users', 'delete-users',
            'view-reports',
           // 'view-notifications', 'manage-notifications',
            'view-settings', 'edit-settings',
			'view-contacts',
			'export-contacts',	
			// Pages
			'view-pages',
			'create-pages',
			'edit-pages',
			'delete-pages',
			// Categories
			'view-categories',
			'create-categories',
			'edit-categories',
			'delete-categories',
			
			'view-catalogs',
			'create-catalogs',
			'edit-catalogs',
			'delete-catalogs',
			
			'view-products',
			'create-products',
			'edit-products',
			'delete-products',
			
			'view-notifications',
			'create-notifications',
			'edit-notifications',
			'delete-notifications',
			
			
			'view-events',
			'create-events',
			'edit-events',
			'delete-events',
			
			'view-projects',
			'create-projects',
			'edit-projects',
			'delete-projects',
			'view-project-categories',
			'create-project-categories',
			'edit-project-categories',
			'delete-project-categories',
			
			'view-support',
			'create-support',
			'manage-support',
			
			
			'view-blogs',
			'create-blogs',
			'edit-blogs',
			'delete-blogs',
			'manage-blog-comments',
			
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'reception', 'guard_name' => 'web']);

        $adminRole->givePermissionTo(Permission::all());

        $user = User::first();
        if ($user) {
            $user->assignRole('admin');
        }
    }
}