<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable([
    'order_id',
    'purchasable_type',
    'purchasable_id',
    'item_title',
    'mentor_id',
    'original_price',
    'discount_amount',
    'sale_price',
    'commission_percentage',
    'mentor_earnings',
    'platform_share',
])]
class OrderItem extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'original_price' => 'integer',
            'discount_amount' => 'integer',
            'sale_price' => 'integer',
            'commission_percentage' => 'integer',
            'mentor_earnings' => 'integer',
            'platform_share' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function purchasable(): MorphTo
    {
        return $this->morphTo();
    }
}
