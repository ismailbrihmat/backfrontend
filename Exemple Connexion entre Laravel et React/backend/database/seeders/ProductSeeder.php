<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Laptop',
            'description' => 'High-performance laptop for professionals',
            'price' => 999.99,
            'category' => 'Electronics',
            'stock' => 15
        ]);

        Product::create([
            'name' => 'Coffee Mug',
            'description' => 'Ceramic coffee mug with company logo',
            'price' => 12.50,
            'category' => 'Kitchen',
            'stock' => 50
        ]);

        Product::create([
            'name' => 'Wireless Mouse',
            'description' => 'Ergonomic wireless mouse with long battery life',
            'price' => 29.99,
            'category' => 'Electronics',
            'stock' => 25
        ]);
    }
}
