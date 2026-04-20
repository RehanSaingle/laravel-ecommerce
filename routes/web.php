<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminSettingsController;
use App\Http\Controllers\AdvancedSettingsController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CmsController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\HomepageSectionController;
use App\Http\Controllers\HeroSliderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/password/request', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/password/email', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::get('/', [FrontController::class, 'index'])->name('index');
Route::get('/shop', [FrontController::class, 'products'])->name('products');
Route::get('/product/{slug}', [FrontController::class, 'productDetail'])->name('product.detail');
Route::get('/about', [FrontController::class, 'about'])->name('about');
Route::get('/contact', [FrontController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');
Route::get('/page/{slug}', [CmsController::class, 'pageShow'])->name('page.show');
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::get('/privacy-policy', function () {
    return view('frontend.privacy-policy');
})->name('privacy');
Route::get('/returns', function () {
    return view('frontend.returns');
})->name('returns');
Route::get('/shipping', function () {
    return view('frontend.shipping');
})->name('shipping');
Route::get('/track-order', [FrontController::class, 'trackOrder'])->name('track');
Route::get('/terms', function () {
    return view('frontend.terms');
})->name('terms');
Route::get('/faq', function () {
    return view('frontend.faq');
})->name('faq');
Route::get('/cookies', function () {
    return view('frontend.cookies');
})->name('cookies');
Route::get('/careers', function () {
    return view('frontend.careers');
})->name('careers');
Route::get('/blog', [CmsController::class, 'frontBlog'])->name('blog');
Route::get('/blog/{slug}', [CmsController::class, 'frontBlogShow'])->name('blog.show');

Route::post('/cart/add', [FrontController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/clear', [FrontController::class, 'clearCart'])->name('cart.clear');
Route::post('/cart/buy-now', [FrontController::class, 'buyNow'])->name('cart.buy-now');
Route::get('/cart', [FrontController::class, 'cart'])->name('cart');
Route::post('/cart/update', [FrontController::class, 'updateCart'])->name('cart.update');
Route::post('/cart/remove', [FrontController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/checkout', [FrontController::class, 'checkout'])->name('checkout');
Route::post('/order/place', [FrontController::class, 'placeOrder'])->name('order.place');

Route::post('/wishlist/add', [WishlistController::class, 'add'])->name('wishlist.add');
Route::post('/wishlist/remove', [WishlistController::class, 'remove'])->name('wishlist.remove');

Route::post('/product/{productId}/review', [ReviewController::class, 'store'])->name('review.store');

Route::middleware('auth')->prefix('user')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/order/{id}', [UserController::class, 'orderDetail'])->name('user.order.detail');
    Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::post('/profile', [UserController::class, 'updateProfile'])->name('user.profile.update');
    Route::post('/profile/avatar', [UserController::class, 'uploadAvatar'])->name('user.profile.avatar');
});

Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/categories', [AdminController::class, 'categoryStore'])->name('admin.category.store');
    Route::put('/categories/{id}', [AdminController::class, 'categoryUpdate'])->name('admin.category.update');
    Route::delete('/categories/{id}', [AdminController::class, 'categoryDestroy'])->name('admin.category.destroy');
    Route::post('/categories/import', [AdminController::class, 'categoryImport'])->name('admin.category.import');
    Route::get('/categories/export', [AdminController::class, 'categoryExport'])->name('admin.category.export');

    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::post('/products', [AdminController::class, 'productStore'])->name('admin.product.store');
    Route::put('/products/{id}', [AdminController::class, 'productUpdate'])->name('admin.product.update');
    Route::delete('/products/{id}', [AdminController::class, 'productDestroy'])->name('admin.product.destroy');
    Route::delete('/products/bulk-delete', [AdminController::class, 'bulkDeleteProducts'])->name('admin.products.bulk-delete');
    Route::post('/products/import', [AdminController::class, 'productImport'])->name('admin.product.import');
    Route::get('/products/export', [AdminController::class, 'productExport'])->name('admin.product.export');
    // AI product content generation
    Route::post('/products/ai-generate', [AdminController::class, 'generateProductAI'])->name('admin.product.generate_ai')->middleware('throttle:10,1');
    Route::get('/products/ai-job-status/{jobId}', [AdminController::class, 'aiJobStatus'])->name('admin.product.ai_job_status')->middleware('throttle:60,1');

    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/{id}', [AdminController::class, 'orderDetail'])->name('admin.order.detail');
    Route::put('/orders/{id}', [AdminController::class, 'orderUpdate'])->name('admin.order.update');
    Route::patch('/orders/{id}/status', [AdminController::class, 'orderUpdate'])->name('admin.order.status');

    // Website Settings
    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('admin.settings');
    Route::get('/settings/general', [AdminSettingsController::class, 'general'])->name('admin.settings.general');
    Route::get('/settings/contact', [AdminSettingsController::class, 'contact'])->name('admin.settings.contact');
    Route::get('/settings/contact-messages', [ContactMessageController::class, 'index'])->name('admin.settings.contact-messages');
    Route::post('/settings/contact-messages/{message}/status', [ContactMessageController::class, 'updateStatus'])->name('admin.settings.contact-messages.status');
    Route::get('/settings/seo', [AdminSettingsController::class, 'seo'])->name('admin.settings.seo');
    Route::get('/settings/payment', [AdminSettingsController::class, 'payment'])->name('admin.settings.payment');
    Route::get('/settings/shipping', [AdminSettingsController::class, 'shipping'])->name('admin.settings.shipping');
    Route::post('/settings/shipping/zones', [AdminSettingsController::class, 'shippingZoneStore'])->name('admin.settings.shipping.zone.store');
    Route::post('/settings/shipping/zones/{zone}', [AdminSettingsController::class, 'shippingZoneUpdate'])->name('admin.settings.shipping.zone.update');
    Route::delete('/settings/shipping/zones/{zone}', [AdminSettingsController::class, 'shippingZoneDestroy'])->name('admin.settings.shipping.zone.destroy');
    Route::post('/settings/shipping/rules', [AdminSettingsController::class, 'shippingRuleStore'])->name('admin.settings.shipping.rule.store');
    Route::post('/settings/shipping/rules/{rule}', [AdminSettingsController::class, 'shippingRuleUpdate'])->name('admin.settings.shipping.rule.update');
    Route::delete('/settings/shipping/rules/{rule}', [AdminSettingsController::class, 'shippingRuleDestroy'])->name('admin.settings.shipping.rule.destroy');
    Route::get('/settings/social', [AdminSettingsController::class, 'social'])->name('admin.settings.social');
    Route::get('/settings/track-orders', [AdminSettingsController::class, 'trackOrder'])->name('admin.track.orders');
    Route::post('/settings/update', [AdminSettingsController::class, 'updateSettings'])->name('admin.settings.update');
    Route::get('/settings/search-order', [AdminSettingsController::class, 'searchOrder'])->name('admin.settings.search-order');

    // User Management
    Route::get('/users', [UserManagementController::class, 'users'])->name('admin.users');
    Route::get('/users/create', [UserManagementController::class, 'userCreate'])->name('admin.users.create');
    Route::post('/users', [UserManagementController::class, 'userStore'])->name('admin.users.store');
    Route::get('/users/{user}/edit', [UserManagementController::class, 'userEdit'])->name('admin.users.edit');
    Route::put('/users/{user}', [UserManagementController::class, 'userUpdate'])->name('admin.users.update');
    Route::delete('/users/{user}', [UserManagementController::class, 'userDestroy'])->name('admin.users.destroy');

    // Roles
    Route::get('/roles', [UserManagementController::class, 'roles'])->name('admin.users.roles');
    Route::get('/roles/create', [UserManagementController::class, 'roleCreate'])->name('admin.users.role-create');
    Route::post('/roles', [UserManagementController::class, 'roleStore'])->name('admin.users.role-store');
    Route::get('/roles/{role}/edit', [UserManagementController::class, 'roleEdit'])->name('admin.users.role-edit');
    Route::put('/roles/{role}', [UserManagementController::class, 'roleUpdate'])->name('admin.users.role-update');
    Route::delete('/roles/{role}', [UserManagementController::class, 'roleDestroy'])->name('admin.users.role-destroy');

    // CMS
    Route::get('/cms/pages', [CmsController::class, 'pages'])->name('admin.cms.pages');
    Route::get('/cms/pages/create', [CmsController::class, 'pageCreate'])->name('admin.cms.page-create');
    Route::post('/cms/pages', [CmsController::class, 'pageStore'])->name('admin.cms.page-store');
    Route::get('/cms/pages/{page}/edit', [CmsController::class, 'pageEdit'])->name('admin.cms.page-edit');
    Route::put('/cms/pages/{page}', [CmsController::class, 'pageUpdate'])->name('admin.cms.page-update');
    Route::delete('/cms/pages/{page}', [CmsController::class, 'pageDestroy'])->name('admin.cms.page-destroy');
    Route::patch('/cms/pages/{page}/toggle', [CmsController::class, 'pageToggle'])->name('admin.cms.page-toggle');
    Route::patch('/cms/pages/{page}/feature', [CmsController::class, 'pageFeature'])->name('admin.cms.page-feature');
    Route::post('/cms/pages/bulk', [CmsController::class, 'pageBulkAction'])->name('admin.cms.page-bulk');
    Route::get('/cms/pages/data', [CmsController::class, 'pagesData'])->name('admin.cms.pages-data');

    Route::get('/cms/blog', [CmsController::class, 'blogPosts'])->name('admin.cms.blog');
    Route::get('/cms/blog/create', [CmsController::class, 'blogPostCreate'])->name('admin.cms.blog-create');
    Route::post('/cms/blog', [CmsController::class, 'blogPostStore'])->name('admin.cms.blog-store');
    Route::get('/cms/blog/{post}/edit', [CmsController::class, 'blogPostEdit'])->name('admin.cms.blog-edit');
    Route::put('/cms/blog/{post}', [CmsController::class, 'blogPostUpdate'])->name('admin.cms.blog-update');
    Route::delete('/cms/blog/{post}', [CmsController::class, 'blogPostDestroy'])->name('admin.cms.blog-destroy');

    Route::get('/cms/media', [CmsController::class, 'media'])->name('admin.cms.media');
    Route::post('/cms/media', [CmsController::class, 'mediaUpload'])->name('admin.cms.media-upload');
    Route::delete('/cms/media/{media}', [CmsController::class, 'mediaDestroy'])->name('admin.cms.media-destroy');

    // Coupons
    Route::get('/coupons', [CouponController::class, 'index'])->name('admin.coupons');
    Route::get('/coupons/create', [CouponController::class, 'create'])->name('admin.coupons.create');
    Route::post('/coupons', [CouponController::class, 'store'])->name('admin.coupons.store');
    Route::get('/coupons/{coupon}/edit', [CouponController::class, 'edit'])->name('admin.coupons.edit');
    Route::put('/coupons/{coupon}', [CouponController::class, 'update'])->name('admin.coupons.update');
    Route::delete('/coupons/{coupon}', [CouponController::class, 'destroy'])->name('admin.coupons.destroy');

    // Analytics
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('admin.analytics');
    Route::get('/analytics/live', [AnalyticsController::class, 'liveData'])->name('admin.analytics.live');
    Route::get('/dashboard/insights', [AdminController::class, 'dashboardInsights'])->name('admin.dashboard.insights');

    // Advanced Settings
    Route::get('/settings/theme', [AdvancedSettingsController::class, 'theme'])->name('admin.settings.theme');
    Route::post('/settings/theme', [AdvancedSettingsController::class, 'themeUpdate'])->name('admin.settings.theme-update');

    // SEO Management
    Route::get('/seo', [SeoController::class, 'index'])->name('admin.seo');
    Route::get('/seo/{type}/{id}/data', [SeoController::class, 'data'])->name('admin.seo.data');
    Route::post('/seo/categories/{id}/ai-generate', [SeoController::class, 'generateCategorySEOAI'])->name('admin.seo.category.ai-generate')->middleware('throttle:10,1');
    Route::post('/seo/products/{id}/ai-generate', [SeoController::class, 'generateProductSEOAI'])->name('admin.seo.product.ai-generate')->middleware('throttle:10,1');
    Route::patch('/seo/products/{id}', [SeoController::class, 'updateProductSeo'])->name('admin.seo.product.update');
    Route::put('/seo/products/{id}', [SeoController::class, 'updateProductSeo'])->name('admin.seo.product.update');
    Route::patch('/seo/categories/{id}', [SeoController::class, 'updateCategorySeo'])->name('admin.seo.category.update');
    Route::put('/seo/categories/{id}', [SeoController::class, 'updateCategorySeo'])->name('admin.seo.category.update');
    Route::post('/seo/bulk', [SeoController::class, 'bulkSeo'])->name('admin.seo.bulk');
    Route::get('/seo/preview/{type}/{id}', [SeoController::class, 'previewSeo'])->name('admin.seo.preview');
    Route::get('/seo/export', [SeoController::class, 'exportSeoReport'])->name('admin.seo.export');

    // Homepage Sections
    Route::get('/sections', [HomepageSectionController::class, 'index'])->name('admin.sections.index');
    Route::get('/sections/{section}/edit', [HomepageSectionController::class, 'edit'])->name('admin.sections.edit');
    Route::post('/sections', [HomepageSectionController::class, 'store'])->name('admin.sections.store');
    Route::put('/sections/{section}', [HomepageSectionController::class, 'update'])->name('admin.sections.update');
    Route::delete('/sections/{section}', [HomepageSectionController::class, 'destroy'])->name('admin.sections.destroy');
    Route::post('/sections/reorder', [HomepageSectionController::class, 'reorder'])->name('admin.sections.reorder');
    Route::post('/sections/{section}/ai-generate', [HomepageSectionController::class, 'generateAI'])->name('admin.sections.ai-generate');
    Route::get('/sections/render', [HomepageSectionController::class, 'renderSections'])->name('admin.sections.render');
    Route::get('/sections/preview', [HomepageSectionController::class, 'preview'])->name('admin.sections.preview');

    // Hero Slider
    Route::get('/hero-slider', [HeroSliderController::class, 'index'])->name('admin.hero-slider');
    Route::put('/hero-slider', [HeroSliderController::class, 'update'])->name('admin.hero-slider.update');
    Route::post('/hero-slider', [HeroSliderController::class, 'update'])->name('admin.hero-slider.save');
    Route::post('/hero-slider/upload', [HeroSliderController::class, 'uploadImage'])->name('admin.hero-slider.upload');
    Route::post('/hero-slider/reorder', [HeroSliderController::class, 'reorder'])->name('admin.hero-slider.reorder');

    Route::get('/settings/languages', [AdvancedSettingsController::class, 'languages'])->name('admin.settings.languages');
    Route::post('/settings/languages', [AdvancedSettingsController::class, 'languageStore'])->name('admin.settings.language-store');
    Route::put('/settings/languages/{language}', [AdvancedSettingsController::class, 'languageUpdate'])->name('admin.settings.language-update');
    Route::delete('/settings/languages/{language}', [AdvancedSettingsController::class, 'languageDestroy'])->name('admin.settings.language-destroy');

    Route::get('/settings/languages/{language}/translations', [AdvancedSettingsController::class, 'translations'])->name('admin.settings.translations');
    Route::post('/settings/languages/{language}/translations', [AdvancedSettingsController::class, 'translationsUpdate'])->name('admin.settings.translations-update');

    Route::get('/settings/integrations', [AdvancedSettingsController::class, 'integrations'])->name('admin.settings.integrations');
    Route::put('/settings/integrations/{integration}', [AdvancedSettingsController::class, 'integrationUpdate'])->name('admin.settings.integration-update');

    Route::get('/settings/maintenance', [AdvancedSettingsController::class, 'maintenance'])->name('admin.settings.maintenance');
    Route::post('/settings/maintenance', [AdvancedSettingsController::class, 'maintenanceUpdate'])->name('admin.settings.maintenance-update');

    Route::get('/settings/cache', [AdvancedSettingsController::class, 'cache'])->name('admin.settings.cache');
    Route::post('/settings/cache', [AdvancedSettingsController::class, 'cacheClear'])->name('admin.settings.cache-clear');

    Route::get('/settings/custom-code', [AdvancedSettingsController::class, 'customCode'])->name('admin.settings.custom-code');
    Route::post('/settings/custom-code', [AdvancedSettingsController::class, 'customCodeUpdate'])->name('admin.settings.custom-code-update');

    Route::get('/settings/advanced', [AdvancedSettingsController::class, 'advancedSettings'])->name('admin.settings.advanced');
    Route::post('/settings/advanced', [AdvancedSettingsController::class, 'advancedSettingsUpdate'])->name('admin.settings.advanced-update');
    Route::get('/settings/email', [AdminSettingsController::class, 'email'])->name('admin.settings.email');
    Route::get('/settings/testimonials', [TestimonialController::class, 'index'])->name('admin.settings.testimonials');
    Route::post('/settings/testimonials', [TestimonialController::class, 'store'])->name('admin.settings.testimonials.store');
    Route::patch('/settings/testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggleStatus'])->name('admin.settings.testimonials.toggle');
    Route::patch('/settings/testimonials/{testimonial}/feature', [TestimonialController::class, 'toggleFeatured'])->name('admin.settings.testimonials.feature');
    Route::delete('/settings/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('admin.settings.testimonials.destroy');

    // Security
    Route::get('/security/audit-logs', [SecurityController::class, 'auditLogs'])->name('admin.security.audit-logs');
    Route::get('/security/audit-logs/export', [SecurityController::class, 'exportAuditLogs'])->name('admin.security.audit-logs.export');
    Route::post('/security/audit-logs/prune', [SecurityController::class, 'pruneAuditLogs'])->name('admin.security.audit-logs.prune');
    Route::get('/security/backups', [SecurityController::class, 'backups'])->name('admin.security.backups');
    Route::post('/security/backups', [SecurityController::class, 'createBackup'])->name('admin.security.backup-create');
    Route::post('/security/backups/upload', [SecurityController::class, 'uploadBackup'])->name('admin.security.backup-upload');
    Route::post('/security/backups/restore', [SecurityController::class, 'restoreBackup'])->name('admin.security.backup-restore');
    Route::post('/security/backups/cleanup', [SecurityController::class, 'cleanupBackups'])->name('admin.security.backup-cleanup');
    Route::post('/security/backups/{id}/verify', [SecurityController::class, 'verifyBackup'])->name('admin.security.backup-verify');
    Route::get('/security/backups/{id}/download', [SecurityController::class, 'downloadBackup'])->name('admin.security.backup-download');
    Route::delete('/security/backups/{id}', [SecurityController::class, 'deleteBackup'])->name('admin.security.backup-delete');
    Route::get('/security/settings', [SecurityController::class, 'securitySettings'])->name('admin.security.settings');
    Route::post('/security/settings', [SecurityController::class, 'securityUpdate'])->name('admin.security.settings-update');
    Route::get('/security/health', [SecurityController::class, 'systemHealth'])->name('admin.security.health');
    Route::post('/security/health/refresh', [SecurityController::class, 'refreshHealth'])->name('admin.security.health.refresh');
});
