<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'avatar', 'content', 'rating', 'location', 'is_featured', 'status', 'image'];

    protected $casts = [
        'is_featured' => 'boolean',
        'status' => 'boolean',
    ];

    public function scopeVisible($query)
    {
        $column = Schema::hasColumn('testimonials', 'is_visible') ? 'is_visible' : 'status';
        return $query->where($column, 1);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
