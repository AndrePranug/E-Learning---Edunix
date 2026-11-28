<?php

namespace Tests\Feature;

use Tests\TestCase;

class CartCheckoutTest extends TestCase
{
    public function test_cart_checkout_and_remaining_frontend_pages_render(): void
    {
        $this->get(route('cart.index'))
            ->assertStatus(200)
            ->assertSee('Keranjang Belanja')
            ->assertSee('Ringkasan Pesanan');

        $this->get(route('checkout.index'))
            ->assertStatus(200)
            ->assertSee('Checkout Pesanan')
            ->assertSee('Pilih Metode Pembayaran');

        $this->get(route('checkout.pending'))
            ->assertStatus(200)
            ->assertSee('Menunggu Pembayaran');

        $this->get(route('checkout.success'))
            ->assertStatus(200)
            ->assertSee('UI Preview');

        $this->get(route('checkout.failed'))
            ->assertStatus(200)
            ->assertSee('Pembayaran Gagal');

        $this->get(route('mentor.quizzes'))
            ->assertStatus(200)
            ->assertSee('Pengaturan Kuis');

        $this->get(route('admin.reports'))
            ->assertStatus(200)
            ->assertSee('Laporan & Ringkasan Penjualan');
    }
}
