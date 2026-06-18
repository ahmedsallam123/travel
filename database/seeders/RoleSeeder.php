<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    
    public function run()
    {
        Role::query()->insert([
            ['name' => 'super_admin', 'guard_name' => 'admin'],
        ]);

    }

}
