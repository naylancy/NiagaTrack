<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'sku',
        'name',
        'unit',
        'retail_price',
        'wholesale_price',
        'wholesale_min_qty',
        'stock',
        'min_stock_alert',
    ];

    protected function casts(): array
    {
        return [
            'retail_price' => 'decimal:2',
            'wholesale_price' => 'decimal:2',
            'wholesale_min_qty' => 'integer',
            'stock' => 'integer',
            'min_stock_alert' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function transactionDetails(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock_alert && $this->stock > 0;
    }

    public function isOutOfStock(): bool
    {
        return $this->stock <= 0;
    }

    /**
     * Determine price and price type based on quantity.
     *
     * @return array{price: float, type: string}
     */
    public function getPriceForQty(int $qty): array
    {
        if ($this->wholesale_min_qty > 0 && $qty >= $this->wholesale_min_qty) {
            return [
                'price' => (float) $this->wholesale_price,
                'type' => 'wholesale',
            ];
        }

        return [
            'price' => (float) $this->retail_price,
            'type' => 'retail',
        ];
    }
}
