<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\RefundType;
use App\Models\Course;
use App\Models\DownloadEntitlement;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Refund;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RefundService
{
    public function __construct(private readonly LedgerService $ledgerService) {}

    /**
     * @throws ValidationException
     */
    public function processRefund(
        Order $order,
        User $admin,
        int $amount,
        string $reason,
        ?OrderItem $orderItem = null,
        bool $revokeAccess = true,
    ): Refund {
        if (! in_array($order->payment_status, [PaymentStatus::Paid, PaymentStatus::PartiallyRefunded], true)) {
            throw ValidationException::withMessages([
                'order' => 'Hanya pesanan yang sudah dibayar yang dapat direfund.',
            ]);
        }

        $alreadyRefunded = (int) $order->refunds()->sum('amount');
        $remainingRefundable = max(0, $order->total - $alreadyRefunded);

        if ($amount <= 0 || $amount > $remainingRefundable) {
            throw ValidationException::withMessages([
                'amount' => 'Jumlah refund melebihi sisa nilai transaksi yang dapat direfund.',
            ]);
        }

        return DB::transaction(function () use ($order, $admin, $amount, $reason, $orderItem, $revokeAccess, $alreadyRefunded): Refund {
            $isFullRefund = ($alreadyRefunded + $amount) >= $order->total && $orderItem === null;
            $type = $isFullRefund ? RefundType::Full : RefundType::Partial;

            $payment = $order->payments()->where('status', PaymentStatus::Paid)->first();

            $refund = Refund::query()->create([
                'order_id' => $order->id,
                'payment_id' => $payment?->id,
                'order_item_id' => $orderItem?->id,
                'processed_by' => $admin->id,
                'amount' => $amount,
                'type' => $type,
                'reason' => $reason,
                'revoke_access' => $revokeAccess,
                'refunded_at' => now(),
            ]);

            $newPaymentStatus = $isFullRefund ? PaymentStatus::Refunded : PaymentStatus::PartiallyRefunded;
            $newOrderStatus = $isFullRefund ? OrderStatus::Refunded : OrderStatus::PartiallyRefunded;

            $order->update([
                'order_status' => $newOrderStatus,
                'payment_status' => $newPaymentStatus,
            ]);

            $payment?->update(['status' => $newPaymentStatus]);

            if ($revokeAccess) {
                $this->revokeAccess($order, $orderItem);
            }

            $this->ledgerService->recordRefund($refund);

            return $refund;
        });
    }

    private function revokeAccess(Order $order, ?OrderItem $orderItem): void
    {
        $items = $orderItem !== null ? collect([$orderItem]) : $order->items()->with('purchasable')->get();

        foreach ($items as $item) {
            if ($item->purchasable_type === (new Course)->getMorphClass()) {
                Enrollment::query()
                    ->where('user_id', $order->user_id)
                    ->where('course_id', $item->purchasable_id)
                    ->update(['status' => EnrollmentStatus::Revoked]);
            } elseif ($item->purchasable_type === (new Product)->getMorphClass()) {
                DownloadEntitlement::query()
                    ->where('user_id', $order->user_id)
                    ->where('product_id', $item->purchasable_id)
                    ->update(['status' => EnrollmentStatus::Revoked]);
            }
        }
    }
}
