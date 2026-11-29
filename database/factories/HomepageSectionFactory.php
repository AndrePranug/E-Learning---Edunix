<?php

namespace Database\Factories;

use App\Models\HomepageSection;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<HomepageSection>
 */
class HomepageSectionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => 'section_'.Str::lower(Str::random(6)),
            'title' => fake()->sentence(3),
            'subtitle' => fake()->sentence(),
            'is_visible' => true,
            'sort_order' => 0,
            'payload' => [],
        ];
    }
}
