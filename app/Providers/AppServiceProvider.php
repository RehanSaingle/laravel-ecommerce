<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('admin.layout', function ($view) {
            $adminLayoutStats = Cache::remember('admin:layout:stats', 300, function () {
                return [
                    'adminProductCount' => Product::count(),
                    'adminPendingOrderCount' => Order::where('status', 'pending')->count(),
                    'adminLowStockCount' => Product::where('stock', '<', 10)->count(),
                    'adminNotifications' => Order::where('status', 'pending')
                        ->latest()
                        ->take(5)
                        ->get(['id', 'customer_name', 'customer_email', 'total_amount', 'status', 'created_at']),
                ];
            });

            $view->with($adminLayoutStats);
        });
    }
}
