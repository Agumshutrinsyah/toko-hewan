<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Toko Bunga',
            'email' => 'AdminTokoBunga@Gmail.com',
            'password' => Hash::make('admin1234'),
        ]);
    }
}