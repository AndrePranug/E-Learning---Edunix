<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminSystemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function __construct(private readonly AdminSystemService $adminService) {}

    public function index(Request $request): JsonResponse
    {
        $logs = $this->adminService->paginateAuditLogs($request->only(['action', 'entity_type']));

        return response()->json([
            'total' => $logs->total(),
            'data' => $logs->getCollection()->map(fn ($log): array => [
                'id' => $log->id,
                'action' => $log->action,
                'entity_type' => $log->entity_type,
                'entity_id' => $log->entity_id,
                'user' => $log->user?->email,
                'details' => $log->details,
                'created_at' => $log->created_at?->toIso8601String(),
            ])->all(),
        ]);
    }
}
