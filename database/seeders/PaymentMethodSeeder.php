<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {

        $methods=[

            [

                'method_name'=>'Bank BCA',

                'account_name'=>'Studio Foto',

                'account_number'=>'1234567890'

            ],

            [

                'method_name'=>'Bank Mandiri',

                'account_name'=>'Studio Foto',

                'account_number'=>'987654321'

            ],

            [

                'method_name'=>'QRIS'

            ],

            [

                'method_name'=>'Cash'

            ]

        ];

        foreach($methods as $method){

            PaymentMethod::updateOrCreate(

                [

                    'method_name'=>$method['method_name']

                ],

                $method

            );

        }

    }
}