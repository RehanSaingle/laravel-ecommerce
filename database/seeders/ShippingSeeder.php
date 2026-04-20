<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ShippingZone;
use App\Models\ShippingRule;

class ShippingSeeder extends Seeder
{
    public function run(): void
    {
        ShippingZone::create([
            'name' => 'Domestic',
            'regions' => json_encode(['US', 'CA']),
            'rate' => 10,
            'estimated_days' => 7,
            'is_active' => true,
            'position' => 1,
        ]);

        ShippingZone::create([
            'name' => 'Europe',
            'regions' => json_encode(['UK', 'DE', 'FR', 'IT', 'ES']),
            'rate' => 25,
            'estimated_days' => 14,
            'is_active' => true,
            'position' => 2,
        ]);

        ShippingZone::create([
            'name' => 'Rest of World',
            'regions' => json_encode(['AU', 'JP']),
            'rate' => 35,
            'estimated_days' => 21,
            'is_active' => false,
            'position' => 3,
        ]);

        ShippingRule::create([
            'name' => 'Free Shipping over $100',
            'condition_type' => 'order_total',
            'operator' => 'greater_than',
            'condition_value' => 100,
            'action_type' => 'free_shipping',
            'action_value' => 0,
            'is_active' => true,
            'priority' => 10,
        ]);

        ShippingRule::create([
            'name' => '10% Discount over $200',
            'condition_type' => 'order_total',
            'operator' => 'greater_than',
            'condition_value' => 200,
            'action_type' => 'percentage_discount',
            'action_value' => 10,
            'is_active' => true,
            'priority' => 5,
        ]);
    }
}