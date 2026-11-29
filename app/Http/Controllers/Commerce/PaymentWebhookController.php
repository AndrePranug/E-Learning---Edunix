<?php

namespace App\Http\Controllers\Commerce;

use App\Contracts\PaymentGatewayInterface;
use App\Http\Controllers\Controller;
use App\Services\PaymentWebhookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __construct(
        private readonly PaymentGatewayInterface $gateway,
        private readonly PaymentWebhookService $webhookService,
    ) {}

    public function handle(Request $request): JsonResponse
    {
        if (! $this->gateway->verifyWebhookSignature($request)) {
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $validated = $request->validate([
            'event_id' => ['required', 'string', 'max:150'],
            'event_type' => ['required', 'string', 'max:80'],
            'reference' => ['required', 'string', 'max:120'],
        ]);

        $processed = $this->webhookService->handleEvent(
            provider: $this->gateway->providerName(),
            eventId: $validated['event_id'],
            eventType: $validated['event_type'],
            reference: $validated['reference'],
            payload: $request->all(),
        );

        return response()->json([
            'status' => $processed ? 'processed' : 'duplicate_ignored',
        ]);
    }
}
