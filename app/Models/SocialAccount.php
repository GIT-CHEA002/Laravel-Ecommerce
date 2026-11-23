<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialAccount extends Model
{
    //
    protected $primaryKey = 'social_account_id';
    protected $fillable = [
        'user_id',
        'provider',
        'provider_id',
        'email',
        'avatar'
    ];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
