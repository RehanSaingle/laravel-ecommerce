<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, $productId)
    {
        $request->validate([
            'customer_name' => 'required',
            'customer_email' => 'required|email',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable'
        ]);

        Review::create([
            'product_id' => $productId,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_visible' => true
        ]);

        return redirect()->back()->with('success', 'Thank you for your review!');
    }
}