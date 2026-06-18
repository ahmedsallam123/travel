<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;

class ModuleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Module::insert([
            [
                'name' => json_encode([
                    'en' => 'Residence',
                    'ar' => 'الاقامه',
                ]),
                'image' => 'modules/residence.jpg',
                'type' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => json_encode([
                    'en' => 'Transportation',
                    'ar' => 'المواصلات',
                ]),
                'image' => 'modules/transportation.jpg',
                'type' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => json_encode([
                    'en' => 'Restaurant',
                    'ar' => 'المطاعم',
                ]),
                'image' => 'modules/restaurant.jpg',
                'type' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => json_encode([
                    'en' => 'Entertainment',
                    'ar' => 'الترفيه',
                ]),
                'image' => 'modules/entertainment.jpg',
                'type' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => json_encode([
                    'en' => 'Other',
                    'ar' => 'اخري',
                ]),
                'image' => 'modules/other.jpg',
                'type' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ]
            ,
            [
                'name' => json_encode([
                    'en' => 'suitcase',
                    'ar' => 'حقائب',
                ]),
                'image' => 'modules/5785142900298991580.jpg',
                'type' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
