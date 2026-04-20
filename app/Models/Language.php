<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'native_name', 'flag', 'is_default', 'is_active', 'sort_order'
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function translations()
    {
        return $this->hasMany(Translation::class);
    }

    public static function getActiveLanguages()
    {
        return static::where('is_active', true)->orderBy('sort_order')->get();
    }

    public static function getDefaultLanguage()
    {
        return static::where('is_default', true)->first() ?? static::first();
    }
}
