<?php

namespace Database\Factories;

use App\Enums\MentorStatus;
use App\Models\MentorProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<MentorProfile>
 */
class MentorProfileFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->name();

        return [
            'user_id' => User::factory(),
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
            'display_name' => $name,
            'headline' => fake()->jobTitle(),
            'expertise' => 'Web Development & Architecture',
            'bio' => fake()->paragraph(),
            'social_links' => [],
            'status' => MentorStatus::Pending,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => MentorStatus::Approved,
            'approved_at' => now(),
        ]);
    }
}
