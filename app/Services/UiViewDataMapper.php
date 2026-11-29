<?php

namespace App\Services;

use App\Enums\ListingStatus;
use App\Enums\PayoutStatus;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Course;
use App\Models\DownloadEntitlement;
use App\Models\Enrollment;
use App\Models\LedgerEntry;
use App\Models\MentorProfile;
use App\Models\Order;
use App\Models\PayoutRequest;
use App\Models\Product;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;

class UiViewDataMapper
{
    public function mapCategory(Category $category): array
    {
        return [
            'slug' => $category->slug,
            'name' => $category->name,
            'description' => $category->description ?? '',
            'course_count' => $category->courses_count ?? $category->courses()->published()->count(),
            'image' => $category->image_path ?: 'images/course-dev.jpg',
            'image_alt' => $category->name,
        ];
    }

    public function mapCourse(Course $course): array
    {
        $course->loadMissing(['category', 'mentor.mentorProfile', 'sections.lessons']);
        $hours = intdiv($course->duration_minutes, 60);
        $mins = $course->duration_minutes % 60;
        $duration = $hours > 0 ? "{$hours}j {$mins}m" : "{$mins}m";

        return [
            'id' => $course->id,
            'slug' => $course->slug,
            'title' => $course->title,
            'short_description' => $course->short_description ?? '',
            'description' => $course->description ?? $course->short_description ?? '',
            'category' => $course->category?->name ?? 'Umum',
            'category_slug' => $course->category?->slug ?? '',
            'mentor' => $course->mentor?->mentorProfile?->display_name ?? $course->mentor?->name ?? 'Mentor',
            'mentor_slug' => $course->mentor?->mentorProfile?->slug ?? 'mentor',
            'level' => $course->level->label(),
            'lessons_count' => $course->sections->sum(fn ($section) => $section->lessons->count()),
            'duration' => $duration,
            'rating' => null,
            'price' => $course->price,
            'discount_price' => $course->discount_price,
            'image' => $course->thumbnail_path ?: 'images/course-dev.jpg',
            'image_alt' => $course->title,
            'featured' => $course->is_featured,
            'is_demo' => false,
            'outcomes' => $course->learning_outcomes ?? [],
            'requirements' => $course->requirements ?? [],
            'audience' => $course->target_audience ?? [],
            'curriculum' => $course->sections->map(fn ($section): array => [
                'title' => $section->title,
                'lessons' => $section->lessons->map(fn ($lesson): array => [
                    'title' => $lesson->title,
                    'type' => $lesson->lesson_type->label(),
                    'duration' => max(1, (int) ceil($lesson->duration_seconds / 60)).'m',
                    'preview' => $lesson->is_preview,
                ])->all(),
            ])->all(),
        ];
    }

    public function mapProduct(Product $product): array
    {
        $product->loadMissing(['category', 'mentor.mentorProfile', 'files']);

        return [
            'id' => $product->id,
            'slug' => $product->slug,
            'title' => $product->title,
            'short_description' => $product->short_description ?? '',
            'description' => $product->description ?? $product->short_description ?? '',
            'category' => $product->category?->name ?? 'Umum',
            'type' => $product->product_type->label(),
            'type_slug' => $product->is_bundle ? 'bundle' : $product->product_type->value,
            'creator' => $product->mentor?->mentorProfile?->display_name ?? $product->mentor?->name ?? 'Mentor',
            'creator_slug' => $product->mentor?->mentorProfile?->slug ?? 'mentor',
            'price' => $product->price,
            'discount_price' => $product->discount_price,
            'is_bundle' => $product->is_bundle,
            'bundle_contents' => $product->bundle_contents ?? [],
            'contents' => $product->bundle_contents ?? [],
            'files_count' => $product->files->count(),
            'file_info' => $product->files->count() > 0 ? "{$product->files->count()} File Digital" : 'File Digital',
            'file_size' => $product->files->count() > 0 ? "{$product->files->count()} File" : 'File Digital',
            'format' => $product->product_type->label(),
            'image' => $product->thumbnail_path ?: 'images/course-data.svg',
            'image_alt' => $product->title,
        ];
    }

    public function mapMentor(MentorProfile $mentor): array
    {
        $parts = preg_split('/\s+/', trim($mentor->display_name)) ?: [$mentor->display_name];
        $initials = strtoupper(implode('', array_map(fn (string $p) => mb_substr($p, 0, 1), array_slice($parts, 0, 2))));

        return [
            'slug' => $mentor->slug,
            'name' => $mentor->display_name,
            'initials' => $initials ?: 'MT',
            'headline' => $mentor->headline ?? '',
            'expertise' => $mentor->expertise ?? 'Mentor Edunix',
            'bio' => $mentor->bio ?? '',
            'about' => $mentor->bio ?? '',
            'image' => $mentor->avatar_path ?: 'images/course-dev.jpg',
            'courses_count' => $mentor->courses_count ?? $mentor->courses()->published()->count(),
            'products_count' => $mentor->products_count ?? $mentor->products()->published()->count(),
            'social_links' => $mentor->social_links ?? [],
        ];
    }

