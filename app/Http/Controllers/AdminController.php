<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Traits\ApiResponse;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

function clearFrontendCache(): void
{
    Cache::forget('front:home:sections');
    Cache::forget('front:shop:categories');
    Cache::forget('admin:categories');
    Cache::forget('admin:dashboard:stats');
    Cache::forget('website_settings');
}

class AdminController extends Controller
{
    use ApiResponse;

    private function generateSku(?string $name = null): string
    {
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', (string) $name), 0, 4));
        if ($prefix === '') {
            $prefix = 'PRD';
        }

        do {
            $candidate = $prefix.'-'.strtoupper(Str::random(6));
        } while (Product::where('sku', $candidate)->exists());

        return $candidate;
    }

    public function dashboard(Request $request)
    {
        if ($request->ajax()) {
            return response()->json(Cache::remember('admin:dashboard:stats', 60, function () {
                $totalProducts = Product::count();
                $activeProducts = Product::where('status', 'active')->count();
                $totalOrders = Order::count();
                $pendingOrders = Order::where('status', 'pending')->count();
                $processingOrders = Order::where('status', 'processing')->count();
                $completedOrders = Order::where('status', 'delivered')->count();
                $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total_amount');
                $totalCustomers = Order::distinct()->count('customer_email');

                $lowStockProducts = Product::where('stock', '<', 10)->where('status', 'active')->count();
                $outOfStockProducts = Product::where('stock', '<=', 0)
                    ->when(Schema::hasColumn('products', 'allow_backorder'), function ($q) {
                        return $q->where('allow_backorder', false);
                    }, function ($q) {
                        return $q->whereRaw('1 = 1');
                    })->count();

                $featuredProducts = Schema::hasColumn('products', 'is_featured')
                    ? Product::where('is_featured', true)->count()
                    : 0;

                $bestsellerProducts = Schema::hasColumn('products', 'is_bestseller')
                    ? Product::where('is_bestseller', true)->count()
                    : 0;

                $monthlyRevenue = Order::where('status', '!=', 'cancelled')
                    ->whereMonth('created_at', now()->month)
                    ->sum('total_amount');

                $todayOrders = Order::whereDate('created_at', today())->count();
                $todayRevenue = Order::whereDate('created_at', today())
                    ->where('status', '!=', 'cancelled')
                    ->sum('total_amount');

                $orderStatusCounts = [
                    'pending' => $pendingOrders,
                    'processing' => $processingOrders,
                    'shipped' => Order::where('status', 'shipped')->count(),
                    'delivered' => $completedOrders,
                    'cancelled' => Order::where('status', 'cancelled')->count(),
                ];

                return [
                    'totalProducts' => $totalProducts,
                    'activeProducts' => $activeProducts,
                    'totalOrders' => $totalOrders,
                    'pendingOrders' => $pendingOrders,
                    'processingOrders' => $processingOrders,
                    'completedOrders' => $completedOrders,
                    'totalRevenue' => $totalRevenue,
                    'totalCustomers' => $totalCustomers,
                    'lowStockProducts' => $lowStockProducts,
                    'outOfStockProducts' => $outOfStockProducts,
                    'featuredProducts' => $featuredProducts,
                    'bestsellerProducts' => $bestsellerProducts,
                    'monthlyRevenue' => $monthlyRevenue,
                    'todayOrders' => $todayOrders,
                    'todayRevenue' => $todayRevenue,
                    'orders_today' => $todayOrders,
                    'revenue_today' => $todayRevenue,
                    'new_customers' => $totalCustomers,
                    'active_products' => $activeProducts,
                    'low_stock' => $lowStockProducts,
                    'total_orders' => $totalOrders,
                    'total_revenue' => $totalRevenue,
                    'total_customers' => $totalCustomers,
                    'total_products' => $totalProducts,
                    'today_orders' => $todayOrders,
                    'today_revenue' => $todayRevenue,
                    'pending_orders' => $pendingOrders,
                    'orderStatusCounts' => $orderStatusCounts,
                ];
            }));
        }

        $stats = Cache::remember('admin:dashboard:stats', 60, function () {
            $hasFeaturedColumn = Schema::hasColumn('products', 'is_featured');
            $hasBestsellerColumn = Schema::hasColumn('products', 'is_bestseller');

            $productSelect = '
                    COUNT(*) as total,
                    SUM(CASE WHEN status = "active" THEN 1 ELSE 0 END) as active,
                    SUM(CASE WHEN stock < 10 AND status = "active" THEN 1 ELSE 0 END) as low_stock,
                    SUM(CASE WHEN stock <= 0 THEN 1 ELSE 0 END) as out_of_stock';

            if ($hasFeaturedColumn) {
                $productSelect .= ', SUM(CASE WHEN is_featured = 1 THEN 1 ELSE 0 END) as featured';
            }

            if ($hasBestsellerColumn) {
                $productSelect .= ', SUM(CASE WHEN is_bestseller = 1 THEN 1 ELSE 0 END) as bestseller';
            }

            $productStats = DB::table('products')
                ->selectRaw($productSelect)
                ->first();

            $orderStats = DB::table('orders')
                ->selectRaw('
                    COUNT(*) as total,
                    SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = "processing" THEN 1 ELSE 0 END) as processing,
                    SUM(CASE WHEN status = "shipped" THEN 1 ELSE 0 END) as shipped,
                    SUM(CASE WHEN status = "delivered" THEN 1 ELSE 0 END) as delivered,
                    SUM(CASE WHEN status = "cancelled" THEN 1 ELSE 0 END) as cancelled,
                    SUM(CASE WHEN status != "cancelled" THEN total_amount ELSE 0 END) as total_revenue,
                    COUNT(DISTINCT customer_email) as total_customers
                ')
                ->first();

            $monthlyRevenue = DB::table('orders')
                ->where('status', '!=', 'cancelled')
                ->whereMonth('created_at', now()->month)
                ->sum('total_amount');

            $todayStats = DB::table('orders')
                ->selectRaw('
                    COUNT(*) as orders,
                    SUM(CASE WHEN status != "cancelled" THEN total_amount ELSE 0 END) as revenue
                ')
                ->whereDate('created_at', today())
                ->first();

            return [
                'totalProducts' => $productStats->total ?? 0,
                'activeProducts' => $productStats->active ?? 0,
                'totalOrders' => $orderStats->total ?? 0,
                'pendingOrders' => $orderStats->pending ?? 0,
                'processingOrders' => $orderStats->processing ?? 0,
                'completedOrders' => $orderStats->delivered ?? 0,
                'totalRevenue' => $orderStats->total_revenue ?? 0,
                'totalCustomers' => $orderStats->total_customers ?? 0,
                'lowStockProducts' => $productStats->low_stock ?? 0,
                'outOfStockProducts' => $productStats->out_of_stock ?? 0,
                'featuredProducts' => $hasFeaturedColumn ? ($productStats->featured ?? 0) : 0,
                'bestsellerProducts' => $hasBestsellerColumn ? ($productStats->bestseller ?? 0) : 0,
                'monthlyRevenue' => $monthlyRevenue,
                'todayOrders' => $todayStats->orders ?? 0,
                'todayRevenue' => $todayStats->revenue ?? 0,
                'orders_today' => $todayStats->orders ?? 0,
                'revenue_today' => $todayStats->revenue ?? 0,
                'new_customers' => $orderStats->total_customers ?? 0,
                'active_products' => $productStats->active ?? 0,
                'low_stock' => $productStats->low_stock ?? 0,
                'total_orders' => $orderStats->total ?? 0,
                'total_revenue' => $orderStats->total_revenue ?? 0,
                'total_customers' => $orderStats->total_customers ?? 0,
                'total_products' => $productStats->total ?? 0,
                'today_orders' => $todayStats->orders ?? 0,
                'today_revenue' => $todayStats->revenue ?? 0,
                'pending_orders' => $orderStats->pending ?? 0,
                'orderStatusCounts' => [
                    'pending' => $orderStats->pending ?? 0,
                    'processing' => $orderStats->processing ?? 0,
                    'shipped' => $orderStats->shipped ?? 0,
                    'delivered' => $orderStats->delivered ?? 0,
                    'cancelled' => $orderStats->cancelled ?? 0,
                ],
            ];
        });

        $recentOrders = Order::withCount('orderItems')->latest()->take(5)->get();

        $topProducts = Product::withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->take(5)
            ->get();

        $aiInsights = Cache::remember('admin:dashboard:ai-insights', 300, function () use ($stats, $topProducts) {
            $topProduct = $topProducts->first();
            $trendingCategory = Product::whereHas('category')
                ->with('category')
                ->selectRaw('category_id, COUNT(*) as total')
                ->groupBy('category_id')
                ->orderByDesc('total')
                ->first();
            $trendingCategoryName = $trendingCategory?->category?->name ?? null;

            $actions = [];
            if (($stats['lowStockProducts'] ?? 0) > 0) {
                $actions[] = 'Restock low inventory items immediately';
            }
            if (($stats['pendingOrders'] ?? 0) > 0) {
                $actions[] = 'Process pending orders to improve fulfillment speed';
            }
            if (($stats['monthlyRevenue'] ?? 0) < ($stats['totalRevenue'] ?? 0) * 0.2) {
                $actions[] = 'Run a promotion for slower-moving collections';
            }

            return [
                'headline' => $topProduct?->name ? 'Trending now: '.$topProduct->name : 'No trend data yet',
                'trending_product' => $topProduct?->name,
                'trending_category' => $trendingCategoryName,
                'insight' => $topProduct
                    ? $topProduct->name.' is leading sales with '.$topProduct->order_items_count.' orders.'
                    : 'Add more orders to unlock product trend insights.',
                'actions' => $actions ?: ['Keep monitoring sales and conversion patterns'],
            ];
        });

        return view('admin.dashboard', array_merge($stats, compact('recentOrders', 'topProducts', 'aiInsights')));
    }

    public function categories()
    {
        $categories = Category::withCount('products')->latest()->paginate(10);

        return view('admin.categories', compact('categories'));
    }

    private function saveImage($file, $folder)
    {
        $filename = Str::uuid().'.'.$file->getClientOriginalExtension();

        // Get the correct path - use document root
        $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';

        // Clean the path - remove Perfume/public if present
        $docRoot = str_replace('/Perfume/public', '', $docRoot);
        $docRoot = str_replace('/public', '', $docRoot);

        // Remove any trailing slashes
        $docRoot = rtrim($docRoot, '/');

        // Target path for images
        $targetPath = $docRoot.'/products';

        // Debug: try to create folder or use temp
        if (! file_exists($targetPath)) {
            if (! is_writable(dirname($targetPath))) {
                // Use temp directory if not writable
                $targetPath = sys_get_temp_dir();
            } else {
                @mkdir($targetPath, 0755, true);
            }
        }

        $file->move($targetPath, $filename);

        return 'products/'.$filename;
    }

    public function categoryStore(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name',
        ]);

