<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(MarketplaceSeeder::class);
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        $mentor = User::query()->where('email', 'raka.mentor@edunix.test')->firstOrFail();

        $this->actingAs($mentor)
            ->get(route('admin.overview'))
            ->assertForbidden();
    }

    public function test_admin_dashboard_pages_render_with_database_data(): void
    {
        $admin = User::query()->where('email', 'admin@edunix.id')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.overview'))
            ->assertStatus(200)
            ->assertSee('Antrean Moderasi Konten')
            ->assertSee('Pendapatan Platform');

        $this->actingAs($admin)
            ->get(route('admin.users'))
            ->assertStatus(200)
            ->assertSee('Bagus Santoso')
            ->assertSee('Raka Pratama');

        $this->actingAs($admin)
            ->get(route('admin.moderation'))
            ->assertStatus(200)
            ->assertSee('Tinjau Konten');

        $this->actingAs($admin)
            ->get(route('admin.orders'))
            ->assertStatus(200)
            ->assertSee('ORD-DEMO-20261122');

        $this->actingAs($admin)
            ->get(route('admin.commissions'))
            ->assertStatus(200)
            ->assertSee('Kalkulator Pratinjau Komisi');

        $this->actingAs($admin)
            ->get(route('admin.payouts'))
            ->assertStatus(200)
            ->assertSee('PO-DEMO-20261125');

        $this->actingAs($admin)
            ->get(route('admin.content'))
            ->assertStatus(200)
            ->assertSee('Kategori');

        $this->actingAs($admin)
            ->get(route('admin.audit-logs'))
            ->assertStatus(200)
            ->assertSee('commission.updated');
    }
}
