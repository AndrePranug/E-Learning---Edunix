@php
    $hasDiscount = ! empty($course['discount_price']) && $course['discount_price'] < $course['price'];
    $finalPrice = $hasDiscount ? $course['discount_price'] : $course['price'];
@endphp

<x-layouts.public
    :title="$course['title'] . ' — Learnix'"
    :description="$course['short_description']"
    :headerDark="false"
>
    <div
        x-data="{ previewOpen: false, previewTitle: '', purchaseNotice: false }"
        @keydown.escape.window="previewOpen = false; purchaseNotice = false"
    >
        {{-- Course Header --}}
        <section class="bg-navy-950 text-white py-10 sm:py-14">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-300">
                    <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                    <x-ui.icon name="chevron-right" class="h-3.5 w-3.5" />
                    <a href="{{ route('courses.index') }}" class="hover:text-white">Kelas</a>
                    <x-ui.icon name="chevron-right" class="h-3.5 w-3.5" />
                    <a href="{{ route('courses.index', ['kategori' => $course['category_slug']]) }}" class="text-teal-400 hover:underline">{{ $course['category'] }}</a>
                </nav>

                <div class="mt-6 grid gap-8 lg:grid-cols-12 lg:items-start">
                    <div class="lg:col-span-8">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="rounded-md bg-teal-600/20 px-2.5 py-1 text-xs font-semibold text-teal-400">
                                {{ $course['level'] }}
                            </span>
                            <span class="rounded-md bg-white/10 px-2.5 py-1 text-xs font-medium text-slate-200">
                                Data Demo
                            </span>
                        </div>

                        <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-white sm:text-4xl">
                            {{ $course['title'] }}
                        </h1>

                        <p class="mt-3 max-w-2xl text-base leading-relaxed text-slate-300">
                            {{ $course['short_description'] }}
                        </p>

                        <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-slate-300">
                            <span>
                                Mentor:
                                <a href="{{ route('mentors.show', $course['mentor_slug']) }}" class="font-semibold text-white hover:text-teal-400">
                                    {{ $course['mentor'] }}
                                </a>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <x-ui.icon name="book-open" class="h-4 w-4 text-teal-400" />
                                {{ $course['lessons_count'] }} pelajaran
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <x-ui.icon name="clock" class="h-4 w-4 text-teal-400" />
                                {{ $course['duration'] }}
                            </span>
                            @if (! empty($course['rating']))
                                <span class="inline-flex items-center gap-1.5 font-semibold text-white">
                                    <x-ui.icon name="star" class="h-4 w-4 fill-amber-400 text-amber-400" />
                                    {{ number_format($course['rating'], 1) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Main Content & Sticky Purchase Card --}}
        <section class="bg-warm py-10 sm:py-14">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-8 lg:grid-cols-12 lg:items-start">
                    {{-- Left Column --}}
                    <div class="space-y-8 lg:col-span-8">
                        {{-- Outcomes --}}
                        <div class="rounded-2xl border border-border bg-surface p-6 sm:p-8">
                            <h2 class="text-xl font-bold text-ink">Yang Akan Anda Pelajari</h2>
                            <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                                @foreach ($course['outcomes'] as $outcome)
                                    <li class="flex items-start gap-2.5 text-sm leading-relaxed text-slate-600">
                                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-teal-600/10 text-teal-700">
                                            <x-ui.icon name="check" class="h-3.5 w-3.5" />
                                        </span>
                                        <span>{{ $outcome }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- Curriculum --}}
                        <div class="rounded-2xl border border-border bg-surface p-6 sm:p-8">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h2 class="text-xl font-bold text-ink">Kurikulum Kelas</h2>
                                <span class="text-xs font-medium text-slate-600">
                                    {{ count($course['curriculum']) }} bagian &bull; {{ $course['duration'] }}
                                </span>
                            </div>

                            <div x-data="{ openSection: 0 }" class="mt-5 divide-y divide-border overflow-hidden rounded-xl border border-border">
                                @foreach ($course['curriculum'] as $sIndex => $section)
                                    <div>
                                        <button
                                            type="button"
                                            @click="openSection = openSection === {{ $sIndex }} ? null : {{ $sIndex }}"
                                            :aria-expanded="(openSection === {{ $sIndex }}).toString()"
                                            class="flex w-full items-center justify-between gap-4 bg-warm/70 px-5 py-4 text-left text-sm font-bold text-ink hover:bg-warm cursor-pointer"
                                        >
                                            <span>{{ $section['title'] }}</span>
                                            <span class="flex items-center gap-2 text-xs font-medium text-slate-600">
                                                <span>{{ count($section['lessons']) }} materi</span>
                                                <x-ui.icon name="chevron-down" class="h-4 w-4 transition-transform" />
                                            </span>
                                        </button>

                                        <ul x-show="openSection === {{ $sIndex }}" x-cloak class="divide-y divide-border bg-surface">
                                            @foreach ($section['lessons'] as $lesson)
                                                <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 text-sm">
                                                    <div class="flex items-center gap-3">
                                                        <x-ui.icon
                                                            :name="$lesson['type'] === 'Video' ? 'play-circle' : ($lesson['type'] === 'Kuis' ? 'help-circle' : 'file-text')"
                                                            class="h-4 w-4 shrink-0 text-slate-600"
                                                        />
                                                        <span class="text-ink">{{ $lesson['title'] }}</span>
                                                    </div>
                                                    <div class="flex items-center gap-3 text-xs">
                                                        @if (! empty($lesson['preview']))
                                                            <button
                                                                type="button"
                                                                @click="previewTitle = @js($lesson['title']); previewOpen = true"
                                                                class="rounded-md bg-teal-600/10 px-2.5 py-1 font-semibold text-teal-700 hover:bg-teal-600/20 cursor-pointer"
                                                            >
                                                                Pratinjau
                                                            </button>
                                                        @endif
                                                        <span class="text-slate-600">{{ $lesson['duration'] }}</span>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Requirements & Target Audience --}}
                        <div class="grid gap-6 sm:grid-cols-2">
                            <div class="rounded-2xl border border-border bg-surface p-6">
                                <h2 class="text-lg font-bold text-ink">Persyaratan</h2>
                                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                                    @foreach ($course['requirements'] as $req)
                                        <li class="flex items-start gap-2">
                                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-teal-600"></span>
                                            <span>{{ $req }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="rounded-2xl border border-border bg-surface p-6">
                                <h2 class="text-lg font-bold text-ink">Cocok Untuk</h2>
                                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                                    @foreach ($course['audience'] as $aud)
                                        <li class="flex items-start gap-2">
                                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-navy-900"></span>
                                            <span>{{ $aud }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        {{-- Mentor Info --}}
                        @if ($mentor)
                            <div class="rounded-2xl border border-border bg-surface p-6 sm:p-8">
                                <h2 class="text-lg font-bold text-ink">Tentang Mentor</h2>
                                <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="flex items-center gap-3.5">
                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-navy-900 text-sm font-bold text-teal-400">
                                            {{ $mentor['initials'] }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-ink">{{ $mentor['name'] }}</p>
                                            <p class="text-xs font-medium text-teal-700">{{ $mentor['expertise'] }}</p>
                                        </div>
                                    </div>
                                    <x-ui.button :href="route('mentors.show', $mentor['slug'])" variant="outline" size="sm">
                                        Lihat Profil Mentor
                                    </x-ui.button>
                                </div>
                                <p class="mt-4 text-sm leading-relaxed text-slate-600">{{ $mentor['about'] }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Right Column: Purchase Summary Card --}}
                    <aside class="lg:col-span-4 lg:sticky lg:top-24">
                        <div class="overflow-hidden rounded-2xl border border-border bg-surface">
                            <div class="aspect-[16/10] w-full overflow-hidden bg-navy-900">
                                <img
                                    src="{{ asset($course['image']) }}"
                                    alt="{{ $course['image_alt'] }}"
                                    class="h-full w-full object-cover"
                                >
                            </div>

                            <div class="p-6">
                                <div class="flex items-baseline gap-2.5">
                                    <p class="text-2xl font-extrabold text-ink">
                                        Rp {{ number_format($finalPrice, 0, ',', '.') }}
                                    </p>
                                    @if ($hasDiscount)
                                        <p class="text-sm text-slate-600 line-through">
                                            Rp {{ number_format($course['price'], 0, ',', '.') }}
                                        </p>
                                    @endif
                                </div>

                                <p class="mt-1 text-xs text-slate-600">Pembelian satuan &bull; Akses penuh setelah terkonfirmasi</p>

                                <div class="mt-5 space-y-2.5">
                                    <x-ui.button
                                        type="button"
                                        @click="purchaseNotice = !purchaseNotice"
                                        variant="primary"
                                        size="lg"
                                        class="w-full"
                                    >
                                        Beli Kelas Sekarang
                                    </x-ui.button>
                                    <x-ui.button :href="route('login')" variant="outline" class="w-full">
                                        Masuk untuk Melanjutkan
                                    </x-ui.button>
                                </div>

                                <div x-show="purchaseNotice" x-cloak class="mt-4">
                                    <x-ui.alert tone="warning" title="Mode Antarmuka (UI-First)">
                                        Alur checkout dan pembayaran akan diaktifkan pada fase integrasi backend. Tidak ada transaksi yang diproses saat ini.
                                    </x-ui.alert>
                                </div>

                                <ul class="mt-5 space-y-2.5 border-t border-border pt-4 text-xs text-slate-600">
                                    <li class="flex items-center gap-2">
                                        <x-ui.icon name="check" class="h-4 w-4 text-teal-600" />
                                        Akses materi video &amp; teks
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <x-ui.icon name="check" class="h-4 w-4 text-teal-600" />
                                        Kuis evaluasi dalam kelas
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <x-ui.icon name="check" class="h-4 w-4 text-teal-600" />
                                        Tanpa biaya langganan bulanan
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </aside>
                </div>

                {{-- Related Courses --}}
                @if (count($relatedCourses) > 0)
                    <div class="mt-16 border-t border-border pt-12">
                        <x-section-heading title="Kelas Lainnya yang Relevan" />
                        <div class="mt-7 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($relatedCourses as $related)
                                <x-course-card :course="$related" />
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- Preview Lesson Modal --}}
        <div
            x-show="previewOpen"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="preview-modal-title"
            class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/70 p-4"
        >
            <div @click.outside="previewOpen = false" class="w-full max-w-lg rounded-2xl border border-border bg-surface p-6 shadow-xl">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <x-ui.badge tone="teal">Pratinjau Materi</x-ui.badge>
                        <h3 id="preview-modal-title" class="mt-2 text-lg font-bold text-ink" x-text="previewTitle"></h3>
                    </div>
                    <button
                        type="button"
                        @click="previewOpen = false"
                        aria-label="Tutup pratinjau"
                        class="rounded-lg p-1.5 text-slate-600 hover:bg-warm cursor-pointer"
                    >
                        <x-ui.icon name="x" class="h-5 w-5" />
                    </button>
                </div>

                <div class="mt-4 flex aspect-video items-center justify-center rounded-xl bg-navy-900 text-center text-white p-6">
                    <div>
                        <x-ui.icon name="play-circle" class="mx-auto h-10 w-10 text-teal-400" />
                        <p class="mt-3 text-sm font-medium">Pemutar Pratinjau Video (UI Demo)</p>
                        <p class="mt-1 text-xs text-slate-300">Video pelajaran akan dimuat dari penyimpanan aman saat integrasi backend selesai.</p>
                    </div>
                </div>

                <div class="mt-5 flex justify-end">
                    <x-ui.button type="button" @click="previewOpen = false" variant="outline" size="sm">
                        Tutup
                    </x-ui.button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.public>