        $image = null;
        if ($request->hasFile('image')) {
            $image = $this->saveImage($request->file('image'), 'categories');
        }

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'image' => $image,
            'status' => $request->status ?? 'active',
        ]);

        clearFrontendCache();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Category created successfully!', 'data' => Category::latest()->first()]);
        }

        return redirect()->route('admin.categories')->with('success', 'Category created successfully!');
    }

    public function categoryUpdate(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:categories,name,'.$id,
        ]);

        $image = $category->image;
        if ($request->hasFile('image')) {
            $image = $this->saveImage($request->file('image'), 'categories');
        }

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'image' => $image,
            'status' => $request->status ?? 'active',
        ]);

        clearFrontendCache();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Category updated successfully!', 'data' => $category]);
        }

        return redirect()->route('admin.categories')->with('success', 'Category updated successfully!');
    }

    public function categoryDestroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        clearFrontendCache();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Category deleted successfully!']);
        }

        return redirect()->route('admin.categories')->with('success', 'Category deleted successfully!');
    }

    public function products(Request $request)
    {
        $hasFeaturedColumn = Schema::hasColumn('products', 'is_featured');
        $hasBestsellerColumn = Schema::hasColumn('products', 'is_bestseller');

        $productSelect = ['id', 'name', 'category_id', 'price', 'image', 'stock', 'status', 'sku', 'description', 'meta_title', 'meta_description', 'meta_keywords', 'created_at'];
        if ($hasFeaturedColumn) {
            $productSelect[] = 'is_featured';
        }
        if ($hasBestsellerColumn) {
            $productSelect[] = 'is_bestseller';
        }

        $query = Product::with(['category:id,name', 'images' => function ($query) {
            $query->select('id', 'product_id', 'image', 'is_primary')->orderByDesc('is_primary');
        }])->select($productSelect);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        $products = $query->orderBy('id')->paginate(10)->withQueryString();
        $categories = Cache::remember('admin:categories', 300, function () {
            return Category::select('id', 'name')->where('status', 'active')->get();
        });

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => (string) view('admin.partials.products-table', compact('products'))->render(),
                'pagination' => (string) $products->links(),
            ]);
        }

        return view('admin.products', compact('products', 'categories'));
    }

    public function productStore(ProductRequest $request)
    {
        $request->validate([
            'name' => 'required|unique:products,name',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'sku' => 'nullable|string|max:100|unique:products,sku',
        ]);

        $image = null;
        if ($request->hasFile('image')) {
            $image = $this->saveImage($request->file('image'), 'products');
        }

        $colorsInput = $request->colors_text ?? $request->colors ?? null;
        $sizesInput = $request->sizes_text ?? $request->sizes ?? null;
        $colors = is_array($colorsInput) ? json_encode(array_filter($colorsInput)) : ($colorsInput ? json_encode(array_filter(array_map('trim', explode(',', $colorsInput)))) : null);
        $sizes = is_array($sizesInput) ? json_encode(array_filter($sizesInput)) : ($sizesInput ? json_encode(array_filter(array_map('trim', explode(',', $sizesInput)))) : null);

        $productData = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'description' => $request->description,
            'price' => $request->price,
            'compare_price' => $request->compare_price ?? null,
            'discount_percentage' => $request->discount_percentage ?? 0,
            'image' => $image,
            'stock' => $request->stock ?? 0,
            'status' => $request->status ?? 'active',
            'sku' => $request->filled('sku') ? trim((string) $request->sku) : $this->generateSku($request->name),
        ];

        if (Schema::hasColumn('products', 'is_featured')) {
            $productData['is_featured'] = $request->boolean('is_featured');
        }
        if (Schema::hasColumn('products', 'is_bestseller')) {
            $productData['is_bestseller'] = $request->boolean('is_bestseller');
        }

        if (Schema::hasColumn('products', 'long_description')) {
            $productData['long_description'] = $request->long_description;
        }
        if (Schema::hasColumn('products', 'colors')) {
            $productData['colors'] = $colors;
        }
        if (Schema::hasColumn('products', 'sizes')) {
            $productData['sizes'] = $sizes;
        }
        if (Schema::hasColumn('products', 'weight')) {
            $productData['weight'] = $request->weight ?? null;
        }
        if (Schema::hasColumn('products', 'meta_title')) {
            $productData['meta_title'] = $request->meta_title ?? null;
        }
        if (Schema::hasColumn('products', 'meta_description')) {
            $productData['meta_description'] = $request->meta_description ?? null;
        }
        if (Schema::hasColumn('products', 'meta_keywords')) {
            $productData['meta_keywords'] = $request->meta_keywords ?? null;
        }
        if (Schema::hasColumn('products', 'allow_backorder')) {
            $productData['allow_backorder'] = $request->boolean('allow_backorder');
        }

        $product = Product::create($productData);

        clearFrontendCache();

        if ($request->hasFile('images')) {
            $files = $request->file('images');
            foreach ($files as $key => $img) {
                if ($img->isValid()) {
                    $imgPath = $this->saveImage($img, 'products');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $imgPath,
                        'is_primary' => ($key === 0) ? true : false,
                    ]);
                }
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return $this->success(['product' => $product->load('images')], 'Product created successfully!', 201);
        }

        return redirect()->route('admin.products')->with('success', 'Product created successfully!');
    }

    public function productUpdate(ProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:products,name,'.$id,
            'category_id' => 'required',
            'price' => 'required|numeric',
            'sku' => 'nullable|string|max:100|unique:products,sku,'.$id,
        ]);

        $image = $product->image;
        if ($request->hasFile('image')) {
            $image = $this->saveImage($request->file('image'), 'products');
        }

        $colorsInput = $request->colors_text ?? $request->colors ?? null;
        $sizesInput = $request->sizes_text ?? $request->sizes ?? null;
        $colors = is_array($colorsInput) ? json_encode(array_filter($colorsInput)) : ($colorsInput ? json_encode(array_filter(array_map('trim', explode(',', $colorsInput)))) : null);
        $sizes = is_array($sizesInput) ? json_encode(array_filter($sizesInput)) : ($sizesInput ? json_encode(array_filter(array_map('trim', explode(',', $sizesInput)))) : null);

        $updateData = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'description' => $request->description,
            'price' => $request->price,
            'compare_price' => $request->compare_price ?? null,
            'discount_percentage' => $request->discount_percentage ?? 0,
            'image' => $image,
            'stock' => $request->stock ?? 0,
            'status' => $request->status ?? 'active',
            'sku' => $request->filled('sku') ? trim((string) $request->sku) : ($product->sku ?: $this->generateSku($request->name)),
        ];

        if (Schema::hasColumn('products', 'is_featured')) {
            $updateData['is_featured'] = $request->boolean('is_featured');
        }
        if (Schema::hasColumn('products', 'is_bestseller')) {
            $updateData['is_bestseller'] = $request->boolean('is_bestseller');
        }

        if (Schema::hasColumn('products', 'long_description')) {
            $updateData['long_description'] = $request->long_description;
        }
        if (Schema::hasColumn('products', 'colors')) {
            $updateData['colors'] = $colors;
        }
        if (Schema::hasColumn('products', 'sizes')) {
            $updateData['sizes'] = $sizes;
        }
        if (Schema::hasColumn('products', 'weight')) {
            $updateData['weight'] = $request->weight ?? null;
        }
        if (Schema::hasColumn('products', 'meta_title')) {
            $updateData['meta_title'] = $request->meta_title ?? null;
        }
        if (Schema::hasColumn('products', 'meta_description')) {
            $updateData['meta_description'] = $request->meta_description ?? null;
        }
        if (Schema::hasColumn('products', 'meta_keywords')) {
            $updateData['meta_keywords'] = $request->meta_keywords ?? null;
        }
        if (Schema::hasColumn('products', 'allow_backorder')) {
            $updateData['allow_backorder'] = $request->boolean('allow_backorder');
        }

        $product->update($updateData);

        clearFrontendCache();

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $img) {
                $imgPath = $this->saveImage($img, 'products');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $imgPath,
                    'is_primary' => false,
                ]);
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return $this->success(['product' => $product->fresh()->load('images')], 'Product updated successfully!');
        }

        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
    }

    public function productDestroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        clearFrontendCache();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Product deleted successfully!']);
        }

        return redirect()->route('admin.products')->with('success', 'Product deleted successfully!');
    }

    public function orders()
    {
        $orders = Order::withCount('orderItems')->latest()->paginate(10)->withQueryString();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'html' => (string) view('admin.partials.orders-table', compact('orders'))->render(),
                'pagination' => (string) $orders->links(),
            ]);
        }

        return view('admin.orders', compact('orders'));
    }

    public function orderDetail($id)
    {
        $order = Order::with('orderItems.product')->findOrFail($id);

        return view('admin.order-detail', compact('order'));
    }

    public function orderUpdate(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        // Handle order status update
        if ($request->has('status')) {
            $validStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
            $newStatus = $request->status;

            if (!in_array($newStatus, $validStatuses)) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'Invalid status'], 422);
                }
                return redirect()->route('admin.orders')->with('error', 'Invalid order status!');
            }

            $oldStatus = $order->status;
            $order->update(['status' => $newStatus]);
        }
        
        // Handle payment status update
        if ($request->has('payment_status')) {
            $validPaymentStatuses = ['paid', 'pending', 'failed'];
            $paymentStatus = $request->payment_status;

            if (in_array($paymentStatus, $validPaymentStatuses)) {
                $order->update(['payment_status' => $paymentStatus]);
            }
        }

        // Clear cache
        Cache::forget('admin:dashboard:stats');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Order updated!',
                'order_id' => $order->id
            ]);
        }

        return redirect()->route('admin.orders')->with('success', 'Order updated!');
    }

    // Category Import
    public function categoryImport(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,json',
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();

        try {
            if ($extension === 'csv') {
                $data = [];
                $handle = fopen($file->getPathname(), 'r');
                $header = fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    $data[] = array_combine($header, $row);
                }
                fclose($handle);

                foreach ($data as $row) {
                    if (! empty($row['name'] ?? $row['Name'] ?? '')) {
                        $name = $row['name'] ?? $row['Name'] ?? '';
                        Category::updateOrCreate(
                            ['slug' => Str::slug($name)],
                            [
                                'name' => $name,
                                'description' => $row['description'] ?? $row['Description'] ?? '',
                                'image' => $row['image'] ?? $row['Image'] ?? '',
                                'status' => isset($row['status']) ? (strtolower($row['status']) === 'active' ? 1 : 0) : 1,
                            ]
                        );
                    }
                }
            } elseif ($extension === 'json') {
                $data = json_decode(file_get_contents($file), true);
                if (! is_array(current($data))) {
                    $data = [$data];
                }
                foreach ($data as $item) {
                    $name = $item['name'] ?? $item['title'] ?? $item['Name'] ?? 'Category';
                    Category::updateOrCreate(
                        ['slug' => Str::slug($name)],
                        [
                            'name' => $name,
                            'description' => $item['description'] ?? '',
                            'image' => $item['image'] ?? '',
                            'status' => $item['status'] ?? 1,
                        ]
                    );
                }
            }

            return back()->with('success', 'Categories imported successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Import failed: '.$e->getMessage());
        }
    }

    // Category Export
    public function categoryExport()
    {
        $categories = Category::all();
        $data = $categories->map(function ($cat) {
            return [
                'Name' => $cat->name,
                'Description' => $cat->description,
                'Image' => $cat->image,
                'Status' => $cat->status ? 'Active' : 'Inactive',
            ];
        });

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, array_keys($data->first()));
            foreach ($data as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, 'categories_'.date('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    // Product Import
    public function productImport(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,json',
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();

        try {
            if ($extension === 'csv') {
                $data = [];
                $handle = fopen($file->getPathname(), 'r');
                $header = fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    $data[] = array_combine($header, $row);
                }
                fclose($handle);

                foreach ($data as $row) {
                    $name = $row['name'] ?? $row['Name'] ?? '';
                    if (! empty($name)) {
                        $categoryName = $row['category'] ?? $row['Category'] ?? '';
                        $category = Category::where('name', $categoryName)->first();

                        $product = Product::updateOrCreate(
                            ['slug' => Str::slug($name)],
                            [
                                'name' => $name,
                                'description' => $row['description'] ?? $row['Description'] ?? '',
                                'category_id' => $category?->id,
                                'price' => floatval($row['price'] ?? $row['Price'] ?? 0),
                                'compare_price' => floatval($row['compare_price'] ?? $row['compare price'] ?? $row['Compare Price'] ?? 0),
                                'stock' => intval($row['stock'] ?? $row['Stock'] ?? 100),
                                'image' => $row['image'] ?? $row['Image'] ?? '',
                                'status' => (isset($row['status']) && strtolower($row['status']) === 'active') || ! isset($row['status']) ? 'active' : 'inactive',
                                'is_featured' => isset($row['featured']) ? (strtolower($row['featured']) === 'yes' || $row['featured'] === '1' ? true : false) : false,
                            ]
                        );

                        if (empty($product->sku)) {
                            $product->sku = $this->generateSku($product->name);
                            $product->save();
                        }
                    }
                }
            } elseif ($extension === 'json') {
                $data = json_decode(file_get_contents($file), true);
                if (! is_array(current($data))) {
                    $data = [$data];
                }
                foreach ($data as $item) {
                    $categoryName = $item['category'] ?? $item['category_name'] ?? '';
                    $category = Category::where('name', $categoryName)->first();

                    $product = Product::updateOrCreate(
                        ['slug' => Str::slug($item['name'] ?? $item['title'] ?? 'product')],
                        [
                            'name' => $item['name'] ?? $item['title'] ?? 'Product',
                            'description' => $item['description'] ?? '',
                            'category_id' => $category?->id ?? $item['category_id'] ?? null,
                            'price' => floatval($item['price'] ?? 0),
                            'compare_price' => floatval($item['compare_price'] ?? 0),
                            'stock' => intval($item['stock'] ?? 100),
                            'image' => $item['image'] ?? '',
                            'status' => (isset($item['status']) && strtolower($item['status']) === 'active') || ! isset($item['status']) ? 'active' : 'inactive',
                            'is_featured' => $item['is_featured'] ?? $item['featured'] ?? 0,
                        ]
                    );

                    if (empty($product->sku)) {
                        $product->sku = $this->generateSku($product->name);
                        $product->save();
                    }

                    if (! empty($item['image2'])) {
                        // Delete existing non-primary images first
                        ProductImage::where('product_id', $product->id)->where('is_primary', false)->delete();

                        ProductImage::create([
                            'product_id' => $product->id,
                            'image' => $item['image2'],
                            'is_primary' => false,
                        ]);
                    }
                }
            }

            return back()->with('success', 'Products imported successfully! They are now live on the website.');
        } catch (\Exception $e) {
            return back()->with('error', 'Import failed: '.$e->getMessage());
        }
    }

    // Product Export
    public function productExport()
    {
        $filename = 'products_'.date('Y-m-d').'.csv';

        $callback = function () {
            $handle = fopen('php://output', 'w');
            // Header
            fputcsv($handle, ['Name', 'Description', 'Category', 'Price', 'Compare Price', 'Stock', 'Image', 'Status', 'Featured']);

            Product::with('category')
                ->orderBy('id')
                ->chunk(500, function ($products) use ($handle) {
                    foreach ($products as $prod) {
                        fputcsv($handle, [
                            $prod->name,
                            $prod->description,
                            $prod->category?->name ?? '',
                            $prod->price,
                            $prod->compare_price,
                            $prod->stock,
                            $prod->image,
                            $prod->status ? 'Active' : 'Inactive',
                            $prod->is_featured ? 'Yes' : 'No',
                        ]);
                    }
                });

            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * AJAX endpoint: generate product content (SEO, descriptions, tags) using AI
     */
    public function generateProductAI(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|integer|exists:categories,id',
            'brand' => 'nullable|string',
            'current_description' => 'nullable|string',
            'audience' => 'nullable|string',
            'mode' => 'nullable|string',
            'image_url' => 'nullable|string|max:500',
        ]);

        try {
            $categoryName = null;
            if ($request->filled('category_id')) {
                $categoryName = Category::find($request->input('category_id'))?->name;
            }

            $service = new AIService;
            $imageAnalysis = $service->analyzeImageContext([
                'name' => $request->input('name'),
                'category' => $categoryName,
                'image_url' => $request->input('image_url'),
            ]);

            $result = $service->generateProductAI([
                'name' => $request->input('name'),
                'category' => $categoryName,
                'brand' => $request->input('brand'),
                'current_description' => $request->input('current_description'),
                'audience' => $request->input('audience'),
                'mode' => $request->input('mode') ?? 'all',
                'tone' => $request->input('tone') ?? 'premium',
                'image_url' => $request->input('image_url'),
                'image_analysis' => $imageAnalysis['summary'] ?? '',
            ]);

            if (! empty($result['error'])) {
                $name = $request->input('name');
                $brand = $request->input('brand') ?: 'Luxe Essence';
                $category = $categoryName ?: 'luxury fragrance';
                $audience = $request->input('audience') ?: 'premium buyers';

                $result = [
                    'title' => $name,
                    'description' => "Premium {$category} for {$audience}.",
                    'long_description' => "{$name} by {$brand} is a refined {$category} designed for {$audience}. It combines premium presentation with a polished scent profile, making it ideal for daily wear, gifting, and signature personal style. The visual cues suggest a luxury product with strong shelf appeal, elegant positioning, and high conversion potential. Use it to highlight luxury, confidence, and refined taste across your product page, social media, and promotional campaigns.",
                    'meta_title' => "{$name} | {$brand} | Luxury Fragrance",
                    'meta_description' => "Shop {$name} by {$brand}. Elegant, premium, image-aware, and made for {$audience}.",
                    'focus_keywords' => implode(', ', array_filter([$name, $category, 'luxury perfume', 'premium fragrance'])),
                    'meta_keywords' => implode(', ', array_filter([$name, $brand, $category, 'perfume', 'fragrance', 'luxury'])),
                    'search_phrases' => implode(', ', array_filter(["buy {$name}", "best {$category}", "{$name} perfume"])),
                    'price_suggestion' => number_format(max(29, min(299, strlen($name) * 3 + 49)), 2),
                    'marketing_copy' => "Discover {$name} today with premium image-driven appeal and luxury positioning.",
                    'cta' => 'Shop Now',
                    'tags' => implode(', ', array_filter([$brand, $category, 'luxury'])),
                    'tone' => $request->input('tone') ?? 'premium',
                    'image_analysis' => $imageAnalysis,
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $result,
                'image_analysis' => $imageAnalysis,
            ]);
        } catch (\Exception $e) {
            Log::error('AI generation failed', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Return status/result for a queued AI generation job
     */
    public function dashboardInsights()
    {
        return response()->json(Cache::remember('admin:dashboard:ai-insights', 300, function () {
            $topProduct = Product::withCount('orderItems')->orderByDesc('order_items_count')->first();
            $topCategory = Product::selectRaw('category_id, COUNT(*) as total')
                ->groupBy('category_id')
                ->orderByDesc('total')
                ->first();

            return [
                'headline' => $topProduct?->name ? 'Trending now: '.$topProduct->name : 'No trend data yet',
                'insight' => $topProduct
                    ? $topProduct->name.' is leading the store with '.$topProduct->order_items_count.' sold units.'
                    : 'No sales insight available yet.',
                'trending_product' => $topProduct?->name,
                'trending_category' => $topCategory?->category?->name ?? null,
                'actions' => [
                    'Review inventory for best-selling products',
                    'Promote categories with slow movement',
                    'Use AI product generation for new arrivals',
                ],
            ];
        }));
    }
}
