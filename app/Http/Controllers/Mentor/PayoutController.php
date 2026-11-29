<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\PayoutRequest;
use App\Services\PayoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PayoutController extends Controller
{
    public function __construct(private readonly PayoutService $payoutService) {}

    public function index(Request $request): JsonResponse
    {
        $mentor = $request->user();
        abort_if($mentor === null || (! $mentor->isMentor() && ! $mentor->isAdmin()), 403);

        $payouts = PayoutRequest::query()
            ->where('mentor_id', $mentor->id)
            ->orderByDesc('id')
            ->get()
            ->map(fn (PayoutRequest $payout): array => [
                'id' => $payout->id,
                'payout_number' => $payout->payout_number,
                'amount' => $payout->amount,
                'bank_name' => $payout->bank_name,
                'account_holder' => $payout->account_holder,
                'masked_account_number' => $payout->maskedAccountNumber(),
                'status' => $payout->status->value,
                'transfer_reference' => $payout->transfer_reference,
                'requested_at' => $payout->requested_at?->toIso8601String(),
                'paid_at' => $payout->paid_at?->toIso8601String(),
            ]);

        return response()->json(['payouts' => $payouts]);
    }

    public function store(Request $request): RedirectResponse
    {
        $mentor = $request->user();
        abort_if($mentor === null, 401);
        Gate::authorize('create', PayoutRequest::class);

        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:10000'],
            'bank_name' => ['required', 'string', 'max:100'],
            'account_holder' => ['required', 'string', 'max:150'],
            'account_number' => ['required', 'string', 'max:50'],
        ]);

        $this->payoutService->requestPayout(
            mentor: $mentor,
            amount: (int) $validated['amount'],
            bankName: $validated['bank_name'],
            accountHolder: $validated['account_holder'],
            accountNumber: $validated['account_number'],
        );

        return back()->with('status', 'Pengajuan payout berhasil dikirim.');
    }
}
