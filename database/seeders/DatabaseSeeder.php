<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'full_name' => 'Demo Buyer',
            'email' => 'buyer@example.com',
            'password' => 'password',
            'role' => 'buyer',
        ]);

        User::create([
            'full_name' => 'Demo Seller',
            'email' => 'seller@example.com',
            'password' => 'password',
            'role' => 'seller',
        ]);

        User::create([
            'full_name' => 'Green Basket Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);
    }
}
