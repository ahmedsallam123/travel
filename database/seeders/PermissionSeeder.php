<?php

namespace Database\Seeders;

use App\Enums\PermissionEnums;
use App\Models\Admin;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        foreach(PermissionEnums::cases() as $case) {
            foreach($case->permissions() as $permission) {
                Permission::updateOrCreate(
                    ['name' => $permission],
                    ['name' => $permission, 'guard_name' => 'admin']
                );
            }
        }

        $role = Role::find(1);
        if (!$role) {
            $role = Role::create(['name' => 'admin', 'guard_name' => 'admin']);
        }

        $permissions = Permission::all();
        $role->syncPermissions($permissions);

        $admin = Admin::find(1);
        if ($admin) {
            $admin->assignRole($role);
        }
    }
}
