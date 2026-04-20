<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminSixProductsSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category_id' => 3,
                'name' => 'Imperial Oud Reserve Extrait',
                'price' => 189.00,
                'stock' => 45,
                'image' => 'products/78f4b3e9-c2db-42db-89e5-6727069492f7.jpg',
            ],
            [
                'category_id' => 4,
                'name' => 'Rose Velvet Nocturne',
                'price' => 149.00,
                'stock' => 60,
                'image' => 'products/4a28f170-b056-4a96-972a-923c787137df.jpg',
            ],
            [
                'category_id' => 2,
                'name' => 'Cedar Amber Signature',
                'price' => 129.00,
                'stock' => 70,
                'image' => 'products/8bcb510b-bd30-4fac-83f2-108604c1fa3f.jpg',
            ],
            [
                'category_id' => 5,
                'name' => 'Midnight Saffron Elixir',
                'price' => 165.00,
                'stock' => 38,
                'image' => 'products/d1ceebca-553c-4f0a-8deb-e26e4efdc467.png',
            ],
            [
                'category_id' => 1,
                'name' => 'Berry Gold Aura Intense',
                'price' => 119.00,
                'stock' => 85,
                'image' => 'products/f4d25dac-e4fe-41db-b782-6aaeca0c4792.png',
            ],
            [
                'category_id' => 3,
                'name' => 'Noir Musk Platinum Edition',
                'price' => 199.00,
                'stock' => 25,
                'image' => 'products/e694c255-990f-452a-919d-45d4f3e15d8d.png',
            ],
        ];

        foreach ($products as $item) {
            $slug = Str::slug($item['name']);
            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $item['category_id'],
                    'name' => $item['name'],
                    'slug' => $slug,
                    'description' => 'Premium luxury fragrance crafted for long-lasting performance and elegant daily wear.',
                    'long_description' => 'A high-end fragrance profile with refined top notes, balanced heart accord, and deep base trail designed for premium presentation and retention.',
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'status' => 'active',
                    'image' => $item['image'],
                    'meta_title' => $item['name'].' | Luxury Perfume | Luxe Essence',
                    'meta_description' => 'Shop '.$item['name'].' with premium long-lasting fragrance performance. Authentic quality and fast delivery.',
                    'meta_keywords' => strtolower($item['name']).', luxury perfume, premium fragrance, buy perfume online',
                ]
            );
        }
    }
}
