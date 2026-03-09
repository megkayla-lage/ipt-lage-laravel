<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create permissions
        $view = Permission::firstOrCreate(['name' => 'view']);
        $create = Permission::firstOrCreate(['name' => 'create']);
        $edit = Permission::firstOrCreate(['name' => 'edit']);
        $all = Permission::firstOrCreate(['name' => 'all']);

        // Create roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $editor = Role::firstOrCreate(['name' => 'editor']);
        $viewer = Role::firstOrCreate(['name' => 'viewer']);

        // Assign permissions to roles
        $admin->syncPermissions([$view, $create, $edit, $all]);
        $editor->syncPermissions([$view, $create, $edit]);
        $viewer->syncPermissions([$view]);
    }
}
