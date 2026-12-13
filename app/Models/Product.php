<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;
    protected $primaryKey = 'product_id';
    protected $guarded = [];
    #[Override]
    protected static function booted()
    {
        parent::booted();
        // generate product number
        static::created(function (Product $product) {
            $product->forceFill([
                'product_number' => 'PRO-' . str_pad($product->product_id, 3, '0', STR_PAD_LEFT),
            ])->saveQuietly();
        });
    }
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'categories_id', 'categories_id');
    }

    public function wishedBy()
    {
        return $this->belongsToMany(
            User::class,
            'wishlists',
            'product_id',   // pivot column that points to Product
            'user_id',      // pivot column that points to User
            'product_id',   // Product's primary key
            'user_id'
        )->withTimestamps();
    }
    public function productImages(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'product_id');
    }
    public function primaryImageUrl(): string
    {
        $primary = $this->productImages->firstWhere('is_primary', true);

        if (! $primary && $primary = $this->productImages->first()) {
            $primary->update(['is_primary' => true]);
        }

        return $primary?->image_url ?? 'https://picsum.photos/id/10/400/300';
    }
    public function cartItem()
    {
        return $this->hasMany(CartItem::class, 'product_id', 'product_id');
    }

    public function orderProduct()
    {
        return $this->hasMany(OrderProduct::class, 'product_id', 'product_id');
    }
}
