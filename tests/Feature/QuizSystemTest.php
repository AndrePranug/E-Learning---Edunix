<?php

namespace Tests\Feature;

use App\Enums\ListingStatus;
use App\Enums\QuestionType;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizOption;
use App\Models\QuizQuestion;
use App\Models\User;
use App\Services\LearningService;
use App\Services\QuizService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_mentor_can_create_quiz_and_questions_while_other_mentor_is_blocked(): void
    {
        $mentor = User::factory()->mentor()->create();
        $otherMentor = User::factory()->mentor()->create();
        $course = Course::factory()->published()->create(['mentor_id' => $mentor->id]);

        $this->actingAs($mentor)
            ->post(route('mentor.manage.quizzes.store'), [
                'course_id' => $course->id,
                'title' => 'Evaluasi Modul 1',
                'passing_score' => 70,
            ])
            ->assertRedirect();

        $quiz = Quiz::query()->where('title', 'Evaluasi Modul 1')->firstOrFail();

        $this->actingAs($mentor)
            ->post(route('mentor.manage.quizzes.questions.store', $quiz), [
                'question_text' => 'Apa arsitektur utama proyek ini?',
                'question_type' => QuestionType::SingleChoice->value,
                'explanation' => 'Proyek menggunakan Laravel Monolith.',
                'points' => 10,
                'options' => [
                    ['option_text' => 'Laravel Monolith', 'is_correct' => true],
                    ['option_text' => 'Microservices SPA', 'is_correct' => false],
                ],
            ])
            ->assertRedirect();

        $this->assertCount(1, $quiz->questions);
        $this->assertCount(2, $quiz->questions->first()->options);

        $this->actingAs($otherMentor)
            ->delete(route('mentor.manage.quizzes.destroy', $quiz))
            ->assertForbidden();
    }

    public function test_course_quiz_requires_enrollment_and_never_leaks_answers_before_submit(): void
    {
        $course = Course::factory()->published()->create();
        $quiz = Quiz::factory()->create([
            'creator_id' => $course->mentor_id,
            'course_id' => $course->id,
            'is_public' => false,
            'passing_score' => 50,
        ]);

        $q1 = QuizQuestion::factory()->create([
            'quiz_id' => $quiz->id,
            'question_type' => QuestionType::SingleChoice,
            'explanation' => 'Penjelasan rahasia Q1',
            'points' => 10,
        ]);
        $q1Correct = QuizOption::factory()->create(['quiz_question_id' => $q1->id, 'is_correct' => true]);
        QuizOption::factory()->create(['quiz_question_id' => $q1->id, 'is_correct' => false]);

        $q2 = QuizQuestion::factory()->create([
            'quiz_id' => $quiz->id,
            'question_type' => QuestionType::TrueFalse,
            'explanation' => 'Penjelasan rahasia Q2',
            'points' => 10,
        ]);
        QuizOption::factory()->create(['quiz_question_id' => $q2->id, 'is_correct' => true]);
        $q2Wrong = QuizOption::factory()->create(['quiz_question_id' => $q2->id, 'is_correct' => false]);

        $stranger = User::factory()->buyer()->create();
        $buyer = User::factory()->buyer()->create();
        app(LearningService::class)->enrollUser($buyer, $course);

        $this->actingAs($stranger)
            ->get(route('quiz-runner.show', $quiz))
            ->assertForbidden();

        $showResponse = $this->actingAs($buyer)
            ->get(route('quiz-runner.show', $quiz))
            ->assertOk();

        $this->assertStringNotContainsString('is_correct', $showResponse->getContent());
        $this->assertStringNotContainsString('Penjelasan rahasia Q1', $showResponse->getContent());

        $startResponse = $this->actingAs($buyer)
            ->post(route('quiz-runner.start', $quiz))
            ->assertCreated();

        $attemptId = $startResponse->json('attempt_id');

        $submitResponse = $this->actingAs($buyer)
            ->post(route('quiz-runner.submit', [$quiz, $attemptId]), [
                'answers' => [
                    $q1->id => $q1Correct->id,
                    $q2->id => $q2Wrong->id,
                ],
            ])
            ->assertOk();

        $submitResponse->assertJsonPath('score', 50);
        $submitResponse->assertJsonPath('passed', true);
        $submitResponse->assertJsonPath('earned_points', 10);
        $submitResponse->assertJsonPath('total_points', 20);
        $this->assertCount(1, app(QuizService::class)->userHistory($buyer));
    }

    public function test_attempt_limit_and_timer_expiration_are_enforced_server_side(): void
    {
        $quiz = Quiz::factory()->publicFree()->create([
            'max_attempts' => 1,
            'duration_minutes' => 10,
        ]);
        $question = QuizQuestion::factory()->create(['quiz_id' => $quiz->id]);
        $correct = QuizOption::factory()->create(['quiz_question_id' => $question->id, 'is_correct' => true]);

        $buyer = User::factory()->buyer()->create();

        $start = $this->actingAs($buyer)
            ->post(route('quiz-runner.start', $quiz))
            ->assertCreated();

        $attempt = QuizAttempt::query()->findOrFail($start->json('attempt_id'));

        $this->actingAs($buyer)
            ->post(route('quiz-runner.start', $quiz))
            ->assertSessionHasErrors('quiz');

        $attempt->update(['started_at' => now()->subMinutes(15)]);

        $this->actingAs($buyer)
            ->post(route('quiz-runner.submit', [$quiz, $attempt]), [
                'answers' => [$question->id => $correct->id],
            ])
            ->assertSessionHasErrors('attempt');
    }

    public function test_guest_can_take_published_public_quiz_and_admin_moderates_mentor_public_quiz(): void
    {
        $mentor = User::factory()->mentor()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($mentor)
            ->post(route('mentor.manage.quizzes.store'), [
                'title' => 'Kuis Publik Mentor',
                'is_public' => true,
            ])
            ->assertRedirect();

        $mentorPublicQuiz = Quiz::query()->where('title', 'Kuis Publik Mentor')->firstOrFail();
        $this->assertSame(ListingStatus::PendingReview, $mentorPublicQuiz->status);

        $this->get(route('quiz-runner.show', $mentorPublicQuiz))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.quizzes.publish', $mentorPublicQuiz))
            ->assertRedirect();

        $question = QuizQuestion::factory()->create(['quiz_id' => $mentorPublicQuiz->id, 'points' => 20]);
        $correct = QuizOption::factory()->create(['quiz_question_id' => $question->id, 'is_correct' => true]);

        $start = $this->post(route('quiz-runner.start', $mentorPublicQuiz))
            ->assertCreated();

        $attemptId = $start->json('attempt_id');
        $guestToken = $start->json('guest_token');

        $this->post(route('quiz-runner.submit', [$mentorPublicQuiz, $attemptId]), [
            'guest_token' => $guestToken,
            'answers' => [$question->id => $correct->id],
        ])
            ->assertOk()
            ->assertJsonPath('score', 100)
            ->assertJsonPath('passed', true);
    }
}
