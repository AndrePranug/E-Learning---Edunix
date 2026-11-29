<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuyerDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(MarketplaceSeeder::class);
    }

    public function test_guest_is_redirected_from_buyer_dashboard(): void
    {
        $this->get(route('buyer.overview'))->assertRedirect(route('login'));
    }

    public function test_buyer_dashboard_pages_render_with_database_data(): void
    {
        $buyer = User::query()->where('email', 'bagus.demo@edunix.test')->firstOrFail();

        $this->actingAs($buyer)
            ->get(route('buyer.overview'))
            ->assertStatus(200)
            ->assertSee('Lanjutkan Belajar')
            ->assertSee('Bagus Santoso');

        $this->actingAs($buyer)
            ->get(route('buyer.courses'))
            ->assertStatus(200)
            ->assertSee('Laravel 13 Monolith');

        $this->actingAs($buyer)
            ->get(route('buyer.player', 'laravel-13-monolith-untuk-marketplace'))
            ->assertStatus(200)
            ->assertSee('Kurikulum Kelas')
            ->assertSee('Tandai Selesai');

        $this->actingAs($buyer)
            ->get(route('buyer.player', 'kelas-tidak-ada'))
            ->assertStatus(404);

        $this->actingAs($buyer)
            ->get(route('buyer.products'))
            ->assertStatus(200)
            ->assertSee('Workbook Keuangan');

        $this->actingAs($buyer)
            ->get(route('buyer.quizzes'))
            ->assertStatus(200)
            ->assertSee('Riwayat Kuis');

        $this->actingAs($buyer)
            ->get(route('buyer.transactions'))
            ->assertStatus(200)
            ->assertSee('ORD-DEMO-20261122');

        $this->actingAs($buyer)
            ->get(route('buyer.profile'))
            ->assertStatus(200)
            ->assertSee('Informasi Profil');
    }
}
