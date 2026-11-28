<x-layouts.public
    title="Kuis Gratis Publik — Learnix"
    description="Uji pemahaman Anda melalui kuis gratis yang dapat diakses langsung tanpa wajib login."
    :headerDark="false"
>
    <section class="border-b border-border bg-surface py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold text-teal-700">Evaluasi Mandiri</p>
            <h1 class="mt-1.5 text-2xl font-bold tracking-tight text-ink sm:text-4xl">
                Kuis Gratis Publik
            </h1>
            <p class="mt-2.5 max-w-2xl text-base text-slate-600">
                Kerjakan kuis singkat untuk mengukur pemahaman awal Anda sebelum memilih kelas. Dapat diakses langsung oleh pengunjung tanpa login.
            </p>

            <div class="mt-6 flex flex-wrap gap-2" role="navigation" aria-label="Filter tingkat kesulitan kuis">
                <a
                    href="{{ route('quizzes.index') }}"
                    @class([
                        'rounded-lg border px-3.5 py-2 text-xs font-semibold transition-colors',
                        'bg-navy-900 text-white border-navy-900' => $difficulty === '',
                        'bg-warm text-ink border-border hover:bg-warm-alt' => $difficulty !== '',
                    ])
                >
                    Semua Level
                </a>
                @foreach (['Pemula', 'Menengah'] as $lvl)
                    <a
                        href="{{ route('quizzes.index', ['level' => $lvl]) }}"
                        @class([
                            'rounded-lg border px-3.5 py-2 text-xs font-semibold transition-colors',
                            'bg-navy-900 text-white border-navy-900' => $difficulty === $lvl,
                            'bg-warm text-ink border-border hover:bg-warm-alt' => $difficulty !== $lvl,
                        ])
                    >
                        {{ $lvl }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-warm py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (count($quizzes) === 0)
                <x-ui.empty-state
                    icon="help-circle"
                    title="Belum ada kuis untuk level ini"
                    description="Silakan pilih level lain untuk melihat kuis yang tersedia."
                >
                    <x-ui.button :href="route('quizzes.index')" variant="primary">
                        Tampilkan Semua Kuis
                    </x-ui.button>
                </x-ui.empty-state>
            @else
                <div class="grid gap-6 md:grid-cols-3">
                    @foreach ($quizzes as $quiz)
                        <article class="flex flex-col justify-between rounded-2xl border border-border bg-surface p-6">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <x-ui.badge tone="teal">{{ $quiz['category'] }}</x-ui.badge>
                                    <x-ui.badge tone="neutral">{{ $quiz['difficulty'] }}</x-ui.badge>
                                </div>
                                <h2 class="mt-4 text-lg font-bold text-ink">
                                    <a href="{{ route('quizzes.show', $quiz['slug']) }}" class="hover:text-teal-700 transition-colors">
                                        {{ $quiz['title'] }}
                                    </a>
                                </h2>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                    {{ $quiz['description'] }}
                                </p>
                            </div>

                            <div class="mt-6 flex items-center justify-between border-t border-border pt-4">
                                <span class="text-xs text-slate-600">
                                    {{ $quiz['questions_count'] }} soal &bull; {{ $quiz['duration'] }}
                                </span>
                                <x-ui.button :href="route('quizzes.show', $quiz['slug'])" variant="primary" size="sm">
                                    Mulai Kuis
                                </x-ui.button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
