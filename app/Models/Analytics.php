<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Analytics extends Model
{
    use HasFactory;

    protected $fillable = [
        'date', 'page_views', 'unique_visitors', 'sessions',
        'bounce_rate', 'avg_session_duration', 'new_users',
        'orders_count', 'revenue'
    ];

    protected $casts = [
        'date' => 'date',
        'revenue' => 'decimal:2',
        'avg_session_duration' => 'decimal:2',
    ];

    public static function recordToday($data = [])
    {
        $today = today();

        return static::updateOrCreate(
            ['date' => $today],
            array_merge([
                'page_views' => 0,
                'unique_visitors' => 0,
                'sessions' => 0,
                'bounce_rate' => 0,
                'avg_session_duration' => 0,
                'new_users' => 0,
                'orders_count' => 0,
                'revenue' => 0,
            ], $data)
        );
    }
}
