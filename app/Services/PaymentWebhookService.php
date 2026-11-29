<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Course;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentWebhookEvent;
use App\Models\Product;
use App\Notifications\PaymentConfirmedNotification;
use Illuminate\Support\Facades\DB;

class PaymentWebhookService
{
    public function __construct(
        private readonly LearningService $learningService,
        private readonly ProductDownloadService $downloadService,
        private readonly LedgerService $ledgerService,
    ) {}

    /**
     * Process a verified payment webhook idempotently.
     *
     * @param  array<string, mixed>  $payload
     */
    public function handleEvent(string $provider, string $eventId, string $eventType, string $reference, array $payload): bool
    {
        return DB::transaction(function () use ($provider, $eventId, $eventType, $reference, $payload): bool {
            $alreadyProcessed = PaymentWebhookEvent::query()
                ->where('provider', $provider)
                ->where('event_id', $eventId)
                ->lockForUpdate()
                ->first();

            if ($alreadyProcessed !== null) {
                return false;
            }

            $webhookEvent = PaymentWebhookEvent::query()->create([
                'provider' => $provider,
                'event_id' => $eventId,
                'event_type' => $eventType,
                'reference' => $reference,
                'payload' => $payload,
            ]);

            $payment = Payment::query()
                ->where('reference', $reference)
                ->lockForUpdate()
                ->first();

            if ($payment !== null) {
                /** @var Order $order */
                $order = Order::query()
                    ->where('id', $payment->order_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($eventType === 'payment.paid' && $payment->status !== PaymentStatus::Paid) {
                    $paidAt = now();
                    $payment->update([
                        'status' => PaymentStatus::Paid,
                        'paid_at' => $paidAt,
                    ]);

                    $order->update([
                        'order_status' => OrderStatus::Paid,
                        'payment_status' => PaymentStatus::Paid,
                        'paid_at' => $paidAt,
                    ]);

                    $this->grantAccessForOrder($order);
                    $this->ledgerService->recordOrderPaid($order);
                    $order->user?->notify(new PaymentConfirmedNotification($order));
                } elseif (in_array($eventType, ['payment.failed', 'payment.expired'], true)
                    && $payment->status === PaymentStatus::Pending) {
                    $newStatus = $eventType === 'payment.expired' ? PaymentStatus::Expired : PaymentStatus::Failed;

                    $payment->update(['status' => $newStatus]);
                    $order->update([
                        'order_status' => $eventType === 'payment.expired' ? OrderStatus::Expired : OrderStatus::Failed,
                        'payment_status' => $newStatus,
                    ]);
                }
            }

            $webhookEvent->update(['processed_at' => now()]);

            return true;
        });
    }

    private function grantAccessForOrder(Order $order): void
    {
        $order->load(['user', 'items.purchasable']);
        $buyer = $order->user;

        foreach ($order->items as $item) {
            $purchasable = $item->purchasable;

            if ($purchasable instanceof Course) {
                $this->learningService->enrollUser($buyer, $purchasable, orderId: $order->id);
            } elseif ($purchasable instanceof Product) {
                $this->downloadService->grantEntitlement($buyer, $purchasable, orderId: $order->id);
            }
        }
    }
}
