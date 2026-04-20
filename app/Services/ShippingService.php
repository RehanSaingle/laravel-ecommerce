<?php

namespace App\Services;

use App\Models\ShippingZone;
use App\Models\ShippingRule;
use Illuminate\Support\Facades\Cache;

class ShippingService
{
    protected $baseRate;
    protected $expressRate;
    protected $freeShippingThreshold;
    protected $weightSurcharge;
    protected $internationalMultiplier;

    public function __construct()
    {
        $this->loadSettings();
    }

    protected function loadSettings()
    {
        $this->baseRate = (float) WebsiteSetting::get('flat_rate_price', 10);
        $this->expressRate = (float) WebsiteSetting::get('express_rate_price', 25);
        $this->freeShippingThreshold = (float) WebsiteSetting::get('free_shipping_threshold', 100);
        $this->weightSurcharge = (float) WebsiteSetting::get('weight_surcharge', 0);
        $this->internationalMultiplier = (float) WebsiteSetting::get('international_multiplier', 2);
    }

    public function calculateShipping($cartTotal, $weight = 0, $quantity = 0, $method = 'standard', $country = 'US')
    {
        $baseRate = $method === 'express' ? $this->expressRate : $this->baseRate;
        
        $zone = $this->getZoneForCountry($country);
        if ($zone) {
            $baseRate = $zone->rate;
        }

        $appliedRule = $this->getApplicableRule($cartTotal, $weight, $quantity);
        if ($appliedRule) {
            $finalRate = $appliedRule->calculateRate($baseRate);
            return [
                'rate' => $finalRate,
                'method' => $method,
                'zone' => $zone?->name,
                'rule_applied' => $appliedRule->name,
                'estimated_days' => $zone?->estimated_days ?? ($method === 'express' ? 3 : 7),
            ];
        }

        if ($cartTotal >= $this->freeShippingThreshold && $this->freeShippingThreshold > 0) {
            return [
                'rate' => 0,
                'method' => $method,
                'zone' => $zone?->name,
                'rule_applied' => 'Free Shipping Threshold',
                'estimated_days' => $zone?->estimated_days ?? ($method === 'express' ? 3 : 7),
            ];
        }

        $weightCost = 0;
        if ($weight > 1 && $this->weightSurcharge > 0) {
            $weightCost = ($weight - 1) * $this->weightSurcharge;
        }

        return [
            'rate' => $baseRate + $weightCost,
            'method' => $method,
            'zone' => $zone?->name,
            'rule_applied' => null,
            'estimated_days' => $zone?->estimated_days ?? ($method === 'express' ? 3 : 7),
            'weight_surcharge' => $weightCost,
        ];
    }

    public function getApplicableRule($cartTotal, $weight, $quantity)
    {
        $rules = Cache::remember('shipping_rules_active', 3600, function () {
            return ShippingRule::active()->get();
        });

        foreach ($rules as $rule) {
            if ($rule->applies($cartTotal, $weight, $quantity)) {
                return $rule;
            }
        }

        return null;
    }

    public function getZoneForCountry($country)
    {
        $zones = Cache::remember('shipping_zones_active', 3600, function () {
            return ShippingZone::active()->get();
        });

        foreach ($zones as $zone) {
            $regions = $zone->regions;
            if (in_array($country, $regions)) {
                return $zone;
            }
        }

        return null;
    }

    public function getAvailableZones()
    {
        return ShippingZone::active()->orderBy('position')->get();
    }

    public function getAvailableRules()
    {
        return ShippingRule::active()->orderBy('priority', 'desc')->get();
    }

    public function getDeliveryEstimate($method = 'standard', $country = 'US')
    {
        $zone = $this->getZoneForCountry($country);
        
        $baseDays = $method === 'express' 
            ? (int) WebsiteSetting::get('express_delivery_days', 3)
            : (int) WebsiteSetting::get('standard_delivery_days', 7);
        
        $processingDays = (int) WebsiteSetting::get('processing_days', 1);
        $zoneDays = $zone?->estimated_days ?? 0;
        
        if ($zoneDays > 0 && $zoneDays > $baseDays) {
            $baseDays = $zoneDays;
        }
        
        return $baseDays + $processingDays;
    }

    public function getShippingMethods()
    {
        $methods = [];
        
        if (WebsiteSetting::get('shipping_method_flat', '1') == '1') {
            $methods['standard'] = [
                'name' => 'Standard Shipping',
                'rate' => $this->baseRate,
                'estimated_days' => $this->getDeliveryEstimate('standard'),
            ];
        }
        
        if (WebsiteSetting::get('shipping_method_express', '1') == '1') {
            $methods['express'] = [
                'name' => 'Express Shipping',
                'rate' => $this->expressRate,
                'estimated_days' => $this->getDeliveryEstimate('express'),
            ];
        }
        
        if (WebsiteSetting::get('enable_pickup', '0') == '1') {
            $methods['pickup'] = [
                'name' => 'Store Pickup',
                'rate' => 0,
                'estimated_days' => 0,
            ];
        }
        
        return $methods;
    }
}

class WebsiteSetting
{
    public static function get($key, $default = null)
    {
        return \DB::table('website_settings')
            ->where('setting_key', $key)
            ->value('setting_value') ?? $default;
    }

    public static function set($key, $value)
    {
        \DB::table('website_settings')->updateOrInsert(
            ['setting_key' => $key],
            ['setting_value' => $value, 'updated_at' => now()]
        );
    }
}