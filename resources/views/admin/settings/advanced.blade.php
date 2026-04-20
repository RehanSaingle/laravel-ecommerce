@extends('admin.layout')
@section('title', 'Advanced Settings')

@section('content')
<style>
    .settings-tabs .nav-link {
        border: none;
        padding: 12px 20px;
        color: #495057;
        font-weight: 500;
    }
    .settings-tabs .nav-link.active {
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        color: white;
        border-radius: 10px;
    }
    .settings-tabs .nav-link:hover {
        background: rgba(212, 175, 55, 0.1);
        border-radius: 10px;
    }
    .settings-section {
        display: none;
    }
    .settings-section.active {
        display: block;
    }
    .form-switch {
        padding-left: 2.5rem;
    }
    .form-switch .form-check-input {
        width: 2.5rem;
        height: 1.25rem;
        cursor: pointer;
    }
    .section-header {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .section-header h5 {
        margin: 0;
        color: #D4AF37;
    }
</style>

<form action="{{ route('admin.settings.advanced-update') }}" method="POST">
    @csrf
    
    <!-- Tab Navigation -->
    <ul class="nav nav-tabs settings-tabs mb-4" id="settingsTab" role="tablist">
        <li class="nav-item"><button class="nav-link active" type="button" data-bs-toggle="tab" data-bs-target="#general">General</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#seo">SEO</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#header">Header</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#footer">Footer</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#homepage">Homepage</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#shop">Shop</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#products">Products</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#orders">Orders</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#shipping">Shipping</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#payment">Payment</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#email">Email</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#social">Social</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#customer">Customer</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#accounts">Accounts</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#notifications">Notifications</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#performance">Performance</button></li>
        <li class="nav-item"><button class="nav-link" type="button" data-bs-toggle="tab" data-bs-target="#others">More</button></li>
    </ul>

    <div class="tab-content">
        <!-- GENERAL SETTINGS -->
        <div class="tab-pane fade show active" id="general">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-gear me-2"></i>General Settings</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Site Name</label>
                            <input type="text" name="general_site_name" class="form-control" value="{{ $settings['general_site_name'] }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tagline</label>
                            <input type="text" name="general_tagline" class="form-control" value="{{ $settings['general_tagline'] }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Default Language</label>
                            <select name="general_language" class="form-select">
                                <option value="en" {{ ($settings['general_language'] ?? '') == 'en' ? 'selected' : '' }}>English</option>
                                <option value="ur" {{ ($settings['general_language'] ?? '') == 'ur' ? 'selected' : '' }}>Urdu</option>
                                <option value="ar" {{ ($settings['general_language'] ?? '') == 'ar' ? 'selected' : '' }}>Arabic</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Currency</label>
                            <select name="general_currency" class="form-select">
                                <option value="USD" {{ ($settings['general_currency'] ?? '') == 'USD' ? 'selected' : '' }}>USD ($)</option>
                                <option value="PKR" {{ ($settings['general_currency'] ?? '') == 'PKR' ? 'selected' : '' }}>PKR (Rs)</option>
                                <option value="EUR" {{ ($settings['general_currency'] ?? '') == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                                <option value="GBP" {{ ($settings['general_currency'] ?? '') == 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Currency Symbol</label>
                            <input type="text" name="general_currency_symbol" class="form-control" value="{{ $settings['general_currency_symbol'] ?? '$' }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Country</label>
                            <select name="general_country" class="form-select">
                                <option value="PK" {{ ($settings['general_country'] ?? '') == 'PK' ? 'selected' : '' }}>Pakistan</option>
                                <option value="US" {{ ($settings['general_country'] ?? '') == 'US' ? 'selected' : '' }}>United States</option>
                                <option value="UK" {{ ($settings['general_country'] ?? '') == 'UK' ? 'selected' : '' }}>United Kingdom</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Timezone</label>
                            <select name="general_timezone" class="form-select">
                                <option value="Asia/Karachi" {{ ($settings['general_timezone'] ?? '') == 'Asia/Karachi' ? 'selected' : '' }}>Asia/Karachi (PKT)</option>
                                <option value="UTC" {{ ($settings['general_timezone'] ?? '') == 'UTC' ? 'selected' : '' }}>UTC</option>
                                <option value="America/New_York" {{ ($settings['general_timezone'] ?? '') == 'America/New_York' ? 'selected' : '' }}>America/New_York</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEO SETTINGS -->
        <div class="tab-pane fade" id="seo">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-search me-2"></i>SEO Settings</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Homepage Title</label>
                            <input type="text" name="seo_home_title" class="form-control" value="{{ $settings['seo_home_title'] }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Homepage Keywords</label>
                            <input type="text" name="seo_home_keywords" class="form-control" value="{{ $settings['seo_home_keywords'] }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Homepage Description</label>
                        <textarea name="seo_home_description" class="form-control" rows="2">{{ $settings['seo_home_description'] }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Product Title Pattern</label>
                            <input type="text" name="seo_product_title_pattern" class="form-control" value="{{ $settings['seo_product_title_pattern'] }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category Title Pattern</label>
                            <input type="text" name="seo_category_title_pattern" class="form-control" value="{{ $settings['seo_category_title_pattern'] }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Google Verification</label>
                            <input type="text" name="seo_google_verification" class="form-control" value="{{ $settings['seo_google_verification'] }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Bing Verification</label>
                            <input type="text" name="seo_bing_verification" class="form-control" value="{{ $settings['seo_bing_verification'] }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Robots.txt</label>
                            <input type="text" name="seo_robots" class="form-control" value="{{ $settings['seo_robots'] }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- HEADER SETTINGS -->
        <div class="tab-pane fade" id="header">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-layout-header me-2"></i>Header Settings</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Header Style</label>
                            <select name="header_style" class="form-select">
                                <option value="default" {{ ($settings['header_style'] ?? '') == 'default' ? 'selected' : '' }}>Default</option>
                                <option value="modern" {{ ($settings['header_style'] ?? '') == 'modern' ? 'selected' : '' }}>Modern</option>
                                <option value="minimal" {{ ($settings['header_style'] ?? '') == 'minimal' ? 'selected' : '' }}>Minimal</option>
                            </select>
                        </div>
                        <div class="col-md-9 mb-3">
                            <div class="row mt-4">
                                <div class="col-md-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="header_sticky" value="1" {{ ($settings['header_sticky'] ?? '') ? 'checked' : '' }}>
                                        <label class="form-check-label">Sticky Header</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="header_transparent_home" value="1" {{ ($settings['header_transparent_home'] ?? '') ? 'checked' : '' }}>
                                        <label class="form-check-label">Transparent on Home</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="header_search_enabled" value="1" {{ ($settings['header_search_enabled'] ?? '') ? 'checked' : '' }}>
                                        <label class="form-check-label">Search Bar</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="header_cart_enabled" value="1" {{ ($settings['header_cart_enabled'] ?? '') ? 'checked' : '' }}>
                                        <label class="form-check-label">Cart Icon</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="header_wishlist_enabled" value="1" {{ ($settings['header_wishlist_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Wishlist</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="header_account_enabled" value="1" {{ ($settings['header_account_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Account</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="header_compare_enabled" value="1" {{ ($settings['header_compare_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Compare</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="header_hotline_enabled" value="1" {{ ($settings['header_hotline_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Hotline</label>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="header_announcement_bar" value="1" {{ ($settings['header_announcement_bar'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Announcement Bar</label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Announcement Text</label>
                            <input type="text" name="header_announcement_text" class="form-control" value="{{ $settings['header_announcement_text'] }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Hotline Number</label>
                            <input type="text" name="header_hotline_number" class="form-control" value="{{ $settings['header_hotline_number'] }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FOOTER SETTINGS -->
        <div class="tab-pane fade" id="footer">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-layout-footer me-2"></i>Footer Settings</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">About Text</label>
                            <textarea name="footer_about_text" class="form-control" rows="3">{{ $settings['footer_about_text'] }}</textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Copyright Text</label>
                            <input type="text" name="footer_copyright" class="form-control" value="{{ $settings['footer_copyright'] }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="footer_social_links" value="1" {{ ($settings['footer_social_links'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Social Links</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="footer_newsletter_enabled" value="1" {{ ($settings['footer_newsletter_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Newsletter</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="footer_payment_icons" value="1" {{ ($settings['footer_payment_icons'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Payment Icons</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="footer_back_to_top" value="1" {{ ($settings['footer_back_to_top'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Back to Top Button</label>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Contact Email</label>
                            <input type="email" name="footer_email" class="form-control" value="{{ $settings['footer_email'] }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" name="footer_phone" class="form-control" value="{{ $settings['footer_phone'] }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="footer_address" class="form-control" rows="1">{{ $settings['footer_address'] }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- HOMEPAGE SETTINGS -->
        <div class="tab-pane fade" id="homepage">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-house me-2"></i>Homepage Sections</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="home_banner_enabled" value="1" {{ ($settings['home_banner_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Main Banner</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="home_categories_enabled" value="1" {{ ($settings['home_categories_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Categories</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="home_products_enabled" value="1" {{ ($settings['home_products_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Products</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="home_bestsellers_enabled" value="1" {{ ($settings['home_bestsellers_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Bestsellers</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="home_newarrivals_enabled" value="1" {{ ($settings['home_newarrivals_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">New Arrivals</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="home_featured_enabled" value="1" {{ ($settings['home_featured_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Featured</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="home_testimonials_enabled" value="1" {{ ($settings['home_testimonials_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Testimonials</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="home_blog_enabled" value="1" {{ ($settings['home_blog_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Blog Section</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="home_newsletter_enabled" value="1" {{ ($settings['home_newsletter_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Newsletter</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="home_brands_enabled" value="1" {{ ($settings['home_brands_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Brands</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="home_banner2_enabled" value="1" {{ ($settings['home_banner2_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Banner 2</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="home_banner3_enabled" value="1" {{ ($settings['home_banner3_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Banner 3</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SHOP SETTINGS -->
        <div class="tab-pane fade" id="shop">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-shop me-2"></i>Shop Settings</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Products Per Page</label>
                            <input type="number" name="shop_products_per_page" class="form-control" value="{{ $settings['shop_products_per_page'] ?? 12 }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Default View</label>
                            <select name="shop_default_view" class="form-select">
                                <option value="grid" {{ ($settings['shop_default_view'] ?? '') == 'grid' ? 'selected' : '' }}>Grid View</option>
                                <option value="list" {{ ($settings['shop_default_view'] ?? '') == 'list' ? 'selected' : '' }}>List View</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Grid Columns</label>
                            <select name="shop_grid_columns" class="form-select">
                                <option value="4" {{ ($settings['shop_grid_columns'] ?? '') == '4' ? 'selected' : '' }}>4 Columns</option>
                                <option value="3" {{ ($settings['shop_grid_columns'] ?? '') == '3' ? 'selected' : '' }}>3 Columns</option>
                                <option value="2" {{ ($settings['shop_grid_columns'] ?? '') == '2' ? 'selected' : '' }}>2 Columns</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="shop_filter_enabled" value="1" {{ ($settings['shop_filter_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Filters</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="shop_quick_view_enabled" value="1" {{ ($settings['shop_quick_view_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Quick View</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="shop_wishlist_enabled" value="1" {{ ($settings['shop_wishlist_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Wishlist</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="shop_compare_enabled" value="1" {{ ($settings['shop_compare_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Compare</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRODUCTS SETTINGS -->
        <div class="tab-pane fade" id="products">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-box-seam me-2"></i>Product Settings</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="product_image_zoom" value="1" {{ ($settings['product_image_zoom'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Image Zoom</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="product_related_enabled" value="1" {{ ($settings['product_related_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Related Products</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="product_review_enabled" value="1" {{ ($settings['product_review_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Reviews</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="product_share_enabled" value="1" {{ ($settings['product_share_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Share Buttons</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="product_gallery_enabled" value="1" {{ ($settings['product_gallery_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Image Gallery</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="product_lightbox_enabled" value="1" {{ ($settings['product_lightbox_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Lightbox</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="product_ajax_add_to_cart" value="1" {{ ($settings['product_ajax_add_to_cart'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Ajax Add to Cart</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="product_sku_enabled" value="1" {{ ($settings['product_sku_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Show SKU</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Related Products Count</label>
                            <input type="number" name="product_related_count" class="form-control" value="{{ $settings['product_related_count'] ?? 4 }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Min Order Qty</label>
                            <input type="number" name="product_min_order_qty" class="form-control" value="{{ $settings['product_min_order_qty'] ?? 1 }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Max Order Qty</label>
                            <input type="number" name="product_max_order_qty" class="form-control" value="{{ $settings['product_max_order_qty'] ?? 10 }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">New Badge Days</label>
                            <input type="number" name="shop_new_badge_days" class="form-control" value="{{ $settings['shop_new_badge_days'] ?? 7 }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ORDERS SETTINGS -->
        <div class="tab-pane fade" id="orders">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-receipt me-2"></i>Order Settings</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Order Prefix</label>
                            <input type="text" name="order_prefix" class="form-control" value="{{ $settings['order_prefix'] ?? 'ORD-' }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" name="order_auto_confirm" value="1" {{ ($settings['order_auto_confirm'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Auto Confirm Orders</label>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" name="order_email_to_admin" value="1" {{ ($settings['order_email_to_admin'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Email Admin on New Order</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SHIPPING SETTINGS -->
        <div class="tab-pane fade" id="shipping">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-truck me-2"></i>Shipping Settings</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="shipping_free_shipping_enabled" value="1" {{ ($settings['shipping_free_shipping_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Free Shipping</label>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Free Shipping Threshold</label>
                            <input type="number" name="shipping_free_shipping_threshold" class="form-control" value="{{ $settings['shipping_free_shipping_threshold'] ?? 100 }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="shipping_flat_rate_enabled" value="1" {{ ($settings['shipping_flat_rate_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Flat Rate</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Flat Rate Price</label>
                            <input type="number" name="shipping_flat_rate_price" class="form-control" value="{{ $settings['shipping_flat_rate_price'] ?? 10 }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="shipping_express_enabled" value="1" {{ ($settings['shipping_express_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Express Shipping</label>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Express Rate Price</label>
                            <input type="number" name="shipping_express_price" class="form-control" value="{{ $settings['shipping_express_price'] ?? 25 }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PAYMENT SETTINGS -->
        <div class="tab-pane fade" id="payment">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-credit-card me-2"></i>Payment Settings</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="payment_cod_enabled" value="1" {{ ($settings['payment_cod_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Cash on Delivery</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="payment_bank_enabled" value="1" {{ ($settings['payment_bank_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Bank Transfer</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="payment_easypaisa_enabled" value="1" {{ ($settings['payment_easypaisa_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">EasyPaisa</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="payment_jazzcash_enabled" value="1" {{ ($settings['payment_jazzcash_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">JazzCash</label>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bank Name</label>
                            <input type="text" name="payment_bank_name" class="form-control" value="{{ $settings['payment_bank_name'] }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Account Number</label>
                            <input type="text" name="payment_account_number" class="form-control" value="{{ $settings['payment_account_number'] }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Account Name</label>
                            <input type="text" name="payment_account_name" class="form-control" value="{{ $settings['payment_account_name'] }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Test Mode</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="payment_test_mode" value="1" {{ ($settings['payment_test_mode'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Enable Test Mode</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- EMAIL SETTINGS -->
        <div class="tab-pane fade" id="email">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-envelope me-2"></i>Email Settings</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">From Name</label>
                            <input type="text" name="email_from_name" class="form-control" value="{{ $settings['email_from_name'] ?? 'Luxe Essence' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">From Email</label>
                            <input type="email" name="email_from_address" class="form-control" value="{{ $settings['email_from_address'] }}">
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="email_order_confirmation" value="1" {{ ($settings['email_order_confirmation'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Order Confirmation</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="email_order_shipped" value="1" {{ ($settings['email_order_shipped'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Order Shipped</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="email_order_delivered" value="1" {{ ($settings['email_order_delivered'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Order Delivered</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="email_admin_new_order" value="1" {{ ($settings['email_admin_new_order'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Admin Notification</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SOCIAL SETTINGS -->
        <div class="tab-pane fade" id="social">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-share me-2"></i>Social Media Links</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-facebook me-2"></i>Facebook</label>
                            <input type="url" name="social_facebook" class="form-control" value="{{ $settings['social_facebook'] }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-instagram me-2"></i>Instagram</label>
                            <input type="url" name="social_instagram" class="form-control" value="{{ $settings['social_instagram'] }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-twitter-x me-2"></i>Twitter/X</label>
                            <input type="url" name="social_twitter" class="form-control" value="{{ $settings['social_twitter'] }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-pinterest me-2"></i>Pinterest</label>
                            <input type="url" name="social_pinterest" class="form-control" value="{{ $settings['social_pinterest'] }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-youtube me-2"></i>YouTube</label>
                            <input type="url" name="social_youtube" class="form-control" value="{{ $settings['social_youtube'] }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-whatsapp me-2"></i>WhatsApp</label>
                            <input type="text" name="social_whatsapp" class="form-control" value="{{ $settings['social_whatsapp'] }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-tiktok me-2"></i>TikTok</label>
                            <input type="url" name="social_tiktok" class="form-control" value="{{ $settings['social_tiktok'] }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-linkedin me-2"></i>LinkedIn</label>
                            <input type="url" name="social_linkedin" class="form-control" value="{{ $settings['social_linkedin'] }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CUSTOMER SERVICE -->
        <div class="tab-pane fade" id="customer">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-headset me-2"></i>Customer Service</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Hotline</label>
                            <input type="text" name="cs_hotline" class="form-control" value="{{ $settings['cs_hotline'] }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">WhatsApp</label>
                            <input type="text" name="cs_whatsapp" class="form-control" value="{{ $settings['cs_whatsapp'] }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Support Email</label>
                            <input type="email" name="cs_email" class="form-control" value="{{ $settings['cs_email'] }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Working Hours</label>
                            <input type="text" name="cs_working_hours" class="form-control" value="{{ $settings['cs_working_hours'] ?? 'Mon - Fri: 9AM - 8PM' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Response Time</label>
                            <input type="text" name="cs_response_time" class="form-control" value="{{ $settings['cs_response_time'] ?? 'Within 24 hours' }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ACCOUNTS -->
        <div class="tab-pane fade" id="accounts">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-person-badge me-2"></i>Account Settings</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="acc_registration_enabled" value="1" {{ ($settings['acc_registration_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">User Registration</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="acc_email_verification" value="1" {{ ($settings['acc_email_verification'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Email Verification</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="acc_phone_verification" value="1" {{ ($settings['acc_phone_verification'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Phone Verification</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="acc_otp_login" value="1" {{ ($settings['acc_otp_login'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">OTP Login</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- NOTIFICATIONS -->
        <div class="tab-pane fade" id="notifications">
            <div class="table-card mb-4">
                <div class="card-header"><i class="bi bi-bell me-2"></i>Notification Settings</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="notif_order_placed" value="1" {{ ($settings['notif_order_placed'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Order Placed</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="notif_order_confirmed" value="1" {{ ($settings['notif_order_confirmed'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Order Confirmed</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="notif_order_shipped" value="1" {{ ($settings['notif_order_shipped'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Order Shipped</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="notif_order_delivered" value="1" {{ ($settings['notif_order_delivered'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Order Delivered</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PERFORMANCE -->
        <div class="tab-pane fade" id="performance">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-speedometer2 me-2"></i>Performance</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="perf_lazy_loading" value="1" {{ ($settings['perf_lazy_loading'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Lazy Loading</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="perf_image_optimize" value="1" {{ ($settings['perf_image_optimize'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Image Optimization</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="perf_cache_enabled" value="1" {{ ($settings['perf_cache_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Caching</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="perf_minify_css" value="1" {{ ($settings['perf_minify_css'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Minify CSS</label>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">CDN URL</label>
                            <input type="url" name="perf_cdn_url" class="form-control" value="{{ $settings['perf_cdn_url'] }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" name="perf_gzip_enabled" value="1" {{ ($settings['perf_gzip_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">GZIP Compression</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MORE SETTINGS -->
        <div class="tab-pane fade" id="others">
            <div class="table-card mb-4">
                <div class="card-header"><h5><i class="bi bi-three-dots me-2"></i>More Settings</h5></div>
                <div class="card-body">
                    <!-- API Keys -->
                    <h6 class="mb-3">API & Tracking</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Google Analytics</label>
                            <input type="text" name="api_google_analytics" class="form-control" value="{{ $settings['api_google_analytics'] }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Facebook Pixel</label>
                            <input type="text" name="api_facebook_pixel" class="form-control" value="{{ $settings['api_facebook_pixel'] }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Google Tag Manager</label>
                            <input type="text" name="api_google_tag_manager" class="form-control" value="{{ $settings['api_google_tag_manager'] }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">reCAPTCHA Site Key</label>
                            <input type="text" name="api_recaptcha_site_key" class="form-control" value="{{ $settings['api_recaptcha_site_key'] }}">
                        </div>
                    </div>
                    <hr>
                    <!-- Cookie Consent -->
                    <h6 class="mb-3">Cookie Consent</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="cookie_consent_enabled" value="1" {{ ($settings['cookie_consent_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Enable Cookie Consent</label>
                            </div>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Consent Text</label>
                            <input type="text" name="cookie_consent_text" class="form-control" value="{{ $settings['cookie_consent_text'] }}">
                        </div>
                    </div>
                    <hr>
                    <!-- Maintenance -->
                    <h6 class="mb-3">Maintenance Mode</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="maintenance_mode" value="1" {{ ($settings['maintenance_mode'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Enable Maintenance Mode</label>
                            </div>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Maintenance Message</label>
                            <textarea name="maintenance_message" class="form-control" rows="2">{{ $settings['maintenance_message'] }}</textarea>
                        </div>
                    </div>
                    <hr>
                    <!-- Blog -->
                    <h6 class="mb-3">Blog Settings</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="blog_enabled" value="1" {{ ($settings['blog_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Enable Blog</label>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Posts Per Page</label>
                            <input type="number" name="blog_per_page" class="form-control" value="{{ $settings['blog_per_page'] ?? 6 }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" name="blog_comment_enabled" value="1" {{ ($settings['blog_comment_enabled'] ?? '') ? 'checked' : '' }}>
                                <label class="form-check-label">Comments</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-admin btn-admin-primary btn-lg">
        <i class="bi bi-check-circle me-2"></i>Save All Settings
    </button>
</form>
@endsection
