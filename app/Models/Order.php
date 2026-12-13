<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;
    protected $primaryKey = 'order_id';

    protected $fillable = [
        'user_id',
        'order_number',
        'subtotal',
        'discount_amount',
        'shipping_fee',
        'tax_amount',
        'total_amount',
        'currency',
        'status',
        'payment_methods',
        'payment_status',
        'payment_reference',
        'shipping_name',
        'shipping_phone',
        'shipping_address',
        'shipping_note',
        'paid_at',
        'shipping_at',
        'delivered_at',
        'cancelled_at',
    ];

    // use property when laravel old version : version

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'shipping_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }
    #[Override]

    protected static function booted(): void
    {
        parent::booted();
        // when create the order-number : ORD + order_id 
        static::created(function (Order $order) {
            $order->forceFill([
                'order_number' => 'ORD-' . str_pad($order->order_id, 3, '0', STR_PAD_LEFT),
            ])->saveQuietly();
        });
        // 
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    public function orderProduct(): HasMany
    {
        return $this->hasMany(OrderProduct::class, 'order_id', 'order_id');
    }
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'order_id', 'order_id');
    }
    public function calculateSubTotal(): float
    {
        $subtotal = $this->orderProduct()->sum('line_total');
        return round((float) $subtotal, 2); // use 2 precision only 
    }
    public function calculateTotalAmount(): float
    {
        $subtotal = (float) $this->subtotal;
        $dicount_amount = (float) $this->discount_amount;
        $shipping_fee = (float) $this->shipping_fee;
        $tax_amount = (float) $this->tax_amount;

        $totalAmount = $subtotal + $shipping_fee + $tax_amount - $dicount_amount;
        return round((float) $totalAmount, 2);
    }
    public  function reCalculateTotalAmount(): void
    {
        $this->subtotal = $this->calculateSubTotal();
        $this->total_amount = $this->calculateTotalAmount();
        $this->saveQuietly();
    }
    public static function thisMonthRevenue(): float
    {
        return round((float) static::where('created_at', '>=', now()->startOfMonth())
            ->sum('total_amount'), 2);
    }
    public static function lastMonthRevenue(): float
    {
        return round((float) static::whereBetween('created_at', [
            now()->subMonthNoOverflow()->startOfMonth(),
            now()->subMonthNoOverflow()->endOfMonth(),
        ])->sum('total_amount'), 2);
    }
    public static function monthBeforeLastRevenue(): float
    {
        return round((float) static::whereBetween('created_at', [
            now()->subMonthsNoOverflow(2)->startOfMonth(),
            now()->subMonthsNoOverflow(2)->endOfMonth(),
        ])->sum('total_amount'), 2);
    }
    
}
