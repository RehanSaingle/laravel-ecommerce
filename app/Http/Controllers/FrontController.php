<?php

namespace App\Http\Controllers;

use App\Mail\AdminNewOrderMail;
use App\Mail\OrderConfirmationMail;
use App\Models\Category;
use App\Models\HomepageSection;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\WebsiteSetting;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class FrontController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $siteSettings = app('website_settings');
        $hasFeaturedColumn = Schema::hasColumn('products', 'is_featured');
        $sections = Cache::remember('front:home:sections', 300, function () {
            return HomepageSection::active()->ordered()->get();
        });

        $featuredProducts = Product::with(['images', 'category'])
            ->active()
            ->when(($siteSettings['home_featured_only'] ?? false) && $hasFeaturedColumn, function ($query) {
                $query->where('is_featured', true);
            })
            ->when(! ($siteSettings['home_featured_only'] ?? false), function ($query) {
                $query->latest();
            })
            ->take(12)
            ->get();

        $categories = Category::where('status', 'active')
            ->withCount(['products' => function ($q) {
                $q->where('status', 'active');
            }])
            ->get();

        $totalProducts = Product::active()->count();

        return view('frontend.index', compact('featuredProducts', 'categories', 'totalProducts', 'siteSettings', 'sections'));
    }

    public function products(Request $request)
    {
        $hasFeaturedColumn = Schema::hasColumn('products', 'is_featured');
        $hasBestsellerColumn = Schema::hasColumn('products', 'is_bestseller');

        $query = Product::with(['images', 'category'])->where('status', 'active');

        if ($request->category) {
            $category = Category::find($request->category);
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('description', 'like', '%'.$request->search.'%')
                    ->orWhere('brand', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->has('in_stock')) {
            $query->where(function ($q) {
                $q->where('stock', '>', 0)->orWhere('allow_backorder', true);
            });
        }

        if ($request->has('on_sale')) {
            $query->where('discount_percentage', '>', 0);
        }

        if ($request->has('featured') && $hasFeaturedColumn) {
            $query->where('is_featured', true);
        }

        if ($request->has('bestseller') && $hasBestsellerColumn) {
            $query->where('is_bestseller', true);
        }

        $sort = $request->sort ?? 'latest';
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'popular':
                if (Schema::hasColumn('products', 'view_count')) {
                    $query->orderBy('view_count', 'desc');
                } else {
                    $query->latest();
                }
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate(24)->withQueryString();

        $categories = Cache::remember('front:shop:categories', 300, function () {
            return Category::where('status', 'active')
                ->withCount(['products' => function ($q) {
                    $q->where('status', 'active');
                }])
                ->get();
        });

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => (string) view('frontend.partials.products-grid', compact('products')),
                'pagination' => (string) $products->links(),
                'total' => $products->total(),
            ]);
        }

        return view('frontend.products', compact('products', 'categories'));
    }

    public function productDetail($slug)
    {
        $product = Product::with(['images', 'category', 'reviews'])
            ->where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        $product->incrementViewCount();

        $relatedProducts = Product::with(['images', 'category'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->take(8)
            ->get();

        return view('frontend.product-detail', compact('product', 'relatedProducts'));
    }

    public function addToCart(Request $request, $productId = null)
    {
        $id = $request->input('product_id', $productId);
        $quantity = $request->input('quantity', 1);
        $selectedSize = $request->input('selected_size');
        $selectedColor = $request->input('selected_color');

        if (! $id) {
            return response()->json(['success' => false, 'message' => 'Product ID is missing!']);
        }

        $cart = $this->cartService->addWithOptions($id, $quantity, [
            'selected_size' => $selectedSize,
            'selected_color' => $selectedColor,
        ]);

        $cartCount = $this->cartService->count();

        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'cart_count' => $cartCount,
                'message' => 'Product added successfully!',
            ]);
        }

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function count()
    {
        $cart = session()->get('cart', []);

        return array_sum(array_column($cart, 'quantity'));
    }

    public function get()
    {
        return session()->get('cart', []);
    }

    public function clearCart()
    {
        $this->cartService->clear();

        return response()->json(['success' => true, 'cart_count' => 0]);
    }

    public function buyNow(Request $request)
    {
        $this->cartService->buyNowWithOptions($request->product_id, $request->quantity ?? 1, [
            'selected_size' => $request->input('selected_size'),
            'selected_color' => $request->input('selected_color'),
        ]);

        return redirect()->route('checkout');
    }

    public function cart()
    {
        $cart = $this->cartService->get();

        return view('frontend.cart', compact('cart'));
    }

    public function updateCart(Request $request)
    {
        $cartKey = $request->input('cart_key');
        $productId = (int) $request->input('product_id');
        $quantity = max(1, (int) $request->input('quantity', 1));

        if ($cartKey) {
            $cart = $this->cartService->updateByCartKey((string) $cartKey, $quantity);
        } else {
            $cart = $this->cartService->update($productId, $quantity);
        }

        return response()->json([
            'success' => true,
            'cart_count' => $this->cartService->count(),
            'cart' => $this->normalizeCartResponse($cart),
        ]);
    }

    public function removeFromCart(Request $request)
    {
        $cartKey = $request->input('cart_key');
        $productId = (int) $request->input('product_id');

        if ($cartKey) {
            $cart = $this->cartService->removeByCartKey((string) $cartKey);
        } else {
            $cart = $this->cartService->remove($productId);
        }

        return response()->json([
            'success' => true,
            'cart_count' => $this->cartService->count(),
            'cart' => $this->normalizeCartResponse($cart),
        ]);
    }

    public function checkout()
    {
        $cart = $this->cartService->get();

        if ($this->cartService->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }

        return view('frontend.checkout', compact('cart'));
    }

    public function placeOrder(Request $request)
    {
        $allowedPaymentMethods = $this->getEnabledPaymentMethods();

        $request->validate([
            'customer_name' => 'required',
            'customer_email' => 'required|email',
            'customer_phone' => 'required',
            'shipping_address' => 'required',
            'payment_method' => 'required|in:'.implode(',', $allowedPaymentMethods),
        ]);

        $cart = $this->cartService->get();

        if ($this->cartService->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }

        $total = $this->cartService->total();

        $order = Order::create([
            'user_id' => auth()->id(),
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'shipping_address' => $request->shipping_address,
            'payment_method' => $request->payment_method,
            'total_amount' => $total,
            'status' => 'pending',
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        $products = Product::whereIn('id', collect($cart)->pluck('id')->unique())->get()->keyBy('id');

        foreach ($cart as $item) {
            if (isset($products[$item['id']])) {
                $products[$item['id']]->decrement('stock', $item['quantity']);
            }
        }

        $this->cartService->clear();

        try {
            Mail::to($order->customer_email)->send(new OrderConfirmationMail($order));
            $adminEmail = WebsiteSetting::get('contact_email', 'buyquickly6195@gmail.com');
            Mail::to($adminEmail)->send(new AdminNewOrderMail($order));
        } catch (\Exception $e) {
            Log::error('Order email failed: '.$e->getMessage());
        }

        return redirect()->route('index')->with('success', 'Order placed successfully! Thank you for your purchase.');
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function trackOrder(Request $request)
    {
        $query = $request->get('query');
        $order = null;

        if ($query) {
            $order = Order::where('id', $query)
                ->orWhere('customer_email', 'like', '%'.$query.'%')
                ->orWhere('customer_phone', 'like', '%'.$query.'%')
                ->first();
        }

        return view('frontend.track-order', compact('order'));
    }

    private function normalizeCartResponse(array $cart): array
    {
        $normalized = [];

        foreach ($cart as $item) {
            $key = (string) ($item['id'] ?? count($normalized));
            $normalized[$key] = $item;
        }

        return $normalized;
    }

    private function getEnabledPaymentMethods(): array
    {
        $methods = [];

        if (WebsiteSetting::get('payment_method_cod', WebsiteSetting::get('payment_cod_enabled', '1')) === '1') {
            $methods[] = 'cod';
        }
        if (WebsiteSetting::get('payment_method_bank', WebsiteSetting::get('payment_bank_enabled', '1')) === '1') {
            $methods[] = 'bank';
        }
        if (WebsiteSetting::get('payment_method_easypaisa', WebsiteSetting::get('payment_easypaisa_enabled', '0')) === '1') {
            $methods[] = 'easypaisa';
        }
        if (WebsiteSetting::get('payment_method_jazzcash', WebsiteSetting::get('payment_jazzcash_enabled', '0')) === '1') {
            $methods[] = 'jazzcash';
        }
        if (WebsiteSetting::get('payment_method_paypal', '0') === '1') {
            $methods[] = 'paypal';
        }
        if (WebsiteSetting::get('payment_method_stripe', '0') === '1') {
            $methods[] = 'stripe';
        }

        return ! empty($methods) ? $methods : ['cod'];
    }
}
