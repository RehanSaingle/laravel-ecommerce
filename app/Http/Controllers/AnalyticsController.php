<?php

namespace App\Http\Controllers;

use App\Models\Analytics;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Routing\Controller;

class AnalyticsController extends Controller
{
    public function index()
    {
        try {
            $days = $this->resolveDays(request('days'));
            $data = $this->collectAnalytics($days);

            return view('admin.analytics.index', array_merge($data, [
                'days' => $days,
            ]));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Analytics Error: ' . $e->getMessage());
            return view('admin.analytics.index', [
                'totalOrders' => 0, 'totalRevenue' => 0, 'totalCustomers' => 0, 'totalProducts' => 0,
                'activeProducts' => 0, 'outOfStock' => 0, 'totalCategories' => 0, 'pendingOrders' => 0,
                'processingOrders' => 0, 'deliveredOrders' => 0, 'recentOrders' => collect([]),
                'topProducts' => collect([]), 'chartLabels' => [], 'chartData' => [],
                'ordersByStatus' => [], 'salesByCategory' => collect([]),
                'todayOrders' => 0, 'todayRevenue' => 0, 'newCustomers' => 0, 'days' => 30
            ]);
        }
    }

    public function liveData(Request $request)
    {
        $days = $this->resolveDays($request->query('days'));
        $data = $this->collectAnalytics($days);

        return response()->json([
            'success' => true,
            'stats' => [
                'totalOrders' => (int) $data['totalOrders'],
                'todayOrders' => (int) $data['todayOrders'],
                'totalRevenue' => (float) $data['totalRevenue'],
                'todayRevenue' => (float) $data['todayRevenue'],
                'totalCustomers' => (int) $data['totalCustomers'],
                'newCustomers' => (int) $data['newCustomers'],
                'totalProducts' => (int) $data['totalProducts'],
                'activeProducts' => (int) $data['activeProducts'],
                'pendingOrders' => (int) $data['pendingOrders'],
                'processingOrders' => (int) $data['processingOrders'],
                'deliveredOrders' => (int) $data['deliveredOrders'],
                'outOfStock' => (int) $data['outOfStock'],
                'totalCategories' => (int) $data['totalCategories'],
                'totalOrdersFormatted' => number_format($data['totalOrders']),
                'totalRevenueFormatted' => formatCurrency($data['totalRevenue']),
                'todayRevenueFormatted' => formatCurrency($data['todayRevenue']),
                'totalCustomersFormatted' => number_format($data['totalCustomers']),
                'totalProductsFormatted' => number_format($data['totalProducts']),
            ],
            'chart' => [
                'labels' => $data['chartLabels'],
                'data' => $data['chartData'],
            ],
            'updated_at' => now()->toDateTimeString(),
        ]);
    }

    private function resolveDays($days): int
    {
        $days = (int) $days;
        return in_array($days, [7, 30, 90], true) ? $days : 30;
    }

    private function collectAnalytics(int $days): array
    {
        $startDate = now()->subDays($days)->startOfDay();

        $orderBase = Order::query()->where('created_at', '>=', $startDate);
        $paidOrderBase = Order::query()
            ->where('created_at', '>=', $startDate)
            ->whereNotIn('status', ['cancelled', 'refunded']);

        $totalOrders = (clone $orderBase)->count();
        $totalRevenue = (float) (clone $paidOrderBase)->sum('total_amount');

        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = (float) Order::whereDate('created_at', today())
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->sum('total_amount');

        $userQuery = User::query();
        if (Schema::hasColumn('users', 'is_admin')) {
            $userQuery->where('is_admin', false);
        }
        $totalCustomers = (clone $userQuery)->count();
        $newCustomers = (clone $userQuery)->where('created_at', '>=', $startDate)->count();

        $totalProducts = Product::count();
        $activeProducts = Product::active()->count();
        $outOfStock = Product::where('stock', '<=', 0)->count();
        $totalCategories = Category::count();

        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $deliveredOrders = Order::where('status', 'delivered')->count();

        $recentOrders = Order::latest()->take(10)->get();

        $topItems = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.created_at', '>=', $startDate)
            ->whereNotIn('orders.status', ['cancelled', 'refunded'])
            ->select('order_items.product_id', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('order_items.product_id')
            ->orderByDesc('total_sold')
            ->take(10)
            ->get();

        $productIds = $topItems->pluck('product_id')->filter()->unique()->values()->all();
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $topProducts = $topItems->map(function ($item) use ($products) {
            return [
                'product' => $products->get($item->product_id),
                'total_sold' => (int) $item->total_sold,
            ];
        });

        $dailyRevenueMap = Order::query()
            ->where('created_at', '>=', $startDate)
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->selectRaw('DATE(created_at) as day, SUM(total_amount) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $chartLabels = [];
        $chartData = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = now()->subDays($i)->format('M d');
            $chartData[] = round((float) ($dailyRevenueMap[$date] ?? 0), 2);
        }

        $ordersByStatus = (clone $orderBase)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $salesByCategory = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('orders.created_at', '>=', $startDate)
            ->whereNotIn('orders.status', ['cancelled', 'refunded'])
            ->select('categories.name', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('categories.name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return compact(
            'totalOrders',
            'totalRevenue',
            'todayOrders',
            'todayRevenue',
            'totalCustomers',
            'newCustomers',
            'totalProducts',
            'activeProducts',
            'outOfStock',
            'totalCategories',
            'pendingOrders',
            'processingOrders',
            'deliveredOrders',
            'recentOrders',
            'topProducts',
            'chartLabels',
            'chartData',
            'ordersByStatus',
            'salesByCategory'
        );
    }
}
