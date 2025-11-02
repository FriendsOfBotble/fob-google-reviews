<?php

namespace FriendsOfBotble\GoogleReviews\Models;

use Botble\Base\Models\BaseModel;
use Botble\Ecommerce\Models\Product;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GoogleReview extends BaseModel
{
    protected $table = 'google_reviews';

    protected $fillable = [
        'product_id',
        'is_enabled',
        'custom_place_id',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
