<?php

namespace App\Services;

use App\Enums\LedgerEntryType;
use App\Models\LedgerEntry;
use App\Models\Order;
use App\Models\Refund;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class LedgerService
{
    public function __construct(private readonly CommissionService $commissionService) {}

    public function recordOrderPaid(Order $order): void
    {
        $order->loadMissing('items');
        $defaultRule = $this->commissionService->defaultRule();
        $availableAt = now()->addDays($defaultRule['hold_days']);

        foreach ($order->items as $item) {
            if ($item->mentor_id !== null && $item->mentor_earnings > 0) {
                LedgerEntry::query()->create([
                    'user_id' => $item->mentor_id,
                    'entry_type' => LedgerEntryType::MentorEarning,
                    'amount' => $item->mentor_earnings,
                    'order_id' => $order->id,
                    'order_item_id' => $item->id,
                    'available_at' => $availableAt,
                    'description' => "Pendapatan mentor dari {$item->item_title} ({$order->order_number})",
                    'metadata' => [
                        'commission_percentage' => $item->commission_percentage,
                        'sale_price' => $item->sale_price,
                    ],
                ]);
            }

            if ($item->platform_share > 0) {
                LedgerEntry::query()->create([
                    'user_id' => null,
                    'entry_type' => LedgerEntryType::PlatformCommission,
                    'amount' => $item->platform_share,
                    'order_id' => $order->id,
                    'order_item_id' => $item->id,
                    'available_at' => now(),
                    'description' => "Komisi platform dari {$item->item_title} ({$order->order_number})",
                ]);
            }
        }
    }

    public function recordRefund(Refund $refund): void
    {
        $order = $refund->order()->with('items')->firstOrFail();

        if ($refund->orderItem !== null) {
            $item = $refund->orderItem;
            $mentorRatio = $item->sale_price > 0 ? ($item->mentor_earnings / $item->sale_price) : 0;
            $mentorDeduction = (int) round($refund->amount * $mentorRatio);
            $platformDeduction = max(0, $refund->amount - $mentorDeduction);

            if ($item->mentor_id !== null && $mentorDeduction > 0) {
                LedgerEntry::query()->create([
                    'user_id' => $item->mentor_id,
                    'entry_type' => LedgerEntryType::Refund,
                    'amount' => -$mentorDeduction,
                    'order_id' => $order->id,
                    'order_item_id' => $item->id,
                    'refund_id' => $refund->id,
                    'available_at' => now(),
                    'description' => "Pengembalian dana item {$item->item_title} ({$order->order_number})",
                    'created_by' => $refund->processed_by,
                ]);
            }

            if ($platformDeduction > 0) {
                LedgerEntry::query()->create([
                    'user_id' => null,
                    'entry_type' => LedgerEntryType::Refund,
                    'amount' => -$platformDeduction,
                    'order_id' => $order->id,
                    'order_item_id' => $item->id,
                    'refund_id' => $refund->id,
                    'available_at' => now(),
                    'description' => "Pengembalian komisi platform ({$order->order_number})",
                    'created_by' => $refund->processed_by,
                ]);
            }

            return;
        }

        $totalOrder = max(1, $order->total);
        foreach ($order->items as $item) {
            $itemShare = ($item->sale_price / $totalOrder) * $refund->amount;
            $mentorRatio = $item->sale_price > 0 ? ($item->mentor_earnings / $item->sale_price) : 0;
            $mentorDeduction = (int) round($itemShare * $mentorRatio);
            $platformDeduction = max(0, (int) round($itemShare) - $mentorDeduction);

            if ($item->mentor_id !== null && $mentorDeduction > 0) {
                LedgerEntry::query()->create([
                    'user_id' => $item->mentor_id,
                    'entry_type' => LedgerEntryType::Refund,
                    'amount' => -$mentorDeduction,
                    'order_id' => $order->id,
                    'order_item_id' => $item->id,
                    'refund_id' => $refund->id,
                    'available_at' => now(),
                    'description' => "Refund pesanan {$order->order_number} ({$item->item_title})",
                    'created_by' => $refund->processed_by,
                ]);
            }

            if ($platformDeduction > 0) {
                LedgerEntry::query()->create([
                    'user_id' => null,
                    'entry_type' => LedgerEntryType::Refund,
                    'amount' => -$platformDeduction,
                    'order_id' => $order->id,
                    'order_item_id' => $item->id,
                    'refund_id' => $refund->id,
                    'available_at' => now(),
                    'description' => "Refund komisi platform ({$order->order_number})",
                    'created_by' => $refund->processed_by,
                ]);
            }
        }
    }

    public function recordAdjustment(User $mentor, int $amount, string $description, User $admin): LedgerEntry
    {
        return LedgerEntry::query()->create([
            'user_id' => $mentor->id,
            'entry_type' => LedgerEntryType::Adjustment,
            'amount' => $amount,
            'available_at' => now(),
            'description' => $description,
            'created_by' => $admin->id,
        ]);
    }

    /**
     * @return array{pending_balance: int, available_balance: int, paid_balance: int}
     */
    public function mentorBalances(User $mentor): array
    {
        $now = now();

        $pendingBalance = (int) LedgerEntry::query()
            ->where('user_id', $mentor->id)
            ->where('entry_type', LedgerEntryType::MentorEarning)
            ->where('available_at', '>', $now)
            ->sum('amount');

        $maturedEarnings = (int) LedgerEntry::query()
            ->where('user_id', $mentor->id)
            ->where('entry_type', LedgerEntryType::MentorEarning)
            ->where(function ($query) use ($now): void {
                $query->whereNull('available_at')
                    ->orWhere('available_at', '<=', $now);
            })
            ->sum('amount');

        $otherMovements = (int) LedgerEntry::query()
            ->where('user_id', $mentor->id)
            ->whereIn('entry_type', [
                LedgerEntryType::Adjustment,
                LedgerEntryType::Refund,
                LedgerEntryType::Reversal,
                LedgerEntryType::Payout,
            ])
            ->sum('amount');

        $paidBalance = (int) abs((int) LedgerEntry::query()
            ->where('user_id', $mentor->id)
            ->where('entry_type', LedgerEntryType::Payout)
            ->sum('amount'));

        return [
            'pending_balance' => max(0, $pendingBalance),
            'available_balance' => $maturedEarnings + $otherMovements,
            'paid_balance' => $paidBalance,
        ];
    }

    public function platformRevenueTotal(): int
    {
        return (int) LedgerEntry::query()
            ->whereNull('user_id')
            ->whereIn('entry_type', [
                LedgerEntryType::PlatformCommission,
                LedgerEntryType::Refund,
                LedgerEntryType::Adjustment,
            ])
            ->sum('amount');
    }

    /**
     * @return Collection<int, LedgerEntry>
     */
    public function mentorLedgerHistory(User $mentor): Collection
    {
        return LedgerEntry::query()
            ->where('user_id', $mentor->id)
            ->with(['order', 'orderItem'])
            ->orderByDesc('id')
            ->get();
    }
}
