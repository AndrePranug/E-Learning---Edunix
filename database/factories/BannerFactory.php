<?php

namespace Database\Factories;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Banner>
 */
class BannerFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'subtitle' => fake()->sentence(10),
            'cta_label' => 'Jelajahi Kelas',
            'cta_url' => '/kelas',
            'placement' => 'hero',
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
