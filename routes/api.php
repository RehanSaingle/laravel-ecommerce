<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminSettingsController;
use App\Http\Controllers\AdvancedSettingsController;
use App\Http\Controllers\CmsController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\HomepageSectionController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/products', [FrontController::class, 'products']);
    Route::get('/product/{slug}', [FrontController::class, 'productDetail']);
    
    Route::post('/cart/add', [FrontController::class, 'addToCart']);
    Route::post('/cart/remove', [FrontController::class, 'removeFromCart']);
    Route::post('/cart/update', [FrontController::class, 'updateCart']);
    Route::get('/cart', [FrontController::class, 'cart']);
    Route::post('/cart/clear', [FrontController::class, 'clearCart']);

    Route::post('/orders', [FrontController::class, 'placeOrder']);
    Route::post('/product/{productId}/review', [ReviewController::class, 'store']);
});

Route::prefix('admin/v1')->middleware('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/dashboard/insights', [AdminController::class, 'dashboardInsights']);

    Route::get('/products', [AdminController::class, 'products']);
    Route::post('/products', [AdminController::class, 'productStore']);
    Route::put('/products/{id}', [AdminController::class, 'productUpdate']);
    Route::delete('/products/{id}', [AdminController::class, 'productDestroy']);
    Route::delete('/products/bulk-delete', [AdminController::class, 'bulkDeleteProducts']);
    Route::post('/products/import', [AdminController::class, 'productImport']);
    Route::get('/products/export', [AdminController::class, 'productExport']);
    Route::post('/products/ai-generate', [AdminController::class, 'generateProductAI']);

    Route::get('/categories', [AdminController::class, 'categories']);
    Route::post('/categories', [AdminController::class, 'categoryStore']);
    Route::put('/categories/{id}', [AdminController::class, 'categoryUpdate']);
    Route::delete('/categories/{id}', [AdminController::class, 'categoryDestroy']);
    Route::post('/categories/import', [AdminController::class, 'categoryImport']);
    Route::get('/categories/export', [AdminController::class, 'categoryExport']);

    Route::get('/orders', [AdminController::class, 'orders']);
    Route::get('/orders/{id}', [AdminController::class, 'orderDetail']);
    Route::put('/orders/{id}', [AdminController::class, 'orderUpdate']);
    Route::patch('/orders/{id}/status', [AdminController::class, 'orderUpdate']);

    Route::post('/settings/update', [AdminSettingsController::class, 'updateSettings']);

    Route::get('/users', [UserManagementController::class, 'users']);
    Route::post('/users', [UserManagementController::class, 'userStore']);
    Route::put('/users/{user}', [UserManagementController::class, 'userUpdate']);
    Route::delete('/users/{user}', [UserManagementController::class, 'userDestroy']);

    Route::get('/roles', [UserManagementController::class, 'roles']);
    Route::post('/roles', [UserManagementController::class, 'roleStore']);
    Route::put('/roles/{role}', [UserManagementController::class, 'roleUpdate']);
    Route::delete('/roles/{role}', [UserManagementController::class, 'roleDestroy']);

    Route::get('/cms/pages', [CmsController::class, 'pages']);
    Route::post('/cms/pages', [CmsController::class, 'pageStore']);
    Route::put('/cms/pages/{page}', [CmsController::class, 'pageUpdate']);
    Route::delete('/cms/pages/{page}', [CmsController::class, 'pageDestroy']);

    Route::get('/cms/blog', [CmsController::class, 'blogPosts']);
    Route::post('/cms/blog', [CmsController::class, 'blogPostStore']);
    Route::put('/cms/blog/{post}', [CmsController::class, 'blogPostUpdate']);
    Route::delete('/cms/blog/{post}', [CmsController::class, 'blogPostDestroy']);

    Route::get('/cms/media', [CmsController::class, 'media']);
    Route::post('/cms/media', [CmsController::class, 'mediaUpload']);
    Route::delete('/cms/media/{media}', [CmsController::class, 'mediaDestroy']);

    Route::get('/coupons', [CouponController::class, 'index']);
    Route::post('/coupons', [CouponController::class, 'store']);
    Route::put('/coupons/{coupon}', [CouponController::class, 'update']);
    Route::delete('/coupons/{coupon}', [CouponController::class, 'destroy']);

    Route::post('/seo/products/{id}/ai-generate', [SeoController::class, 'generateProductSEOAI']);
    Route::post('/seo/categories/{id}/ai-generate', [SeoController::class, 'generateCategorySEOAI']);
    Route::put('/seo/products/{id}', [SeoController::class, 'updateProductSeo']);
    Route::put('/seo/categories/{id}', [SeoController::class, 'updateCategorySeo']);
    Route::post('/seo/bulk', [SeoController::class, 'bulkSeo']);
    Route::get('/seo/{type}/{id}/data', [SeoController::class, 'data']);

    Route::get('/sections', [HomepageSectionController::class, 'index']);
    Route::post('/sections', [HomepageSectionController::class, 'store']);
    Route::put('/sections/{section}', [HomepageSectionController::class, 'update']);
    Route::delete('/sections/{section}', [HomepageSectionController::class, 'destroy']);
    Route::post('/sections/reorder', [HomepageSectionController::class, 'reorder']);

    // Hero Slider managed via web routes

    Route::post('/settings/theme', [AdvancedSettingsController::class, 'themeUpdate']);
    Route::post('/settings/cache', [AdvancedSettingsController::class, 'cacheClear']);

    Route::get('/security/audit-logs', [SecurityController::class, 'auditLogs']);
    Route::get('/security/backups', [SecurityController::class, 'backups']);
    Route::post('/security/backups', [SecurityController::class, 'createBackup']);
    Route::post('/security/backups/restore', [SecurityController::class, 'restoreBackup']);
    Route::get('/security/health', [SecurityController::class, 'systemHealth']);
});