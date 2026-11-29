<?php

namespace Tests\Feature;

use Database\Seeders\MarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(MarketplaceSeeder::class);
    }

    public function test_course_catalog_filtering_and_empty_state(): void
    {
        $this->get(route('courses.index'))
            ->assertStatus(200)
            ->assertSee('Katalog Kelas Online')
            ->assertSee('Laravel 13 Monolith');

        $this->get(route('courses.index', ['q' => 'SQL']))
            ->assertStatus(200)
            ->assertSee('SQL Praktis');

        $this->get(route('courses.index', ['q' => 'query-yang-tidak-mungkin-ada-999']))
            ->assertStatus(200)
            ->assertSee('Tidak ada kelas yang sesuai');
    }

    public function test_course_detail_and_404(): void
    {
        $this->get(route('courses.show', 'laravel-13-monolith-untuk-marketplace'))
            ->assertStatus(200)
            ->assertSee('Kurikulum Kelas')
            ->assertSee('Yang Akan Anda Pelajari');

        $this->get(route('courses.show', 'kelas-tidak-ada'))
            ->assertStatus(404);
    }

    public function test_mentor_directory_and_profile(): void
    {
        $this->get(route('mentors.index'))
            ->assertStatus(200)
            ->assertSee('Raka Pratama');

        $this->get(route('mentors.show', 'nadia-kusuma'))
            ->assertStatus(200)
            ->assertSee('Nadia Kusuma')
            ->assertSee('Kelas yang Diterbitkan');

        $this->get(route('mentors.show', 'mentor-tidak-ada'))
            ->assertStatus(404);
    }

    public function test_digital_product_catalog_and_detail(): void
    {
        $this->get(route('products.index', ['tipe' => 'bundle']))
            ->assertStatus(200)
            ->assertSee('Bundle Komponen Desain');

        $this->get(route('products.show', 'template-keuangan-freelancer-2026'))
            ->assertStatus(200)
            ->assertSee('Workbook Keuangan');

        $this->get(route('products.show', 'produk-tidak-ada'))
            ->assertStatus(404);
    }

    public function test_free_quiz_listing_and_runner(): void
    {
        $this->get(route('quizzes.index', ['level' => 'Pemula']))
            ->assertStatus(200)
            ->assertSee('Dasar Arsitektur Web');

        $this->get(route('quizzes.show', 'dasar-arsitektur-web-modern'))
            ->assertStatus(200)
            ->assertSee('Mulai Kerjakan Kuis');

        $this->get(route('quizzes.show', 'kuis-tidak-ada'))
            ->assertStatus(404);
    }

    public function test_blog_and_static_pages_render(): void
    {
        $this->get(route('blog.index'))
            ->assertStatus(200)
            ->assertSee('Mengapa Belajar per Kelas Lebih Efektif');

        $this->get(route('blog.show', 'memilih-belajar-satuan-dibanding-langganan'))
            ->assertStatus(200)
            ->assertSee('Artikel Lainnya');

        $this->get(route('about'))->assertStatus(200)->assertSee('Untuk Pembeli');
        $this->get(route('contact'))->assertStatus(200)->assertSee('Hubungi Tim Edunix');
        $this->get(route('terms'))->assertStatus(200)->assertSee('Syarat & Ketentuan');
        $this->get(route('privacy'))->assertStatus(200)->assertSee('Kebijakan Privasi');
    }
}
