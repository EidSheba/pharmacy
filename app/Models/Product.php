<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'brand',
        'category_id',
        'price',
        'original_price',
        'discount',
        'description',
        'ingredients',
        'how_to_use',
        'stock',
        'sku',
        'featured',
        'active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'discount' => 'integer',
        'stock' => 'integer',
        'featured' => 'boolean',
        'active' => 'boolean',
    ];

    protected $appends = ['primary_image', 'avg_rating'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true)->orderBy('sort_order');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('active', true);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function wishlistItems()
    {
        return $this->hasMany(WishlistItem::class);
    }

    public function getPrimaryImageAttribute(): ?string
    {
        if ($this->relationLoaded('images')) {
            $primary = $this->images->firstWhere('is_primary', true) ?? $this->images->first();
            return $primary?->path;
        }
        if ($this->relationLoaded('primaryImage')) {
            return $this->getRelation('primaryImage')?->path;
        }
        $primary = $this->images()->where('is_primary', true)->first();
        return $primary?->path ?? $this->images()->value('path');
    }

    public function getAvgRatingAttribute(): float
    {
        // Use pre-loaded withAvg value when available (avoids N+1)
        if (array_key_exists('reviews_avg_rating', $this->attributes)) {
            return round((float) ($this->attributes['reviews_avg_rating'] ?? 0), 1);
        }
        if ($this->relationLoaded('reviews')) {
            return round((float) ($this->reviews->avg('rating') ?? 0), 1);
        }
        return round((float) ($this->reviews()->where('active', true)->avg('rating') ?? 0), 1);
    }
}
