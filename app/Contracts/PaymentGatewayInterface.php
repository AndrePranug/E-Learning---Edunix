<?php

namespace App\Contracts;

use App\Models\Order;
use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    public function providerName(): string;

    /**
     * @return array{reference: string, payment_url: string|null, payload: array<string, mixed>}
     */
    public function initiatePayment(Order $order): array;

    public function verifyWebhookSignature(Request $request): bool;
}
