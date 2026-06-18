<?php

namespace Database\Seeders;

use App\Models\GeneralSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    public $settings = [
        "canCancel" => 7,
        "loyalty_points" => 7,
        "point_value" => 7,
        "double_trip_discount" => 7,
        "development_mode" => 7,
        "app_mentainance" => 7,
        "android_app_version" => '1.0.0',
        "ios_app_version" => '1.0.0',
        "development_mode" => false,
        "app_mentainance" => false ,
        "vat_module_1" => 14,
        "vat_module_2" => 14,
        "vat_module_3" => 14,
        "vat_module_4" => 14,
        "vat_module_6" => 14,
        "fav_icon" => "Setting/empty.jpg",
        "logo" => "Setting/empty.jpg",
        "loader" => "Setting/empty.jpg",
    ];
    public function run()
    {
        foreach($this->settings as $key => $value ){
            GeneralSetting::create([
                "key"=> $key ,
                "value" => $value,
                'guard_name' => 'admin',
            ]);
        }
    }
}
