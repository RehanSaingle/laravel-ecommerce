<?php

namespace Database\Seeders;

use App\Models\HomepageSection;
use Illuminate\Database\Seeder;

class HomepageSectionsSeeder extends Seeder
{
    public function run(): void
    {
        HomepageSection::create([
            'section_type' => 'hero_slider',
            'title' => 'Hero Slider',
            'content' => json_encode([
                'slides' => [
                    [
                        'title' => 'Luxe Essence',
                        'subtitle' => 'Premium Collection',
                        'description' => 'Discover timeless luxury fragrances',
                        'background_image' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=1920&q=80',
                        'button_text' => 'Explore Now',
                        'button_link' => '#shop',
                    ],
                    [
                        'title' => 'Chanel N5',
                        'subtitle' => 'Best Sellers',
                        'description' => 'Timeless elegance in every drop',
                        'background_image' => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?w=1920&q=80',
                        'button_text' => 'Shop Now',
                        'button_link' => '#shop',
                    ],
                ],
            ]),
            'settings' => [
                'autoplay' => true,
                'autoplay_delay' => 5000,
                'height' => '90vh',
            ],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        HomepageSection::create([
            'section_type' => 'categories',
            'title' => 'Explore By Category',
            'content' => json_encode([
                'subtitle' => 'Curated Collections',
                'title' => 'Explore By Category',
                'display_type' => 'grid',
                'limit' => 8,
            ]),
            'settings' => [
                'background_color' => '#ffffff',
                'padding' => '70px 0',
            ],
            'sort_order' => 2,
            'is_active' => true,
        ]);

        HomepageSection::create([
            'section_type' => 'products',
            'title' => 'New Arrivals',
            'content' => json_encode([
                'subtitle' => 'Just In',
                'title' => 'New Arrivals',
                'product_type' => 'featured',
                'limit' => 8,
                'layout' => 'dark_elegance',
            ]),
            'settings' => [
                'background_color' => '#121212',
                'text_color' => '#ffffff',
                'padding' => '70px 0',
            ],
            'sort_order' => 3,
            'is_active' => true,
        ]);

        HomepageSection::create([
            'section_type' => 'products',
            'title' => 'Featured Products',
            'content' => json_encode([
                'subtitle' => 'Signature Scents',
                'title' => 'Featured Products',
                'product_type' => 'featured',
                'limit' => 8,
                'layout' => 'classic',
            ]),
            'settings' => [
                'background_color' => '#f0f2f5',
                'padding' => '70px 0',
            ],
            'sort_order' => 4,
            'is_active' => true,
        ]);

        HomepageSection::create([
            'section_type' => 'products',
            'title' => 'Best Sellers',
            'content' => json_encode([
                'subtitle' => 'Top Choices',
                'title' => 'Best Sellers',
                'product_type' => 'bestseller',
                'limit' => 8,
                'layout' => 'floating',
            ]),
            'settings' => [
                'background_color' => '#ffffff',
                'padding' => '70px 0',
            ],
            'sort_order' => 5,
            'is_active' => true,
        ]);
    }
}
