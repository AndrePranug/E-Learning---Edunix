<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class LearningService
{
    public function enrollUser(
        User $user,
        Course $course,
        ?int $orderId = null,
        ?DateTimeInterface $expiresAt = null,
    ): Enrollment {
        return Enrollment::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'course_id' => $course->id,
            ],
            [
                'order_id' => $orderId,
                'status' => EnrollmentStatus::Active,
                'enrolled_at' => now(),
                'expires_at' => $expiresAt,
            ],
        );
    }

    public function activeEnrollment(User $user, Course $course): ?Enrollment
    {
        return Enrollment::query()
            ->active()
            ->where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();
    }

    public function canAccessLesson(?User $user, Course $course, Lesson $lesson): bool
    {
        if ($lesson->course_id !== $course->id) {
            return false;
        }

        if ($lesson->is_preview) {
            return true;
        }

        if ($user === null) {
            return false;
        }

        if ($user->id === $course->mentor_id || $user->isAdmin()) {
            return true;
        }

        return $this->activeEnrollment($user, $course) !== null;
    }

    public function recordLessonAccess(Enrollment $enrollment, Lesson $lesson, int $watchedSeconds = 0): LessonProgress
    {
        return DB::transaction(function () use ($enrollment, $lesson, $watchedSeconds): LessonProgress {
            $progress = LessonProgress::query()->firstOrNew([
                'enrollment_id' => $enrollment->id,
                'lesson_id' => $lesson->id,
            ]);

            $progress->user_id = $enrollment->user_id;
            $progress->last_accessed_at = now();
            $progress->watched_seconds = max($progress->watched_seconds ?? 0, $watchedSeconds);
            $progress->save();

            $enrollment->update([
                'last_lesson_id' => $lesson->id,
            ]);

            return $progress;
        });
    }

    public function markLessonCompleted(Enrollment $enrollment, Lesson $lesson): Enrollment
    {
        return DB::transaction(function () use ($enrollment, $lesson): Enrollment {
            $progress = LessonProgress::query()->firstOrNew([
                'enrollment_id' => $enrollment->id,
                'lesson_id' => $lesson->id,
            ]);

            $progress->user_id = $enrollment->user_id;
            $progress->is_completed = true;
            $progress->completed_at = $progress->completed_at ?? now();
            $progress->last_accessed_at = now();
            $progress->save();

            $totalLessons = Lesson::query()->where('course_id', $enrollment->course_id)->count();
            $completedLessons = LessonProgress::query()
                ->where('enrollment_id', $enrollment->id)
                ->where('is_completed', true)
                ->count();

            $percentage = $totalLessons > 0
                ? (int) min(100, round(($completedLessons / $totalLessons) * 100))
                : 0;

            $enrollment->update([
                'last_lesson_id' => $lesson->id,
                'progress_percentage' => $percentage,
                'completed_at' => $percentage >= 100 ? ($enrollment->completed_at ?? now()) : null,
            ]);

            return $enrollment->fresh();
        });
    }

    public function resumeLesson(Enrollment $enrollment): ?Lesson
    {
        if ($enrollment->last_lesson_id !== null) {
            $lastLesson = Lesson::query()
                ->where('id', $enrollment->last_lesson_id)
                ->where('course_id', $enrollment->course_id)
                ->first();

            if ($lastLesson !== null) {
                return $lastLesson;
            }
        }

        return Lesson::query()
            ->join('course_sections', 'lessons.course_section_id', '=', 'course_sections.id')
            ->where('lessons.course_id', $enrollment->course_id)
            ->orderBy('course_sections.sort_order')
            ->orderBy('lessons.sort_order')
            ->select('lessons.*')
            ->first();
    }

    /**
     * @return Collection<int, Enrollment>
     */
    public function buyerEnrollments(User $user): Collection
    {
        return Enrollment::query()
            ->active()
            ->where('user_id', $user->id)
            ->with(['course.category', 'course.mentor', 'lastLesson'])
            ->orderByDesc('updated_at')
            ->get();
    }
}
