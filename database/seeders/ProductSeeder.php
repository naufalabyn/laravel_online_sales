<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'elektronik',
                'sku' => 'ELK-001',
                'name' => 'Wireless Mouse',
                'slug' => 'wireless-mouse',
                'description' => 'Mouse wireless untuk kebutuhan kerja dan belajar.',
                'price' => 85000,
                'stock' => 25,
            ],
            [
                'category' => 'elektronik',
                'sku' => 'ELK-002',
                'name' => 'Keyboard Mechanical',
                'slug' => 'keyboard-mechanical',
                'description' => 'Keyboard mechanical untuk produktivitas.',
                'price' => 275000,
                'stock' => 15,
            ],
            [
                'category' => 'aksesoris',
                'sku' => 'AKS-001',
                'name' => 'USB Type C Cable',
                'slug' => 'usb-type-c-cable',
                'description' => 'Kabel USB Type C untuk pengisian daya.',
                'price' => 35000,
                'stock' => 40,
            ],
            [
                'category' => 'aksesoris',
                'sku' => 'AKS-002',
                'name' => 'Phone Holder',
                'slug' => 'phone-holder',
                'description' => 'Dudukan smartphone untuk meja kerja.',
                'price' => 45000,
                'stock' => 30,
            ],
            [
                'category' => 'peralatan-rumah',
                'sku' => 'RUM-001',
                'name' => 'LED Desk Lamp',
                'slug' => 'led-desk-lamp',
                'description' => 'Lampu meja LED hemat energi.',
                'price' => 120000,
                'stock' => 20,
            ],
            [
                'category' => 'peralatan-rumah',
                'sku' => 'RUM-002',
                'name' => 'Mini Electric Fan',
                'slug' => 'mini-electric-fan',
                'description' => 'Kipas angin mini untuk penggunaan sehari-hari.',
                'price' => 95000,
                'stock' => 18,
            ],
        ];

        foreach ($products as $item) {
            $category = Category::where(
                'slug',
                $item['category']
            )->firstOrFail();

            Product::firstOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'slug' => $item['slug'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'image' => null,
                    'is_active' => true,
                ]
            );
        }
    }
}