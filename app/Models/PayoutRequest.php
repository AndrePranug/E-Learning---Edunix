<?php

namespace App\Models;

use App\Enums\PayoutStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'payout_number',
    'mentor_id',
    'amount',
    'bank_name',
    'account_holder',
    'account_number',
    'status',
    'requested_at',
    'reviewed_by',
    'reviewed_at',
    'rejection_reason',
    'transfer_reference',
    'paid_at',
    'admin_note',
])]
#[Hidden(['account_number'])]
class PayoutRequest extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'account_number' => 'encrypted',
            'status' => PayoutStatus::class,
            'requested_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function maskedAccountNumber(): string
    {
        $number = (string) $this->account_number;
        $length = strlen($number);

        if ($length <= 4) {
            return str_repeat('*', $length);
        }

        return str_repeat('*', $length - 4).substr($number, -4);
    }
}
