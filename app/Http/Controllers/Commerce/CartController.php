<?php

namespace App\Http\Controllers\Commerce;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Course;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService) {}

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'item_type' => ['required', 'string', 'in:course,product'],
            'item_id' => ['required', 'integer'],
        ]);

        $item = $validated['item_type'] === 'course'
            ? Course::query()->findOrFail($validated['item_id'])
            : Product::query()->findOrFail($validated['item_id']);

        $cart = $this->cartService->getOrCreateCart($request->user());
        $this->cartService->addItem($cart, $item, $request->user());

        return back()->with('status', 'Item ditambahkan ke keranjang.');
    }

    public function remove(Request $request, CartItem $cartItem): RedirectResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $this->cartService->removeItem($cart, $cartItem);

        return back()->with('status', 'Item dihapus dari keranjang.');
    }
}
