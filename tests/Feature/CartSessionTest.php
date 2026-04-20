<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Category;
use App\Models\Product;

class CartSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_add_and_update_persists_in_session(): void
    {
        $category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'description' => 'Test',
            'status' => 'active',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Test Perfume',
            'slug' => 'test-perfume',
            'description' => 'A test product',
            'price' => 10.00,
            'image' => null,
            'stock' => 10,
            'status' => 'active',
        ]);

        $add = $this->postJson(route('cart.add'), ['product_id' => $product->id, 'quantity' => 1]);
        $add->assertJson(['success' => true]);

        $update = $this->postJson(route('cart.update'), ['product_id' => $product->id, 'quantity' => 4]);
        $update->assertJson(['success' => true]);

        $cart = $update->json('cart');
        $this->assertArrayHasKey((string) $product->id, $cart);
        $this->assertEquals(4, $cart[(string) $product->id]['quantity']);
    }
}
