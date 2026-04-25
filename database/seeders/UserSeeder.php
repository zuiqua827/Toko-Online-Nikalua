<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@nikalua.com'],
            [
                'name'     => 'Admin Nikalua',
                'password' => Hash::make('Admin@1234'),
                'role'     => 'admin',
                'phone'    => '081234567890',
                'address'  => 'Jl. Cafe Nikalua No. 1, Jakarta',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@nikalua.com'],
            [
                'name'     => 'Pelanggan Demo',
                'password' => Hash::make('User@1234'),
                'role'     => 'user',
                'phone'    => '089876543210',
                'address'  => 'Jl. Merdeka No. 10, Bandung',
            ]
        );

        // Create 10 random users using factory
        User::factory(10)->create();
    }
}