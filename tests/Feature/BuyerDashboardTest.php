<?php

namespace Tests\Feature;

use Tests\TestCase;

class BuyerDashboardTest extends TestCase
{
    public function test_buyer_dashboard_pages_render_successfully(): void
    {
        $this->get(route('buyer.overview'))
            ->assertStatus(200)
            ->assertSee('Lanjutkan Belajar')
            ->assertSee('Bagus Santoso');

        $this->get(route('buyer.courses'))
            ->assertStatus(200)
            ->assertSee('Laravel 13 Monolith');

        $this->get(route('buyer.player', 'laravel-13-monolith-untuk-marketplace'))
            ->assertStatus(200)
            ->assertSee('Kurikulum Kelas')
            ->assertSee('Tandai Selesai');

        $this->get(route('buyer.player', 'kelas-tidak-ada'))
            ->assertStatus(404);

        $this->get(route('buyer.products'))
            ->assertStatus(200)
            ->assertSee('Workbook Keuangan');

        $this->get(route('buyer.quizzes'))
            ->assertStatus(200)
            ->assertSee('Riwayat Kuis');

        $this->get(route('buyer.transactions'))
            ->assertStatus(200)
            ->assertSee('ORD-DEMO-20261114');

        $this->get(route('buyer.profile'))
            ->assertStatus(200)
            ->assertSee('Informasi Profil');
    }
}
