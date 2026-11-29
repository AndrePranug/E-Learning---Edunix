<?php

namespace Database\Factories;

use App\Enums\CourseLevel;
use App\Enums\ListingStatus;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'mentor_id' => User::factory()->mentor(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'level' => CourseLevel::Beginner,
            'language' => 'id',
            'duration_minutes' => 180,
            'learning_outcomes' => ['Memahami konsep dasar', 'Membangun studi kasus'],
            'requirements' => ['Komputer & koneksi internet'],
            'target_audience' => ['Pemula hingga menengah'],
            'price' => 299000,
            'discount_price' => null,
            'status' => ListingStatus::Draft,
            'is_featured' => false,
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ListingStatus::Published,
            'published_at' => now(),
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
