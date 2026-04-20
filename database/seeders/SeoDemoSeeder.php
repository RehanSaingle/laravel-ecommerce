<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class SeoDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Create categories
        $cat1 = Category::create([
            'name' => 'Luxury Perfumes',
            'slug' => 'luxury-perfumes',
            'status' => 'active',
            'image' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=400',
            'description' => 'Premium luxury fragrances for men'
        ]);

        $cat2 = Category::create([
            'name' => 'Women Fragrances',
            'slug' => 'women-fragrances',
            'status' => 'active',
            'image' => 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?w=400',
            'description' => 'Elegant fragrances for women'
        ]);

        $cat3 = Category::create([
            'name' => 'Brand Collections',
            'slug' => 'brand-collections',
            'status' => 'active',
            'image' => 'https://images.unsplash.com/photo-1617932001439-4a2e6562f328?w=400',
            'description' => 'Famous brand collections'
        ]);

        // Create products
        $products = [
            ['Chanel No.5', 450, 'Classic floral perfume with timeless elegance', 'women'],
            ['Dior Sauvage', 380, 'Fresh aromatic fragrance for men', 'luxury'],
            ['Tom Ford Black Orchid', 520, 'Luxurious dark floral scent', 'luxury'],
            ['YSL La Nuit', 420, 'Seductive oriental fragrance', 'women'],
            ['Gucci Bloom', 320, 'Floral notes with jasmine', 'women'],
            ['Versace Crystal', 280, 'Elegant women fragrance', 'women'],
            ['Dolce Gabbana', 350, 'Mediterranean inspiration', 'women'],
            ['Prada Paradoxe', 390, 'Modern floral amber scent', 'women'],
            ['Maison Margiela', 290, 'Artisanal fragrance', 'brand'],
            ['Jo Malone London', 340, 'British elegance in perfume', 'brand'],
            ['Carolina Herrera', 310, 'New York chic fragrance', 'women'],
            ['Burberry Her', 295, 'Fruity floral for women', 'women'],
            ['CK One', 150, 'Unisex classic citrus', 'luxury'],
            ['Paco Rabanne', 275, 'Bold metallic scent', 'luxury'],
            ['Hugo Boss', 220, 'Professional men fragrance', 'luxury']
        ];

        foreach ($products as $index => $p) {
            $categoryId = match($p[3]) {
                'luxury' => $cat1->id,
                'women' => $cat2->id,
                'brand' => $cat3->id,
                default => $cat1->id
            };

            Product::create([
                'name' => $p[0],
                'slug' => strtolower(str_replace(' ', '-', $p[0])),
                'price' => $p[1],
                'short_description' => $p[2],
                'long_description' => $p[2] . '. A premium fragrance from our collection.',
                'category_id' => $categoryId,
                'status' => 'active',
                'image' => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?w=400'
            ]);
        }

        $this->command->info('Created ' . Product::count() . ' products and ' . Category::count() . ' categories with SEO data!');
    }
}