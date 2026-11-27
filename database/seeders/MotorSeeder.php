<?php

namespace Database\Seeders;

use App\Models\Motor;
use Illuminate\Database\Seeder;

class MotorSeeder extends Seeder
{
    public function run(): void
    {
        $motors = [
            // Kategori: Maxi Matic
            [
                'name'          => 'Honda PCX 160 ABS',
                'category'      => 'Maxi Matic',
                'transmission'  => 'Matic',
                'cc'            => '160cc',
                'plate_number'  => 'B 5301 KPD',
                'price_per_day' => 155000,
                'image_path'    => 'motors/pcx.jpg',
            ],
            [
                'name'          => 'Honda ADV 160',
                'category'      => 'Maxi Matic',
                'transmission'  => 'Matic',
                'cc'            => '160cc',
                'plate_number'  => 'B 5742 KAV',
                'price_per_day' => 165000,
                'image_path'    => 'motors/adv.jpg',
            ],

            // Kategori: Sporty Matic
            [
                'name'          => 'Yamaha Aerox 155 Connected',
                'category'      => 'Sporty Matic',
                'transmission'  => 'Matic',
                'cc'            => '155cc',
                'plate_number'  => 'B 4918 KAR',
                'price_per_day' => 145000,
                'image_path'    => 'motors/aerox.jpg',
            ],
            [
                'name'          => 'Honda Vario 160',
                'category'      => 'Sporty Matic',
                'transmission'  => 'Matic',
                'cc'            => '160cc',
                'plate_number'  => 'B 4890 KMB',
                'price_per_day' => 120000,
                'image_path'    => 'motors/vario.jpg',
            ],

            // Kategori: Retro & Stylish
            [
                'name'          => 'Honda Stylo 160',
                'category'      => 'Retro & Stylish',
                'transmission'  => 'Matic',
                'cc'            => '160cc',
                'plate_number'  => 'B 4421 KST',
                'price_per_day' => 125000,
                'image_path'    => 'motors/stylo.jpg',
            ],
            [
                'name'          => 'Honda Scoopy Prestige',
                'category'      => 'Retro & Stylish',
                'transmission'  => 'Matic',
                'cc'            => '110cc',
                'plate_number'  => 'B 4109 KSC',
                'price_per_day' => 95000,
                'image_path'    => 'motors/scoopy.jpg',
            ],
            [
                'name'          => 'Yamaha Fazzio Hybrid',
                'category'      => 'Retro & Stylish',
                'transmission'  => 'Matic',
                'cc'            => '125cc',
                'plate_number'  => 'B 4285 KFZ',
                'price_per_day' => 100000,
                'image_path'    => 'motors/fazio.jpg',
            ],
        ];

        foreach ($motors as $motor) {
            Motor::updateOrCreate(['plate_number' => $motor['plate_number']], $motor);
        }
    }
}