<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Translation extends Model
{
    use HasFactory;

    protected $fillable = ['group', 'key', 'value', 'language_id'];

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public static function getTranslation($key, $group = 'general', $languageId = null)
    {
        $languageId = $languageId ?? Language::getDefaultLanguage()?->id;

        if (!$languageId) {
            return $key;
        }

        $translation = static::where('group', $group)
            ->where('key', $key)
            ->where('language_id', $languageId)
            ->first();

        return $translation?->value ?? $key;
    }
}
