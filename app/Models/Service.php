<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'user_id',
        'category',
        'title',
        'description',
        'price',
        'location',
        'availability',
        'status',
    ];

    // Service belongs to a provider
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Service can have multiple customer reviews
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
