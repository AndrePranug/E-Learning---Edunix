<?php

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;
use App\Enums\ListingStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Cart;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(
        private readonly PaymentGatewayInterface $gateway,
        private readonly CommissionService $commissionService,
    ) {}

    /**
     * Create an order and payment record from the user's cart using server-side pricing.
     *
     * @throws ValidationException
     */
    public function createOrderFromCart(User $user, Cart $cart, string $paymentMethod = 'bank_transfer'): Order
    {
        $cart->load('items.purchasable');

        if ($cart->items->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Keranjang belanja masih kosong.',
            ]);
        }

        return DB::transaction(function () use ($user, $cart, $paymentMethod): Order {
            $subtotal = 0;
            $discount = 0;
            $total = 0;
            $preparedItems = [];

            foreach ($cart->items as $cartItem) {
                $purchasable = $cartItem->purchasable;
                if (! ($purchasable instanceof Course || $purchasable instanceof Product)) {
                    continue;
                }

                if ($purchasable->status !== ListingStatus::Published) {
                    throw ValidationException::withMessages([
                        'cart' => "Item '{$purchasable->title}' tidak lagi tersedia.",
                    ]);
                }

                $originalPrice = $purchasable->price;
                $salePrice = $purchasable->effectivePrice();
                $itemDiscount = max(0, $originalPrice - $salePrice);

                $rule = $this->commissionService->resolveRuleForItem($purchasable);
                $mentorPercent = $rule['mentor_percentage'];
                $split = $this->commissionService->calculateSplit($salePrice, $mentorPercent);
                $mentorEarnings = $split['mentor_earnings'];
                $platformShare = $split['platform_share'];

                $subtotal += $originalPrice;
                $discount += $itemDiscount;
                $total += $salePrice;

                $preparedItems[] = [
                    'purchasable_type' => $purchasable->getMorphClass(),
                    'purchasable_id' => $purchasable->id,
                    'item_title' => $purchasable->title,
                    'mentor_id' => $purchasable->mentor_id,
                    'original_price' => $originalPrice,
                    'discount_amount' => $itemDiscount,
                    'sale_price' => $salePrice,
                    'commission_percentage' => $mentorPercent,
                    'mentor_earnings' => $mentorEarnings,
                    'platform_share' => $platformShare,
                ];
            }

            if ($preparedItems === []) {
                throw ValidationException::withMessages([
                    'cart' => 'Tidak ada item valid di dalam keranjang.',
                ]);
            }

            $order = Order::query()->create([
                'order_number' => 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                'user_id' => $user->id,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'order_status' => OrderStatus::AwaitingPayment,
                'payment_status' => PaymentStatus::Pending,
                'payment_method' => $paymentMethod,
                'terms_accepted_at' => now(),
            ]);

            foreach ($preparedItems as $itemData) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    ...$itemData,
                ]);
            }

            $initiated = $this->gateway->initiatePayment($order);

            Payment::query()->create([
                'order_id' => $order->id,
                'provider' => $this->gateway->providerName(),
                'reference' => $initiated['reference'],
                'amount' => $order->total,
                'status' => PaymentStatus::Pending,
                'payload' => $initiated['payload'],
            ]);

            $order->update([
                'payment_reference' => $initiated['reference'],
            ]);

            $cart->items()->delete();

            return $order->fresh(['items', 'payments']);
        });
    }
}
