<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingRule extends Model
{
    protected $fillable = [
        'name',
        'condition_type',
        'operator',
        'condition_value',
        'action_type',
        'action_value',
        'is_active',
        'priority',
    ];

    protected $casts = [
        'condition_value' => 'decimal:2',
        'action_value' => 'decimal:2',
        'is_active' => 'boolean',
        'priority' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('priority', 'desc');
    }

    public function applies($cartTotal, $weight = 0, $quantity = 0)
    {
        $conditionMet = false;

        switch ($this->condition_type) {
            case 'order_total':
                switch ($this->operator) {
                    case 'greater_than':
                        $conditionMet = $cartTotal > $this->condition_value;
                        break;
                    case 'less_than':
                        $conditionMet = $cartTotal < $this->condition_value;
                        break;
                    case 'equals':
                        $conditionMet = $cartTotal == $this->condition_value;
                        break;
                }
                break;
            case 'weight':
                $conditionMet = $weight > $this->condition_value;
                break;
            case 'quantity':
                $conditionMet = $quantity > $this->condition_value;
                break;
        }

        return $conditionMet;
    }

    public function calculateRate($baseRate)
    {
        switch ($this->action_type) {
            case 'free_shipping':
                return 0;
            case 'fixed_rate':
                return $this->action_value;
            case 'percentage_discount':
                return $baseRate * (1 - $this->action_value / 100);
            default:
                return $baseRate;
        }
    }
}