<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        Permission::firstOrCreate(['name' => 'user-create']);
        Permission::firstOrCreate(['name' => 'user-edit']);
        Permission::firstOrCreate(['name' => 'user-delete']);

        $admin = Role::firstOrCreate(['name' => 'Admin']);

        $admin->syncPermissions([
            'user-create',
            'user-edit',
            'user-delete'
        ]);

        Role::firstOrCreate(['name' => 'Branch Manager']);
        Role::firstOrCreate(['name' => 'Field Officer']);
    }
}

