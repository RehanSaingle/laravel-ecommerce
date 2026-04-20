<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'long_description',
        'price', 'compare_price', 'discount_percentage', 'image', 'stock',
        'status', 'colors', 'sizes', 'sku', 'weight', 'length', 'width', 'height',
        'meta_title', 'meta_description', 'meta_keywords', 'is_featured',
        'is_bestseller', 'view_count', 'allow_backorder', 'brand',
    ];

    protected $casts = [
        'colors' => 'array',
        'sizes' => 'array',
        'is_featured' => 'boolean',
        'is_bestseller' => 'boolean',
        'allow_backorder' => 'boolean',
        'view_count' => 'integer',
    ];

    protected $appends = ['formatted_price', 'discounted_price', 'is_in_stock'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_visible', true);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function getAverageRatingAttribute()
    {
        if (array_key_exists('average_rating', $this->attributes)) {
            return (float) $this->attributes['average_rating'];
        }

        return $this->reviews()->avg('rating') ?? 0;
    }

    public function getReviewsCountAttribute()
    {
        if (array_key_exists('reviews_count', $this->attributes)) {
            return (int) $this->attributes['reviews_count'];
        }

        return $this->reviews()->count();
    }

    public function getFormattedPriceAttribute()
    {
        return formatCurrency($this->price);
    }

    public function getDiscountedPriceAttribute()
    {
        if ($this->discount_percentage > 0) {
            return formatCurrency($this->price - ($this->price * $this->discount_percentage / 100));
        }

        return $this->formatted_price;
    }

    public function getIsInStockAttribute()
    {
        return $this->stock > 0 || $this->allow_backorder;
    }

    public function incrementViewCount(): void
    {
        if (Schema::hasColumn($this->getTable(), 'view_count')) {
            $this->increment('view_count');
        }
    }

    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->where('status', 'active')
                ->orWhere('status', 1)
                ->orWhere('status', '1');
        });
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeBestsellers($query)
    {
        return $query->where('is_bestseller', true);
    }

    public function scopeInStock($query)
    {
        return $query->where(function ($q) {
            $q->where('stock', '>', 0)->orWhere('allow_backorder', true);
        });
    }

    public function getSeoTitleAttribute()
    {
        return $this->meta_title ?: $this->name.' | Luxe Essence';
    }

    public function getSeoDescriptionAttribute()
    {
        if ($this->meta_description) {
            return $this->meta_description;
        }

        return Str::limit(strip_tags($this->long_description ?: $this->description), 160);
    }
}
