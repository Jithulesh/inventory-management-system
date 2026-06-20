<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Intel Core i7-12700K',
            'sku' => 'CPU001',
            'description' => '12 Cores, 5.0 GHz Turbo',
            'price_cents' => 34999,
            'stock_quantity' => 100
        ]);

        Product::create([
            'name' => 'NVIDIA RTX 3080',
            'sku' => 'GPU001',
            'description' => 'High Performance Graphics Card',
            'price_cents' => 79999,
            'stock_quantity' => 100
        ]);

        Product::create([
            'name' => 'AMD Ryzen 9',
            'sku' => 'CPU002',
            'description' => '12 Cores, 6.0 GHz Turbo',
            'price_cents' => 44999,
            'stock_quantity' => 100
        ]);

        Product::create([
            'name' => 'ASUS ROG Z690',
            'sku' => 'MB001',
            'description' => 'Gaming Motherboard',
            'price_cents' => 29999,
            'stock_quantity' => 100
        ]);

        Product::create([
            'name' => 'Corsair Vengeance RAM',
            'sku' => 'RAM001',
            'description' => '32GB DDR4',
            'price_cents' => 15999,
            'stock_quantity' => 100
        ]);

        Product::create([
            'name' => 'Samsung 980 Pro SSD',
            'sku' => 'SSD001',
            'description' => '1TB NVMe SSD',
            'price_cents' => 12099,
            'stock_quantity' => 100
        ]);

        Product::create([
            'name' => 'EVGA 850W PSU',
            'sku' => 'PSU001',
            'description' => 'Power Supply Unit',
            'price_cents' => 13999,
            'stock_quantity' => 100
        ]);

        Product::create([
            'name' => 'Noctua NH-D15 Fan',
            'sku' => 'FAN001',
            'description' => 'Premium CPU Cooler',
            'price_cents' => 9999,
            'stock_quantity' => 100
        ]);
    }
}