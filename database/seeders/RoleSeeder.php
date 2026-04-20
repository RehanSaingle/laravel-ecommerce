<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Full access to all features and settings',
                'permissions' => json_encode(['dashboard', 'products.view', 'products.create', 'products.edit', 'products.delete', 'orders.view', 'orders.edit', 'users.view', 'users.create', 'users.edit', 'users.delete', 'settings.general', 'settings.payment', 'settings.shipping', 'cms.pages', 'cms.blog', 'cms.media', 'analytics', 'coupons', 'categories']),
            ],
            [
                'name' => 'Editor',
                'slug' => 'editor',
                'description' => 'Can manage products, orders, and content',
                'permissions' => json_encode(['dashboard', 'products.view', 'products.create', 'products.edit', 'orders.view', 'orders.edit', 'cms.pages', 'cms.blog', 'categories']),
            ],
            [
                'name' => 'Customer',
                'slug' => 'customer',
                'description' => 'Regular customers with purchase access',
                'permissions' => json_encode([]),
            ],
            [
                'name' => 'User',
                'slug' => 'user',
                'description' => 'Basic user account',
                'permissions' => json_encode([]),
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}