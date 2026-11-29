<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Product;
use App\Models\Quiz;
use App\Services\PublicCatalogService;
use App\Services\UiViewDataMapper;
use App\Support\DemoMarketplaceData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function __construct(
        private readonly PublicCatalogService $catalogService,
        private readonly UiViewDataMapper $mapper,
    ) {}

    public function home(): View
    {
        $homepage = $this->catalogService->homepageData();
        $quizzes = Quiz::query()->publishedPublic()->with(['category', 'questions.options'])->limit(3)->get();

        return view('pages.home', [
            'categories' => $homepage['categories']->map(fn ($c) => $this->mapper->mapCategory($c))->all(),
            'courses' => $homepage['featured_courses']->map(fn ($c) => $this->mapper->mapCourse($c))->all(),
            'digitalProducts' => $homepage['featured_products']->map(fn ($p) => $this->mapper->mapProduct($p))->all(),
            'mentors' => $homepage['mentors']->map(fn ($m) => $this->mapper->mapMentor($m))->all(),
            'freeQuizzes' => $quizzes->map(fn ($q) => $this->mapper->mapQuiz($q))->all(),
            'learnerStories' => DemoMarketplaceData::learnerStories(),
            'faqs' => DemoMarketplaceData::faqs(),
        ]);
    }

    public function coursesIndex(Request $request): View
    {
        $filters = [
            'q' => trim($request->string('q')->toString()),
            'kategori' => $request->string('kategori')->toString(),
            'level' => $request->string('level')->toString(),
            'harga' => $request->string('harga')->toString(),
            'urutkan' => $request->string('urutkan')->toString() ?: 'terbaru',
        ];

        $paginator = $this->catalogService->paginatePublishedCourses($filters, perPage: 6);

        return view('pages.courses.index', [
            'courses' => $paginator->getCollection()->map(fn ($c) => $this->mapper->mapCourse($c))->all(),
            'totalCourses' => $paginator->total(),
            'currentPage' => $paginator->currentPage(),
            'totalPages' => max(1, $paginator->lastPage()),
            'categories' => $this->catalogService->activeCategories()->map(fn ($c) => $this->mapper->mapCategory($c))->all(),
            'filters' => $filters,
        ]);
    }

    public function coursesShow(string $slug): View
    {
        $courseModel = $this->catalogService->findPublishedCourseBySlug($slug);
        abort_if($courseModel === null, 404);

        $mentorModel = $courseModel->mentor?->mentorProfile;
        $relatedModels = Course::query()
            ->published()
            ->where('id', '!=', $courseModel->id)
            ->with(['category', 'mentor.mentorProfile'])
            ->limit(3)
            ->get();

        return view('pages.courses.show', [
            'course' => $this->mapper->mapCourse($courseModel),
            'mentor' => $mentorModel !== null ? $this->mapper->mapMentor($mentorModel) : null,
            'relatedCourses' => $relatedModels->map(fn ($c) => $this->mapper->mapCourse($c))->all(),
        ]);
    }

    public function mentorsIndex(Request $request): View
    {
        $q = trim($request->string('q')->toString());
        $mentors = $this->catalogService->approvedMentors($q);

        return view('pages.mentors.index', [
            'mentors' => $mentors->map(fn ($m) => $this->mapper->mapMentor($m))->all(),
            'q' => $q,
        ]);
    }

    public function mentorsShow(string $slug): View
    {
        $mentorModel = $this->catalogService->findApprovedMentorBySlug($slug);
        abort_if($mentorModel === null, 404);

        return view('pages.mentors.show', [
            'mentor' => $this->mapper->mapMentor($mentorModel),
            'courses' => $mentorModel->courses->map(fn ($c) => $this->mapper->mapCourse($c))->all(),
            'products' => $mentorModel->products->map(fn ($p) => $this->mapper->mapProduct($p))->all(),
        ]);
    }

    public function productsIndex(Request $request): View
    {
        $filters = [
            'q' => trim($request->string('q')->toString()),
            'tipe' => $request->string('tipe')->toString(),
            'urutkan' => $request->string('urutkan')->toString() ?: 'terbaru',
        ];

        $paginator = $this->catalogService->paginatePublishedProducts($filters, perPage: 12);

        return view('pages.products.index', [
            'products' => $paginator->getCollection()->map(fn ($p) => $this->mapper->mapProduct($p))->all(),
            'filters' => $filters,
        ]);
    }

    public function productsShow(string $slug): View
    {
        $productModel = $this->catalogService->findPublishedProductBySlug($slug);
        abort_if($productModel === null, 404);

        $relatedModels = Product::query()
            ->published()
            ->where('id', '!=', $productModel->id)
            ->with(['category', 'mentor.mentorProfile'])
            ->limit(3)
            ->get();

        return view('pages.products.show', [
            'product' => $this->mapper->mapProduct($productModel),
            'relatedProducts' => $relatedModels->map(fn ($p) => $this->mapper->mapProduct($p))->all(),
        ]);
    }

    public function quizzesIndex(Request $request): View
    {
        $difficulty = $request->string('level')->toString();
        $difficultyEnumValue = match (mb_strtolower($difficulty)) {
            'pemula' => 'beginner',
            'menengah' => 'intermediate',
            'lanjutan' => 'advanced',
            default => $difficulty,
        };

        $quizzes = Quiz::query()
            ->publishedPublic()
            ->with(['category', 'questions.options'])
            ->when($difficultyEnumValue !== '', fn ($q) => $q->where('difficulty', $difficultyEnumValue))
            ->get();

        return view('pages.quizzes.index', [
            'quizzes' => $quizzes->map(fn ($q) => $this->mapper->mapQuiz($q))->all(),
            'difficulty' => $difficulty,
        ]);
    }

    public function quizzesShow(string $slug): View
    {
        $quizModel = Quiz::query()
            ->publishedPublic()
            ->with(['category', 'questions.options'])
            ->where('slug', $slug)
            ->first();

        abort_if($quizModel === null, 404);

        return view('pages.quizzes.show', [
            'quiz' => $this->mapper->mapQuiz($quizModel),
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
            'updatedLabel' => 'Berlaku per November 2026',
            'sections' => [
                [
                    'heading' => '1. Model Pembelian Satuan',
                    'body' => 'Edunix menyediakan kelas online dan produk digital yang dibeli secara satuan per item. Tidak ada biaya langganan bulanan wajib bagi pembeli.',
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
            'updatedLabel' => 'Berlaku per November 2026',
            'sections' => [
                [
                    'heading' => '1. Data yang Dikumpulkan',
                    'body' => 'Platform hanya mengumpulkan informasi yang diperlukan untuk akses akun, pencatatan progres belajar, dan verifikasi pembelian.',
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
