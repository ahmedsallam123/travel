<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    
    public function run()
    {
        $admin = Admin::create([
            'name' => 'Amro Fahmi',
            'user_name' => 'AmroFahmi',
            'code' => Str::random(11),
            'email' => 'AmroFahmi@gmail.com',
            'password' => Hash::make('Ilovemyteamwork'),
        ]);


        $admin->assignRole([1]);
    }

}
