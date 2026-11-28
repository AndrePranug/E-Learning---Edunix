<x-layouts.public
    :title="$article['title'] . ' — Blog Learnix'"
    :description="$article['excerpt']"
    :headerDark="false"
>
    <article class="bg-warm py-10 sm:py-16">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-ink">Home</a>
                <x-ui.icon name="chevron-right" class="h-3.5 w-3.5" />
                <a href="{{ route('blog.index') }}" class="hover:text-ink">Blog</a>
                <x-ui.icon name="chevron-right" class="h-3.5 w-3.5" />
                <span class="font-medium text-ink">{{ $article['category'] }}</span>
            </nav>

            <header class="mt-6">
                <div class="flex items-center gap-2.5">
                    <x-ui.badge tone="teal">{{ $article['category'] }}</x-ui.badge>
                    <span class="text-xs text-slate-600">{{ $article['reading_time'] }}</span>
                </div>

                <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-ink sm:text-4xl sm:leading-tight">
                    {{ $article['title'] }}
                </h1>

                <p class="mt-3 text-sm text-slate-600">
                    Oleh <strong class="text-ink">{{ $article['author'] }}</strong> &bull; {{ $article['published_label'] }}
                </p>
            </header>

            <div class="mt-7 overflow-hidden rounded-2xl border border-border bg-navy-900">
                <div class="aspect-[16/9] w-full overflow-hidden">
                    <img
                        src="{{ asset($article['image']) }}"
                        alt="{{ $article['image_alt'] }}"
                        class="h-full w-full object-cover"
                    >
                </div>
            </div>

            <div class="mt-8 space-y-5 rounded-2xl border border-border bg-surface p-6 sm:p-10 text-base leading-relaxed text-ink">
                @foreach ($article['body'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            @if (count($relatedArticles) > 0)
                <div class="mt-14 border-t border-border pt-10">
                    <h2 class="text-xl font-bold text-ink">Artikel Lainnya</h2>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        @foreach ($relatedArticles as $rel)
                            <a href="{{ route('blog.show', $rel['slug']) }}" class="rounded-2xl border border-border bg-surface p-5 hover:border-teal-600/50 transition-colors">
                                <span class="text-xs font-semibold text-teal-700">{{ $rel['category'] }}</span>
                                <h3 class="mt-1.5 text-base font-bold text-ink">{{ $rel['title'] }}</h3>
                                <p class="mt-1.5 text-xs text-slate-600">{{ $rel['reading_time'] }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </article>
</x-layouts.public>
