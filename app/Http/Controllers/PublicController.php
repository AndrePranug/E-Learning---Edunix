<?php

namespace App\Http\Controllers;

use App\Support\DemoMarketplaceData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'categories' => DemoMarketplaceData::categories(),
            'courses' => DemoMarketplaceData::courses(),
            'digitalProducts' => DemoMarketplaceData::digitalProducts(),
            'mentors' => DemoMarketplaceData::mentors(),
            'freeQuizzes' => DemoMarketplaceData::freeQuizzes(),
            'learnerStories' => DemoMarketplaceData::learnerStories(),
            'faqs' => DemoMarketplaceData::faqs(),
        ]);
    }

    public function coursesIndex(Request $request): View
    {
        $q = trim($request->string('q')->toString());
        $category = $request->string('kategori')->toString();
        $level = $request->string('level')->toString();
        $priceFilter = $request->string('harga')->toString();
        $sort = $request->string('urutkan')->toString() ?: 'terbaru';

        $courses = collect(DemoMarketplaceData::courses())
            ->when($q !== '', function ($collection) use ($q) {
                $needle = mb_strtolower($q);
                return $collection->filter(fn (array $course) =>
                    str_contains(mb_strtolower($course['title']), $needle)
                    || str_contains(mb_strtolower($course['mentor']), $needle)
                    || str_contains(mb_strtolower($course['category']), $needle)
                );
            })
            ->when($category !== '', fn ($c) => $c->where('category_slug', $category))
            ->when($level !== '', fn ($c) => $c->where('level', $level))
            ->when($priceFilter === 'diskon', fn ($c) => $c->filter(fn (array $course) => ! empty($course['discount_price'])))
            ->when($priceFilter === 'hemat', fn ($c) => $c->filter(fn (array $course) => ($course['discount_price'] ?? $course['price']) <= 250000));

        $courses = match ($sort) {
            'harga-terendah' => $courses->sortBy(fn (array $c) => $c['discount_price'] ?? $c['price']),
            'harga-tertinggi' => $courses->sortByDesc(fn (array $c) => $c['discount_price'] ?? $c['price']),
            'rating' => $courses->sortByDesc('rating'),
            default => $courses,
        };

        $perPage = 6;
        $total = $courses->count();
        $totalPages = max(1, (int) ceil($total / $perPage));
        $currentPage = max(1, min($totalPages, (int) $request->integer('page', 1)));
        $paginatedCourses = $courses->values()->forPage($currentPage, $perPage)->all();

        return view('pages.courses.index', [
            'courses' => $paginatedCourses,
            'totalCourses' => $total,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'categories' => DemoMarketplaceData::categories(),
            'filters' => [
                'q' => $q,
                'kategori' => $category,
                'level' => $level,
                'harga' => $priceFilter,
                'urutkan' => $sort,
            ],
        ]);
    }

    public function coursesShow(string $slug): View
    {
        $allCourses = collect(DemoMarketplaceData::courses());
        $course = $allCourses->firstWhere('slug', $slug);

        abort_if(! $course, 404);

        $mentor = collect(DemoMarketplaceData::mentors())->firstWhere('slug', $course['mentor_slug']);
        $relatedCourses = $allCourses
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values()
            ->all();

        return view('pages.courses.show', [
            'course' => $course,
            'mentor' => $mentor,
            'relatedCourses' => $relatedCourses,
        ]);
    }

    public function mentorsIndex(Request $request): View
    {
        $q = trim($request->string('q')->toString());

        $mentors = collect(DemoMarketplaceData::mentors())
            ->when($q !== '', function ($collection) use ($q) {
                $needle = mb_strtolower($q);
                return $collection->filter(fn (array $mentor) =>
                    str_contains(mb_strtolower($mentor['name']), $needle)
                    || str_contains(mb_strtolower($mentor['expertise']), $needle)
                    || str_contains(mb_strtolower($mentor['bio']), $needle)
                );
            })
            ->values()
            ->all();

        return view('pages.mentors.index', [
            'mentors' => $mentors,
            'q' => $q,
        ]);
    }

    public function mentorsShow(string $slug): View
    {
        $mentor = collect(DemoMarketplaceData::mentors())->firstWhere('slug', $slug);

        abort_if(! $mentor, 404);

        $courses = collect(DemoMarketplaceData::courses())
            ->where('mentor_slug', $slug)
            ->values()
            ->all();

        $products = collect(DemoMarketplaceData::digitalProducts())
            ->where('creator_slug', $slug)
            ->values()
            ->all();

        return view('pages.mentors.show', [
            'mentor' => $mentor,
            'courses' => $courses,
            'products' => $products,
        ]);
    }

    public function productsIndex(Request $request): View
    {
        $q = trim($request->string('q')->toString());
        $type = $request->string('tipe')->toString();
        $sort = $request->string('urutkan')->toString() ?: 'terbaru';

        $products = collect(DemoMarketplaceData::digitalProducts())
            ->when($q !== '', function ($collection) use ($q) {
                $needle = mb_strtolower($q);
                return $collection->filter(fn (array $product) =>
                    str_contains(mb_strtolower($product['title']), $needle)
                    || str_contains(mb_strtolower($product['creator']), $needle)
                    || str_contains(mb_strtolower($product['type']), $needle)
                );
            })
            ->when($type !== '', fn ($c) => $c->where('type_slug', $type));

        $products = match ($sort) {
            'harga-terendah' => $products->sortBy(fn (array $p) => $p['discount_price'] ?? $p['price']),
            'harga-tertinggi' => $products->sortByDesc(fn (array $p) => $p['discount_price'] ?? $p['price']),
            default => $products,
        };

        return view('pages.products.index', [
            'products' => $products->values()->all(),
            'filters' => [
                'q' => $q,
                'tipe' => $type,
                'urutkan' => $sort,
            ],
        ]);
    }

    public function productsShow(string $slug): View
    {
        $allProducts = collect(DemoMarketplaceData::digitalProducts());
        $product = $allProducts->firstWhere('slug', $slug);

        abort_if(! $product, 404);

        $relatedProducts = $allProducts
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values()
            ->all();

        return view('pages.products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    public function quizzesIndex(Request $request): View
    {
        $difficulty = $request->string('level')->toString();

        $quizzes = collect(DemoMarketplaceData::freeQuizzes())
            ->when($difficulty !== '', fn ($c) => $c->where('difficulty', $difficulty))
            ->values()
            ->all();

        return view('pages.quizzes.index', [
            'quizzes' => $quizzes,
            'difficulty' => $difficulty,
        ]);
    }

    public function quizzesShow(string $slug): View
    {
        $quiz = collect(DemoMarketplaceData::freeQuizzes())->firstWhere('slug', $slug);

        abort_if(! $quiz, 404);

        return view('pages.quizzes.show', [
            'quiz' => $quiz,
        ]);
    }

    public function blogIndex(Request $request): View
    {
        $category = $request->string('kategori')->toString();

        $allArticles = collect(DemoMarketplaceData::blogArticles());
        $categories = $allArticles->pluck('category')->unique()->values()->all();

        $articles = $allArticles
            ->when($category !== '', fn ($c) => $c->where('category', $category))
            ->values()
            ->all();

        return view('pages.blog.index', [
            'articles' => $articles,
            'categories' => $categories,
            'activeCategory' => $category,
        ]);
    }

    public function blogShow(string $slug): View
    {
        $allArticles = collect(DemoMarketplaceData::blogArticles());
        $article = $allArticles->firstWhere('slug', $slug);

        abort_if(! $article, 404);

        $relatedArticles = $allArticles
            ->where('slug', '!=', $slug)
            ->take(2)
            ->values()
            ->all();

        return view('pages.blog.show', [
            'article' => $article,
            'relatedArticles' => $relatedArticles,
        ]);
    }

    public function about(): View
    {
        return view('pages.static.about');
    }

    public function contact(): View
    {
        return view('pages.static.contact');
    }

    public function terms(): View
    {
        return view('pages.static.legal', [
            'title' => 'Syarat & Ketentuan',
            'updatedLabel' => 'Dokumen UI-first (Draft)',
            'sections' => [
                [
                    'heading' => '1. Model Pembelian Satuan',
                    'body' => 'Learnix menyediakan kelas online dan produk digital yang dibeli secara satuan per item. Tidak ada biaya langganan bulanan wajib bagi pembeli.',
                ],
                [
                    'heading' => '2. Hak Akses Materi & Produk Digital',
                    'body' => 'Akses kelas diberikan kepada akun pembeli setelah pembayaran terkonfirmasi. File produk digital hanya diperuntukkan bagi penggunaan pribadi atau sesuai lisensi yang tercantum pada halaman produk.',
                ],
                [
                    'heading' => '3. Ketentuan Konten Mentor',
                    'body' => 'Setiap kelas dan produk digital yang diajukan oleh mentor akan melalui proses peninjauan oleh admin sebelum diterbitkan di katalog publik.',
                ],
            ],
        ]);
    }

    public function privacy(): View
    {
        return view('pages.static.legal', [
            'title' => 'Kebijakan Privasi',
            'updatedLabel' => 'Dokumen UI-first (Draft)',
            'sections' => [
                [
                    'heading' => '1. Data yang Dikumpulkan',
                    'body' => 'Ketika sistem autentikasi dan transaksi aktif pada fase backend, platform hanya mengumpulkan informasi yang diperlukan untuk akses akun, pencatatan progres belajar, dan verifikasi pembelian.',
                ],
                [
                    'heading' => '2. Keamanan File & Transaksi',
                    'body' => 'Unduhan produk digital dan akses kelas privat dilindungi oleh pemeriksaan hak akses di sisi server.',
                ],
                [
                    'heading' => '3. Kuis Publik Tanpa Login',
                    'body' => 'Pengunjung dapat mengerjakan kuis gratis publik tanpa membuat akun. Hasil evaluasi ditampilkan langsung di sesi tersebut.',
                ],
            ],
        ]);
    }

    public function upcoming(Request $request, string $sectionTitle, string $phaseLabel, string $description): View
    {
        return view('pages.upcoming', [
            'sectionTitle' => $sectionTitle,
            'phaseLabel' => $phaseLabel,
            'description' => $description,
            'searchQuery' => $request->string('q')->toString(),
            'categoryFilter' => $request->string('kategori')->toString(),
        ]);
    }
}
