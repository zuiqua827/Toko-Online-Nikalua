<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);

        User::query()->updateOrCreate(['email' => 'admin@nikalua.test'], [
            'name' => 'Nikalua Admin',
            'email_verified_at' => now(),
            'is_admin' => true,
            'password' => 'password',
        ]);

        User::query()->updateOrCreate(['email' => 'customer@nikalua.test'], [
            'name' => 'Nikalua Customer',
            'email_verified_at' => now(),
            'is_admin' => false,
            'password' => 'password',
        ]);
    }
}
