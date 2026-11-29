<?php

namespace App\Http\Controllers\Mentor;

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
        $mentor = $request->user();
        abort_if($mentor === null || (! $mentor->isMentor() && ! $mentor->isAdmin()), 403);

        $startDate = $request->string('start_date')->toString() ?: null;
        $endDate = $request->string('end_date')->toString() ?: null;

        return response()->json($this->reportService->mentorSalesReport($mentor, $startDate, $endDate));
    }

    public function exportSalesCsv(Request $request): StreamedResponse
    {
        $mentor = $request->user();
        abort_if($mentor === null || (! $mentor->isMentor() && ! $mentor->isAdmin()), 403);

        $startDate = $request->string('start_date')->toString() ?: null;
        $endDate = $request->string('end_date')->toString() ?: null;

        $report = $this->reportService->mentorSalesReport($mentor, $startDate, $endDate);

        $rows = array_map(static fn (array $row): array => [
            $row['order_number'],
            $row['item_title'],
            $row['sale_price'],
            $row['commission_percentage'],
            $row['mentor_earnings'],
            $row['platform_share'],
            $row['paid_at'],
        ], $report['rows']);

        return $this->reportService->streamCsv(
            'laporan-penjualan-mentor.csv',
            ['Order Number', 'Item', 'Sale Price', 'Mentor %', 'Mentor Earnings', 'Platform Share', 'Paid At'],
            $rows,
        );
    }
}
