<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = ['product_id', 'customer_name', 'customer_email', 'rating', 'comment', 'is_visible'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}