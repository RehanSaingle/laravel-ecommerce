<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class WebsiteSetting extends Model
{
    protected $fillable = ['key', 'type', 'value'];

    public static function get($key, $default = null)
    {
        if (function_exists('app') && app()->bound('website_settings')) {
            $settings = app('website_settings');

            if (is_array($settings) && array_key_exists($key, $settings)) {
                return $settings[$key];
            }
        }

        $aliases = [
            'general_currency' => ['payment_currency'],
            'general_currency_symbol' => ['payment_currency_symbol'],
            'payment_currency' => ['general_currency'],
            'payment_currency_symbol' => ['general_currency_symbol'],
        ];

        if (isset($aliases[$key])) {
            foreach ($aliases[$key] as $alias) {
                $setting = self::where('key', $alias)->first();
                if ($setting) {
                    return $setting->value;
                }
            }
        }

        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function set($key, $value, $type = 'text')
    {
        $result = self::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'type' => $type]
        );

        if (function_exists('app') && app()->bound('website_settings')) {
            $settings = app('website_settings');
            if (is_array($settings)) {
                $settings[$key] = $value;
                app()->instance('website_settings', $settings);
            }
        }

        Cache::forget('website_settings');

        return $result;
    }
}
