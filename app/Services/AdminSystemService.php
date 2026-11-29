<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PayoutStatus;
use App\Enums\RoleName;
use App\Enums\UserStatus;
use App\Models\AuditLog;
use App\Models\Course;
use App\Models\Order;
use App\Models\PayoutRequest;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class AdminSystemService
{
    public function __construct(private readonly LedgerService $ledgerService) {}

    /**
     * @return array<string, mixed>
     */
    public function overviewMetrics(): array
    {
        return [
            'total_users' => User::query()->count(),
            'total_buyers' => User::query()->whereHas('roles', fn (Builder $q) => $q->where('name', RoleName::Buyer->value))->count(),
            'total_mentors' => User::query()->whereHas('roles', fn (Builder $q) => $q->where('name', RoleName::Mentor->value))->count(),
            'total_courses' => Course::query()->count(),
            'total_products' => Product::query()->count(),
            'total_orders' => Order::query()->count(),
            'total_sales' => (int) Order::query()->where('order_status', OrderStatus::Paid)->sum('total'),
            'platform_revenue' => $this->ledgerService->platformRevenueTotal(),
            'pending_payouts_count' => PayoutRequest::query()->whereIn('status', [PayoutStatus::Pending, PayoutStatus::Approved])->count(),
            'pending_payouts_amount' => (int) PayoutRequest::query()->whereIn('status', [PayoutStatus::Pending, PayoutStatus::Approved])->sum('amount'),
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, User>
     */
    public function paginateUsers(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $search = trim((string) ($filters['q'] ?? ''));
        $role = (string) ($filters['role'] ?? '');
        $status = (string) ($filters['status'] ?? '');

        return User::query()
            ->with('roles')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($role !== '', fn (Builder $query) => $query->whereHas('roles', fn (Builder $r) => $r->where('name', $role)))
            ->when($status !== '' && UserStatus::tryFrom($status) !== null, fn (Builder $query) => $query->where('status', $status))
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, AuditLog>
     */
    public function paginateAuditLogs(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $action = trim((string) ($filters['action'] ?? ''));
        $entityType = trim((string) ($filters['entity_type'] ?? ''));

        return AuditLog::query()
            ->with('user')
            ->when($action !== '', fn (Builder $query) => $query->where('action', 'like', "%{$action}%"))
            ->when($entityType !== '', fn (Builder $query) => $query->where('entity_type', $entityType))
            ->orderByDesc('id')
            ->paginate($perPage);
    }
}
