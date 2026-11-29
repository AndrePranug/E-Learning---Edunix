<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PayoutRequest;
use App\Models\Product;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Refund;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportService
{
    /**
     * @return array{start: Carbon|null, end: Carbon|null}
     */
    private function parseRange(?string $startDate, ?string $endDate): array
    {
        return [
            'start' => $startDate ? Carbon::parse($startDate)->startOfDay() : null,
            'end' => $endDate ? Carbon::parse($endDate)->endOfDay() : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function salesReport(?string $startDate = null, ?string $endDate = null): array
    {
        $range = $this->parseRange($startDate, $endDate);

        $orders = Order::query()
            ->where('order_status', OrderStatus::Paid)
            ->when($range['start'], fn (Builder $q, Carbon $start) => $q->where('paid_at', '>=', $start))
            ->when($range['end'], fn (Builder $q, Carbon $end) => $q->where('paid_at', '<=', $end))
            ->with(['user', 'items'])
            ->orderByDesc('paid_at')
            ->get();

        return [
            'total_orders' => $orders->count(),
            'gross_sales' => (int) $orders->sum('subtotal'),
            'total_discount' => (int) $orders->sum('discount'),
            'net_sales' => (int) $orders->sum('total'),
            'orders' => $orders->map(fn (Order $order): array => [
                'order_number' => $order->order_number,
                'buyer' => $order->user?->email,
                'subtotal' => $order->subtotal,
                'discount' => $order->discount,
                'total' => $order->total,
                'paid_at' => $order->paid_at?->toDateTimeString(),
            ])->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function mentorSalesReport(User $mentor, ?string $startDate = null, ?string $endDate = null): array
    {
        $range = $this->parseRange($startDate, $endDate);

        $items = OrderItem::query()
            ->where('mentor_id', $mentor->id)
            ->whereHas('order', function (Builder $q) use ($range): void {
                $q->where('order_status', OrderStatus::Paid)
                    ->when($range['start'], fn (Builder $sq, Carbon $start) => $sq->where('paid_at', '>=', $start))
                    ->when($range['end'], fn (Builder $sq, Carbon $end) => $sq->where('paid_at', '<=', $end));
            })
            ->with('order')
            ->orderByDesc('id')
            ->get();

        return [
            'total_items_sold' => $items->count(),
            'gross_sales' => (int) $items->sum('sale_price'),
            'mentor_earnings' => (int) $items->sum('mentor_earnings'),
            'platform_share' => (int) $items->sum('platform_share'),
            'rows' => $items->map(fn (OrderItem $item): array => [
                'order_number' => $item->order?->order_number,
                'item_title' => $item->item_title,
                'sale_price' => $item->sale_price,
                'commission_percentage' => $item->commission_percentage,
                'mentor_earnings' => $item->mentor_earnings,
                'platform_share' => $item->platform_share,
                'paid_at' => $item->order?->paid_at?->toDateTimeString(),
            ])->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function platformOverviewReport(?string $startDate = null, ?string $endDate = null): array
    {
        $range = $this->parseRange($startDate, $endDate);

        $payoutTotal = (int) PayoutRequest::query()
            ->whereNotNull('paid_at')
            ->when($range['start'], fn (Builder $q, Carbon $start) => $q->where('paid_at', '>=', $start))
            ->when($range['end'], fn (Builder $q, Carbon $end) => $q->where('paid_at', '<=', $end))
            ->sum('amount');

        $refundTotal = (int) Refund::query()
            ->when($range['start'], fn (Builder $q, Carbon $start) => $q->where('refunded_at', '>=', $start))
            ->when($range['end'], fn (Builder $q, Carbon $end) => $q->where('refunded_at', '<=', $end))
            ->sum('amount');

        return [
            'courses_count' => Course::query()->count(),
            'products_count' => Product::query()->count(),
            'quizzes_count' => Quiz::query()->count(),
            'quiz_attempts_count' => QuizAttempt::query()->count(),
            'users_count' => User::query()->count(),
            'payouts_paid_total' => $payoutTotal,
            'refunds_total' => $refundTotal,
        ];
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, scalar|null>>  $rows
     */
    public function streamCsv(string $filename, array $headers, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
