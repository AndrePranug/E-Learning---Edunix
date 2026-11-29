<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonResource;
use App\Services\LearningService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LearningController extends Controller
{
    public function __construct(private readonly LearningService $learningService) {}

    public function showLesson(Request $request, Course $course, Lesson $lesson): JsonResponse
    {
        abort_unless($this->learningService->canAccessLesson($request->user(), $course, $lesson), 403);

        $user = $request->user();
        $enrollment = $user !== null ? $this->learningService->activeEnrollment($user, $course) : null;

        if ($enrollment !== null) {
            $watchedSeconds = max(0, (int) $request->integer('watched_seconds', 0));
            $this->learningService->recordLessonAccess($enrollment, $lesson, $watchedSeconds);
        }

        $lesson->load('resources');

        return response()->json([
            'lesson' => [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'lesson_type' => $lesson->lesson_type->value,
                'content' => $lesson->content,
                'video_provider' => $lesson->video_provider,
                'video_url' => $lesson->video_url,
                'duration_seconds' => $lesson->duration_seconds,
                'is_preview' => $lesson->is_preview,
                'resources' => $lesson->resources->map(fn (LessonResource $resource) => [
                    'id' => $resource->id,
                    'title' => $resource->title,
                    'original_name' => $resource->original_name,
                    'file_size' => $resource->file_size,
                ])->all(),
            ],
            'progress_percentage' => $enrollment?->progress_percentage ?? 0,
        ]);
    }

    public function completeLesson(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);
        abort_if($lesson->course_id !== $course->id, 404);

        $enrollment = $this->learningService->activeEnrollment($user, $course);
        abort_if($enrollment === null, 403);

        $this->learningService->markLessonCompleted($enrollment, $lesson);

        return back()->with('status', 'Materi ditandai selesai.');
    }

    public function downloadResource(
        Request $request,
        Course $course,
        Lesson $lesson,
        LessonResource $resource,
    ): StreamedResponse {
        abort_if($lesson->course_id !== $course->id || $resource->lesson_id !== $lesson->id, 404);
        abort_unless($this->learningService->canAccessLesson($request->user(), $course, $lesson), 403);
        abort_unless(Storage::disk('local')->exists($resource->file_path), 404);

        return Storage::disk('local')->download($resource->file_path, $resource->original_name);
    }
}
