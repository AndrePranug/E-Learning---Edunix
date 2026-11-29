<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\LearningService;
use App\Services\ProductDownloadService;
use App\Services\QuizService;
use App\Services\UiViewDataMapper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BuyerDashboardController extends Controller
{
    public function __construct(
        private readonly LearningService $learningService,
        private readonly ProductDownloadService $downloadService,
        private readonly QuizService $quizService,
        private readonly UiViewDataMapper $mapper,
    ) {}

    private function buyerProfile(Request $request): array
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $parts = preg_split('/\s+/', trim($user->name)) ?: [$user->name];
        $initials = Str::upper(implode('', array_map(fn (string $p) => Str::substr($p, 0, 1), array_slice($parts, 0, 2))));

        return [
            'name' => $user->name,
            'email' => $user->email,
            'initials' => $initials ?: 'ED',
            'role_label' => 'Pembeli',
        ];
    }

    public function overview(Request $request): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $courses = $this->learningService->buyerEnrollments($user)
            ->map(fn ($e) => $this->mapper->mapEnrollmentForBuyer($e))
            ->all();

        $products = $this->downloadService->buyerEntitlements($user)
            ->map(fn ($e) => $this->mapper->mapEntitlementForBuyer($e))
            ->all();

        $quizzes = $this->quizService->userHistory($user)
            ->map(fn ($a) => $this->mapper->mapQuizAttemptForBuyer($a))
            ->all();

        $transactions = Order::query()
            ->where('user_id', $user->id)
            ->with(['user', 'items'])
            ->orderByDesc('id')
            ->get()
            ->map(fn ($o) => $this->mapper->mapOrderForTable($o))
            ->all();

        return view('pages.buyer.overview', [
            'profile' => $this->buyerProfile($request),
            'courses' => $courses,
            'products' => $products,
            'quizzes' => $quizzes,
            'transactions' => $transactions,
        ]);
    }

    public function courses(Request $request): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $courses = $this->learningService->buyerEnrollments($user)
            ->map(fn ($e) => $this->mapper->mapEnrollmentForBuyer($e))
            ->all();

        return view('pages.buyer.courses', [
            'courses' => $courses,
        ]);
    }

    public function player(Request $request, string $slug): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $enrollment = $this->learningService->buyerEnrollments($user)
            ->first(fn ($e) => $e->course?->slug === $slug);

        abort_if($enrollment === null, 404);

        return view('pages.buyer.player', [
            'course' => $this->mapper->mapEnrollmentForBuyer($enrollment),
        ]);
    }

    public function products(Request $request): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $products = $this->downloadService->buyerEntitlements($user)
            ->map(fn ($e) => $this->mapper->mapEntitlementForBuyer($e))
            ->all();

        return view('pages.buyer.products', [
            'products' => $products,
        ]);
    }

    public function quizzes(Request $request): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $quizzes = $this->quizService->userHistory($user)
            ->map(fn ($a) => $this->mapper->mapQuizAttemptForBuyer($a))
            ->all();

        return view('pages.buyer.quizzes', [
            'quizzes' => $quizzes,
        ]);
    }

    public function transactions(Request $request): View
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $transactions = Order::query()
            ->where('user_id', $user->id)
            ->with(['user', 'items'])
            ->orderByDesc('id')
            ->get()
            ->map(fn ($o) => $this->mapper->mapOrderForTable($o))
            ->all();

        return view('pages.buyer.transactions', [
            'transactions' => $transactions,
        ]);
    }

    public function profile(Request $request): View
    {
        return view('pages.buyer.profile', [
            'profile' => $this->buyerProfile($request),
        ]);
    }
}
