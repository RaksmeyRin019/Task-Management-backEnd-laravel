<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();

        $permissions = [
            'view users',
            'manage users',

            'view projects',
            'create projects',
            'edit projects',
            'delete projects',
            'manage project members',

            'view tasks',
            'create tasks',
            'edit tasks',
            'delete tasks',
            'assign tasks',

            'view reports',
            'manage settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Admin
        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $admin->syncPermissions($permissions);

        // Manager
        $manager = Role::firstOrCreate([
            'name' => 'manager',
            'guard_name' => 'web',
        ]);

        $manager->syncPermissions([
            'view projects',
            'create projects',
            'edit projects',
            'manage project members',
            'view tasks',
            'create tasks',
            'edit tasks',
            'delete tasks',
            'assign tasks',
            'view reports',
        ]);

        // Member
        $member = Role::firstOrCreate([
            'name' => 'member',
            'guard_name' => 'web',
        ]);

        $member->syncPermissions([
            'view projects',
            'view tasks',
            'create tasks',
            'edit tasks',
            'view reports',
        ]);

        // Viewer
        $viewer = Role::firstOrCreate([
            'name' => 'viewer',
            'guard_name' => 'web',
        ]);

        $viewer->syncPermissions([
            'view projects',
            'view tasks',
            'view reports',
        ]);

        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();
    }
}
