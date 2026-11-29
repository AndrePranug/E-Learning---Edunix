<?php

namespace App\Http\Controllers\Mentor;

use App\Enums\ListingStatus;
use App\Enums\QuizDifficulty;
use App\Http\Controllers\Controller;
use App\Http\Requests\Quiz\QuizQuestionRequest;
use App\Http\Requests\Quiz\QuizRequest;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class QuizController extends Controller
{
    public function store(QuizRequest $request): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);
        Gate::authorize('create', Quiz::class);

        $validated = $request->validated();

        if (! empty($validated['course_id'])) {
            $course = Course::query()->findOrFail($validated['course_id']);
            Gate::authorize('update', $course);
        }

        $isPublic = (bool) ($validated['is_public'] ?? false);

        Quiz::query()->create([
            'creator_id' => $user->id,
            'category_id' => $validated['category_id'] ?? null,
            'course_id' => $validated['course_id'] ?? null,
            'course_section_id' => $validated['course_section_id'] ?? null,
            'lesson_id' => $validated['lesson_id'] ?? null,
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']).'-'.Str::lower(Str::random(5)),
            'description' => $validated['description'] ?? null,
            'instructions' => $validated['instructions'] ?? null,
            'difficulty' => $validated['difficulty'] ?? QuizDifficulty::Beginner->value,
            'duration_minutes' => $validated['duration_minutes'] ?? null,
            'max_attempts' => $validated['max_attempts'] ?? null,
            'passing_score' => $validated['passing_score'] ?? 70,
            'randomize_questions' => (bool) ($validated['randomize_questions'] ?? false),
            'show_result' => (bool) ($validated['show_result'] ?? true),
            'show_explanation' => (bool) ($validated['show_explanation'] ?? true),
            'is_required_for_completion' => (bool) ($validated['is_required_for_completion'] ?? false),
            'is_public' => $isPublic,
            'status' => $isPublic && ! $user->isAdmin() ? ListingStatus::PendingReview : ListingStatus::Published,
            'published_at' => $isPublic && ! $user->isAdmin() ? null : now(),
        ]);

        return back()->with('status', 'Kuis berhasil dibuat.');
    }

    public function update(QuizRequest $request, Quiz $quiz): RedirectResponse
    {
        Gate::authorize('update', $quiz);
        $validated = $request->validated();

        $quiz->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'instructions' => $validated['instructions'] ?? null,
            'difficulty' => $validated['difficulty'] ?? $quiz->difficulty,
            'duration_minutes' => $validated['duration_minutes'] ?? null,
            'max_attempts' => $validated['max_attempts'] ?? null,
            'passing_score' => $validated['passing_score'] ?? $quiz->passing_score,
            'randomize_questions' => array_key_exists('randomize_questions', $validated)
                ? (bool) $validated['randomize_questions']
                : $quiz->randomize_questions,
            'show_result' => array_key_exists('show_result', $validated)
                ? (bool) $validated['show_result']
                : $quiz->show_result,
            'show_explanation' => array_key_exists('show_explanation', $validated)
                ? (bool) $validated['show_explanation']
                : $quiz->show_explanation,
        ]);

        return back()->with('status', 'Kuis berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        Gate::authorize('delete', $quiz);

        $quiz->delete();

        return back()->with('status', 'Kuis berhasil dihapus.');
    }

    public function storeQuestion(QuizQuestionRequest $request, Quiz $quiz): RedirectResponse
    {
        Gate::authorize('update', $quiz);
        $validated = $request->validated();

        $nextOrder = $validated['sort_order'] ?? (($quiz->questions()->max('sort_order') ?? 0) + 1);

        DB::transaction(function () use ($quiz, $validated, $nextOrder): void {
            $question = $quiz->questions()->create([
                'question_text' => $validated['question_text'],
                'question_type' => $validated['question_type'],
                'explanation' => $validated['explanation'] ?? null,
                'points' => $validated['points'] ?? 10,
                'sort_order' => $nextOrder,
            ]);

            foreach ($validated['options'] as $index => $optionData) {
                $question->options()->create([
                    'option_text' => $optionData['option_text'],
                    'is_correct' => (bool) $optionData['is_correct'],
                    'sort_order' => $index + 1,
                ]);
            }
        });

        return back()->with('status', 'Pertanyaan kuis berhasil ditambahkan.');
    }

    public function destroyQuestion(Quiz $quiz, QuizQuestion $question): RedirectResponse
    {
        Gate::authorize('update', $quiz);
        abort_if($question->quiz_id !== $quiz->id, 404);

        $question->delete();

        return back()->with('status', 'Pertanyaan kuis berhasil dihapus.');
    }
}
