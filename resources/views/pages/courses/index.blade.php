<x-layouts.public
    title="Katalog Kelas Online — Learnix"
    description="Jelajahi katalog kelas online satuan dari mentor praktisi di Learnix."
    :headerDark="false"
>
    <section class="border-b border-border bg-surface py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold text-teal-700">Katalog Pembelajaran</p>
            <h1 class="mt-1.5 text-2xl font-bold tracking-tight text-ink sm:text-4xl">
                Katalog Kelas Online
            </h1>
            <p class="mt-2.5 max-w-2xl text-base text-slate-600">
                Pilih kelas yang sesuai dengan target belajar Anda. Semua kelas menggunakan data demo lokal untuk pratinjau antarmuka.
            </p>

            <form x-data="{ filtering: false }" @submit="filtering = true" action="{{ route('courses.index') }}" method="GET" class="mt-6 grid gap-3 rounded-2xl border border-border bg-warm p-4 sm:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <label for="catalog-q" class="block text-xs font-semibold text-ink mb-1.5">Cari Kelas</label>
                    <input
                        id="catalog-q"
                        type="search"
                        name="q"
                        value="{{ $filters['q'] }}"
                        placeholder="Judul kelas, topik, atau mentor..."
                        class="w-full rounded-[10px] border border-border bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-slate-600 focus:border-teal-600 focus:outline-none"
                    >
                </div>

                <div class="lg:col-span-3">
                    <label for="catalog-category" class="block text-xs font-semibold text-ink mb-1.5">Kategori</label>
                    <select
                        id="catalog-category"
                        name="kategori"
                        class="w-full rounded-[10px] border border-border bg-surface px-3 py-2.5 text-sm text-ink focus:border-teal-600 focus:outline-none"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat['slug'] }}" @selected($filters['kategori'] === $cat['slug'])>
                                {{ $cat['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="catalog-level" class="block text-xs font-semibold text-ink mb-1.5">Level</label>
                    <select
                        id="catalog-level"
                        name="level"
                        class="w-full rounded-[10px] border border-border bg-surface px-3 py-2.5 text-sm text-ink focus:border-teal-600 focus:outline-none"
                    >
                        <option value="">Semua Level</option>
                        @foreach (['Pemula', 'Menengah', 'Lanjutan'] as $lvl)
                            <option value="{{ $lvl }}" @selected($filters['level'] === $lvl)>{{ $lvl }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="catalog-sort" class="block text-xs font-semibold text-ink mb-1.5">Urutkan</label>
                    <select
                        id="catalog-sort"
                        name="urutkan"
                        class="w-full rounded-[10px] border border-border bg-surface px-3 py-2.5 text-sm text-ink focus:border-teal-600 focus:outline-none"
                    >
                        <option value="terbaru" @selected($filters['urutkan'] === 'terbaru')>Terbaru</option>
                        <option value="rating" @selected($filters['urutkan'] === 'rating')>Rating Tertinggi</option>
                        <option value="harga-terendah" @selected($filters['urutkan'] === 'harga-terendah')>Harga Terendah</option>
                        <option value="harga-tertinggi" @selected($filters['urutkan'] === 'harga-tertinggi')>Harga Tertinggi</option>
                    </select>
                </div>

                <div class="flex items-end gap-2 lg:col-span-1">
                    <x-ui.button type="submit" x-bind:disabled="filtering" variant="primary" class="w-full">
                        <span x-show="!filtering">Terapkan</span>
                        <span x-show="filtering" x-cloak>Memuat...</span>
                    </x-ui.button>
                </div>
            </form>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600">
                <p>
                    Menampilkan <span class="font-semibold text-ink">{{ count($courses) }}</span> dari <span class="font-semibold text-ink">{{ $totalCourses }}</span> kelas
                </p>
                @if ($filters['q'] !== '' || $filters['kategori'] !== '' || $filters['level'] !== '' || $filters['harga'] !== '')
                    <a href="{{ route('courses.index') }}" class="font-semibold text-teal-700 hover:underline">
                        Reset semua filter
                    </a>
                @endif
            </div>
        </div>
    </section>

    <section class="bg-warm py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (count($courses) === 0)
                <x-ui.empty-state
                    icon="search"
                    title="Tidak ada kelas yang sesuai"
                    description="Coba ubah kata kunci pencarian atau hapus beberapa filter kategori dan level."
                >
                    <x-ui.button :href="route('courses.index')" variant="primary">
                        Tampilkan Semua Kelas
                    </x-ui.button>
                </x-ui.empty-state>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($courses as $course)
                        <x-course-card :course="$course" />
                    @endforeach
                </div>

                @if ($totalPages > 1)
                    <div class="mt-10">
                        <x-pagination
                            :currentPage="$currentPage"
                            :totalPages="$totalPages"
                            :baseUrl="route('courses.index')"
                        />
                    </div>
                @endif
            @endif
        </div>
    </section>
</x-layouts.public>
