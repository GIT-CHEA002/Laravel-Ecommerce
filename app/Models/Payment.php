<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

class Payment extends Model
{
    //
    public const PENDING = 'pending';
    public const PAID    = 'paid';
    public const FAILED  = 'failed';
    public const EXPIRED = 'expired';
    protected $primaryKey = 'payment_id';
    protected $fillable = [
        'order_id',
        'payment_id',
        'method',
        'provider',
        'amount',
        'currency',
        'status',
        'reference',
        'provider_txn_id',
        'payer',
        'meta',
        'raw_response',
        'expires_at',
        'paid_at'
    ];
    protected function casts()
    {
        return
            [
                'amount' => 'decimal:2',
                'meta' => 'array',
                'raw_response' => 'array',
                'expires_at' => 'datetime',
                'paid_at' => 'datetime'
            ];
    }
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }
    public function isPending(): bool
    {
        return $this->status == self::PENDING;
    }
}
