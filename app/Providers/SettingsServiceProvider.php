<?php

namespace App\Providers;

use App\Models\WebsiteSetting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;

class SettingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('settings', function () {
            return new class {
                public function get($key, $default = null)
                {
                    try {
                        if (!Schema::hasTable('website_settings')) {
                            return $default;
                        }
                        return WebsiteSetting::get($key, $default);
                    } catch (\Exception $e) {
                        return $default;
                    }
                }
            };
        });
    }

    public function boot(): void
    {
        try {
            // Load all settings in one query and cache them to avoid many DB hits during each request
            $defaults = [
                'site_name' => 'Luxe Essence',
                'site_tagline' => 'Premium Perfumes',
                'logo' => '',
                'contact_email' => 'buyquickly6195@gmail.com',
                'contact_phone' => '03072480451',
                'whatsapp_number' => '03072480451',
                'address' => '123 Luxury Lane, Paris, France',
                'facebook_url' => '',
                'instagram_url' => '',
                'twitter_url' => '',
                'pinterest_url' => '',
                'youtube_url' => '',
                'linkedin_url' => '',
                'tiktok_url' => '',
                'general_currency' => 'USD',
                'general_currency_symbol' => '$',
                'seo_home_title' => 'Luxe Essence - Premium Perfumes',
                'seo_home_description' => 'Discover luxury fragrances at Luxe Essence',
                'seo_home_keywords' => 'perfume, fragrance, luxury',
                'header_sticky' => '1',
                'header_search_enabled' => '1',
                'header_cart_enabled' => '1',
                'header_wishlist_enabled' => '1',
                'header_account_enabled' => '1',
                'footer_about_text' => 'Discover your signature scent with our premium collection.',
                'footer_copyright' => '© 2026 Luxe Essence. All rights reserved.',
                'footer_social_links' => '1',
                'footer_newsletter_enabled' => '1',
                'footer_email' => 'buyquickly6195@gmail.com',
                'footer_phone' => '03072480451',
                'footer_address' => '123 Luxury Lane, Paris, France',
                'home_banner_enabled' => '1',
                'home_categories_enabled' => '1',
                'home_products_enabled' => '1',
                'home_bestsellers_enabled' => '1',
                'home_newarrivals_enabled' => '1',
                'home_featured_enabled' => '1',
                'home_testimonials_enabled' => '1',
                'home_blog_enabled' => '1',
                'home_newsletter_enabled' => '1',
                'shop_products_per_page' => '12',
                'shop_filter_enabled' => '1',
                'shop_quick_view_enabled' => '1',
                'shop_wishlist_enabled' => '1',
                'product_image_zoom' => '1',
                'product_related_enabled' => '1',
                'product_review_enabled' => '1',
                'product_share_enabled' => '1',
                'cart_guest_checkout' => '1',
                'cart_coupon_enabled' => '1',
                'checkout_terms_required' => '1',
                'payment_cod_enabled' => '1',
                'payment_easypaisa_enabled' => '0',
                'payment_jazzcash_enabled' => '0',
                'shipping_free_shipping_enabled' => '1',
                'shipping_free_shipping_threshold' => '100',
                'shipping_flat_rate_enabled' => '1',
                'shipping_flat_rate_price' => '10',
                'api_google_analytics' => '',
                'api_facebook_pixel' => '',
                'cookie_consent_enabled' => '1',
                'maintenance_mode' => '0',
                'maintenance_message' => 'We are under maintenance. Please come back soon.',
                'theme_primary_color' => '#FF9900',
                'theme_secondary_color' => '#8B0000',
                'theme_accent_color' => '#E8A4B8',
                'theme_background_color' => '#FFFFFF',
                'theme_surface_color' => '#FDF5E6',
                'theme_text_color' => '#000000',
                'theme_muted_text_color' => '#555555',
                'theme_header_style' => 'default',
                'theme_footer_style' => 'default',
                'theme_button_style' => 'rounded',
                'theme_layout_mode' => 'wide',
                'theme_content_width' => '1320',
                'theme_section_spacing' => '80',
                'theme_font_family' => 'montserrat',
                'theme_heading_font' => 'cinzel',
                'theme_font_scale' => '100',
                'theme_border_radius' => '12px',
                'theme_card_radius' => '12px',
                'theme_shadow_level' => '2',
                'theme_animation_level' => 'normal',
            ];

            $settings = Cache::remember('website_settings', 60, function () use ($defaults) {
                try {
                    if (! Schema::hasTable('website_settings')) {
                        return $defaults;
                    }

                    $rows = WebsiteSetting::all()->pluck('value', 'key')->toArray();
                    $settings = array_merge($defaults, $rows);

                    $themeAliases = [
                        'primary_color',
                        'secondary_color',
                        'accent_color',
                        'background_color',
                        'surface_color',
                        'text_color',
                        'muted_text_color',
                        'header_style',
                        'footer_style',
                        'button_style',
                        'layout_mode',
                        'content_width',
                        'section_spacing',
                        'font_family',
                        'heading_font',
                        'font_scale',
                        'border_radius',
                        'card_radius',
                        'shadow_level',
                        'animation_level',
                    ];

                    foreach ($themeAliases as $alias) {
                        $themeKey = 'theme_'.$alias;
                        if (! empty($settings[$themeKey])) {
                            $settings[$alias] = $settings[$themeKey];
                        }
                    }

                    if (!empty($settings['meta_title'])) {
                        $settings['seo_home_title'] = $settings['meta_title'];
                    } elseif (!empty($settings['seo_home_title'])) {
                        $settings['meta_title'] = $settings['seo_home_title'];
                    }
                    if (!empty($settings['meta_description'])) {
                        $settings['seo_home_description'] = $settings['meta_description'];
                    } elseif (!empty($settings['seo_home_description'])) {
                        $settings['meta_description'] = $settings['seo_home_description'];
                    }
                    if (!empty($settings['meta_keywords'])) {
                        $settings['seo_home_keywords'] = $settings['meta_keywords'];
                    } elseif (!empty($settings['seo_home_keywords'])) {
                        $settings['meta_keywords'] = $settings['seo_home_keywords'];
                    }

                    if (!empty($settings['x_url'])) {
                        $settings['twitter_url'] = $settings['x_url'];
                    } elseif (!empty($settings['twitter_url'])) {
                        $settings['x_url'] = $settings['twitter_url'];
                    }

                    if (!empty($settings['support_email']) && empty($settings['contact_email'])) {
                        $settings['contact_email'] = $settings['support_email'];
                    } elseif (!empty($settings['contact_email']) && empty($settings['support_email'])) {
                        $settings['support_email'] = $settings['contact_email'];
                    }
                    if (!empty($settings['support_phone']) && empty($settings['contact_phone'])) {
                        $settings['contact_phone'] = $settings['support_phone'];
                    } elseif (!empty($settings['contact_phone']) && empty($settings['support_phone'])) {
                        $settings['support_phone'] = $settings['contact_phone'];
                    }

                    if (isset($settings['payment_method_cod'])) {
                        $settings['payment_cod_enabled'] = $settings['payment_method_cod'];
                    } elseif (isset($settings['payment_cod_enabled'])) {
                        $settings['payment_method_cod'] = $settings['payment_cod_enabled'];
                    }
                    if (isset($settings['payment_method_bank'])) {
                        $settings['payment_bank_enabled'] = $settings['payment_method_bank'];
                    } elseif (isset($settings['payment_bank_enabled'])) {
                        $settings['payment_method_bank'] = $settings['payment_bank_enabled'];
                    }
                    if (isset($settings['payment_method_easypaisa'])) {
                        $settings['payment_easypaisa_enabled'] = $settings['payment_method_easypaisa'];
                    } elseif (isset($settings['payment_easypaisa_enabled'])) {
                        $settings['payment_method_easypaisa'] = $settings['payment_easypaisa_enabled'];
                    }
                    if (isset($settings['payment_method_jazzcash'])) {
                        $settings['payment_jazzcash_enabled'] = $settings['payment_method_jazzcash'];
                    } elseif (isset($settings['payment_jazzcash_enabled'])) {
                        $settings['payment_method_jazzcash'] = $settings['payment_jazzcash_enabled'];
                    }

                    if (isset($settings['shipping_method_flat'])) {
                        $settings['shipping_flat_rate_enabled'] = $settings['shipping_method_flat'];
                    } elseif (isset($settings['shipping_flat_rate_enabled'])) {
                        $settings['shipping_method_flat'] = $settings['shipping_flat_rate_enabled'];
                    }
                    if (isset($settings['shipping_method_express'])) {
                        $settings['shipping_express_enabled'] = $settings['shipping_method_express'];
                    } elseif (isset($settings['shipping_express_enabled'])) {
                        $settings['shipping_method_express'] = $settings['shipping_express_enabled'];
                    }

                    if (!empty($settings['payment_currency']) && empty($settings['general_currency'])) {
                        $settings['general_currency'] = $settings['payment_currency'];
                    }

                    $advancedAliases = [
                        'general_site_name' => 'site_name',
                        'general_tagline' => 'site_tagline',
                        'general_description' => 'site_description',
                        'general_logo' => 'logo',
                        'general_currency' => 'payment_currency',
                        'general_timezone' => 'site_timezone',
                        'general_language' => 'site_language',
                        'social_facebook' => 'facebook_url',
                        'social_instagram' => 'instagram_url',
                        'social_twitter' => 'twitter_url',
                        'social_pinterest' => 'pinterest_url',
                        'social_youtube' => 'youtube_url',
                        'social_linkedin' => 'linkedin_url',
                        'social_tiktok' => 'tiktok_url',
                        'social_telegram' => 'telegram_url',
                        'social_snapchat' => 'snapchat_url',
                        'social_whatsapp' => 'whatsapp_number',
                        'payment_cod_enabled' => 'payment_method_cod',
                        'payment_bank_enabled' => 'payment_method_bank',
                        'shipping_flat_rate_enabled' => 'shipping_method_flat',
                        'shipping_express_enabled' => 'shipping_method_express',
                    ];

                    foreach ($advancedAliases as $source => $target) {
                        if (!empty($settings[$source]) && empty($settings[$target])) {
                            $settings[$target] = $settings[$source];
                        }
                    }

                    return $settings;
                } catch (\Exception $e) {
                    return $defaults;
                }
            });

            view()->share('siteSettings', $settings);
            // Also register the computed settings array in the container
            $this->app->instance('website_settings', $settings);
        } catch (\Exception $e) {
            view()->share('siteSettings', []);
            // Ensure `website_settings` resolves even if there was an exception
            $this->app->instance('website_settings', []);
        }
    }
}
