<?php

namespace App\Services;

use App\Enums\ListingStatus;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Course;
use App\Models\Product;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function __construct(
        private readonly LearningService $learningService,
        private readonly ProductDownloadService $downloadService,
    ) {}

    public function getOrCreateCart(?User $user, ?string $sessionId = null): Cart
    {
        if ($user !== null) {
            return Cart::query()->firstOrCreate(['user_id' => $user->id]);
        }

        return Cart::query()->firstOrCreate(['session_id' => $sessionId ?: session()->getId()]);
    }

    /**
     * @throws ValidationException
     */
    public function addItem(Cart $cart, Course|Product $item, ?User $user = null): CartItem
    {
        if ($item->status !== ListingStatus::Published || $item->published_at === null) {
            throw ValidationException::withMessages([
                'item' => 'Item ini belum tersedia untuk dibeli.',
            ]);
        }

        if ($user !== null) {
            if ($item instanceof Course && $this->learningService->activeEnrollment($user, $item) !== null) {
                throw ValidationException::withMessages([
                    'item' => 'Anda sudah terdaftar pada kelas ini.',
                ]);
            }

            if ($item instanceof Product && $this->downloadService->activeEntitlement($user, $item) !== null) {
                throw ValidationException::withMessages([
                    'item' => 'Anda sudah memiliki akses ke produk digital ini.',
                ]);
            }
        }

        return CartItem::query()->firstOrCreate([
            'cart_id' => $cart->id,
            'purchasable_type' => $item->getMorphClass(),
            'purchasable_id' => $item->id,
        ]);
    }

    public function removeItem(Cart $cart, CartItem $cartItem): void
    {
        if ($cartItem->cart_id === $cart->id) {
            $cartItem->delete();
        }
    }

    /**
     * Calculate cart totals strictly from server-side database prices.
     *
     * @return array{subtotal: int, discount: int, total: int, items: array<int, array<string, mixed>>}
     */
    public function summarize(Cart $cart): array
    {
        $cart->load('items.purchasable');

        $subtotal = 0;
        $discount = 0;
        $total = 0;
        $items = [];

        foreach ($cart->items as $cartItem) {
            $purchasable = $cartItem->purchasable;
            if (! ($purchasable instanceof Course || $purchasable instanceof Product)) {
                continue;
            }

            $originalPrice = $purchasable->price;
            $salePrice = $purchasable->effectivePrice();
            $itemDiscount = max(0, $originalPrice - $salePrice);

            $subtotal += $originalPrice;
            $discount += $itemDiscount;
            $total += $salePrice;

            $items[] = [
                'cart_item_id' => $cartItem->id,
                'type' => $purchasable instanceof Course ? 'course' : 'product',
                'id' => $purchasable->id,
                'title' => $purchasable->title,
                'original_price' => $originalPrice,
                'discount_amount' => $itemDiscount,
                'sale_price' => $salePrice,
            ];
        }

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
            'items' => $items,
        ];
    }
}
