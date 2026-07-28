<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PackageCategory;

class PackageCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
        ['Wedding', 'Paket foto pernikahan'],
        ['Prewedding', 'Paket foto prewedding'],
        ['Graduation', 'Paket foto wisuda'],
        ['Family', 'Paket foto keluarga'],
        ['Product', 'Paket foto produk'],
        ['Birthday', 'Paket foto ulang tahun'],
        ['Event', 'Paket foto acara'],

        ];

        foreach ($categories as $category)
        {
            PackageCategory::updateOrCreate(
                [
                    'category_name' => $category[0]
                ],

                [
                    'description' => $category[1],
                    'status' => true
                ]
            );
        }
    }
}