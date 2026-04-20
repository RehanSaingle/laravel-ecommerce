<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = Session::get('wishlist', []);
        return view('frontend.wishlist', compact('wishlist'));
    }

    public function add(Request $request)
    {
        $productId = $request->product_id;
        $wishlist = Session::get('wishlist', []);
        
        if (!isset($wishlist[$productId])) {
            $wishlist[$productId] = $productId;
            Session::put('wishlist', $wishlist);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Added to wishlist!',
            'wishlist_count' => count($wishlist)
        ]);
    }

    public function remove(Request $request)
    {
        $productId = $request->product_id;
        $wishlist = Session::get('wishlist', []);
        
        if (isset($wishlist[$productId])) {
            unset($wishlist[$productId]);
            Session::put('wishlist', $wishlist);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Removed from wishlist!',
            'wishlist_count' => count($wishlist)
        ]);
    }
}