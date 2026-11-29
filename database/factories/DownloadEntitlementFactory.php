<?php

namespace Database\Factories;

use App\Enums\EnrollmentStatus;
use App\Models\DownloadEntitlement;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DownloadEntitlement>
 */
class DownloadEntitlementFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->buyer(),
            'product_id' => Product::factory()->published(),
            'status' => EnrollmentStatus::Active,
            'download_limit' => null,
            'download_count' => 0,
            'granted_at' => now(),
            'expires_at' => null,
        ];
    }
}