    public function mapQuiz(Quiz $quiz): array
    {
        $quiz->loadMissing(['category', 'questions.options']);

        $difficultyLabel = match ($quiz->difficulty->value) {
            'intermediate' => 'Menengah',
            'advanced' => 'Lanjutan',
            default => 'Pemula',
        };

        return [
            'id' => $quiz->id,
            'slug' => $quiz->slug,
            'title' => $quiz->title,
            'description' => $quiz->description ?? '',
            'instructions' => $quiz->instructions ?? '',
            'category' => $quiz->category?->name ?? 'Umum',
            'difficulty' => $difficultyLabel,
            'question_count' => $quiz->questions->count(),
            'questions_count' => $quiz->questions->count(),
            'duration' => ($quiz->duration_minutes ?? 15).' menit',
            'questions' => $quiz->questions->map(fn ($q): array => [
                'id' => $q->id,
                'question' => $q->question_text,
                'options' => $q->options->pluck('option_text')->all(),
                'correct_index' => (int) ($q->options->search(fn ($o) => $o->is_correct) ?: 0),
                'explanation' => $q->explanation ?? '',
            ])->all(),
        ];
    }

    public function mapEnrollmentForBuyer(Enrollment $enrollment): array
    {
        $enrollment->loadMissing(['course.mentor.mentorProfile', 'course.sections.lessons', 'lastLesson', 'lessonProgress']);
        $course = $enrollment->course;
        $completedIds = $enrollment->lessonProgress->where('is_completed', true)->pluck('lesson_id')->all();

        return [
            'slug' => $course->slug,
            'title' => $course->title,
            'mentor' => $course->mentor?->mentorProfile?->display_name ?? $course->mentor?->name ?? 'Mentor',
            'progress' => $enrollment->progress_percentage,
            'completed_lessons' => count($completedIds),
            'total_lessons' => $course->sections->sum(fn ($s) => $s->lessons->count()),
            'last_lesson' => $enrollment->lastLesson?->title ?? ($course->sections->first()?->lessons->first()?->title ?? '-'),
            'access_status' => $enrollment->progress_percentage >= 100 ? 'Selesai' : 'Aktif (Seumur Hidup)',
            'image' => $course->thumbnail_path ?: 'images/course-dev.jpg',
            'sections' => $course->sections->map(fn ($section): array => [
                'title' => $section->title,
                'lessons' => $section->lessons->map(fn ($lesson): array => [
                    'id' => $lesson->id,
                    'title' => $lesson->title,
                    'type' => $lesson->lesson_type->label(),
                    'duration' => max(1, (int) ceil($lesson->duration_seconds / 60)).'m',
                    'completed' => in_array($lesson->id, $completedIds, true),
                    'summary' => $lesson->content ?? '',
                ])->all(),
            ])->all(),
        ];
    }

    public function mapEntitlementForBuyer(DownloadEntitlement $entitlement): array
    {
        $entitlement->loadMissing(['product.mentor.mentorProfile', 'product.files']);
        $product = $entitlement->product;

        return [
            'slug' => $product->slug,
            'title' => $product->title,
            'creator' => $product->mentor?->mentorProfile?->display_name ?? $product->mentor?->name ?? 'Mentor',
            'type' => $product->product_type->label(),
            'format' => $product->product_type->label(),
            'file_info' => $product->files->count() > 0 ? "{$product->files->count()} File Digital" : 'File Digital',
            'file_size' => $product->files->count() > 0 ? "{$product->files->count()} File" : 'File Digital',
            'purchased_at' => $entitlement->granted_at?->format('d M Y') ?? '-',
            'status' => $entitlement->canDownload() ? 'Siap Diunduh' : 'Akses Dibatasi',
            'image' => $product->thumbnail_path ?: 'images/course-data.svg',
        ];
    }

    public function mapQuizAttemptForBuyer(QuizAttempt $attempt): array
    {
        $attempt->loadMissing('quiz');

        return [
            'title' => $attempt->quiz?->title ?? 'Kuis',
            'date' => $attempt->submitted_at?->format('d M Y') ?? '-',
            'score' => $attempt->score,
            'passed' => $attempt->passed,
            'status' => $attempt->passed ? 'Lulus' : 'Belum Lulus',
        ];
    }

