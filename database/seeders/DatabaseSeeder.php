<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create sample user
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@luxeessence.com',
            'is_admin' => true,
        ]);

        // Create Categories with images
        $categories = [
            [
                'name' => 'Floral',
                'slug' => 'floral',
                'description' => 'Beautiful floral fragrances with notes of roses, jasmine, and more',
                'image' => 'https://images.unsplash.com/photo-1612620218564-31e5b89的组织04e?w=400&q=80',
                'status' => 'active'
            ],
            [
                'name' => 'Woody',
                'slug' => 'woody',
                'description' => 'Rich and earthy scents with sandalwood, cedar, and oud',
                'image' => 'https://images.unsplash.com/photo-1553361371-9b22f1024d9e?w=400&q=80',
                'status' => 'active'
            ],
            [
                'name' => 'Fresh',
                'slug' => 'fresh',
                'description' => 'Light and refreshing citrus and aquatic fragrances',
                'image' => 'https://images.unsplash.com/photo-1547887538-e3a2f32cb1cc?w=400&q=80',
                'status' => 'active'
            ],
            [
                'name' => 'Oriental',
                'slug' => 'oriental',
                'description' => 'Exotic and sensual blends with vanilla, amber, and spices',
                'image' => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?w=400&q=80',
                'status' => 'active'
            ],
            [
                'name' => 'Fruity',
                'slug' => 'fruity',
                'description' => 'Vibrant and sweet fragrances featuring various fruits',
                'image' => 'https://images.unsplash.com/photo-1566977776052-6e61e35bf9be?w=400&q=80',
                'status' => 'active'
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Products
        $products = [
            ['category_id' => 1, 'name' => 'Rose Paradise', 'slug' => 'rose-paradise', 'description' => 'A luxurious floral fragrance featuring the finest Bulgarian roses, combined with jasmine and white musk. This elegant scent captures the essence of love and romance.', 'price' => 189.99, 'stock' => 50, 'status' => 'active'],
            ['category_id' => 1, 'name' => 'Jasmine Dream', 'slug' => 'jasmine-dream', 'description' => 'An enchanting blend of fresh jasmine petals, bergamot, and sandalwood. Perfect for the woman who embraces her inner beauty.', 'price' => 159.99, 'stock' => 35, 'status' => 'active'],
            ['category_id' => 2, 'name' => 'Oud Royal', 'slug' => 'oud-royal', 'description' => 'A deep and sophisticated fragrance with precious oud wood, amber, and patchouli. For those who command attention.', 'price' => 249.99, 'stock' => 25, 'status' => 'active'],
            ['category_id' => 2, 'name' => 'Sandalwood Essence', 'slug' => 'sandalwood-essence', 'description' => 'A warm and comforting scent featuring pure sandalwood, vanilla bean, and soft musk. Timeless elegance in a bottle.', 'price' => 179.99, 'stock' => 40, 'status' => 'active'],
            ['category_id' => 3, 'name' => 'Citrus Breeze', 'slug' => 'citrus-breeze', 'description' => 'A refreshing burst of Sicilian lemon, lime, and fresh ocean notes. Perfect for summer days and warm evenings.', 'price' => 129.99, 'stock' => 60, 'status' => 'active'],
            ['category_id' => 3, 'name' => 'Ocean Mist', 'slug' => 'ocean-mist', 'description' => 'A clean and invigorating fragrance with sea salt, cucumber, and green tea. Fresh as a sea breeze.', 'price' => 139.99, 'stock' => 45, 'status' => 'active'],
            ['category_id' => 4, 'name' => 'Amber Nights', 'slug' => 'amber-nights', 'description' => 'A sensual oriental blend of amber, vanilla, cardamom, and black orchid. Captivating and unforgettable.', 'price' => 219.99, 'stock' => 30, 'status' => 'active'],
            ['category_id' => 4, 'name' => 'Spice & Vanilla', 'slug' => 'spice-vanilla', 'description' => 'A warm and inviting fragrance with Madagascar vanilla, cinnamon, and clove. Comfort in a bottle.', 'price' => 169.99, 'stock' => 38, 'status' => 'active'],
            ['category_id' => 5, 'name' => 'Summer Peach', 'slug' => 'summer-peach', 'description' => 'A playful and sweet fragrance featuring ripe peaches, wild berries, and coconut. Perfect for the youthful spirit.', 'price' => 119.99, 'stock' => 55, 'status' => 'active'],
            ['category_id' => 5, 'name' => 'Berry Bliss', 'slug' => 'berry-bliss', 'description' => 'An irresistible blend of strawberry, raspberry, and black currant. Sweet and sassy.', 'price' => 124.99, 'stock' => 48, 'status' => 'active'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}