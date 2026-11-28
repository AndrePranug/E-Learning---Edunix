<x-layouts.admin title="Kategori, Kuis & CMS — Admin Learnix" heading="Kategori, Kuis &amp; Konten CMS">
    <div x-data="{ tab: 'categories' }" class="space-y-6">
        <div class="flex flex-wrap gap-2 rounded-2xl border border-border bg-surface p-4" role="tablist">
            <button type="button" @click="tab = 'categories'" :class="tab === 'categories' ? 'bg-navy-900 text-white' : 'bg-warm text-ink'" class="rounded-lg px-4 py-2 text-xs font-semibold cursor-pointer">
                Kategori ({{ count($categories) }})
            </button>
            <button type="button" @click="tab = 'quizzes'" :class="tab === 'quizzes' ? 'bg-navy-900 text-white' : 'bg-warm text-ink'" class="rounded-lg px-4 py-2 text-xs font-semibold cursor-pointer">
                Kuis Gratis ({{ count($quizzes) }})
            </button>
            <button type="button" @click="tab = 'blog'" :class="tab === 'blog' ? 'bg-navy-900 text-white' : 'bg-warm text-ink'" class="rounded-lg px-4 py-2 text-xs font-semibold cursor-pointer">
                Artikel Blog ({{ count($articles) }})
            </button>
        </div>

        {{-- Categories --}}
        <div x-show="tab === 'categories'" class="rounded-2xl border border-border bg-surface p-6 divide-y divide-border">
            @foreach ($categories as $cat)
                <div class="flex items-center justify-between gap-4 py-3.5">
                    <div>
                        <p class="text-sm font-bold text-ink">{{ $cat['name'] }}</p>
                        <p class="text-xs text-slate-600">Slug: {{ $cat['slug'] }} &bull; {{ $cat['course_count'] }} kelas demo</p>
                    </div>
                    <x-ui.badge tone="success">Aktif</x-ui.badge>
                </div>
            @endforeach
        </div>

        {{-- Quizzes --}}
        <div x-show="tab === 'quizzes'" x-cloak class="rounded-2xl border border-border bg-surface p-6 divide-y divide-border">
            @foreach ($quizzes as $quiz)
                <div class="flex items-center justify-between gap-4 py-3.5">
                    <div>
                        <p class="text-sm font-bold text-ink">{{ $quiz['title'] }}</p>
                        <p class="text-xs text-slate-600">{{ $quiz['category'] }} &bull; {{ $quiz['difficulty'] }} &bull; {{ $quiz['questions_count'] }} soal</p>
                    </div>
                    <x-ui.badge tone="teal">Publik</x-ui.badge>
                </div>
            @endforeach
        </div>

        {{-- Blog --}}
        <div x-show="tab === 'blog'" x-cloak class="rounded-2xl border border-border bg-surface p-6 divide-y divide-border">
            @foreach ($articles as $article)
                <div class="flex items-center justify-between gap-4 py-3.5">
                    <div>
                        <p class="text-sm font-bold text-ink">{{ $article['title'] }}</p>
                        <p class="text-xs text-slate-600">{{ $article['category'] }} &bull; {{ $article['reading_time'] }}</p>
                    </div>
                    <x-ui.badge tone="neutral">{{ $article['published_label'] }}</x-ui.badge>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
