<x-layouts.buyer title="Riwayat Kuis — Dashboard Pembeli Learnix" heading="Riwayat Kuis">
    <div class="space-y-6">
        <x-ui.alert tone="info" title="Catatan Evaluasi">
            Skor kuis mencerminkan latihan pada materi pembelajaran (data demo) dan bukan merupakan penilaian sertifikasi resmi.
        </x-ui.alert>

        <div class="space-y-4">
            @foreach ($quizzes as $attempt)
                <article class="flex flex-col justify-between gap-4 rounded-2xl border border-border bg-surface p-6 sm:flex-row sm:items-center">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-ui.badge tone="neutral">{{ $attempt['category'] }}</x-ui.badge>
                            <x-ui.badge :tone="$attempt['passed'] ? 'success' : 'warning'">
                                {{ $attempt['passed'] ? '✓ Lulus Evaluasi' : '! Perlu Tinjauan' }}
                            </x-ui.badge>
                        </div>
                        <h2 class="mt-2.5 text-base font-bold text-ink">{{ $attempt['quiz_title'] }}</h2>
                        <p class="mt-1 text-xs text-slate-600">
                            Dikerjakan pada {{ $attempt['date'] }} &bull; {{ $attempt['correct'] }}/{{ $attempt['total'] }} jawaban benar
                        </p>
                    </div>

                    <div class="flex items-center gap-4 sm:text-right">
                        <div>
                            <p class="text-xs text-slate-600">Skor</p>
                            <p class="text-2xl font-extrabold text-ink">{{ $attempt['score'] }}%</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</x-layouts.buyer>
