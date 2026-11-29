<?php

namespace App\Services;

use App\Enums\AttemptStatus;
use App\Enums\ListingStatus;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Models\QuizOption;
use App\Models\QuizQuestion;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class QuizService
{
    public function __construct(private readonly LearningService $learningService) {}

    public function canTakeQuiz(?User $user, Quiz $quiz): bool
    {
        if ($quiz->is_public) {
            return $quiz->status === ListingStatus::Published && $quiz->published_at !== null;
        }

        if ($user === null || $quiz->course === null) {
            return false;
        }

        if ($user->id === $quiz->creator_id || $user->id === $quiz->course->mentor_id || $user->isAdmin()) {
            return true;
        }

        return $this->learningService->activeEnrollment($user, $quiz->course) !== null;
    }

    /**
     * Build a safe question payload for the client without leaking correct answers or explanations.
     *
     * @return array<int, array<string, mixed>>
     */
    public function safeQuestionsForClient(Quiz $quiz): array
    {
        $questions = $quiz->questions()->with('options')->get();

        if ($quiz->randomize_questions) {
            $questions = $questions->shuffle()->values();
        }

        return $questions->map(fn (QuizQuestion $question): array => [
            'id' => $question->id,
            'question_text' => $question->question_text,
            'question_type' => $question->question_type->value,
            'points' => $question->points,
            'options' => $question->options->map(fn (QuizOption $option): array => [
                'id' => $option->id,
                'option_text' => $option->option_text,
            ])->all(),
        ])->all();
    }

    /**
     * @throws ValidationException
     */
    public function startAttempt(Quiz $quiz, ?User $user, ?string $guestToken = null): QuizAttempt
    {
        $existingQuery = QuizAttempt::query()->where('quiz_id', $quiz->id);

        if ($user !== null) {
            $existingQuery->where('user_id', $user->id);
        } else {
            $guestToken = $guestToken ?: Str::random(32);
            $existingQuery->where('guest_token', $guestToken);
        }

        $attemptCount = (clone $existingQuery)->count();

        if ($quiz->max_attempts !== null && $attemptCount >= $quiz->max_attempts) {
            throw ValidationException::withMessages([
                'quiz' => 'Anda telah mencapai batas maksimal percobaan untuk kuis ini.',
            ]);
        }

        return QuizAttempt::query()->create([
            'quiz_id' => $quiz->id,
            'user_id' => $user?->id,
            'guest_token' => $user === null ? $guestToken : null,
            'attempt_number' => $attemptCount + 1,
            'started_at' => now(),
            'status' => AttemptStatus::InProgress,
        ]);
    }

    /**
     * Score and finalize a quiz attempt strictly on the server.
     *
     * @param  array<int|string, int|string|null>  $submittedAnswers  Map of question_id => option_id
     *
     * @throws ValidationException
     */
    public function submitAttempt(QuizAttempt $attempt, array $submittedAnswers): QuizAttempt
    {
        if ($attempt->status !== AttemptStatus::InProgress) {
            throw ValidationException::withMessages([
                'attempt' => 'Percobaan kuis ini sudah diselesaikan sebelumnya.',
            ]);
        }

        $quiz = $attempt->quiz()->with('questions.options')->firstOrFail();

        if ($quiz->duration_minutes !== null && $attempt->started_at !== null) {
            $deadline = $attempt->started_at->copy()->addMinutes($quiz->duration_minutes);

            if (now()->greaterThan($deadline)) {
                $attempt->update([
                    'status' => AttemptStatus::Expired,
                    'submitted_at' => now(),
                ]);

                throw ValidationException::withMessages([
                    'attempt' => 'Waktu pengerjaan kuis telah habis.',
                ]);
            }
        }

        return DB::transaction(function () use ($attempt, $quiz, $submittedAnswers): QuizAttempt {
            $totalPoints = 0;
            $earnedPoints = 0;

            foreach ($quiz->questions as $question) {
                $totalPoints += $question->points;
                $selectedOptionId = isset($submittedAnswers[$question->id]) ? (int) $submittedAnswers[$question->id] : null;

                /** @var QuizOption|null $selectedOption */
                $selectedOption = $selectedOptionId !== null
                    ? $question->options->firstWhere('id', $selectedOptionId)
                    : null;

                $isCorrect = $selectedOption !== null && $selectedOption->is_correct;
                $pointsEarned = $isCorrect ? $question->points : 0;
                $earnedPoints += $pointsEarned;

                QuizAttemptAnswer::query()->updateOrCreate(
                    [
                        'quiz_attempt_id' => $attempt->id,
                        'quiz_question_id' => $question->id,
                    ],
                    [
                        'quiz_option_id' => $selectedOption?->id,
                        'is_correct' => $isCorrect,
                        'points_earned' => $pointsEarned,
                    ],
                );
            }

            $score = $totalPoints > 0
                ? (int) min(100, round(($earnedPoints / $totalPoints) * 100))
                : 0;

            $attempt->update([
                'submitted_at' => now(),
                'score' => $score,
                'earned_points' => $earnedPoints,
                'total_points' => $totalPoints,
                'passed' => $score >= $quiz->passing_score,
                'status' => AttemptStatus::Submitted,
            ]);

            return $attempt->fresh(['answers.question', 'answers.selectedOption']);
        });
    }

    /**
     * @return Collection<int, QuizAttempt>
     */
    public function userHistory(User $user): Collection
    {
        return QuizAttempt::query()
            ->where('user_id', $user->id)
            ->where('status', AttemptStatus::Submitted)
            ->with('quiz')
            ->orderByDesc('submitted_at')
            ->get();
    }
}
