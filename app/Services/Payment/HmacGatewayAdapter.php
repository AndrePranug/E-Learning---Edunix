<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HmacGatewayAdapter implements PaymentGatewayInterface
{
    public function providerName(): string
    {
        return 'edunix_gateway';
    }

    /**
     * @return array{reference: string, payment_url: string|null, payload: array<string, mixed>}
     */
    public function initiatePayment(Order $order): array
    {
        $reference = 'PAY-'.Str::upper(Str::random(12));

        return [
            'reference' => $reference,
            'payment_url' => null,
            'payload' => [
                'order_number' => $order->order_number,
                'amount' => $order->total,
                'currency' => 'IDR',
            ],
        ];
    }

    public function verifyWebhookSignature(Request $request): bool
    {
        $secret = (string) config('services.payment_gateway.webhook_secret', 'edunix-webhook-secret');
        $signature = (string) $request->header('X-Webhook-Signature', '');

        if ($secret === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $request->getContent(), $secret);

        return hash_equals($expected, $signature);
    }
}
