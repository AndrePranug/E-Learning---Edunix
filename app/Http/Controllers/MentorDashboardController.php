<?php

namespace App\Http\Controllers;

use App\Enums\ListingStatus;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\PayoutRequest;
use App\Models\Product;
use App\Services\CommissionService;
use App\Services\LedgerService;
use App\Services\ReportService;
use App\Services\UiViewDataMapper;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MentorDashboardController extends Controller
{
    public function __construct(
        private readonly LedgerService $ledgerService,
        private readonly CommissionService $commissionService,
        private readonly ReportService $reportService,
        private readonly UiViewDataMapper $mapper,
    ) {}

    private function mentorProfile(Request $request): array
    {
        $user = $request->user();
        abort_if($user === null, 401);
        $profile = $user->mentorProfile;

        return [
            'name' => $profile?->display_name ?? $user->name,
            'email' => $user->email,
            'expertise' => $profile?->expertise ?? 'Mentor Edunix',
            'bio' => $profile?->bio ?? '',
            'website' => $profile ? route('mentors.show', $profile->slug) : route('home'),
        ];
    }

    private function mentorBalances(Request $request): array
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $balances = $this->ledgerService->mentorBalances($user);
        $sales = $this->reportService->mentorSalesReport($user);
        $defaultRule = $this->commissionService->defaultRule();

        return [
            'gross_sales' => $sales['gross_sales'],
            'platform_commission' => $sales['platform_share'],
            'net_earnings' => $sales['mentor_earnings'],
            'pending_balance' => $balances['pending_balance'],
            'available_balance' => $balances['available_balance'],
            'paid_balance' => $balances['paid_balance'],
            'default_commission_rate' => $defaultRule['platform_percentage'],
        ];
    }

    private function mentorCourses(Request $request): array
    {
        $user = $request->user();
        abort_if($user === null, 401);

        return Course::query()
            ->where('mentor_id', $user->id)
            ->with(['category', 'sections.lessons'])
            ->orderByDesc('id')
            ->get()
            ->map(fn ($c) => $this->mapper->mapMentorCourseRow($c))
            ->all();
    }

    private function mentorLearners(Request $request): array
    {
        $user = $request->user();
        abort_if($user === null, 401);

        return Enrollment::query()
            ->whereHas('course', fn ($q) => $q->where('mentor_id', $user->id))
            ->with(['user', 'course'])
            ->orderByDesc('enrolled_at')
            ->get()
            ->map(fn (Enrollment $enrollment): array => [
                'name' => $enrollment->user?->name ?? 'Peserta',
                'course' => $enrollment->course?->title ?? '-',
                'enrolled_at' => $enrollment->enrolled_at?->format('d M Y') ?? '-',
                'progress' => $enrollment->progress_percentage,
                'status' => $enrollment->progress_percentage >= 100 ? 'Selesai' : 'Aktif',
            ])
            ->all();
    }

    private function mentorPayouts(Request $request): array
    {
        $user = $request->user();
        abort_if($user === null, 401);

        return PayoutRequest::query()
            ->where('mentor_id', $user->id)
            ->orderByDesc('id')
            ->get()
            ->map(fn ($p) => $this->mapper->mapPayoutRow($p))
            ->all();
    }

    public function overview(Request $request): View
    {
        return view('pages.mentor.overview', [
            'profile' => $this->mentorProfile($request),
            'balances' => $this->mentorBalances($request),
            'courses' => $this->mentorCourses($request),
            'learners' => $this->mentorLearners($request),
            'payouts' => $this->mentorPayouts($request),
        ]);
    }

    public function courses(Request $request): View
    {
        return view('pages.mentor.courses', [
            'courses' => $this->mentorCourses($request),
        ]);
    }

    public function courseBuilder(Request $request, ?string $slug = null): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $course = null;
        if ($slug !== null) {
            $courseModel = Course::query()
                ->where('mentor_id', $user->id)
                ->where('slug', $slug)
                ->first();
            $course = $courseModel !== null ? $this->mapper->mapMentorCourseRow($courseModel) : null;
        }

        return view('pages.mentor.course-builder', [
            'course' => $course,
        ]);
    }

    public function products(Request $request): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $products = Product::query()
            ->where('mentor_id', $user->id)
            ->with('category')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Product $product): array => [
                'slug' => $product->slug,
                'title' => $product->title,
                'category' => $product->category?->name ?? 'Umum',
                'type' => $product->product_type->label(),
                'format' => $product->product_type->label(),
                'price' => $product->effectivePrice(),
                'sales_count' => 0,
                'status' => $product->status->label(),
                'tone' => $product->status === ListingStatus::Published ? 'success' : 'warning',
            ])
            ->all();

        return view('pages.mentor.products', [
            'products' => $products,
        ]);
    }

    public function learners(Request $request): View
    {
        return view('pages.mentor.learners', [
            'learners' => $this->mentorLearners($request),
            'courses' => $this->mentorCourses($request),
        ]);
    }

    public function earnings(Request $request): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        return view('pages.mentor.earnings', [
            'balances' => $this->mentorBalances($request),
            'ledger' => $this->ledgerService->mentorLedgerHistory($user)
                ->map(fn ($e) => $this->mapper->mapLedgerRow($e))
                ->all(),
        ]);
    }

    public function payouts(Request $request): View
    {
        return view('pages.mentor.payouts', [
            'balances' => $this->mentorBalances($request),
            'payouts' => $this->mentorPayouts($request),
        ]);
    }

    public function profile(Request $request): View
    {
        return view('pages.mentor.profile', [
            'profile' => $this->mentorProfile($request),
        ]);
    }

    public function quizzes(Request $request): View
    {
        return view('pages.mentor.quizzes', [
            'courses' => $this->mentorCourses($request),
        ]);
    }
}
