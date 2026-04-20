<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingZone extends Model
{
    protected $fillable = [
        'name',
        'regions',
        'rate',
        'estimated_days',
        'is_active',
        'position',
    ];

    protected $casts = [
        'rate' => 'decimal:2',
        'estimated_days' => 'integer',
        'is_active' => 'boolean',
        'position' => 'integer',
    ];

    public function getRegionsAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function setRegionsAttribute($value)
    {
        $this->attributes['regions'] = is_array($value) ? json_encode($value) : $value;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('position');
    }
}