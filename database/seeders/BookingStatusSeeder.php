<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BookingStatus;

class BookingStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
        ['pending', 'Pending', 1],

        ['waiting_payment', 'Menunggu Pembayaran', 2],

        ['confirmed', 'Dikonfirmasi', 3],

        ['on_going', 'Sedang Pemotretan', 4],

        ['editing', 'Proses Editing', 5],

        ['finished', 'Selesai', 6],

        ['cancelled', 'Dibatalkan', 7],

        ];

        foreach($statuses as $status){

            BookingStatus::updateOrCreate(

                [
                    'status_code'=>$status[0]
                ],

                [
                    'status_name'=>$status[1],
                    'sequence'=>$status[2],
                    'status'=>true
                ]

            );

        }
    }
}