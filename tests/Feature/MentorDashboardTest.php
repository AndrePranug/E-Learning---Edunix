<?php

namespace Tests\Feature;

use Tests\TestCase;

class MentorDashboardTest extends TestCase
{
    public function test_mentor_dashboard_pages_render_successfully(): void
    {
        $this->get(route('mentor.overview'))
            ->assertStatus(200)
            ->assertSee('Pendapatan Bersih')
            ->assertSee('Saldo Tersedia');

        $this->get(route('mentor.courses'))
            ->assertStatus(200)
            ->assertSee('Laravel 13 Monolith');

        $this->get(route('mentor.course-builder'))
            ->assertStatus(200)
            ->assertSee('Informasi Dasar Kelas');

        $this->get(route('mentor.course-builder', 'laravel-13-monolith-untuk-marketplace'))
            ->assertStatus(200)
            ->assertSee('Edit Kelas');

        $this->get(route('mentor.products'))
            ->assertStatus(200)
            ->assertSee('Tambah Produk Digital');

        $this->get(route('mentor.learners'))
            ->assertStatus(200)
            ->assertSee('Bagus Santoso');

        $this->get(route('mentor.earnings'))
            ->assertStatus(200)
            ->assertSee('Transparansi Komisi');

        $this->get(route('mentor.payouts'))
            ->assertStatus(200)
            ->assertSee('Ajukan Payout');

        $this->get(route('mentor.profile'))
            ->assertStatus(200)
            ->assertSee('Profil Publik Mentor');
    }
}
