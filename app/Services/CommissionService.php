<?php

namespace App\Services;

use App\Models\CommissionRule;
use App\Models\Course;
use App\Models\Product;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class CommissionService
{
    /**
     * @return array{mentor_percentage: int, platform_percentage: int, hold_days: int}
     */
    public function resolveRuleForItem(Course|Product $item): array
    {
        if ($item instanceof Course) {
            $override = CommissionRule::query()
                ->where('scope_type', 'course')
                ->where('course_id', $item->id)
                ->where('is_active', true)
                ->latest('id')
                ->first();

            if ($override !== null) {
                $default = $this->defaultRule();

                return [
                    'mentor_percentage' => $override->mentor_percentage,
                    'platform_percentage' => $override->platform_percentage,
                    'hold_days' => $default['hold_days'],
                ];
            }
        }

        return $this->defaultRule();
    }

    /**
     * @return array{mentor_percentage: int, platform_percentage: int, hold_days: int}
     */
    public function defaultRule(): array
    {
        $rule = CommissionRule::query()
            ->where('scope_type', 'default')
            ->where('is_active', true)
            ->latest('id')
            ->first();

        if ($rule !== null) {
            return [
                'mentor_percentage' => $rule->mentor_percentage,
                'platform_percentage' => $rule->platform_percentage,
                'hold_days' => $rule->hold_days,
            ];
        }

        return [
            'mentor_percentage' => 70,
            'platform_percentage' => 30,
            'hold_days' => 7,
        ];
    }

    /**
     * @return array{mentor_earnings: int, platform_share: int}
     */
    public function calculateSplit(int $commissionBasis, int $mentorPercentage): array
    {
        $mentorEarnings = (int) round(($commissionBasis * $mentorPercentage) / 100);
        $platformShare = max(0, $commissionBasis - $mentorEarnings);

        return [
            'mentor_earnings' => $mentorEarnings,
            'platform_share' => $platformShare,
        ];
    }

    /**
     * @throws ValidationException
     */
    public function setDefaultRule(int $mentorPercentage, int $holdDays, User $admin): CommissionRule
    {
        if ($mentorPercentage < 0 || $mentorPercentage > 100) {
            throw ValidationException::withMessages([
                'mentor_percentage' => 'Persentase mentor harus antara 0 hingga 100.',
            ]);
        }

        CommissionRule::query()
            ->where('scope_type', 'default')
            ->where('is_active', true)
            ->update(['is_active' => false]);

        return CommissionRule::query()->create([
            'scope_type' => 'default',
            'course_id' => null,
            'mentor_percentage' => $mentorPercentage,
            'platform_percentage' => 100 - $mentorPercentage,
            'hold_days' => max(0, $holdDays),
            'is_active' => true,
            'updated_by' => $admin->id,
        ]);
    }

    /**
     * @throws ValidationException
     */
    public function setCourseOverride(Course $course, int $mentorPercentage, User $admin): CommissionRule
    {
        if ($mentorPercentage < 0 || $mentorPercentage > 100) {
            throw ValidationException::withMessages([
                'mentor_percentage' => 'Persentase mentor harus antara 0 hingga 100.',
            ]);
        }

        CommissionRule::query()
            ->where('scope_type', 'course')
            ->where('course_id', $course->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        return CommissionRule::query()->create([
            'scope_type' => 'course',
            'course_id' => $course->id,
            'mentor_percentage' => $mentorPercentage,
            'platform_percentage' => 100 - $mentorPercentage,
            'hold_days' => $this->defaultRule()['hold_days'],
            'is_active' => true,
            'updated_by' => $admin->id,
        ]);
    }
}
