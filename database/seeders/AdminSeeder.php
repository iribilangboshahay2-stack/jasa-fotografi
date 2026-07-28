<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@mail.com'
            ],
            [
                'name' => 'Administrator',
                'phone' => '081234567890',
                'address' => 'Studio Fotografi',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
    }
}