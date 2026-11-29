<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\CommissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    public function __construct(private readonly CommissionService $commissionService) {}

    public function updateDefault(Request $request): RedirectResponse
    {
        $admin = $request->user();
        abort_if($admin === null || ! $admin->isAdmin(), 403);

        $validated = $request->validate([
            'mentor_percentage' => ['required', 'integer', 'min:0', 'max:100'],
            'hold_days' => ['required', 'integer', 'min:0', 'max:90'],
        ]);

        $this->commissionService->setDefaultRule(
            mentorPercentage: (int) $validated['mentor_percentage'],
            holdDays: (int) $validated['hold_days'],
            admin: $admin,
        );

        return back()->with('status', 'Aturan komisi default berhasil diperbarui.');
    }

    public function updateCourseOverride(Request $request, Course $course): RedirectResponse
    {
        $admin = $request->user();
        abort_if($admin === null || ! $admin->isAdmin(), 403);

        $validated = $request->validate([
            'mentor_percentage' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $this->commissionService->setCourseOverride(
            course: $course,
            mentorPercentage: (int) $validated['mentor_percentage'],
            admin: $admin,
        );

        return back()->with('status', 'Override komisi kelas berhasil disimpan.');
    }

    public function preview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'price' => ['required', 'integer', 'min:0'],
            'discount' => ['nullable', 'integer', 'min:0'],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
        ]);

        $basis = max(0, (int) $validated['price'] - (int) ($validated['discount'] ?? 0));
        $rule = ! empty($validated['course_id'])
            ? $this->commissionService->resolveRuleForItem(Course::query()->findOrFail($validated['course_id']))
            : $this->commissionService->defaultRule();

        $split = $this->commissionService->calculateSplit($basis, $rule['mentor_percentage']);

        return response()->json([
            'commission_basis' => $basis,
            'mentor_percentage' => $rule['mentor_percentage'],
            'platform_percentage' => $rule['platform_percentage'],
            'mentor_earnings' => $split['mentor_earnings'],
            'platform_share' => $split['platform_share'],
        ]);
    }
}
