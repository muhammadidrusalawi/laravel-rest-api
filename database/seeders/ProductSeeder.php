<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Macbook Pro 16',
                'description' => 'Laptop Apple M2 Pro, RAM 32GB',
                'price' => 45999000.50,
                'status' => 'active',
            ],
            [
                'name' => 'Mechanical Keyboard',
                'description' => 'Keyboard mechanical switch blue',
                'price' => 1250000,
                'status' => 'active',
            ],
            [
                'name' => 'Wireless Mouse',
                'description' => 'Mouse wireless ergonomic',
                'price' => 350000,
                'status' => 'active',
            ],
            [
                'name' => 'Monitor 27 Inch',
                'description' => 'IPS 2K 144Hz',
                'price' => 5200000,
                'status' => 'inactive',
            ],
        ];

        foreach ($products as $product) {
            Product::create([
                'id' => Str::uuid(),
                ...$product,
            ]);
        }
    }
}
