<?php

namespace Database\Factories;

use App\Enums\ListingStatus;
use App\Enums\ProductType;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(3);

        return [
            'mentor_id' => User::factory()->mentor(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'product_type' => ProductType::Template,
            'price' => 99000,
            'discount_price' => null,
            'is_bundle' => false,
            'bundle_contents' => null,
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

    public function bundle(): static
    {
        return $this->state(fn (array $attributes) => [
            'product_type' => ProductType::Bundle,
            'is_bundle' => true,
            'bundle_contents' => ['Workbook PDF', 'Template Spreadsheet'],
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
