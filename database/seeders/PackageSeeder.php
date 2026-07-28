<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Package;
use App\Models\PackageCategory;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [

            [
                'Wedding',
                'Wedding Basic',
                'Paket dokumentasi pernikahan basic.',
                2500000,
                8,
                50,
                2,
                7
            ],

            [
                'Wedding',
                'Wedding Premium',
                'Paket dokumentasi pernikahan premium.',
                5000000,
                12,
                100,
                4,
                5
            ],

            [
                'Prewedding',
                'Prewedding Outdoor',
                'Pemotretan prewedding outdoor.',
                3000000,
                6,
                40,
                2,
                5
            ],

            [
                'Graduation',
                'Graduation Basic',
                'Paket foto wisuda.',
                500000,
                2,
                20,
                1,
                3
            ],

            [
                'Family',
                'Family Session',
                'Paket foto keluarga.',
                750000,
                2,
                30,
                6,
                3
            ],

            [
                'Product',
                'Product Photography',
                'Paket foto produk UMKM.',
                1000000,
                3,
                40,
                20,
                4
            ],

            [
                'Birthday',
                'Birthday Party',
                'Paket dokumentasi ulang tahun.',
                1500000,
                4,
                60,
                8,
                5
            ],

        ];

        foreach ($packages as $package) {

            $category = PackageCategory::where(
                'category_name',
                $package[0]
            )->first();

            Package::updateOrCreate(

                [
                    'package_name' => $package[1]
                ],

                [
                    'package_category_id' => $category->id,

                    'description' => $package[2],

                    'price' => $package[3],

                    'duration' => $package[4],

                    'edited_photo' => $package[5],

                    'max_people' => $package[6],

                    'delivery_day' => $package[7],

                    'thumbnail' => null,

                    'status' => true
                ]

            );

        }
    }
}