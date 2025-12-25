<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'ibnu.septian123@gmail.com',
            'role' => 'admin',
            'password' => Hash::make('123123123'),
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Kasir',
            'email' => 'tocaga3397@nmaller.com',
            'role' => 'cashier',
            'password' => Hash::make('123123123'),
            'email_verified_at' => now(),
        ]);
    }
}
