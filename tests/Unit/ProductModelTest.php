<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ProductModelTest extends TestCase
{
    public function test_product_model_class_exists()
    {
        $this->assertTrue(class_exists(\App\Models\Product::class));
    }
}
