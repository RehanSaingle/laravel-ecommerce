<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Integration extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'icon', 'description', 'settings', 'is_active'];

    protected $casts = [
        'settings' => 'array',
        'is_active' => 'boolean',
    ];

    public function updateSettings($settings)
    {
        $this->settings = array_merge($this->settings ?? [], $settings);
        return $this->save();
    }

    public function getSetting($key, $default = null)
    {
        return $this->settings[$key] ?? $default;
    }
}
