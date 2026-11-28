<x-layouts.public
    title="Learnix — Platform E-Learning & Produk Digital"
    description="Belajar keterampilan praktis bersama mentor berpengalaman melalui kelas online satuan, produk digital siap pakai, dan kuis gratis."
    :headerDark="true"
>
    {{-- 1. HERO SECTION --}}
    <section class="bg-navy-950 text-white border-b border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-18 lg:px-8 lg:py-22">
            <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-7">
                    <p class="inline-flex items-center gap-2 rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-medium text-cyan-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span>
                        Platform kelas online &amp; produk digital
                    </p>

                    <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-white sm:text-5xl lg:leading-[1.12]">
                        Belajar Kapan Saja, Tingkatkan Keahlian Nyata.
                    </h1>

                    <p class="mt-4 max-w-xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        Pilih kelas online atau produk digital yang Anda butuhkan secara satuan—tanpa biaya langganan bulanan. Dipandu langsung oleh mentor praktisi dengan materi video, bacaan, dan kuis terukur.
                    </p>

                    <div class="mt-7 max-w-xl">
                        <x-search-field
                            :action="route('courses.index')"
                            placeholder="Cari kelas Laravel, UI/UX, SQL, atau nama mentor..."
                            buttonLabel="Cari Kelas"
                            :dark="true"
                        />
                        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-slate-300">
                            <span>Topik populer:</span>
                            <a href="{{ route('courses.index', ['kategori' => 'pengembangan-web']) }}" class="text-teal-400 hover:underline">Pengembangan Web</a>
                            <a href="{{ route('courses.index', ['kategori' => 'desain-produk-uiux']) }}" class="text-teal-400 hover:underline">UI/UX Design</a>
                            <a href="{{ route('courses.index', ['kategori' => 'data-bisnis-digital']) }}" class="text-teal-400 hover:underline">Data &amp; Produk Digital</a>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <x-ui.button href="#katalog-unggulan" variant="primary" size="lg">
                            Jelajahi Kelas Unggulan
                        </x-ui.button>
                        <x-ui.button :href="route('quizzes.index')" variant="outline-light" size="lg">
                            Coba Kuis Gratis
                        </x-ui.button>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-2xl border border-white/15 bg-navy-900">
                        <div class="aspect-[4/3] w-full overflow-hidden">
                            <img
                                src="{{ asset('images/hero-learner.jpg') }}"
                                alt="Peserta belajar mandiri menggunakan laptop di meja kerja yang rapi"
                                class="h-full w-full object-cover object-top"
                            >
                        </div>
                        <div class="grid grid-cols-3 divide-x divide-white/10 border-t border-white/10 bg-navy-900/95 px-2 py-3.5 text-center">
                            <div class="px-2">
                                <p class="text-xs font-semibold text-teal-400">Beli Satuan</p>
                                <p class="mt-0.5 text-[11px] text-slate-300">Tanpa langganan</p>
                            </div>
                            <div class="px-2">
                                <p class="text-xs font-semibold text-white">Video &amp; Teks</p>
                                <p class="mt-0.5 text-[11px] text-slate-300">Materi terstruktur</p>
                            </div>
                            <div class="px-2">
                                <p class="text-xs font-semibold text-white">Akses Penuh</p>
                                <p class="mt-0.5 text-[11px] text-slate-300">Belajar fleksibel</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. COURSE CATEGORIES --}}
    <section class="bg-warm py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading
                title="Jelajahi Kategori Pembelajaran"
                subtitle="Temukan jalur belajar terfokus sesuai keterampilan yang ingin Anda bangun saat ini."
            >
                <x-slot:action>
                    <a href="{{ route('courses.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-teal-700 hover:text-teal-600">
                        Semua kategori
                        <x-ui.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </x-slot:action>
            </x-section-heading>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($categories as $category)
                    <x-category-card :category="$category" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. PLATFORM BENEFITS (DISTINCT EDITORIAL LAYOUT) --}}
    <section class="border-y border-border bg-surface py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start lg:gap-12">
                <div class="lg:col-span-5">
                    <h2 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                        Dirancang untuk Belajar Fokus, Bukan Sekadar Menumpuk Materi.
                    </h2>
                    <p class="mt-3 text-base leading-relaxed text-slate-600">
                        Learnix memisahkan kebutuhan belajar Anda menjadi format yang jelas: kelas terstruktur untuk pendalaman keterampilan, serta produk digital untuk kebutuhan kerja harian.
                    </p>
                    <div class="mt-6">
                        <x-ui.button :href="route('about')" variant="outline">
                            Pelajari Cara Kerja Platform
                        </x-ui.button>
                    </div>
                </div>

                <div class="lg:col-span-7 divide-y divide-border rounded-2xl border border-border bg-warm">
                    <div class="flex gap-4 p-6">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-navy-900 text-teal-400">
                            <x-ui.icon name="wallet" class="h-5 w-5" />
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-ink">Transaksi per Kelas atau Produk</h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                Tidak ada kewajiban berlangganan bulanan. Anda hanya membeli kelas atau produk digital yang benar-benar relevan dengan target belajar Anda.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4 p-6">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-navy-900 text-teal-400">
                            <x-ui.icon name="play-circle" class="h-5 w-5" />
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-ink">Kurikulum Video, Teks &amp; Kuis Evaluasi</h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                Setiap kelas tersusun dalam seksi dan pelajaran yang rapi, dilengkapi ringkasan bacaan, file pendukung, serta kuis untuk mengukur pemahaman.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4 p-6">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-navy-900 text-teal-400">
                            <x-ui.icon name="shield-check" class="h-5 w-5" />
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-ink">Kurasi Mentor &amp; Transparansi Pendapatan</h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                Materi ditinjau sebelum terbit agar kualitas terjaga, sementara mentor mendapatkan laporan penjualan dan komisi yang transparan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. FEATURED / POPULAR / LATEST COURSES WITH INTERACTIVE FILTER --}}
    <section
        id="katalog-unggulan"
        x-data="{ activeCategory: 'all', sortTab: 'unggulan' }"
        class="bg-warm py-16 sm:py-20"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading
                title="Kelas Unggulan Pilihan"
                subtitle="Daftar kelas contoh (data demo) dengan silabus terstruktur dan praktik langsung."
            >
                <x-slot:action>
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach (['unggulan' => 'Unggulan', 'populer' => 'Populer', 'terbaru' => 'Terbaru'] as $tKey => $tLabel)
                            <button
                                type="button"
                                @click="sortTab = '{{ $tKey }}'"
                                :class="sortTab === '{{ $tKey }}' ? 'bg-teal-600 text-white border-teal-600' : 'bg-surface text-ink border-border hover:bg-warm-alt'"
                                class="rounded-lg border px-3 py-1.5 text-xs font-semibold transition-colors cursor-pointer"
                            >
                                {{ $tLabel }}
                            </button>
                        @endforeach
                        <x-ui.button :href="route('courses.index')" variant="outline" size="sm">
                            Lihat Semua Kelas
                        </x-ui.button>
                    </div>
                </x-slot:action>
            </x-section-heading>

            {{-- Filter pills --}}
            <div class="mt-7 flex flex-wrap gap-2" role="group" aria-label="Filter kategori kelas unggulan">
                <button
                    type="button"
                    @click="activeCategory = 'all'"
                    :aria-pressed="(activeCategory === 'all').toString()"
                    :class="activeCategory === 'all' ? 'bg-navy-900 text-white border-navy-900' : 'bg-surface text-ink border-border hover:bg-warm-alt'"
                    class="rounded-lg border px-3.5 py-2 text-xs font-semibold transition-colors cursor-pointer"
                >
                    Semua Kategori
                </button>
                @foreach ($categories as $category)
                    <button
                        type="button"
                        @click="activeCategory = '{{ $category['slug'] }}'"
                        :aria-pressed="(activeCategory === '{{ $category['slug'] }}').toString()"
                        :class="activeCategory === '{{ $category['slug'] }}' ? 'bg-navy-900 text-white border-navy-900' : 'bg-surface text-ink border-border hover:bg-warm-alt'"
                        class="rounded-lg border px-3.5 py-2 text-xs font-semibold transition-colors cursor-pointer"
                    >
                        {{ $category['name'] }}
                    </button>
                @endforeach
            </div>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($courses as $course)
                    <div
                        x-show="activeCategory === 'all' || activeCategory === '{{ $course['category_slug'] }}'"
                        x-transition.opacity.duration.150ms
                        class="flex"
                    >
                        <div class="w-full flex [&>article]:w-full">
                            <x-course-card :course="$course" />
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. DIGITAL PRODUCTS + FREE QUIZ BAND --}}
    <section class="border-y border-border bg-surface py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading
                title="Produk Digital Siap Pakai"
                subtitle="Ebook, spreadsheet, template desain, dan bundle file untuk mempercepat pekerjaan Anda."
            >
                <x-slot:action>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-teal-700 hover:text-teal-600">
                        Semua produk digital
                        <x-ui.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </x-slot:action>
            </x-section-heading>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($digitalProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            {{-- Free Quiz Spotlight Band --}}
            <div class="mt-16 rounded-2xl bg-navy-900 p-6 text-white sm:p-10">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center gap-1.5 rounded-md bg-teal-600/20 px-2.5 py-1 text-xs font-semibold text-teal-400">
                            Kuis Gratis Publik
                        </span>
                        <h2 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                            Uji Pemahaman Anda Sebelum Memilih Kelas
                        </h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-300 sm:text-base">
                            Kerjakan kuis singkat secara gratis tanpa harus login terlebih dahulu. Hasil evaluasi membantu Anda mengetahui topik yang perlu diprioritaskan.
                        </p>
                    </div>
                    <x-ui.button :href="route('quizzes.index')" variant="outline-light" size="md" class="shrink-0 self-start lg:self-auto">
                        Lihat Semua Kuis
                    </x-ui.button>
                </div>

                <div class="mt-8 grid gap-5 md:grid-cols-3">
                    @foreach ($freeQuizzes as $quiz)
                        <div class="flex flex-col justify-between rounded-xl border border-white/10 bg-navy-950/60 p-5">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs text-cyan-300">
                                    <span>{{ $quiz['category'] }}</span>
                                    <span class="rounded bg-white/10 px-2 py-0.5 text-slate-200">{{ $quiz['difficulty'] }}</span>
                                </div>
                                <h3 class="mt-3 text-base font-bold text-white">{{ $quiz['title'] }}</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-300">{{ $quiz['description'] }}</p>
                            </div>
                            <div class="mt-5 flex items-center justify-between border-t border-white/10 pt-4 text-xs text-slate-300">
                                <span>{{ $quiz['questions_count'] }} soal &bull; {{ $quiz['duration'] }}</span>
                                <a href="{{ route('quizzes.show', $quiz['slug']) }}" class="font-semibold text-teal-400 hover:underline">
                                    Mulai Kuis
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 6. MENTOR SPOTLIGHT --}}
    <section class="bg-warm py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading
                title="Belajar dari Mentor Praktisi"
                subtitle="Profil contoh mentor (data demo) yang menyusun materi berdasarkan pengalaman proyek nyata."
            >
                <x-slot:action>
                    <a href="{{ route('mentors.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-teal-700 hover:text-teal-600">
                        Lihat semua mentor
                        <x-ui.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </x-slot:action>
            </x-section-heading>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($mentors as $mentor)
                    <x-mentor-card :mentor="$mentor" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. LEARNER STORIES (DEMO) --}}
    <section class="border-y border-border bg-surface py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading
                title="Cerita Pengalaman Belajar"
                subtitle="Ilustrasi umpan balik peserta (konten contoh demo untuk pratinjau antarmuka)."
            />

            <div class="mt-8 grid gap-6 lg:grid-cols-3">
                @foreach ($learnerStories as $story)
                    <blockquote class="flex flex-col justify-between rounded-2xl border border-border bg-warm p-6">
                        <p class="text-sm leading-relaxed text-ink sm:text-base">
                            &ldquo;{{ $story['quote'] }}&rdquo;
                        </p>
                        <footer class="mt-6 border-t border-border pt-4">
                            <p class="text-sm font-bold text-ink">{{ $story['name'] }}</p>
                            <p class="text-xs text-slate-600">{{ $story['role'] }} &bull; {{ $story['course'] }}</p>
                        </footer>
                    </blockquote>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. FAQ ACCORDION --}}
    <section id="faq" class="bg-warm py-16 sm:py-20">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <x-section-heading
                title="Pertanyaan yang Sering Diajukan"
                subtitle="Ringkasan cara pembelian, akses materi, kuis publik, dan pendaftaran mentor."
                align="center"
            />

            <div x-data="{ openIndex: 0 }" class="mt-10 divide-y divide-border overflow-hidden rounded-2xl border border-border bg-surface">
                @foreach ($faqs as $index => $faq)
                    <div>
                        <h3>
                            <button
                                type="button"
                                @click="openIndex = openIndex === {{ $index }} ? null : {{ $index }}"
                                :aria-expanded="(openIndex === {{ $index }}).toString()"
                                aria-controls="faq-panel-{{ $index }}"
                                class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left text-base font-semibold text-ink hover:bg-warm/60 transition-colors cursor-pointer"
                            >
                                <span>{{ $faq['question'] }}</span>
                                <span :class="openIndex === {{ $index }} ? 'rotate-180' : ''" class="shrink-0 text-slate-600 transition-transform duration-150">
                                    <x-ui.icon name="chevron-down" class="h-5 w-5" />
                                </span>
                            </button>
                        </h3>
                        <div
                            id="faq-panel-{{ $index }}"
                            x-show="openIndex === {{ $index }}"
                            x-cloak
                            class="px-6 pb-5 text-sm leading-relaxed text-slate-600"
                        >
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 9. CLOSING CTA --}}
    <section class="bg-navy-950 text-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-18 lg:px-8">
            <div class="flex flex-col items-start justify-between gap-8 rounded-2xl border border-white/10 bg-navy-900 p-8 sm:p-12 lg:flex-row lg:items-center">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Siap Memulai Belajar atau Berbagi Keahlian?
                    </h2>
                    <p class="mt-2.5 text-base leading-relaxed text-slate-300">
                        Buat akun gratis untuk menyimpan progres belajar, atau ajukan diri sebagai mentor untuk menerbitkan kelas dan produk digital Anda.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <x-ui.button :href="route('courses.index')" variant="primary" size="lg">
                        Mulai Belajar
                    </x-ui.button>
                    <x-ui.button :href="route('register')" variant="outline-light" size="lg">
                        Daftar Sebagai Mentor
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
