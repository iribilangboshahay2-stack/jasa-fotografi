<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Photographer;

class PhotographerSeeder extends Seeder
{
    public function run(): void
    {
        $photographers = [

            [
                'Andi Pratama',
                'Wedding',
                '081234567801',
                'andi@studiofoto.com'
            ],

            [
                'Budi Santoso',
                'Prewedding',
                '081234567802',
                'budi@studiofoto.com'
            ],

            [
                'Citra Lestari',
                'Graduation',
                '081234567803',
                'citra@studiofoto.com'
            ],

            [
                'Dewi Anggraini',
                'Family',
                '081234567804',
                'dewi@studiofoto.com'
            ],

            [
                'Eko Saputra',
                'Product',
                '081234567805',
                'eko@studiofoto.com'
            ]

        ];

        foreach ($photographers as $photographer) {

            Photographer::updateOrCreate(

                [
                    'email' => $photographer[3]
                ],

                [
                    'name' => $photographer[0],
                    'specialization' => $photographer[1],
                    'phone' => $photographer[2],
                    'photo' => null,
                    'status' => true
                ]

            );

        }
    }
}