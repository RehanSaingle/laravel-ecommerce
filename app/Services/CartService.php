<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartService
{
    const SESSION_KEY = 'cart';

    const MAX_QUANTITY = 99;

    public function get()
    {
        return Session::get(self::SESSION_KEY, []);
    }

    public function add($productId, $quantity = 1)
    {
        return $this->addWithOptions($productId, $quantity, []);
    }

    public function addWithOptions($productId, $quantity = 1, array $options = [])
    {
        $product = Product::findOrFail($productId);
        $quantity = max(1, min((int) $quantity, self::MAX_QUANTITY));

        $originalPrice = $product->price;
        $discountPercentage = $product->discount_percentage ?? 0;
        $price = $originalPrice;

        if ($discountPercentage > 0) {
            $price = $originalPrice - ($originalPrice * $discountPercentage / 100);
        }

        $cart = $this->get();

        $normalizedOptions = $this->normalizeOptions($options);
        $cartKey = $this->buildCartKey($product->id, $normalizedOptions);

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] = min($cart[$cartKey]['quantity'] + $quantity, self::MAX_QUANTITY);
        } else {
            $cart[$cartKey] = [
                'cart_key' => $cartKey,
                'id' => $product->id,
                'name' => $product->name,
                'price' => round($price, 2),
                'original_price' => $originalPrice,
                'discount_percentage' => $discountPercentage,
                'image' => $product->image,
                'quantity' => $quantity,
                'selected_size' => $normalizedOptions['selected_size'] ?? null,
                'selected_color' => $normalizedOptions['selected_color'] ?? null,
            ];
        }

        $this->save($cart);

        return $cart;
    }

    public function update($productId, $quantity)
    {
        $cart = $this->get();
        $quantity = max(1, min((int) $quantity, self::MAX_QUANTITY));

        foreach ($cart as $key => $item) {
            if ((int) ($item['id'] ?? 0) === (int) $productId) {
                $cart[$key]['quantity'] = $quantity;

                if ($quantity <= 0) {
                    unset($cart[$key]);
                }
                break;
            }
        }

        $this->save($cart);

        return $cart;
    }

    public function updateByCartKey(string $cartKey, $quantity)
    {
        $cart = $this->get();
        $quantity = max(1, min((int) $quantity, self::MAX_QUANTITY));

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] = $quantity;
            $this->save($cart);
        }

        return $cart;
    }

    public function remove($productId)
    {
        $cart = $this->get();

        foreach ($cart as $key => $item) {
            if ((int) ($item['id'] ?? 0) === (int) $productId) {
                unset($cart[$key]);
                break;
            }
        }

        $this->save($cart);

        return $cart;
    }

    public function removeByCartKey(string $cartKey)
    {
        $cart = $this->get();

        if (isset($cart[$cartKey])) {
            unset($cart[$cartKey]);
            $this->save($cart);
        }

        return $cart;
    }

    public function clear()
    {
        Session::forget(self::SESSION_KEY);
    }

    public function buyNow($productId, $quantity = 1)
    {
        return $this->buyNowWithOptions($productId, $quantity, []);
    }

    public function buyNowWithOptions($productId, $quantity = 1, array $options = [])
    {
        $product = Product::findOrFail($productId);
        $quantity = max(1, min((int) $quantity, self::MAX_QUANTITY));

        $originalPrice = $product->price;
        $discountPercentage = $product->discount_percentage ?? 0;
        $price = $originalPrice;

        if ($discountPercentage > 0) {
            $price = $originalPrice - ($originalPrice * $discountPercentage / 100);
        }

        $normalizedOptions = $this->normalizeOptions($options);
        $cartKey = $this->buildCartKey($product->id, $normalizedOptions);

        $cart = [
            $cartKey => [
                'cart_key' => $cartKey,
                'id' => $product->id,
                'name' => $product->name,
                'price' => round($price, 2),
                'original_price' => $originalPrice,
                'discount_percentage' => $discountPercentage,
                'image' => $product->image,
                'quantity' => $quantity,
                'selected_size' => $normalizedOptions['selected_size'] ?? null,
                'selected_color' => $normalizedOptions['selected_color'] ?? null,
            ],
        ];

        $this->save($cart);

        return $cart;
    }

    public function count()
    {
        $cart = $this->get();
        if (empty($cart)) {
            return 0;
        }

        return array_sum(array_column($cart, 'quantity'));
    }

    public function isEmpty()
    {
        return empty($this->get());
    }

    public function total()
    {
        $cart = $this->get();
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return round($total, 2);
    }

    private function save($cart)
    {
        Session::put(self::SESSION_KEY, $cart);
        Session::save();
    }

    private function normalizeOptions(array $options): array
    {
        $selectedSize = isset($options['selected_size']) ? trim((string) $options['selected_size']) : null;
        $selectedColor = isset($options['selected_color']) ? trim((string) $options['selected_color']) : null;

        return array_filter([
            'selected_size' => $selectedSize ?: null,
            'selected_color' => $selectedColor ?: null,
        ], fn ($value) => ! is_null($value));
    }

    private function buildCartKey(int $productId, array $options = []): string
    {
        $size = strtolower(trim((string) ($options['selected_size'] ?? '')));
        $color = strtolower(trim((string) ($options['selected_color'] ?? '')));

        return $productId.'|'.$size.'|'.$color;
    }
}
