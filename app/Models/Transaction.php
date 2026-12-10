<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'user_id',
        'courier_id',
        'customer_name',
        'customer_phone',
        'shipping_address',
        'shipping_method_id',
        'shipping_cost',
        'tracking_number',
        'current_lat',
        'current_lng',
        'last_location_updated_at',
        'subtotal',
        'discount',
        'grand_total',
        'paid_amount',
        'payment_method',
        'payment_status',
        'order_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'shipping_cost' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'current_lat' => 'decimal:8',
            'current_lng' => 'decimal:8',
            'last_location_updated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    public function shippingMethod(): BelongsTo
    {
        return $this->belongsTo(ShippingMethod::class, 'shipping_method_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function trackings(): HasMany
    {
        return $this->hasMany(OrderTracking::class)->orderBy('created_at', 'asc');
    }

    public function latestTracking(): HasMany
    {
        return $this->hasMany(OrderTracking::class)->latest('created_at');
    }

    /**
     * Get dynamic Delivery Order (Surat Jalan) number: SJ-YYYYMMDD-XXXX
     */
    public function getDeliveryOrderNumberAttribute(): string
    {
        if (str_starts_with($this->invoice_number, 'INV-')) {
            return 'SJ-'.substr($this->invoice_number, 4);
        }

        return 'SJ-'.$this->invoice_number;
    }

    /**
     * Calculate remaining unpaid amount.
     */
    public function getRemainingAmountAttribute(): float
    {
        $remaining = (float) $this->grand_total - (float) $this->paid_amount;

        return max(0, $remaining);
    }
}
