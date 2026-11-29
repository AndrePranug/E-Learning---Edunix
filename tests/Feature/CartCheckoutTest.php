<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(MarketplaceSeeder::class);
    }

    public function test_cart_checkout_and_remaining_dashboard_pages_render(): void
    {
        $mentor = User::query()->where('email', 'raka.mentor@edunix.test')->firstOrFail();
        $admin = User::query()->where('email', 'admin@edunix.id')->firstOrFail();

        $this->get(route('cart.index'))
            ->assertStatus(200)
            ->assertSee('Keranjang Belanja');

        $this->get(route('checkout.index'))
            ->assertStatus(200)
            ->assertSee('Checkout Pesanan')
            ->assertSee('Pilih Metode Pembayaran');

        $this->get(route('checkout.pending'))
            ->assertStatus(200)
            ->assertSee('Menunggu Pembayaran');

        $this->get(route('checkout.success'))
            ->assertStatus(200)
            ->assertSee('Pembayaran Berhasil Dikonfirmasi');

        $this->get(route('checkout.failed'))
            ->assertStatus(200)
            ->assertSee('Pembayaran Gagal');

        $this->actingAs($mentor)
            ->get(route('mentor.quizzes'))
            ->assertStatus(200)
            ->assertSee('Pengaturan Kuis');

        $this->actingAs($admin)
            ->get(route('admin.reports'))
            ->assertStatus(200)
            ->assertSee('Laporan & Ringkasan Penjualan');
    }
}