    public function mapOrderForTable(Order $order): array
    {
        $order->loadMissing(['user', 'items']);
        $firstTitle = $order->items->first()?->item_title ?? 'Pembelian Marketplace';
        $statusLabel = match ($order->order_status->value) {
            'paid' => 'Lunas',
            'refunded' => 'Direfund',
            'failed' => 'Gagal',
            default => 'Menunggu Pembayaran',
        };
        $tone = match ($order->order_status->value) {
            'paid' => 'success',
            'refunded', 'failed' => 'error',
            default => 'warning',
        };

        return [
            'order_number' => $order->order_number,
            'buyer' => $order->user?->name ?? '-',
            'item' => $firstTitle,
            'items' => $order->items->pluck('item_title')->implode(', '),
            'type' => 'Pembelian Marketplace',
            'amount' => $order->total,
            'date' => $order->created_at?->format('d M Y') ?? '-',
            'status' => $statusLabel,
            'tone' => $tone,
            'method' => $order->payment_method ?? 'Transfer Bank',
        ];
    }

    public function mapMentorCourseRow(Course $course): array
    {
        $course->loadMissing(['category', 'sections.lessons']);
        $statusLabel = $course->status->label();
        $tone = match ($course->status) {
            ListingStatus::Published => 'success',
            ListingStatus::PendingReview => 'warning',
            ListingStatus::Rejected => 'error',
            default => 'neutral',
        };

        return [
            'slug' => $course->slug,
            'title' => $course->title,
            'category' => $course->category?->name ?? 'Umum',
            'level' => $course->level->label(),
            'price' => $course->effectivePrice(),
            'lessons_count' => $course->sections->sum(fn ($s) => $s->lessons->count()),
            'learners_count' => $course->enrollments()->count(),
            'status' => $statusLabel,
            'tone' => $tone,
            'updated_at' => $course->updated_at?->format('d M Y') ?? '-',
        ];
    }

    public function mapPayoutRow(PayoutRequest $payout): array
    {
        $payout->loadMissing('mentor');
        $tone = match ($payout->status) {
            PayoutStatus::Paid, PayoutStatus::Approved => 'success',
            PayoutStatus::Rejected, PayoutStatus::Cancelled => 'error',
            default => 'warning',
        };

        return [
            'id' => $payout->payout_number,
            'mentor' => $payout->mentor?->name ?? '-',
            'amount' => $payout->amount,
            'bank' => "{$payout->bank_name} ({$payout->maskedAccountNumber()})",
            'destination' => "{$payout->bank_name} ({$payout->maskedAccountNumber()})",
            'date' => $payout->requested_at?->format('d M Y') ?? '-',
            'requested_at' => $payout->requested_at?->format('d M Y') ?? '-',
            'status' => ucfirst($payout->status->value),
            'tone' => $tone,
            'reference' => $payout->payout_number,
        ];
    }

    public function mapLedgerRow(LedgerEntry $entry): array
    {
        $entry->loadMissing(['order', 'orderItem']);

        return [
            'date' => $entry->created_at?->format('d M Y') ?? '-',
            'order' => $entry->order?->order_number ?? '-',
            'order_number' => $entry->order?->order_number ?? '-',
            'item' => $entry->orderItem?->item_title ?? $entry->description,
            'type' => $entry->entry_type->value,
            'gross' => $entry->orderItem?->sale_price ?? abs($entry->amount),
            'commission_rate' => $entry->orderItem ? (100 - $entry->orderItem->commission_percentage) : 15,
            'commission' => $entry->orderItem?->platform_share ?? 0,
            'commission_amount' => $entry->orderItem?->platform_share ?? 0,
            'net' => $entry->amount,
            'amount' => $entry->amount,
            'status' => ($entry->available_at === null || $entry->available_at->isPast()) ? 'Tersedia' : 'Hold Period',
            'balance_state' => ($entry->available_at === null || $entry->available_at->isPast()) ? 'Tersedia' : 'Hold Period',
            'tone' => ($entry->available_at === null || $entry->available_at->isPast()) ? 'success' : 'warning',
        ];
    }

    public function mapAdminUserRow(User $user): array
    {
        $roles = $user->roles->pluck('name')->implode(', ') ?: 'buyer';

        return [
            'name' => $user->name,
            'email' => $user->email,
            'role' => ucfirst($roles),
            'status' => $user->isSuspended() ? 'Suspended' : 'Aktif',
            'tone' => $user->isSuspended() ? 'error' : 'success',
            'joined_at' => $user->created_at?->format('d M Y') ?? '-',
        ];
    }

    public function mapAuditLogRow(AuditLog $log): array
    {
        return [
            'action' => $log->action,
            'actor' => $log->user?->email ?? 'system',
            'entity' => class_basename($log->entity_type).($log->entity_id ? "#{$log->entity_id}" : ''),
            'date' => $log->created_at?->format('d M Y H:i') ?? '-',
            'time' => $log->created_at?->format('d M Y H:i') ?? '-',
            'detail' => json_encode($log->details ?? [], JSON_UNESCAPED_UNICODE),
            'details' => json_encode($log->details ?? [], JSON_UNESCAPED_UNICODE),
        ];
    }
}
