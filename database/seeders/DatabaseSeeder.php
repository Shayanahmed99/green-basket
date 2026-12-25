
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create seller
        DB::table('users')->updateOrInsert(
            ['email' => 'seller@example.com'],
            [
                'full_name' => 'Ali Ahmed',
                'password' => Hash::make('Seller@123'),
                'role' => 'seller',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $sellerId = DB::table('users')
            ->where('email', 'seller@example.com')
            ->value('user_id');

        // Create buyer
        DB::table('users')->updateOrInsert(
            ['email' => 'buyer@example.com'],
            [
                'full_name' => 'Ahmed Khan',
                'password' => Hash::make('Buyer@123'),
                'role' => 'buyer',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Create stall
        DB::table('stalls')->updateOrInsert(
            [
                'seller_id' => $sellerId,
                'stall_name' => 'Green Valley Farm',
            ],
            [
                'owner_name' => 'Ali Ahmed',
                'description' => 'Fresh locally grown agricultural products.',
                'location' => 'Islamabad',
                'status' => 'approved',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $stallId = DB::table('stalls')
            ->where('seller_id', $sellerId)
            ->where('stall_name', 'Green Valley Farm')
            ->value('stall_id');

        // Create products
        $products = [
            [
                'name' => 'Fresh Tomatoes',
                'price' => 120,
                'stock' => 100,
                'category' => 'organic',
                'unit' => 'kg',
                'description' => 'Fresh farm-grown tomatoes.',
            ],
            [
                'name' => 'Fresh Potatoes',
                'price' => 80,
                'stock' => 150,
                'category' => 'organic',
                'unit' => 'kg',
                'description' => 'Quality locally grown potatoes.',
            ],
            [
                'name' => 'Fresh Onions',
                'price' => 100,
                'stock' => 120,
                'category' => 'organic',
                'unit' => 'kg',
                'description' => 'Fresh onions from our farm.',
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->updateOrInsert(
                [
                    'stall_id' => $stallId,
                    'name' => $product['name'],
                ],
                array_merge($product, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}
