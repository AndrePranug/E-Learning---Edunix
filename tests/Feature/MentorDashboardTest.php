<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MentorDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(MarketplaceSeeder::class);
    }

    public function test_buyer_cannot_access_mentor_dashboard(): void
    {
        $buyer = User::query()->where('email', 'bagus.demo@edunix.test')->firstOrFail();

        $this->actingAs($buyer)
            ->get(route('mentor.overview'))
            ->assertForbidden();
    }

    public function test_mentor_dashboard_pages_render_with_database_data(): void
    {
        $mentor = User::query()->where('email', 'raka.mentor@edunix.test')->firstOrFail();

        $this->actingAs($mentor)
            ->get(route('mentor.overview'))
            ->assertStatus(200)
            ->assertSee('Pendapatan Bersih')
            ->assertSee('Saldo Tersedia');

        $this->actingAs($mentor)
            ->get(route('mentor.courses'))
            ->assertStatus(200)
            ->assertSee('Laravel 13 Monolith');

        $this->actingAs($mentor)
            ->get(route('mentor.course-builder'))
            ->assertStatus(200)
            ->assertSee('Informasi Dasar Kelas');

        $this->actingAs($mentor)
            ->get(route('mentor.course-builder', 'laravel-13-monolith-untuk-marketplace'))
            ->assertStatus(200)
            ->assertSee('Edit Kelas');

        $this->actingAs($mentor)
            ->get(route('mentor.products'))
            ->assertStatus(200)
            ->assertSee('Tambah Produk Digital');

        $this->actingAs($mentor)
            ->get(route('mentor.learners'))
            ->assertStatus(200)
            ->assertSee('Bagus Santoso');

        $this->actingAs($mentor)
            ->get(route('mentor.earnings'))
            ->assertStatus(200)
            ->assertSee('Transparansi Komisi');

        $this->actingAs($mentor)
            ->get(route('mentor.payouts'))
            ->assertStatus(200)
            ->assertSee('Ajukan Payout');

        $this->actingAs($mentor)
            ->get(route('mentor.profile'))
            ->assertStatus(200)
            ->assertSee('Profil Publik Mentor');
    }
}
