<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthUiTest extends TestCase
{
    public function test_authentication_ui_pages_render_successfully(): void
    {
        $this->get(route('login'))
            ->assertStatus(200)
            ->assertSee('Masuk ke Akun Anda')
            ->assertSee('Masuk dengan Google');

        $this->get(route('register'))
            ->assertStatus(200)
            ->assertSee('Buat Akun Learnix')
            ->assertSee('Daftar dengan Google');

        $this->get(route('password.request'))
            ->assertStatus(200)
            ->assertSee('Lupa Kata Sandi');

        $this->get(route('password.reset'))
            ->assertStatus(200)
            ->assertSee('Atur Ulang Kata Sandi');

        $this->get(route('verification.notice'))
            ->assertStatus(200)
            ->assertSee('Periksa Kotak Masuk Email Anda');
    }
}
