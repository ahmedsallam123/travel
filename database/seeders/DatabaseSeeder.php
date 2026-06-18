<?php

namespace Database\Seeders;

use Google\Service\Calendar\Setting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
   
    public function run()
    {
        $this->call(RoleSeeder::class);
        $this->call(AdminSeeder::class);
        $this->call(VendorSeeder::class);
        $this->call(ModuleTableSeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(SettingSeeder::class);
    }
}
