<?php

namespace App\Http\Controllers\Commerce;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutService $checkoutService,
    ) {}

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'max:50'],
            'terms' => ['accepted'],
        ]);

        $cart = $this->cartService->getOrCreateCart($user);
        $order = $this->checkoutService->createOrderFromCart($user, $cart, $validated['payment_method']);

        return redirect()->route('checkout.pending')->with('order_number', $order->order_number);
    }

    public function showOrder(Order $order): JsonResponse
    {
        Gate::authorize('view', $order);

        $order->load(['items', 'payments', 'refunds']);

        return response()->json([
            'order_number' => $order->order_number,
            'subtotal' => $order->subtotal,
            'discount' => $order->discount,
            'total' => $order->total,
            'order_status' => $order->order_status->value,
            'payment_status' => $order->payment_status->value,
        ]);
    }
}
