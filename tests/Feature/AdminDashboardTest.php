<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    public function test_admin_dashboard_pages_render_successfully(): void
    {
        $this->get(route('admin.overview'))
            ->assertStatus(200)
            ->assertSee('Antrean Moderasi Konten')
            ->assertSee('Pendapatan Platform');

        $this->get(route('admin.users'))
            ->assertStatus(200)
            ->assertSee('Bagus Santoso')
            ->assertSee('Raka Pratama');

        $this->get(route('admin.moderation'))
            ->assertStatus(200)
            ->assertSee('Tinjau Konten');

        $this->get(route('admin.orders'))
            ->assertStatus(200)
            ->assertSee('ORD-DEMO-20261122');

        $this->get(route('admin.commissions'))
            ->assertStatus(200)
            ->assertSee('Kalkulator Pratinjau Komisi');

        $this->get(route('admin.payouts'))
            ->assertStatus(200)
            ->assertSee('PO-DEMO-20261125');

        $this->get(route('admin.content'))
            ->assertStatus(200)
            ->assertSee('Kategori');

        $this->get(route('admin.audit-logs'))
            ->assertStatus(200)
            ->assertSee('commission.updated');
    }
}
