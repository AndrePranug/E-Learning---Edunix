<?php

namespace App\Http\Controllers;

use App\Enums\ListingStatus;
use App\Models\AuditLog;
use App\Models\CommissionRule;
use App\Models\Course;
use App\Models\Order;
use App\Models\PayoutRequest;
use App\Models\Product;
use App\Models\Quiz;
use App\Models\User;
use App\Services\AdminSystemService;
use App\Services\CommissionService;
use App\Services\PublicCatalogService;
use App\Services\UiViewDataMapper;
use App\Support\DemoMarketplaceData;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly AdminSystemService $adminService,
        private readonly CommissionService $commissionService,
        private readonly PublicCatalogService $catalogService,
        private readonly UiViewDataMapper $mapper,
    ) {}

    private function moderationQueue(): array
    {
        $courses = Course::query()
            ->where('status', ListingStatus::PendingReview)
            ->with('mentor')
            ->get()
            ->map(fn (Course $course): array => [
                'type' => 'Kelas',
                'title' => $course->title,
                'mentor' => $course->mentor?->name ?? '-',
                'price' => $course->effectivePrice(),
                'submitted_at' => $course->updated_at?->format('d M Y') ?? '-',
                'status' => $course->status->label(),
                'tone' => 'warning',
            ]);

        $products = Product::query()
            ->where('status', ListingStatus::PendingReview)
            ->with('mentor')
            ->get()
            ->map(fn (Product $product): array => [
                'type' => 'Produk Digital',
                'title' => $product->title,
                'mentor' => $product->mentor?->name ?? '-',
                'price' => $product->effectivePrice(),
                'submitted_at' => $product->updated_at?->format('d M Y') ?? '-',
                'status' => $product->status->label(),
                'tone' => 'warning',
            ]);

        return $courses->concat($products)->values()->all();
    }

    private function adminMetrics(): array
    {
        $raw = $this->adminService->overviewMetrics();
        $queueCount = count($this->moderationQueue());

        return [
            'total_users' => $raw['total_users'],
            'total_mentors' => $raw['total_mentors'],
            'pending_moderation' => $queueCount,
            'pending_payouts' => $raw['pending_payouts_count'],
            'gross_sales_demo' => $raw['total_sales'],
            'platform_revenue_demo' => $raw['platform_revenue'],
        ];
    }

    private function recentOrders(): array
    {
        return Order::query()
            ->with(['user', 'items'])
            ->orderByDesc('id')
            ->limit(20)
            ->get()
            ->map(fn ($o) => $this->mapper->mapOrderForTable($o))
            ->all();
    }

    private function payoutRequests(): array
    {
        return PayoutRequest::query()
            ->with('mentor')
            ->orderByDesc('id')
            ->limit(20)
            ->get()
            ->map(fn ($p) => $this->mapper->mapPayoutRow($p))
            ->all();
    }

    public function overview(): View
    {
        return view('pages.admin.overview', [
            'metrics' => $this->adminMetrics(),
            'moderationQueue' => $this->moderationQueue(),
            'payoutRequests' => $this->payoutRequests(),
            'orders' => $this->recentOrders(),
        ]);
    }

    public function users(): View
    {
        $users = User::query()
            ->with('roles')
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->map(fn ($u) => $this->mapper->mapAdminUserRow($u))
            ->all();

        return view('pages.admin.users', [
            'users' => $users,
        ]);
    }

    public function moderation(): View
    {
        return view('pages.admin.moderation', [
            'items' => $this->moderationQueue(),
        ]);
    }

    public function orders(): View
    {
        return view('pages.admin.orders', [
            'orders' => $this->recentOrders(),
        ]);
    }

    public function commissions(): View
    {
        $defaultRule = $this->commissionService->defaultRule();

        $overrides = CommissionRule::query()
            ->where('scope_type', 'course')
            ->where('is_active', true)
            ->with('course.mentor')
            ->get()
            ->map(fn (CommissionRule $rule): array => [
                'course' => $rule->course?->title ?? '-',
                'mentor' => $rule->course?->mentor?->name ?? '-',
                'platform_rate' => $rule->platform_percentage,
                'mentor_rate' => $rule->mentor_percentage,
            ])
            ->all();

        return view('pages.admin.commissions', [
            'defaultRate' => $defaultRule['platform_percentage'],
            'overrides' => $overrides,
        ]);
    }

    public function payouts(): View
    {
        return view('pages.admin.payouts', [
            'payouts' => $this->payoutRequests(),
        ]);
    }

    public function content(): View
    {
        $categories = $this->catalogService->activeCategories()
            ->map(fn ($c) => $this->mapper->mapCategory($c))
            ->all();

        $quizzes = Quiz::query()
            ->publishedPublic()
            ->with(['category', 'questions.options'])
            ->get()
            ->map(fn ($q) => $this->mapper->mapQuiz($q))
            ->all();

        return view('pages.admin.content', [
            'categories' => $categories,
            'quizzes' => $quizzes,
            'articles' => DemoMarketplaceData::blogArticles(),
        ]);
    }

    public function auditLogs(): View
    {
        $logs = AuditLog::query()
            ->with('user')
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->map(fn ($l) => $this->mapper->mapAuditLogRow($l))
            ->all();

        return view('pages.admin.audit-logs', [
            'logs' => $logs,
        ]);
    }

    public function reports(): View
    {
        return view('pages.admin.reports', [
            'metrics' => $this->adminMetrics(),
            'orders' => $this->recentOrders(),
            'payouts' => $this->payoutRequests(),
        ]);
    }
}
