<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PayoutRequest;
use App\Services\PayoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PayoutController extends Controller
{
    public function __construct(private readonly PayoutService $payoutService) {}

    public function approve(Request $request, PayoutRequest $payout): RedirectResponse
    {
        Gate::authorize('manage', $payout);

        $admin = $request->user();
        abort_if($admin === null, 401);

        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->payoutService->approve($payout, $admin, $validated['admin_note'] ?? null);

        return back()->with('status', 'Pengajuan payout disetujui.');
    }

    public function reject(Request $request, PayoutRequest $payout): RedirectResponse
    {
        Gate::authorize('manage', $payout);

        $admin = $request->user();
        abort_if($admin === null, 401);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $this->payoutService->reject($payout, $admin, $validated['rejection_reason']);

        return back()->with('status', 'Pengajuan payout ditolak.');
    }

    public function markPaid(Request $request, PayoutRequest $payout): RedirectResponse
    {
        Gate::authorize('manage', $payout);

        $admin = $request->user();
        abort_if($admin === null, 401);

        $validated = $request->validate([
            'transfer_reference' => ['required', 'string', 'max:120'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->payoutService->markPaid(
            payout: $payout,
            admin: $admin,
            transferReference: $validated['transfer_reference'],
            note: $validated['admin_note'] ?? null,
        );

        return back()->with('status', 'Payout ditandai telah dibayar.');
    }
}
