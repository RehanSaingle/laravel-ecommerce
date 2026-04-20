<?php

namespace App\Http\Controllers;

use App\Models\WebsiteSetting;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminSettingsController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalCategories = Category::count();
        return view('admin.settings.index', compact('totalProducts', 'totalOrders', 'totalCategories'));
    }

    public function general()
    {
        $settings = [
            'site_name' => WebsiteSetting::get('site_name', 'Luxe Essence'),
            'site_tagline' => WebsiteSetting::get('site_tagline', 'Premium Perfumes'),
            'site_description' => WebsiteSetting::get('site_description', ''),
            'logo' => WebsiteSetting::get('logo', ''),
            'favicon' => WebsiteSetting::get('favicon', ''),
            'company_legal_name' => WebsiteSetting::get('company_legal_name', ''),
            'company_registration_no' => WebsiteSetting::get('company_registration_no', ''),
            'site_timezone' => WebsiteSetting::get('site_timezone', 'UTC'),
            'site_language' => WebsiteSetting::get('site_language', 'en'),
            'support_email' => WebsiteSetting::get('support_email', WebsiteSetting::get('contact_email', 'buyquickly6195@gmail.com')),
            'support_phone' => WebsiteSetting::get('support_phone', WebsiteSetting::get('contact_phone', '03072480451')),
            'support_hours' => WebsiteSetting::get('support_hours', 'Mon-Sat, 9AM - 7PM'),
            'general_currency' => WebsiteSetting::get('general_currency', 'USD'),
            'general_currency_symbol' => WebsiteSetting::get('general_currency_symbol', '$'),
            'site_country' => WebsiteSetting::get('site_country', 'US'),
            'date_format' => WebsiteSetting::get('date_format', 'Y-m-d'),
        ];
        return view('admin.settings.general', compact('settings'));
    }

    public function contact()
    {
        $settings = [
            'contact_email' => WebsiteSetting::get('contact_email', 'buyquickly6195@gmail.com'),
            'contact_phone' => WebsiteSetting::get('contact_phone', '03072480451'),
            'whatsapp_number' => WebsiteSetting::get('whatsapp_number', '03072480451'),
            'address' => WebsiteSetting::get('address', '123 Luxury Lane, Paris, France'),
            'facebook_url' => WebsiteSetting::get('facebook_url', ''),
            'instagram_url' => WebsiteSetting::get('instagram_url', ''),
            'twitter_url' => WebsiteSetting::get('twitter_url', ''),
        ];
        return view('admin.settings.contact', compact('settings'));
    }

    public function seo()
    {
        $settings = [
            'meta_title' => WebsiteSetting::get('meta_title', 'Luxe Essence - Premium Perfumes'),
            'meta_description' => WebsiteSetting::get('meta_description', ''),
            'meta_keywords' => WebsiteSetting::get('meta_keywords', ''),
            'google_analytics' => WebsiteSetting::get('google_analytics', ''),
            'seo_canonical_url' => WebsiteSetting::get('seo_canonical_url', ''),
            'seo_robots' => WebsiteSetting::get('seo_robots', 'index,follow'),
            'seo_google_verification' => WebsiteSetting::get('seo_google_verification', ''),
            'seo_bing_verification' => WebsiteSetting::get('seo_bing_verification', ''),
            'seo_schema_markup' => WebsiteSetting::get('seo_schema_markup', ''),
            'seo_og_enabled' => WebsiteSetting::get('seo_og_enabled', '1'),
            'seo_twitter_card_enabled' => WebsiteSetting::get('seo_twitter_card_enabled', '1'),
            'seo_home_og_image' => WebsiteSetting::get('seo_home_og_image', ''),
            'seo_sitemap_enabled' => WebsiteSetting::get('seo_sitemap_enabled', '1'),
            'seo_sitemap_frequency' => WebsiteSetting::get('seo_sitemap_frequency', 'daily'),
            'seo_breadcrumb_enabled' => WebsiteSetting::get('seo_breadcrumb_enabled', '1'),
            'seo_index_pagination' => WebsiteSetting::get('seo_index_pagination', '0'),
        ];
        return view('admin.settings.seo', compact('settings'));
    }

    public function email()
    {
        $settings = [
            'email_from_name' => WebsiteSetting::get('email_from_name', 'Luxe Essence'),
            'email_from_address' => WebsiteSetting::get('email_from_address', 'noreply@luxeessence.com'),
            'email_reply_to' => WebsiteSetting::get('email_reply_to', WebsiteSetting::get('contact_email', 'buyquickly6195@gmail.com')),
            'email_logo' => WebsiteSetting::get('email_logo', ''),
            'email_signature' => WebsiteSetting::get('email_signature', 'Thanks,\nLuxe Essence Team'),
            'email_order_confirmation' => WebsiteSetting::get('email_order_confirmation', '1'),
            'email_order_shipped' => WebsiteSetting::get('email_order_shipped', '1'),
            'email_order_delivered' => WebsiteSetting::get('email_order_delivered', '1'),
            'email_newsletter_welcome' => WebsiteSetting::get('email_newsletter_welcome', '1'),
            'email_admin_new_order' => WebsiteSetting::get('email_admin_new_order', '1'),
            'email_admin_low_stock' => WebsiteSetting::get('email_admin_low_stock', '1'),
            'email_customer_register' => WebsiteSetting::get('email_customer_register', '1'),
            'email_contact_form_notify' => WebsiteSetting::get('email_contact_form_notify', '1'),
            'email_stock_alerts' => WebsiteSetting::get('email_stock_alerts', '1'),
            'email_digest_enabled' => WebsiteSetting::get('email_digest_enabled', '0'),
            'email_digest_time' => WebsiteSetting::get('email_digest_time', '08:00'),
            'smtp_host' => WebsiteSetting::get('smtp_host', ''),
            'smtp_port' => WebsiteSetting::get('smtp_port', '587'),
            'smtp_encryption' => WebsiteSetting::get('smtp_encryption', 'tls'),
            'smtp_username' => WebsiteSetting::get('smtp_username', ''),
            'smtp_password' => WebsiteSetting::get('smtp_password', ''),
        ];

        return view('admin.settings.email', compact('settings'));
    }

    public function payment()
    {
        $settings = [
            'payment_method_cod' => WebsiteSetting::get('payment_method_cod', '1'),
            'payment_method_bank' => WebsiteSetting::get('payment_method_bank', '1'),
            'payment_method_stripe' => WebsiteSetting::get('payment_method_stripe', WebsiteSetting::get('payment_stripe_enabled', '0')),
            'payment_method_paypal' => WebsiteSetting::get('payment_method_paypal', WebsiteSetting::get('payment_paypal_enabled', '0')),
            'payment_method_easypaisa' => WebsiteSetting::get('payment_method_easypaisa', WebsiteSetting::get('payment_easypaisa_enabled', '0')),
            'payment_method_jazzcash' => WebsiteSetting::get('payment_method_jazzcash', WebsiteSetting::get('payment_jazzcash_enabled', '0')),
            'bank_account_name' => WebsiteSetting::get('bank_account_name', ''),
            'bank_account_number' => WebsiteSetting::get('bank_account_number', ''),
            'bank_name' => WebsiteSetting::get('bank_name', ''),
            'payment_instructions' => WebsiteSetting::get('payment_instructions', ''),
            'payment_currency' => WebsiteSetting::get('payment_currency', WebsiteSetting::get('general_currency', 'USD')),
            'payment_test_mode' => WebsiteSetting::get('payment_test_mode', '0'),
            'payment_cod_message' => WebsiteSetting::get('payment_cod_message', ''),
            'payment_min_order_amount' => WebsiteSetting::get('payment_min_order_amount', '0'),
            'payment_max_cod_amount' => WebsiteSetting::get('payment_max_cod_amount', '0'),
            'payment_refund_policy' => WebsiteSetting::get('payment_refund_policy', ''),
            'payment_auto_capture' => WebsiteSetting::get('payment_auto_capture', '1'),
            'payment_require_billing_phone' => WebsiteSetting::get('payment_require_billing_phone', '1'),
        ];
        return view('admin.settings.payment', compact('settings'));
    }

    public function shipping()
    {
        $settings = [
            'shipping_method_flat' => WebsiteSetting::get('shipping_method_flat', '1'),
            'shipping_method_express' => WebsiteSetting::get('shipping_method_express', '1'),
            'flat_rate_price' => WebsiteSetting::get('flat_rate_price', '10'),
            'express_rate_price' => WebsiteSetting::get('express_rate_price', '25'),
            'free_shipping_threshold' => WebsiteSetting::get('free_shipping_threshold', '100'),
            'shipping_instructions' => WebsiteSetting::get('shipping_instructions', ''),
            'weight_surcharge' => WebsiteSetting::get('weight_surcharge', 0),
            'fragile_surcharge' => WebsiteSetting::get('fragile_surcharge', 0),
            'enable_weight_based_shipping' => WebsiteSetting::get('enable_weight_based_shipping', 0),
            'enable_fragile_surcharge' => WebsiteSetting::get('enable_fragile_surcharge', 0),
            'enable_international_shipping' => WebsiteSetting::get('enable_international_shipping', 0),
            'international_multiplier' => WebsiteSetting::get('international_multiplier', 2),
            'enable_estimated_delivery' => WebsiteSetting::get('enable_estimated_delivery', 1),
            'enable_tracking' => WebsiteSetting::get('enable_tracking', 1),
            'enable_pickup' => WebsiteSetting::get('enable_pickup', 0),
            'enable_fragile_handling' => WebsiteSetting::get('enable_fragile_handling', 0),
            'signature_required_fee' => WebsiteSetting::get('signature_required_fee', 0),
            'insurance_percentage' => WebsiteSetting::get('insurance_percentage', 0),
            'standard_delivery_days' => WebsiteSetting::get('standard_delivery_days', 7),
            'express_delivery_days' => WebsiteSetting::get('express_delivery_days', 3),
            'processing_days' => WebsiteSetting::get('processing_days', 1),
            'international_delivery_days' => WebsiteSetting::get('international_delivery_days', 14),
        ];
        
        $activeMethods = (($settings['shipping_method_flat'] ?? '1') == '1' ? 1 : 0) + (($settings['shipping_method_express'] ?? '1') == '1' ? 1 : 0);
        $estimatedDays = (int) ($settings['standard_delivery_days'] ?? 7);
        
        $shippingZones = \App\Models\ShippingZone::active()->orderBy('position')->get();
        $shippingRules = \App\Models\ShippingRule::active()->orderBy('priority', 'desc')->get();
        
        return view('admin.settings.shipping', compact('settings', 'activeMethods', 'estimatedDays', 'shippingZones', 'shippingRules'));
    }

    public function social()
    {
        $settings = [
            'facebook_url' => WebsiteSetting::get('facebook_url', ''),
            'x_url' => WebsiteSetting::get('x_url', WebsiteSetting::get('twitter_url', '')),
            'instagram_url' => WebsiteSetting::get('instagram_url', ''),
            'twitter_url' => WebsiteSetting::get('twitter_url', ''),
            'pinterest_url' => WebsiteSetting::get('pinterest_url', ''),
            'tiktok_url' => WebsiteSetting::get('tiktok_url', ''),
            'youtube_url' => WebsiteSetting::get('youtube_url', ''),
            'linkedin_url' => WebsiteSetting::get('linkedin_url', ''),
            'snapchat_url' => WebsiteSetting::get('snapchat_url', ''),
            'telegram_url' => WebsiteSetting::get('telegram_url', ''),
            'whatsapp_number' => WebsiteSetting::get('whatsapp_number', '03072480451'),
            'social_facebook_page_id' => WebsiteSetting::get('social_facebook_page_id', ''),
            'social_instagram_handle' => WebsiteSetting::get('social_instagram_handle', ''),
            'social_youtube_channel' => WebsiteSetting::get('social_youtube_channel', ''),
            'social_facebook_app_id' => WebsiteSetting::get('social_facebook_app_id', ''),
            'social_meta_pixel_id' => WebsiteSetting::get('social_meta_pixel_id', ''),
            'social_tiktok_pixel_id' => WebsiteSetting::get('social_tiktok_pixel_id', ''),
            'social_google_business_url' => WebsiteSetting::get('social_google_business_url', ''),
        ];
        return view('admin.settings.social', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->except(['_token', 'logo_file', 'logo', 'favicon_file', 'favicon']);

        $booleanKeys = [
            'payment_method_cod',
            'payment_method_bank',
            'payment_method_stripe',
            'payment_method_paypal',
            'payment_method_easypaisa',
            'payment_method_jazzcash',
            'shipping_method_flat',
            'shipping_method_express',
            'enable_weight_based_shipping',
            'enable_fragile_surcharge',
            'enable_international_shipping',
            'enable_estimated_delivery',
            'enable_tracking',
            'enable_pickup',
            'enable_fragile_handling',
            'email_order_confirmation',
            'email_order_shipped',
            'email_order_delivered',
            'email_newsletter_welcome',
            'email_admin_new_order',
            'email_admin_low_stock',
            'email_customer_register',
            'seo_og_enabled',
            'seo_twitter_card_enabled',
            'seo_sitemap_enabled',
            'seo_breadcrumb_enabled',
            'seo_index_pagination',
            'email_contact_form_notify',
            'email_stock_alerts',
            'email_digest_enabled',
            'payment_auto_capture',
            'payment_require_billing_phone',
        ];

        foreach ($booleanKeys as $key) {
            WebsiteSetting::set($key, $request->boolean($key) ? '1' : '0');
            unset($data[$key]);
        }

        $mirrorPairs = [
            'x_url' => 'twitter_url',
            'twitter_url' => 'x_url',
            'meta_title' => 'seo_home_title',
            'meta_description' => 'seo_home_description',
            'meta_keywords' => 'seo_home_keywords',
            'support_email' => 'contact_email',
            'support_phone' => 'contact_phone',
            'site_name' => 'general_site_name',
            'site_tagline' => 'general_tagline',
            'site_description' => 'general_description',
            'logo' => 'general_logo',
            'general_currency' => 'payment_currency',
            'general_currency_symbol' => 'payment_currency_symbol',
            'site_timezone' => 'general_timezone',
            'site_language' => 'general_language',
            'payment_method_cod' => 'payment_cod_enabled',
            'payment_method_bank' => 'payment_bank_enabled',
            'payment_method_easypaisa' => 'payment_easypaisa_enabled',
            'payment_method_jazzcash' => 'payment_jazzcash_enabled',
            'shipping_method_flat' => 'shipping_flat_rate_enabled',
            'shipping_method_express' => 'shipping_express_enabled',
            'facebook_url' => 'social_facebook',
            'instagram_url' => 'social_instagram',
            'twitter_url' => 'social_twitter',
            'pinterest_url' => 'social_pinterest',
            'youtube_url' => 'social_youtube',
            'linkedin_url' => 'social_linkedin',
            'tiktok_url' => 'social_tiktok',
            'telegram_url' => 'social_telegram',
            'snapchat_url' => 'social_snapchat',
            'whatsapp_number' => 'social_whatsapp',
        ];

        foreach ($mirrorPairs as $from => $to) {
            if (array_key_exists($from, $data) && $data[$from] !== null && $data[$from] !== '') {
                WebsiteSetting::set($to, (string) $data[$from]);
            }
        }

        $booleanMirrorPairs = [
            'payment_method_cod' => 'payment_cod_enabled',
            'payment_method_bank' => 'payment_bank_enabled',
            'payment_method_easypaisa' => 'payment_easypaisa_enabled',
            'payment_method_jazzcash' => 'payment_jazzcash_enabled',
            'shipping_method_flat' => 'shipping_flat_rate_enabled',
            'shipping_method_express' => 'shipping_express_enabled',
            'seo_og_enabled' => 'seo_og_enabled',
            'seo_twitter_card_enabled' => 'seo_twitter_card_enabled',
            'seo_sitemap_enabled' => 'seo_sitemap_enabled',
            'seo_breadcrumb_enabled' => 'seo_breadcrumb_enabled',
            'seo_index_pagination' => 'seo_index_pagination',
        ];

        foreach ($booleanMirrorPairs as $from => $to) {
            WebsiteSetting::set($to, $request->boolean($from) ? '1' : '0');
        }
        
        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $filename = \Illuminate\Support\Str::uuid() . '.' . $file->getClientOriginalExtension();
            
            // Get the correct path
            $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
            $docRoot = str_replace('/Perfume/public', '', $docRoot);
            $docRoot = str_replace('/public', '', $docRoot);
            $docRoot = rtrim($docRoot, '/');
            
            $uploadPath = $docRoot . '/settings';
            
            if (!file_exists($uploadPath)) {
                if (!is_writable(dirname($uploadPath))) {
                    $uploadPath = sys_get_temp_dir();
                } else {
                    @mkdir($uploadPath, 0755, true);
                }
            }
            
            $file->move($uploadPath, $filename);
            WebsiteSetting::set('logo', 'settings/' . $filename);
        } elseif ($request->filled('logo')) {
            WebsiteSetting::set('logo', $request->logo);
        }

        if ($request->hasFile('favicon_file')) {
            $file = $request->file('favicon_file');
            $filename = \Illuminate\Support\Str::uuid() . '.' . $file->getClientOriginalExtension();

            $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
            $docRoot = str_replace('/Perfume/public', '', $docRoot);
            $docRoot = str_replace('/public', '', $docRoot);
            $docRoot = rtrim($docRoot, '/');

            $uploadPath = $docRoot . '/settings';

            if (!file_exists($uploadPath)) {
                if (!is_writable(dirname($uploadPath))) {
                    $uploadPath = sys_get_temp_dir();
                } else {
                    @mkdir($uploadPath, 0755, true);
                }
            }

            $file->move($uploadPath, $filename);
            WebsiteSetting::set('favicon', 'settings/' . $filename);
        } elseif ($request->filled('favicon')) {
            WebsiteSetting::set('favicon', $request->favicon);
        }
        
        foreach ($data as $key => $value) {
            if ($value !== null && $value !== '') {
                WebsiteSetting::set($key, $value);
            }
        }

        Cache::forget('website_settings');
        Cache::forget('admin:dashboard:stats');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Settings updated successfully!']);
        }

        return back()->with('success', 'Settings updated successfully!');
    }

    public function trackOrder()
    {
        $orders = Order::latest()->paginate(20);
        return view('admin.settings.track-orders', compact('orders'));
    }

    public function searchOrder(Request $request)
    {
        $query = $request->get('query');
        $order = Order::where('id', $query)
            ->orWhere('customer_email', 'like', '%' . $query . '%')
            ->orWhere('customer_phone', 'like', '%' . $query . '%')
            ->first();
        
        if ($order) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Order found!', 'redirect' => route('admin.track.orders').'?order_id='.$order->id]);
            }

            return redirect()->route('admin.track.orders').'?order_id='.$order->id;
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => false, 'message' => 'Order not found!'], 404);
        }

        return back()->with('error', 'Order not found!');
    }

    public function shippingZoneStore(Request $request)
    {
        $regions = $request->input('regions', '');
        $regionArray = array_filter(array_map('trim', explode(',', $regions)));

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $maxPosition = \App\Models\ShippingZone::max('position') ?? 0;
        
        $zone = \App\Models\ShippingZone::create([
            'name' => $validated['name'],
            'regions' => json_encode($regionArray),
            'rate' => $validated['rate'],
            'estimated_days' => $validated['estimated_days'],
            'is_active' => $validated['is_active'] ?? true,
            'position' => $maxPosition + 1,
        ]);

        Cache::forget('shipping_zones_active');

        return back()->with('success', 'Shipping zone created successfully!');
    }

    public function shippingZoneUpdate(Request $request, \App\Models\ShippingZone $zone)
    {
        $regions = $request->input('regions', '');
        $regionArray = array_filter(array_map('trim', explode(',', $regions)));

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $zone->update([
            'name' => $validated['name'],
            'regions' => json_encode($regionArray),
            'rate' => $validated['rate'],
            'estimated_days' => $validated['estimated_days'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        Cache::forget('shipping_zones_active');

        return back()->with('success', 'Shipping zone updated successfully!');
    }

    public function shippingZoneDestroy(\App\Models\ShippingZone $zone)
    {
        $zone->delete();
        Cache::forget('shipping_zones_active');
        return back()->with('success', 'Shipping zone deleted successfully!');
    }

    public function shippingRuleStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'condition_type' => 'required|in:order_total,weight,quantity',
            'operator' => 'required|in:greater_than,less_than,equals',
            'condition_value' => 'required|numeric|min:0',
            'action_type' => 'required|in:free_shipping,fixed_rate,percentage_discount',
            'action_value' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $maxPriority = \App\Models\ShippingRule::max('priority') ?? 0;
        
        $rule = \App\Models\ShippingRule::create([
            'name' => $validated['name'],
            'condition_type' => $validated['condition_type'],
            'operator' => $validated['operator'],
            'condition_value' => $validated['condition_value'],
            'action_type' => $validated['action_type'],
            'action_value' => $validated['action_value'],
            'is_active' => $validated['is_active'] ?? true,
            'priority' => $maxPriority + 1,
        ]);

        Cache::forget('shipping_rules_active');

        return back()->with('success', 'Shipping rule created successfully!');
    }

    public function shippingRuleUpdate(Request $request, \App\Models\ShippingRule $rule)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'condition_type' => 'required|in:order_total,weight,quantity',
            'operator' => 'required|in:greater_than,less_than,equals',
            'condition_value' => 'required|numeric|min:0',
            'action_type' => 'required|in:free_shipping,fixed_rate,percentage_discount',
            'action_value' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $rule->update([
            'name' => $validated['name'],
            'condition_type' => $validated['condition_type'],
            'operator' => $validated['operator'],
            'condition_value' => $validated['condition_value'],
            'action_type' => $validated['action_type'],
            'action_value' => $validated['action_value'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        Cache::forget('shipping_rules_active');

        return back()->with('success', 'Shipping rule updated successfully!');
    }

    public function shippingRuleDestroy(\App\Models\ShippingRule $rule)
    {
        $rule->delete();
        Cache::forget('shipping_rules_active');
        return back()->with('success', 'Shipping rule deleted successfully!');
    }
}
