<x-layouts.public
    title="Blog & Artikel Belajar — Learnix"
    description="Artikel, panduan praktis, dan wawasan seputar belajar mandiri dan pembuatan produk digital."
    :headerDark="false"
>
    <section class="border-b border-border bg-surface py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold text-teal-700">Publikasi Learnix</p>
            <h1 class="mt-1.5 text-2xl font-bold tracking-tight text-ink sm:text-4xl">
                Blog &amp; Panduan Belajar
            </h1>
            <p class="mt-2.5 max-w-2xl text-base text-slate-600">
                Bacaan ringkas untuk membantu peserta belajar lebih terarah dan membantu mentor merancang materi berkualitas.
            </p>

            <div class="mt-6 flex flex-wrap gap-2">
                <a
                    href="{{ route('blog.index') }}"
                    @class([
                        'rounded-lg border px-3.5 py-2 text-xs font-semibold transition-colors',
                        'bg-navy-900 text-white border-navy-900' => $activeCategory === '',
                        'bg-warm text-ink border-border hover:bg-warm-alt' => $activeCategory !== '',
                    ])
                >
                    Semua Topik
                </a>
                @foreach ($categories as $cat)
                    <a
                        href="{{ route('blog.index', ['kategori' => $cat]) }}"
                        @class([
                            'rounded-lg border px-3.5 py-2 text-xs font-semibold transition-colors',
                            'bg-navy-900 text-white border-navy-900' => $activeCategory === $cat,
                            'bg-warm text-ink border-border hover:bg-warm-alt' => $activeCategory !== $cat,
                        ])
                    >
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-warm py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($articles as $article)
                    <article class="flex flex-col overflow-hidden rounded-2xl border border-border bg-surface">
                        <a href="{{ route('blog.show', $article['slug']) }}" class="block aspect-[16/10] w-full overflow-hidden bg-navy-900">
                            <img
                                src="{{ asset($article['image']) }}"
                                alt="{{ $article['image_alt'] }}"
                                loading="lazy"
                                class="h-full w-full object-cover"
                            >
                        </a>

                        <div class="flex flex-1 flex-col justify-between p-6">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <x-ui.badge tone="teal">{{ $article['category'] }}</x-ui.badge>
                                    <span class="text-slate-600">{{ $article['reading_time'] }}</span>
                                </div>
                                <h2 class="mt-3 text-lg font-bold leading-snug text-ink">
                                    <a href="{{ route('blog.show', $article['slug']) }}" class="hover:text-teal-700 transition-colors">
                                        {{ $article['title'] }}
                                    </a>
                                </h2>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                    {{ $article['excerpt'] }}
                                </p>
                            </div>

                            <div class="mt-5 flex items-center justify-between border-t border-border pt-4 text-xs text-slate-600">
                                <span>{{ $article['author'] }} &bull; {{ $article['published_label'] }}</span>
                                <a href="{{ route('blog.show', $article['slug']) }}" class="font-semibold text-teal-700 hover:underline">
                                    Baca
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
