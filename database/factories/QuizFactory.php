<?php

namespace Database\Factories;

use App\Enums\ListingStatus;
use App\Enums\QuizDifficulty;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Quiz>
 */
class QuizFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'creator_id' => User::factory()->mentor(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'description' => fake()->sentence(),
            'instructions' => 'Pilih satu jawaban yang paling tepat.',
            'difficulty' => QuizDifficulty::Beginner,
            'duration_minutes' => 15,
            'max_attempts' => null,
            'passing_score' => 70,
            'randomize_questions' => false,
            'show_result' => true,
            'show_explanation' => true,
            'is_required_for_completion' => false,
            'is_public' => false,
            'status' => ListingStatus::Published,
            'published_at' => now(),
        ];
    }

    public function publicFree(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_public' => true,
            'course_id' => null,
            'status' => ListingStatus::Published,
            'published_at' => now(),
        ]);
    }
}
