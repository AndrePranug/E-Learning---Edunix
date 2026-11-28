<x-layouts.public
    :title="$mentor['name'] . ' — Mentor Learnix'"
    :description="$mentor['bio']"
    :headerDark="false"
>
    <section class="bg-navy-950 text-white py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-300">
                <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                <x-ui.icon name="chevron-right" class="h-3.5 w-3.5" />
                <a href="{{ route('mentors.index') }}" class="hover:text-white">Mentor</a>
                <x-ui.icon name="chevron-right" class="h-3.5 w-3.5" />
                <span class="text-teal-400">{{ $mentor['name'] }}</span>
            </nav>

            <div class="mt-6 flex flex-col gap-6 sm:flex-row sm:items-center">
                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-navy-900 border border-white/15 text-2xl font-bold text-teal-400">
                    {{ $mentor['initials'] }}
                </div>
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold text-teal-400">{{ $mentor['expertise'] }}</p>
                    <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-white sm:text-4xl">
                        {{ $mentor['name'] }}
                    </h1>
                    <p class="mt-3 text-base leading-relaxed text-slate-300">
                        {{ $mentor['about'] }}
                    </p>
                    <div class="mt-4 flex flex-wrap items-center gap-3 text-xs">
                        <a href="{{ route('mentors.show', $mentor['slug']) }}" class="rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 font-medium text-slate-200 hover:bg-white/10">
                            Profil Learnix
                        </a>
                        <a href="{{ route('courses.index', ['q' => $mentor['name']]) }}" class="rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 font-medium text-teal-400 hover:bg-white/10">
                            Semua Kelas Mentor
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-warm py-12 sm:py-16">
        <div class="mx-auto max-w-7xl space-y-14 px-4 sm:px-6 lg:px-8">
            <div>
                <x-section-heading
                    title="Kelas yang Diterbitkan"
                    :subtitle="'Daftar kelas oleh ' . $mentor['name'] . ' (data demo).'"
                />

                @if (count($courses) === 0)
                    <div class="mt-6">
                        <x-ui.empty-state
                            icon="book-open"
                            title="Belum ada kelas yang ditampilkan"
                            description="Mentor ini belum memiliki kelas aktif pada daftar demo."
                        />
                    </div>
                @else
                    <div class="mt-7 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($courses as $course)
                            <x-course-card :course="$course" />
                        @endforeach
                    </div>
                @endif
            </div>

            @if (count($products) > 0)
                <div class="border-t border-border pt-12">
                    <x-section-heading
                        title="Produk Digital"
                        :subtitle="'Ebook, template, dan bundle karya ' . $mentor['name'] . '.'"
                    />
                    <div class="mt-7 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
