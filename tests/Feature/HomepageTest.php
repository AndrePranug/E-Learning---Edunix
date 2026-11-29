<?php

namespace Tests\Feature;

use Database\Seeders\MarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(MarketplaceSeeder::class);
    }

    public function test_public_homepage_renders_successfully(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Edunix');
        $response->assertSee('Belajar Kapan Saja, Tingkatkan Keahlian Nyata.');
        $response->assertSee('Kelas Unggulan Pilihan');
        $response->assertSee('Produk Digital Siap Pakai');
        $response->assertSee('Kuis Gratis Publik');
        $response->assertSee('Pertanyaan yang Sering Diajukan');
    }

    public function test_public_navigation_routes_resolve_without_errors(): void
    {
        $routes = [
            route('courses.index'),
            route('courses.index', ['q' => 'Laravel']),
            route('courses.show', 'laravel-13-monolith-untuk-marketplace'),
            route('products.index'),
            route('products.show', 'template-keuangan-freelancer-2026'),
            route('quizzes.index'),
            route('quizzes.show', 'dasar-arsitektur-web-modern'),
            route('mentors.index'),
            route('mentors.show', 'raka-pratama'),
            route('blog.index'),
            route('about'),
            route('contact'),
            route('terms'),
            route('privacy'),
            route('login'),
            route('register'),
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertStatus(200);
        }
    }
}
