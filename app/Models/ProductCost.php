<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductCost extends Model
{
    protected $fillable = [
        'product_id',
        'label',
        'cost_items',
        'margin_percent',
        'base_cost',
        'suggested_price',
    ];

    protected function casts(): array
    {
        return [
            'cost_items'      => 'array',
            'margin_percent'  => 'float',
            'base_cost'       => 'integer',
            'suggested_price' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calculate suggested selling price from base cost and margin %.
     * Formula: price = base_cost / (1 - margin/100)
     */
    public static function computePrice(int $baseCost, float $margin): int
    {
        if ($margin >= 100) {
            return $baseCost * 10;
        }

        return (int) ceil($baseCost / (1 - $margin / 100));
    }

    /**
     * Sum all cost_items amounts.
     */
    public static function sumCostItems(array $items): int
    {
        return (int) collect($items)->sum(fn ($item) => (int) ($item['amount'] ?? 0));
    }
}
