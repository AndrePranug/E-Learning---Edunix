<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\QuizService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuizExecutionController extends Controller
{
    public function __construct(private readonly QuizService $quizService) {}

    public function show(Request $request, Quiz $quiz): JsonResponse
    {
        abort_unless($this->quizService->canTakeQuiz($request->user(), $quiz), 403);

        return response()->json([
            'quiz' => [
                'id' => $quiz->id,
                'title' => $quiz->title,
                'slug' => $quiz->slug,
                'description' => $quiz->description,
                'instructions' => $quiz->instructions,
                'difficulty' => $quiz->difficulty->value,
                'duration_minutes' => $quiz->duration_minutes,
                'max_attempts' => $quiz->max_attempts,
                'passing_score' => $quiz->passing_score,
                'is_public' => $quiz->is_public,
            ],
            'questions' => $this->quizService->safeQuestionsForClient($quiz),
        ]);
    }

    public function start(Request $request, Quiz $quiz): JsonResponse
    {
        abort_unless($this->quizService->canTakeQuiz($request->user(), $quiz), 403);

        $guestToken = $request->string('guest_token')->toString() ?: null;
        $attempt = $this->quizService->startAttempt($quiz, $request->user(), $guestToken);

        return response()->json([
            'attempt_id' => $attempt->id,
            'attempt_number' => $attempt->attempt_number,
            'guest_token' => $attempt->guest_token,
            'started_at' => $attempt->started_at?->toIso8601String(),
            'questions' => $this->quizService->safeQuestionsForClient($quiz),
        ], 201);
    }

    public function submit(Request $request, Quiz $quiz, QuizAttempt $attempt): JsonResponse
    {
        abort_if($attempt->quiz_id !== $quiz->id, 404);
        abort_unless($this->quizService->canTakeQuiz($request->user(), $quiz), 403);

        $user = $request->user();
        if ($attempt->user_id !== null) {
            abort_if($user === null || $attempt->user_id !== $user->id, 403);
        } elseif ($attempt->guest_token !== null) {
            abort_if($request->string('guest_token')->toString() !== $attempt->guest_token, 403);
        }

        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['nullable', 'integer'],
        ]);

        $finalAttempt = $this->quizService->submitAttempt($attempt, $validated['answers']);

        return response()->json([
            'attempt_id' => $finalAttempt->id,
            'score' => $quiz->show_result ? $finalAttempt->score : null,
            'earned_points' => $quiz->show_result ? $finalAttempt->earned_points : null,
            'total_points' => $quiz->show_result ? $finalAttempt->total_points : null,
            'passed' => $quiz->show_result ? $finalAttempt->passed : null,
            'answers' => $quiz->show_result
                ? $finalAttempt->answers->map(fn ($ans): array => [
                    'question_id' => $ans->quiz_question_id,
                    'selected_option_id' => $ans->quiz_option_id,
                    'is_correct' => $ans->is_correct,
                    'points_earned' => $ans->points_earned,
                    'explanation' => $quiz->show_explanation ? $ans->question?->explanation : null,
                ])->all()
                : [],
        ]);
    }
}
