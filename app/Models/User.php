<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Override;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */


    public const ADMIN = 1;
    public const CLIENT = 2;
    public const SUPERADMIN = 0;
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'role_id',
        'is_active',
        'avatar',
        'email_verified_at'
    ];

    protected $primaryKey = 'user_id';
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    protected ?array $wishlistIdsCache = null;
    #[Override]
    protected static function booted()
    {
        return parent::booted();
    }
    // getRouteKeyName
    // The relationship of the model (eloquent)
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }
    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class, 'user_id', 'user_id');
    }
    public function defaultAddress()
    {
        return $this->hasOne(UserAddress::class, 'user_id', 'user_id')->where('is_default', true);
    }
    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class, 'user_id', 'user_id');
    }
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'user_id', 'user_id');
    }
    public function wishlist()
    {
        return $this->belongsToMany(
            Product::class,
            'wishlists',
            'user_id',
            'product_id',
            'user_id',
            'product_id'
        )->withTimestamps();
    }

    // Socail Account : added
    public function socialAccount(): HasMany
    {
        return $this->hasMany(SocialAccount::class, 'user_id', 'user_id');
    }

    // self additional methods : check if the current user is admin or not 
    public function isAdmin(): bool
    {
        return $this->role_id === self::ADMIN;
    }
    public function isClient(): bool
    {
        return $this->role_id === self::CLIENT;
    }
    public function isSuperAdmin(): bool
    {
        // the higest priority 
        return $this->role_id === 0;
    }

    // helper
    public function wishListProductId(): array
    {
        return $this->wishlistIdsCache ??= $this->wishlist()->pluck('products.product_id')->all();
    }
    public function hasInWishList(Product $product): bool
    {
        return in_array($product->getKey(), $this->wishListProductId(), true);
    }
}
