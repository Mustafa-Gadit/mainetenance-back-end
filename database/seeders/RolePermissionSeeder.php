<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            'manage properties',
            'view properties',
            'manage units',
            'view units',
            'manage employees',
            'view employees',
            'create tickets',
            'assign tickets',
            'view tickets',
            'update ticket status',
            'manage maintenance schedules',
            'manage expenses',
            'manage payments',
            'view financial reports',
            'view audit logs',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create Roles and assign permissions
        $roleAdmin = Role::create(['name' => 'Admin']);
        $roleAdmin->givePermissionTo(Permission::all());

        $roleManager = Role::create(['name' => 'Maintenance Manager']);
        $roleManager->givePermissionTo([
            'view properties',
            'manage units',
            'view units',
            'manage employees',
            'view employees',
            'assign tickets',
            'view tickets',
            'update ticket status',
            'manage maintenance schedules',
            'manage expenses',
            'view financial reports',
        ]);

        $roleEmployee = Role::create(['name' => 'Employee']);
        $roleEmployee->givePermissionTo([
            'view properties',
            'view units',
            'view tickets',
            'update ticket status',
        ]);

        $roleResident = Role::create(['name' => 'Resident']);
        $roleResident->givePermissionTo([
            'create tickets',
            'view tickets',
        ]);
    }
}
