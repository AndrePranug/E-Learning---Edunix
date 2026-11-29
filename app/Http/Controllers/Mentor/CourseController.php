<?php

namespace App\Http\Controllers\Mentor;

use App\Enums\ListingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Mentor\CourseRequest;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function store(CourseRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();
        abort_if($user === null, 401);

        $slug = $validated['slug'] ?? Str::slug($validated['title']).'-'.Str::lower(Str::random(5));

        Course::query()->create([
            'mentor_id' => $user->id,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'level' => $validated['level'],
            'language' => $validated['language'] ?? 'id',
            'duration_minutes' => $validated['duration_minutes'] ?? 0,
            'learning_outcomes' => $validated['learning_outcomes'] ?? [],
            'requirements' => $validated['requirements'] ?? [],
            'target_audience' => $validated['target_audience'] ?? [],
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'sale_starts_at' => $validated['sale_starts_at'] ?? null,
            'sale_ends_at' => $validated['sale_ends_at'] ?? null,
            'status' => ListingStatus::Draft,
        ]);

        return back()->with('status', 'Draf kelas berhasil dibuat.');
    }

    public function update(CourseRequest $request, Course $course): RedirectResponse
    {
        $validated = $request->validated();

        $course->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? $course->slug,
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'level' => $validated['level'],
            'language' => $validated['language'] ?? $course->language,
            'duration_minutes' => $validated['duration_minutes'] ?? $course->duration_minutes,
            'learning_outcomes' => $validated['learning_outcomes'] ?? $course->learning_outcomes,
            'requirements' => $validated['requirements'] ?? $course->requirements,
            'target_audience' => $validated['target_audience'] ?? $course->target_audience,
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'sale_starts_at' => $validated['sale_starts_at'] ?? null,
            'sale_ends_at' => $validated['sale_ends_at'] ?? null,
        ]);

        return back()->with('status', 'Informasi kelas berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('delete', $course);

        $course->delete();

        return back()->with('status', 'Kelas berhasil dihapus.');
    }

    public function submitForReview(Course $course): RedirectResponse
    {
        Gate::authorize('submitForReview', $course);

        $course->update([
            'status' => ListingStatus::PendingReview,
            'rejection_reason' => null,
        ]);

        return back()->with('status', 'Kelas berhasil diajukan untuk ditinjau admin.');
    }
}
