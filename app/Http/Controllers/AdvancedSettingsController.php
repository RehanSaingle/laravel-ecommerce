<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\Models\Translation;
use App\Models\Integration;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class AdvancedSettingsController extends Controller
{
    public function advancedSettings()
    {
        $settings = [];
        
        $keys = [
            // ==================== GENERAL SETTINGS ====================
            'general_site_name', 'general_tagline', 'general_description', 'general_logo', 'general_favicon',
            'general_country', 'general_currency', 'general_currency_symbol', 'general_timezone', 'general_date_format', 'general_language',
            
            // ==================== SEO SETTINGS ====================
            'seo_home_title', 'seo_home_description', 'seo_home_keywords', 'seo_home_og_image',
            'seo_product_title_pattern', 'seo_product_description_pattern',
            'seo_category_title_pattern', 'seo_category_description_pattern',
            'seo_blog_title_pattern', 'seo_blog_description_pattern',
            'seo_google_verification', 'seo_bing_verification', 'seo_robots', 'seo_schema_markup',
            'seo_canonical_url', 'seo_og_enabled', 'seo_twitter_card_enabled',
            
            // ==================== HEADER SETTINGS ====================
            'header_style', 'header_transparent_home', 'header_sticky', 'header_search_enabled',
            'header_cart_enabled', 'header_wishlist_enabled', 'header_account_enabled',
            'header_announcement_bar', 'header_announcement_text', 'header_announcement_link',
            'header_hotline_enabled', 'header_hotline_number', 'header_compare_enabled',
            'header_secondary_menu', 'header_logo_position', 'header_search_placeholder',
            
            // ==================== FOOTER SETTINGS ====================
            'footer_style', 'footer_columns', 'footer_about_text', 'footer_copyright',
            'footer_payment_icons', 'footer_social_links', 'footer_newsletter_enabled',
            'footer_contact_enabled', 'footer_address', 'footer_email', 'footer_phone',
            'footer_about_title', 'footer_quick_links_title', 'footer_customer_service_title',
            'footer_my_account_title', 'footer_show_logo', 'footer_back_to_top',
            
            // ==================== HOMEPAGE BANNERS ====================
            'home_banner_enabled', 'home_banner_title', 'home_banner_subtitle', 'home_banner_image',
            'home_banner2_enabled', 'home_banner2_title', 'home_banner2_image', 'home_banner2_link', 'home_banner2_subtitle',
            'home_banner3_enabled', 'home_banner3_title', 'home_banner3_image', 'home_banner3_link',
            
            // ==================== HOMEPAGE SECTIONS ====================
            'home_categories_enabled', 'home_categories_title', 'home_categories_count', 'home_categories_style',
            'home_products_enabled', 'home_products_title', 'home_products_type', 'home_products_count',
            'home_bestsellers_enabled', 'home_bestsellers_title', 'home_bestsellers_count',
            'home_newarrivals_enabled', 'home_newarrivals_title', 'home_newarrivals_count',
            'home_featured_enabled', 'home_featured_title', 'home_featured_count',
            'home_testimonials_enabled', 'home_testimonials_title', 'home_testimonials_count',
            'home_blog_enabled', 'home_blog_title', 'home_blog_count',
            'home_newsletter_enabled', 'home_newsletter_title', 'home_newsletter_text', 'home_newsletter_image',
            'home_brands_enabled', 'home_brands_title', 'home_brands_count',
            
            // ==================== SHOP SETTINGS ====================
            'shop_products_per_page', 'shop_default_view', 'shop_sort_options',
            'shop_filter_enabled', 'shop_price_range_min', 'shop_price_range_max',
            'shop_quick_view_enabled', 'shop_wishlist_enabled', 'shop_compare_enabled',
            'shop_show_stock', 'shop_show_sale_badge', 'shop_new_badge_days',
            'shop_grid_columns', 'shop_grid_columns_md', 'shop_grid_columns_sm',
            
            // ==================== PRODUCT SETTINGS ====================
            'product_image_zoom', 'product_related_enabled', 'product_related_count',
            'product_review_enabled', 'product_review_approval', 'product_share_enabled',
            'product_sku_enabled', 'product_stock_status', 'product_short_desc_enabled',
            'product_gallery_enabled', 'product_lightbox_enabled', 'product_ajax_add_to_cart',
            'product_size_guide_enabled', 'product_color_swatch_enabled',
            'product_min_order_qty', 'product_max_order_qty',
            
            // ==================== CART CHECKOUT ====================
            'cart_guest_checkout', 'cart_coupon_enabled', 'cart_note_enabled', 'cart_cross_sells',
            'checkout_phone_required', 'checkout_address_required', 'checkout_terms_required',
            'checkout_order_notes', 'checkout_default_country', 'checkout_default_state',
            'checkout_registration_required', 'checkout_otp_verification',
            
            // ==================== ORDERS ====================
            'order_auto_confirm', 'order_email_to_admin', 'order_prefix', 'order_invoice_footer_text',
            'order_status_pending', 'order_status_processing', 'order_status_shipped',
            'order_status_delivered', 'order_status_cancelled', 'order_status_refunded',
            
            // ==================== SHIPPING ====================
            'shipping_free_shipping_enabled', 'shipping_free_shipping_threshold',
            'shipping_flat_rate_enabled', 'shipping_flat_rate_price',
            'shipping_express_enabled', 'shipping_express_price',
            'shipping_local_pickup_enabled', 'shipping_estimator_enabled',
            'shipping_weight_based', 'shipping_tracking_url',
            
            // ==================== PAYMENT ====================
            'payment_cod_enabled', 'payment_cod_message',
            'payment_bank_enabled', 'payment_bank_name', 'payment_account_number', 'payment_account_name', 'payment_bank_branch',
            'payment_easypaisa_enabled', 'payment_jazzcash_enabled',
            'payment_stripe_enabled', 'payment_paypal_enabled',
            'payment_test_mode', 'payment_currency',
            
            // ==================== TAX ====================
            'tax_enabled', 'tax_rate', 'tax_inclusive', 'tax_default_country', 'tax_default_state',
            
            // ==================== EMAIL SETTINGS ====================
            'email_from_name', 'email_from_address', 'email_logo',
            'email_order_confirmation', 'email_order_shipped', 'email_order_delivered',
            'email_newsletter_welcome', 'email_admin_new_order', 'email_admin_low_stock',
            'email_customer_register', 'email_customer_inquiry',
            
            // ==================== SOCIAL MEDIA ====================
            'social_facebook', 'social_instagram', 'social_twitter', 'social_pinterest',
            'social_youtube', 'social_linkedin', 'social_whatsapp', 'social_tiktok',
            'social_snapchat', 'social_telegram', 'social_discord',
            
            // ==================== API KEYS ====================
            'api_google_analytics', 'api_google_tag_manager', 'api_facebook_pixel',
            'api_cloudflare_turnstile', 'api_recaptcha_site_key', 'api_recaptcha_secret',
            'api_google_maps', 'api_pinterest_tag', 'api_tiktok_pixel',
            
            // ==================== CUSTOMER SERVICE ====================
            'cs_hotline', 'cs_whatsapp', 'cs_email', 'cs_response_time',
            'cs_livechat_enabled', 'cs_livechat_code',
            'cs_default_reply', 'cs_working_hours',
            
            // ==================== POLICIES ====================
            'policy_privacy', 'policy_terms', 'policy_returns', 'policy_shipping', 'policy_refund',
            'policy_min_age', 'policy_International_shipping',
            
            // ==================== ACCOUNTS ====================
            'acc_registration_enabled', 'acc_email_verification', 'acc_phone_verification',
            'acc_social_login', 'acc_facebook_login', 'acc_google_login',
            'acc_password_reset', 'acc_otp_login', 'acc_dob_required',
            
            // ==================== NOTIFICATIONS ====================
            'notif_order_placed', 'notif_order_confirmed', 'notif_order_shipped',
            'notif_order_delivered', 'notif_review_request', 'notif_abandoned_cart',
            'notif_newsletter', 'notif_sms_enabled', 'notif_whatsapp_enabled',
            
            // ==================== REFERRALS ====================
            'ref_referral_enabled', 'ref_referrer_reward', 'ref_referred_reward',
            'ref_max_discount', 'ref_reward_type',
            
            // ==================== LOYALTY POINTS ====================
            'lp_points_enabled', 'lp_points_per_currency', 'lp_points_value',
            'lp_min_redeem', 'lp_expiry_days', 'lp_signup_bonus',
            
            // ==================== PRODUCTS ====================
            'prod_auto_approve', 'prod_featured_enabled', 'prod_track_stock',
            'prod_low_stock_threshold', 'prod_out_of_stock', 'prod_preorder_enabled',
            'prod_preorder_message', 'prod_virtual_enabled', 'prod_download_enabled',
            
            // ==================== INVENTORY ====================
            'inv_low_stock_alert', 'inv_low_stock_threshold', 'inv_out_of_stock_alert',
            'inv_auto_hide', 'inv_prevent_order',
            
            // ==================== PERFORMANCE ====================
            'perf_lazy_loading', 'perf_image_optimize', 'perf_cache_enabled',
            'perf_minify_css', 'perf_minify_js', 'perf_cdn_url',
            'perf_preload_fonts', 'perf_defer_js', 'perf_gzip_enabled',
            
            // ==================== SITEMAP & ROBOTS ====================
            'sitemap_auto_generate', 'sitemap_frequency', 'sitemap_include_images',
            'robots_txt_content', 'robots_txt_enabled',
            
            // ==================== COOKIE CONSENT ====================
            'cookie_consent_enabled', 'cookie_consent_text', 'cookie_consent_position',
            'cookie_consent_expiry', 'cookie_consent_learn_more',
            
            // ==================== MAINTENANCE ====================
            'maintenance_mode', 'maintenance_message', 'maintenance_allowed_ips',
            'maintenance_countdown', 'maintenance_background',
            
            // ==================== MULTIVENDOR ====================
            'mv_enabled', 'mv_registration_enabled', 'mv_commission_rate',
            'mv_approval_required', 'mv_payout_schedule',
            
            // ==================== BLOG SETTINGS ====================
            'blog_enabled', 'blog_per_page', 'blog_related_posts', 'blog_share_buttons',
            'blog_author_enabled', 'blog_comment_enabled', 'blog_comment_approval',
            
            // ==================== WISHLIST & COMPARE ====================
            'wishlist_enabled', 'wishlist_public', 'wishlist_email',
            'compare_enabled', 'compare_max_products', 'compare_page_enabled',
            
            // ==================== NEWSLETTER ====================
            'newsletter_enabled', 'newsletter_popup', 'newsletter_popup_delay',
            'newsletter_popup_once', 'newsletter_social_links', 'newsletter_discount_enabled',
            'newsletter_discount_percent',
            
            // ==================== POPUPS ====================
            'popup_sale_enabled', 'popup_sale_title', 'popup_sale_image',
            'popup_exit_enabled', 'popup_exit_content',
            'popup_age_verification', 'popup_age_min_age',
            
            // ==================== ANALYTICS ====================
            'analytics_google_analytics4', 'analytics_google_tag_manager',
            'analytics_facebook_pixel', 'analytics_tiktok_pixel',
            'analytics_pinterest_tag', 'analytics_track_checkout',
            
            // ==================== CURRENCY ====================
            'currency_auto_update', 'currency_exchange_api', 'currency_supported',
            
            // ==================== DATE & TIME ====================
            'datetime_timezone', 'datetime_date_format', 'datetime_time_format',
            'datetime_week_start', 'datetime_business_days',
        ];

        foreach ($keys as $key) {
            $settings[$key] = \App\Models\WebsiteSetting::get($key, '');
        }

        return view('admin.settings.advanced', compact('settings'));
    }

    public function advancedSettingsUpdate(Request $request)
    {
        $keys = [
            'general_site_name', 'general_tagline', 'general_description', 'general_logo', 'general_favicon',
            'general_country', 'general_currency', 'general_currency_symbol', 'general_timezone', 'general_date_format', 'general_language',
            'seo_home_title', 'seo_home_description', 'seo_home_keywords', 'seo_home_og_image',
            'seo_product_title_pattern', 'seo_product_description_pattern',
            'seo_category_title_pattern', 'seo_category_description_pattern',
            'seo_blog_title_pattern', 'seo_blog_description_pattern',
            'seo_google_verification', 'seo_bing_verification', 'seo_robots', 'seo_schema_markup',
            'seo_canonical_url', 'seo_og_enabled', 'seo_twitter_card_enabled',
            'header_style', 'header_transparent_home', 'header_sticky', 'header_search_enabled',
            'header_cart_enabled', 'header_wishlist_enabled', 'header_account_enabled',
            'header_announcement_bar', 'header_announcement_text', 'header_announcement_link',
            'header_hotline_enabled', 'header_hotline_number', 'header_compare_enabled',
            'header_secondary_menu', 'header_logo_position', 'header_search_placeholder',
            'footer_style', 'footer_columns', 'footer_about_text', 'footer_copyright',
            'footer_payment_icons', 'footer_social_links', 'footer_newsletter_enabled',
            'footer_contact_enabled', 'footer_address', 'footer_email', 'footer_phone',
            'footer_about_title', 'footer_quick_links_title', 'footer_customer_service_title',
            'footer_my_account_title', 'footer_show_logo', 'footer_back_to_top',
            'home_banner_enabled', 'home_banner_title', 'home_banner_subtitle', 'home_banner_image',
            'home_banner2_enabled', 'home_banner2_title', 'home_banner2_image', 'home_banner2_link', 'home_banner2_subtitle',
            'home_banner3_enabled', 'home_banner3_title', 'home_banner3_image', 'home_banner3_link',
            'home_categories_enabled', 'home_categories_title', 'home_categories_count', 'home_categories_style',
            'home_products_enabled', 'home_products_title', 'home_products_type', 'home_products_count',
            'home_bestsellers_enabled', 'home_bestsellers_title', 'home_bestsellers_count',
            'home_newarrivals_enabled', 'home_newarrivals_title', 'home_newarrivals_count',
            'home_featured_enabled', 'home_featured_title', 'home_featured_count',
            'home_testimonials_enabled', 'home_testimonials_title', 'home_testimonials_count',
            'home_blog_enabled', 'home_blog_title', 'home_blog_count',
            'home_newsletter_enabled', 'home_newsletter_title', 'home_newsletter_text', 'home_newsletter_image',
            'home_brands_enabled', 'home_brands_title', 'home_brands_count',
            'shop_products_per_page', 'shop_default_view', 'shop_sort_options',
            'shop_filter_enabled', 'shop_price_range_min', 'shop_price_range_max',
            'shop_quick_view_enabled', 'shop_wishlist_enabled', 'shop_compare_enabled',
            'shop_show_stock', 'shop_show_sale_badge', 'shop_new_badge_days',
            'shop_grid_columns', 'shop_grid_columns_md', 'shop_grid_columns_sm',
            'product_image_zoom', 'product_related_enabled', 'product_related_count',
            'product_review_enabled', 'product_review_approval', 'product_share_enabled',
            'product_sku_enabled', 'product_stock_status', 'product_short_desc_enabled',
            'product_gallery_enabled', 'product_lightbox_enabled', 'product_ajax_add_to_cart',
            'product_size_guide_enabled', 'product_color_swatch_enabled',
            'product_min_order_qty', 'product_max_order_qty',
            'cart_guest_checkout', 'cart_coupon_enabled', 'cart_note_enabled', 'cart_cross_sells',
            'checkout_phone_required', 'checkout_address_required', 'checkout_terms_required',
            'checkout_order_notes', 'checkout_default_country', 'checkout_default_state',
            'checkout_registration_required', 'checkout_otp_verification',
            'order_auto_confirm', 'order_email_to_admin', 'order_prefix', 'order_invoice_footer_text',
            'order_status_pending', 'order_status_processing', 'order_status_shipped',
            'order_status_delivered', 'order_status_cancelled', 'order_status_refunded',
            'shipping_free_shipping_enabled', 'shipping_free_shipping_threshold',
            'shipping_flat_rate_enabled', 'shipping_flat_rate_price',
            'shipping_express_enabled', 'shipping_express_price',
            'shipping_local_pickup_enabled', 'shipping_estimator_enabled',
            'shipping_weight_based', 'shipping_tracking_url',
            'payment_cod_enabled', 'payment_cod_message',
            'payment_bank_enabled', 'payment_bank_name', 'payment_account_number', 'payment_account_name', 'payment_bank_branch',
            'payment_easypaisa_enabled', 'payment_jazzcash_enabled',
            'payment_stripe_enabled', 'payment_paypal_enabled',
            'payment_test_mode', 'payment_currency',
            'tax_enabled', 'tax_rate', 'tax_inclusive', 'tax_default_country', 'tax_default_state',
            'email_from_name', 'email_from_address', 'email_logo',
            'email_order_confirmation', 'email_order_shipped', 'email_order_delivered',
            'email_newsletter_welcome', 'email_admin_new_order', 'email_admin_low_stock',
            'email_customer_register', 'email_customer_inquiry',
            'social_facebook', 'social_instagram', 'social_twitter', 'social_pinterest',
            'social_youtube', 'social_linkedin', 'social_whatsapp', 'social_tiktok',
            'social_snapchat', 'social_telegram', 'social_discord',
            'api_google_analytics', 'api_google_tag_manager', 'api_facebook_pixel',
            'api_cloudflare_turnstile', 'api_recaptcha_site_key', 'api_recaptcha_secret',
            'api_google_maps', 'api_pinterest_tag', 'api_tiktok_pixel',
            'cs_hotline', 'cs_whatsapp', 'cs_email', 'cs_response_time',
            'cs_livechat_enabled', 'cs_livechat_code',
            'cs_default_reply', 'cs_working_hours',
            'policy_privacy', 'policy_terms', 'policy_returns', 'policy_shipping', 'policy_refund',
            'policy_min_age', 'policy_International_shipping',
            'acc_registration_enabled', 'acc_email_verification', 'acc_phone_verification',
            'acc_social_login', 'acc_facebook_login', 'acc_google_login',
            'acc_password_reset', 'acc_otp_login', 'acc_dob_required',
            'notif_order_placed', 'notif_order_confirmed', 'notif_order_shipped',
            'notif_order_delivered', 'notif_review_request', 'notif_abandoned_cart',
            'notif_newsletter', 'notif_sms_enabled', 'notif_whatsapp_enabled',
            'ref_referral_enabled', 'ref_referrer_reward', 'ref_referred_reward',
            'ref_max_discount', 'ref_reward_type',
            'lp_points_enabled', 'lp_points_per_currency', 'lp_points_value',
            'lp_min_redeem', 'lp_expiry_days', 'lp_signup_bonus',
            'prod_auto_approve', 'prod_featured_enabled', 'prod_track_stock',
            'prod_low_stock_threshold', 'prod_out_of_stock', 'prod_preorder_enabled',
            'prod_preorder_message', 'prod_virtual_enabled', 'prod_download_enabled',
            'inv_low_stock_alert', 'inv_low_stock_threshold', 'inv_out_of_stock_alert',
            'inv_auto_hide', 'inv_prevent_order',
            'perf_lazy_loading', 'perf_image_optimize', 'perf_cache_enabled',
            'perf_minify_css', 'perf_minify_js', 'perf_cdn_url',
            'perf_preload_fonts', 'perf_defer_js', 'perf_gzip_enabled',
            'sitemap_auto_generate', 'sitemap_frequency', 'sitemap_include_images',
            'robots_txt_content', 'robots_txt_enabled',
            'cookie_consent_enabled', 'cookie_consent_text', 'cookie_consent_position',
            'cookie_consent_expiry', 'cookie_consent_learn_more',
            'maintenance_mode', 'maintenance_message', 'maintenance_allowed_ips',
            'maintenance_countdown', 'maintenance_background',
            'mv_enabled', 'mv_registration_enabled', 'mv_commission_rate',
            'mv_approval_required', 'mv_payout_schedule',
            'blog_enabled', 'blog_per_page', 'blog_related_posts', 'blog_share_buttons',
            'blog_author_enabled', 'blog_comment_enabled', 'blog_comment_approval',
            'wishlist_enabled', 'wishlist_public', 'wishlist_email',
            'compare_enabled', 'compare_max_products', 'compare_page_enabled',
            'newsletter_enabled', 'newsletter_popup', 'newsletter_popup_delay',
            'newsletter_popup_once', 'newsletter_social_links', 'newsletter_discount_enabled',
            'newsletter_discount_percent',
            'popup_sale_enabled', 'popup_sale_title', 'popup_sale_image',
            'popup_exit_enabled', 'popup_exit_content',
            'popup_age_verification', 'popup_age_min_age',
            'analytics_google_analytics4', 'analytics_google_tag_manager',
            'analytics_facebook_pixel', 'analytics_tiktok_pixel',
            'analytics_pinterest_tag', 'analytics_track_checkout',
            'currency_auto_update', 'currency_exchange_api', 'currency_supported',
            'datetime_timezone', 'datetime_date_format', 'datetime_time_format',
            'datetime_week_start', 'datetime_business_days',
        ];

        foreach ($keys as $key) {
            $value = $request->input($key);
            \App\Models\WebsiteSetting::set($key, $value ?? '');
        }

        AuditLog::log('updated', null, [], ['type' => 'advanced_settings']);

        return back()->with('success', 'All settings saved successfully!');
    }

    public function theme()
    {
        $themeDefaults = [
            'primary_color' => '#FF9900',
            'secondary_color' => '#8B0000',
            'accent_color' => '#E8A4B8',
            'background_color' => '#FFFFFF',
            'surface_color' => '#FDF5E6',
            'text_color' => '#000000',
            'muted_text_color' => '#555555',
            'header_style' => 'default',
            'footer_style' => 'default',
            'button_style' => 'rounded',
            'layout_mode' => 'wide',
            'content_width' => '1320',
            'section_spacing' => '80',
            'font_family' => 'montserrat',
            'heading_font' => 'cinzel',
            'font_scale' => '100',
            'border_radius' => '12px',
            'card_radius' => '12px',
            'shadow_level' => '2',
            'animation_level' => 'normal',
        ];

        $settings = [];

        foreach ($themeDefaults as $key => $default) {
            $value = \App\Models\WebsiteSetting::get('theme_'.$key, $default);
            $settings[$key] = ($value === null || $value === '') ? $default : $value;
        }

        return view('admin.settings.theme', compact('settings'));
    }

    public function themeUpdate(Request $request)
    {
        $themeDefaults = [
            'primary_color' => '#FF9900',
            'secondary_color' => '#8B0000',
            'accent_color' => '#E8A4B8',
            'background_color' => '#FFFFFF',
            'surface_color' => '#FDF5E6',
            'text_color' => '#000000',
            'muted_text_color' => '#555555',
            'header_style' => 'default',
            'footer_style' => 'default',
            'button_style' => 'rounded',
            'layout_mode' => 'wide',
            'content_width' => '1320',
            'section_spacing' => '80',
            'font_family' => 'montserrat',
            'heading_font' => 'cinzel',
            'font_scale' => '100',
            'border_radius' => '12px',
            'card_radius' => '12px',
            'shadow_level' => '2',
            'animation_level' => 'normal',
        ];

        $validated = $request->validate([
            'primary_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'background_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'surface_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'muted_text_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'header_style' => ['nullable', 'in:default,transparent,minimal,compact'],
            'footer_style' => ['nullable', 'in:default,compact,centered'],
            'button_style' => ['nullable', 'in:rounded,square,pill'],
            'layout_mode' => ['nullable', 'in:wide,boxed,compact'],
            'content_width' => ['nullable', 'integer', 'min:960', 'max:1600'],
            'section_spacing' => ['nullable', 'integer', 'min:40', 'max:160'],
            'font_family' => ['nullable', 'in:montserrat,poppins,playfair,lora,system'],
            'heading_font' => ['nullable', 'in:cinzel,playfair,montserrat,poppins,system'],
            'font_scale' => ['nullable', 'integer', 'min:85', 'max:120'],
            'border_radius' => ['nullable', 'regex:/^\d+(\.\d+)?(px|rem|em|%)$/'],
            'card_radius' => ['nullable', 'regex:/^\d+(\.\d+)?(px|rem|em|%)$/'],
            'shadow_level' => ['nullable', 'in:0,1,2,3'],
            'animation_level' => ['nullable', 'in:reduced,normal,vivid'],
        ]);

        $themeKeys = [
            'primary_color', 'secondary_color', 'accent_color',
            'background_color', 'surface_color', 'text_color', 'muted_text_color',
            'header_style', 'footer_style', 'button_style',
            'layout_mode', 'content_width', 'section_spacing',
            'font_family', 'heading_font', 'font_scale',
            'border_radius', 'card_radius', 'shadow_level', 'animation_level'
        ];

        foreach ($themeKeys as $key) {
            $value = $validated[$key] ?? null;

            if (is_string($value)) {
                $value = trim($value);
            }

            if ($value === null || $value === '') {
                $value = $themeDefaults[$key] ?? '';
            }

            if (in_array($key, ['border_radius', 'card_radius'], true) && is_numeric($value)) {
                $value .= 'px';
            }

            \App\Models\WebsiteSetting::set('theme_' . $key, $value);
        }

        Cache::forget('website_settings');

        AuditLog::log('updated', null, [], ['type' => 'theme_settings']);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Theme settings updated!']);
        }

        return back()->with('success', 'Theme settings updated!');
    }

    public function languages()
    {
        $languages = Language::orderBy('sort_order')->get();
        return view('admin.settings.languages', compact('languages'));
    }

    public function languageStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:languages,code',
            'native_name' => 'nullable|string|max:255',
            'flag' => 'nullable|string|max:10',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ]);

        if ($validated['is_default'] ?? false) {
            Language::where('is_default', true)->update(['is_default' => false]);
        }

        Language::create($validated);

        AuditLog::log('created', null, [], ['type' => 'language', 'name' => $validated['name']]);

        return back()->with('success', 'Language added!');
    }

    public function languageUpdate(Request $request, Language $language)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'native_name' => 'nullable|string|max:255',
            'flag' => 'nullable|string|max:10',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ]);

        if ($validated['is_default'] ?? false) {
            Language::where('is_default', true)->where('id', '!=', $language->id)->update(['is_default' => false]);
        }

        $language->update($validated);

        return back()->with('success', 'Language updated!');
    }

    public function languageDestroy(Language $language)
    {
        if ($language->is_default) {
            return back()->with('error', 'Cannot delete default language!');
        }

        $language->delete();

        return back()->with('success', 'Language deleted!');
    }

    public function translations(Language $language)
    {
        $translations = Translation::where('language_id', $language->id)
            ->orderBy('group')
            ->orderBy('key')
            ->get()
            ->groupBy('group');

        return view('admin.settings.translations', compact('language', 'translations'));
    }

    public function translationsUpdate(Request $request, Language $language)
    {
        foreach ($request->translations as $group => $keys) {
            foreach ($keys as $key => $value) {
                Translation::updateOrCreate(
                    ['language_id' => $language->id, 'group' => $group, 'key' => $key],
                    ['value' => $value]
                );
            }
        }

        return back()->with('success', 'Translations saved!');
    }

    public function integrations()
    {
        $integrations = Integration::all();
        return view('admin.settings.integrations', compact('integrations'));
    }

    public function integrationUpdate(Request $request, Integration $integration)
    {
        $integration->update([
            'settings' => $request->settings ?? [],
            'is_active' => $request->is_active ?? false,
        ]);

        AuditLog::log('updated', $integration);

        return back()->with('success', 'Integration updated!');
    }

    public function maintenance()
    {
        $enabled = \App\Models\WebsiteSetting::get('maintenance_mode', '0') === '1';
        $message = \App\Models\WebsiteSetting::get('maintenance_message', 'We are under maintenance. Please come back later.');

        return view('admin.settings.maintenance', compact('enabled', 'message'));
    }

    public function maintenanceUpdate(Request $request)
    {
        \App\Models\WebsiteSetting::set('maintenance_mode', $request->enabled ? '1' : '0');
        \App\Models\WebsiteSetting::set('maintenance_message', $request->message ?? '');

        AuditLog::log('updated', null, [], ['type' => 'maintenance_mode', 'enabled' => $request->enabled]);

        return back()->with('success', 'Maintenance mode updated!');
    }

    public function cache()
    {
        return view('admin.settings.cache');
    }

    public function cacheClear(Request $request)
    {
        $type = $request->type ?? 'all';

        switch ($type) {
            case 'config':
                \Artisan::call('config:clear');
                break;
            case 'view':
                \Artisan::call('view:clear');
                break;
            case 'route':
                \Artisan::call('route:clear');
                break;
            case 'cache':
                \Artisan::call('cache:clear');
                break;
            default:
                \Artisan::call('optimize:clear');
        }

        AuditLog::log('updated', null, [], ['type' => 'cache_clear', 'target' => $type]);

        return back()->with('success', 'Cache cleared successfully!');
    }

    public function customCode()
    {
        $css = \App\Models\WebsiteSetting::get('custom_css', '');
        $js = \App\Models\WebsiteSetting::get('custom_js', '');

        return view('admin.settings.custom-code', compact('css', 'js'));
    }

    public function customCodeUpdate(Request $request)
    {
        \App\Models\WebsiteSetting::set('custom_css', $request->css ?? '');
        \App\Models\WebsiteSetting::set('custom_js', $request->js ?? '');

        return back()->with('success', 'Custom code saved!');
    }
}
