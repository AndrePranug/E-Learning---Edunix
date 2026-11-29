<?php

namespace App\Enums;

enum LedgerEntryType: string
{
    case Sale = 'sale';
    case MentorEarning = 'mentor_earning';
    case PlatformCommission = 'platform_commission';
    case Refund = 'refund';
    case Adjustment = 'adjustment';
    case Payout = 'payout';
    case Reversal = 'reversal';
}
