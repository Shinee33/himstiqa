<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'sku',
        'name',
        'slug',
        'tagline',
        'description',
        'specs',
        'price',
        'compare_at_price',
        'stock',
        'image_url',
        'video_url',
        'badge',
        'is_featured',
        'is_active',
        'is_preorder',
        'preorder_note',
        'preorder_deadline',
        'estimated_delivery',
    ];

    protected function casts(): array
    {
        return [
            'specs' => 'array',
            'price' => 'integer',
            'compare_at_price' => 'integer',
            'stock' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'is_preorder' => 'boolean',
            'preorder_deadline' => 'date',
        ];
    }

    public function costs(): HasMany
    {
        return $this->hasMany(ProductCost::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function formattedPrice(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    public function formattedCompareAtPrice(): ?string
    {
        if (! $this->compare_at_price) {
            return null;
        }

        return 'Rp '.number_format($this->compare_at_price, 0, ',', '.');
    }
}
