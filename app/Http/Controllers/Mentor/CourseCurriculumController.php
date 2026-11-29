<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mentor\CourseSectionRequest;
use App\Http\Requests\Mentor\LessonRequest;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Lesson;
use App\Models\LessonResource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CourseCurriculumController extends Controller
{
    public function storeSection(CourseSectionRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('update', $course);

        $validated = $request->validated();
        $nextOrder = $validated['sort_order'] ?? (($course->sections()->max('sort_order') ?? 0) + 1);

        $course->sections()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $nextOrder,
        ]);

        return back()->with('status', 'Bagian kurikulum berhasil ditambahkan.');
    }

    public function updateSection(CourseSectionRequest $request, Course $course, CourseSection $section): RedirectResponse
    {
        Gate::authorize('update', $course);
        abort_if($section->course_id !== $course->id, 404);

        $section->update($request->validated());

        return back()->with('status', 'Bagian kurikulum berhasil diperbarui.');
    }

    public function destroySection(Course $course, CourseSection $section): RedirectResponse
    {
        Gate::authorize('update', $course);
        abort_if($section->course_id !== $course->id, 404);

        $section->delete();

        return back()->with('status', 'Bagian kurikulum berhasil dihapus.');
    }

    public function storeLesson(LessonRequest $request, Course $course, CourseSection $section): RedirectResponse
    {
        Gate::authorize('update', $course);
        abort_if($section->course_id !== $course->id, 404);

        $validated = $request->validated();
        $nextOrder = $validated['sort_order'] ?? (($section->lessons()->max('sort_order') ?? 0) + 1);

        DB::transaction(function () use ($request, $course, $section, $validated, $nextOrder): void {
            $lesson = Lesson::query()->create([
                'course_id' => $course->id,
                'course_section_id' => $section->id,
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title']).'-'.Str::lower(Str::random(5)),
                'lesson_type' => $validated['lesson_type'],
                'content' => $validated['content'] ?? null,
                'video_provider' => $validated['video_provider'] ?? null,
                'video_url' => $validated['video_url'] ?? null,
                'duration_seconds' => $validated['duration_seconds'] ?? 0,
                'is_preview' => (bool) ($validated['is_preview'] ?? false),
                'sort_order' => $nextOrder,
            ]);

            if ($request->hasFile('resource_file')) {
                $file = $request->file('resource_file');
                $path = $file->store("lesson-resources/{$course->id}", 'local');

                LessonResource::query()->create([
                    'lesson_id' => $lesson->id,
                    'title' => $validated['resource_title'] ?? $file->getClientOriginalName(),
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        });

        return back()->with('status', 'Materi pelajaran berhasil ditambahkan.');
    }

    public function updateLesson(LessonRequest $request, Course $course, Lesson $lesson): RedirectResponse
    {
        Gate::authorize('update', $course);
        abort_if($lesson->course_id !== $course->id, 404);

        $validated = $request->validated();

        $lesson->update([
            'title' => $validated['title'],
            'lesson_type' => $validated['lesson_type'],
            'content' => $validated['content'] ?? null,
            'video_provider' => $validated['video_provider'] ?? null,
            'video_url' => $validated['video_url'] ?? null,
            'duration_seconds' => $validated['duration_seconds'] ?? $lesson->duration_seconds,
            'is_preview' => array_key_exists('is_preview', $validated)
                ? (bool) $validated['is_preview']
                : $lesson->is_preview,
            'sort_order' => $validated['sort_order'] ?? $lesson->sort_order,
        ]);

        return back()->with('status', 'Materi pelajaran berhasil diperbarui.');
    }

    public function destroyLesson(Course $course, Lesson $lesson): RedirectResponse
    {
        Gate::authorize('update', $course);
        abort_if($lesson->course_id !== $course->id, 404);

        $lesson->delete();

        return back()->with('status', 'Materi pelajaran berhasil dihapus.');
    }

    public function reorderLessons(Request $request, Course $course, CourseSection $section): RedirectResponse
    {
        Gate::authorize('update', $course);
        abort_if($section->course_id !== $course->id, 404);

        $validated = $request->validate([
            'lesson_ids' => ['required', 'array', 'min:1'],
            'lesson_ids.*' => ['integer', 'exists:lessons,id'],
        ]);

        DB::transaction(function () use ($section, $validated): void {
            foreach ($validated['lesson_ids'] as $index => $lessonId) {
                $section->lessons()
                    ->where('id', $lessonId)
                    ->update(['sort_order' => $index + 1]);
            }
        });

        return back()->with('status', 'Urutan materi pelajaran berhasil diperbarui.');
    }
}
