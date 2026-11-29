<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reportService) {}

    public function sales(Request $request): JsonResponse
    {
        $startDate = $request->string('start_date')->toString() ?: null;
        $endDate = $request->string('end_date')->toString() ?: null;

        return response()->json([
            'sales' => $this->reportService->salesReport($startDate, $endDate),
            'platform' => $this->reportService->platformOverviewReport($startDate, $endDate),
        ]);
    }

    public function exportSalesCsv(Request $request): StreamedResponse
    {
        $startDate = $request->string('start_date')->toString() ?: null;
        $endDate = $request->string('end_date')->toString() ?: null;

        $report = $this->reportService->salesReport($startDate, $endDate);

        $rows = array_map(static fn (array $order): array => [
            $order['order_number'],
            $order['buyer'],
            $order['subtotal'],
            $order['discount'],
            $order['total'],
            $order['paid_at'],
        ], $report['orders']);

        return $this->reportService->streamCsv(
            'laporan-penjualan-admin.csv',
            ['Order Number', 'Buyer Email', 'Subtotal', 'Discount', 'Total', 'Paid At'],
            $rows,
        );
    }
}
