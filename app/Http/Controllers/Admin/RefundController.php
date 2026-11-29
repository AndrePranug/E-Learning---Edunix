<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\RefundService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RefundController extends Controller
{
    public function __construct(private readonly RefundService $refundService) {}

    public function store(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('refund', $order);

        $admin = $request->user();
        abort_if($admin === null, 401);

        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:2000'],
            'order_item_id' => ['nullable', 'integer', 'exists:order_items,id'],
            'revoke_access' => ['sometimes', 'boolean'],
        ]);

        $orderItem = null;
        if (! empty($validated['order_item_id'])) {
            $orderItem = OrderItem::query()
                ->where('order_id', $order->id)
                ->findOrFail($validated['order_item_id']);
        }

        $this->refundService->processRefund(
            order: $order,
            admin: $admin,
            amount: (int) $validated['amount'],
            reason: $validated['reason'],
            orderItem: $orderItem,
            revokeAccess: (bool) ($validated['revoke_access'] ?? true),
        );

        return back()->with('status', 'Refund berhasil diproses.');
    }
}
