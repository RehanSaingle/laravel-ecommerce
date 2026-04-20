<?php

if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $decimals = 2) {
        $currency = 'USD';
        $symbol = '$';
        $currencySymbols = [
            'USD' => '$',
            'PKR' => 'Rs',
            'EUR' => '€',
            'GBP' => '£',
            'AED' => 'د.إ',
            'SAR' => 'ر.س',
            'INR' => '₹',
        ];
        
        try {
            $currency = \App\Models\WebsiteSetting::get('general_currency', 'USD');
            $symbol = \App\Models\WebsiteSetting::get('general_currency_symbol', '$');
            
            if (empty($symbol) || $symbol === '$' || $symbol === 'Rs') {
                $symbol = $currencySymbols[$currency] ?? $symbol;
            }
        } catch (\Exception $e) {
            // Use defaults
        }
        
        if (in_array($currency, ['PKR', 'INR'])) {
            return $symbol . ' ' . number_format($amount, 0);
        }
        
        return $symbol . ' ' . number_format($amount, $decimals);
    }
}

if (!function_exists('currencySymbol')) {
    function currencySymbol() {
        try {
            $currency = \App\Models\WebsiteSetting::get('general_currency', 'USD');
            $symbol = \App\Models\WebsiteSetting::get('general_currency_symbol', '$');
            $currencySymbols = [
                'USD' => '$',
                'PKR' => 'Rs',
                'EUR' => '€',
                'GBP' => '£',
                'AED' => 'د.إ',
                'SAR' => 'ر.س',
                'INR' => '₹',
            ];
            
            if (empty($symbol) || $symbol === '$' || $symbol === 'Rs') {
                return $currencySymbols[$currency] ?? '$';
            }
            return $symbol;
        } catch (\Exception $e) {
            return '$';
        }
    }
}

if (!function_exists('settings')) {
    function settings($key, $default = null) {
        try {
            return \App\Models\WebsiteSetting::get($key, $default);
        } catch (\Exception $e) {
            return $default;
        }
    }
}
