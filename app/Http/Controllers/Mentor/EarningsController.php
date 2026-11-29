<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Services\LedgerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EarningsController extends Controller
{
    public function __construct(private readonly LedgerService $ledgerService) {}

    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_if($user === null || (! $user->isMentor() && ! $user->isAdmin()), 403);

        return response()->json([
            'balances' => $this->ledgerService->mentorBalances($user),
            'ledger' => $this->ledgerService->mentorLedgerHistory($user)->map(fn ($entry): array => [
                'id' => $entry->id,
                'entry_type' => $entry->entry_type->value,
                'amount' => $entry->amount,
                'description' => $entry->description,
                'available_at' => $entry->available_at?->toIso8601String(),
                'order_number' => $entry->order?->order_number,
            ])->all(),
        ]);
    }
}
