<x-layouts.public
    :title="$quiz['title'] . ' — Kuis Gratis Learnix'"
    :description="$quiz['description']"
    :headerDark="false"
>
    <section
        x-data="{
            stage: 'intro',
            current: 0,
            questions: @js($quiz['questions']),
            answers: {},
            submitted: false,
            selectOption(qIndex, optIndex) {
                this.answers[qIndex] = optIndex;
            },
            answeredCount() {
                return Object.keys(this.answers).length;
            },
            correctCount() {
                return this.questions.reduce((acc, q, idx) => acc + (this.answers[idx] === q.correct ? 1 : 0), 0);
            },
            scorePercent() {
                return Math.round((this.correctCount() / this.questions.length) * 100);
            },
            submitQuiz() {
                this.submitted = true;
                this.stage = 'result';
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },
            resetQuiz() {
                this.answers = {};
                this.current = 0;
                this.submitted = false;
                this.stage = 'intro';
            }
        }"
        class="bg-warm py-10 sm:py-16"
    >
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 flex items-center gap-2 text-xs text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-ink">Home</a>
                <x-ui.icon name="chevron-right" class="h-3.5 w-3.5" />
                <a href="{{ route('quizzes.index') }}" class="hover:text-ink">Kuis Gratis</a>
                <x-ui.icon name="chevron-right" class="h-3.5 w-3.5" />
                <span class="font-medium text-ink">{{ $quiz['title'] }}</span>
            </nav>

            {{-- STAGE 1: INTRO --}}
            <div x-show="stage === 'intro'" class="rounded-2xl border border-border bg-surface p-6 sm:p-10">
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.badge tone="teal">{{ $quiz['category'] }}</x-ui.badge>
                    <x-ui.badge tone="neutral">{{ $quiz['difficulty'] }}</x-ui.badge>
                </div>

                <h1 class="mt-4 text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                    {{ $quiz['title'] }}
                </h1>
                <p class="mt-3 text-base leading-relaxed text-slate-600">
                    {{ $quiz['description'] }}
                </p>

                <dl class="mt-6 grid grid-cols-2 gap-4 rounded-xl border border-border bg-warm p-4 sm:grid-cols-3">
                    <div>
                        <dt class="text-xs text-slate-600">Jumlah Soal</dt>
                        <dd class="mt-0.5 text-base font-bold text-ink">{{ count($quiz['questions']) }} Pertanyaan</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-600">Estimasi Waktu</dt>
                        <dd class="mt-0.5 text-base font-bold text-ink">{{ $quiz['duration'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-600">Akses</dt>
                        <dd class="mt-0.5 text-base font-bold text-ink">Gratis (Tanpa Login)</dd>
                    </div>
                </dl>

                <x-ui.alert tone="info" title="Petunjuk Pengerjaan (UI Demo)" class="mt-6">
                    Pilih satu jawaban paling tepat untuk setiap pertanyaan. Pada tahap UI-first ini, evaluasi dijalankan pada soal demo; penilaian server-side akan diterapkan pada fase backend.
                </x-ui.alert>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <x-ui.button type="button" @click="stage = 'active'" variant="primary" size="lg">
                        Mulai Kerjakan Kuis
                    </x-ui.button>
                    <x-ui.button :href="route('quizzes.index')" variant="outline" size="lg">
                        Kembali ke Daftar Kuis
                    </x-ui.button>
                </div>
            </div>

            {{-- STAGE 2: ACTIVE QUESTION --}}
            <div x-show="stage === 'active'" x-cloak class="rounded-2xl border border-border bg-surface p-6 sm:p-10">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border pb-4">
                    <p class="text-sm font-semibold text-ink">
                        Pertanyaan <span x-text="current + 1"></span> dari <span x-text="questions.length"></span>
                    </p>
                    <p class="text-xs text-slate-600">
                        Terjawab: <span class="font-semibold text-ink" x-text="answeredCount()"></span>/<span x-text="questions.length"></span>
                    </p>
                </div>

                {{-- Progress Bar --}}
                <div class="mt-4 h-2 w-full overflow-hidden rounded-full bg-warm-alt" aria-hidden="true">
                    <div
                        class="h-full bg-teal-600 transition-all duration-200"
                        :style="'width: ' + Math.round(((current + 1) / questions.length) * 100) + '%'"
                    ></div>
                </div>

                <div class="mt-7">
                    <h2 class="text-lg font-bold leading-snug text-ink sm:text-xl" x-text="questions[current].question"></h2>

                    <fieldset class="mt-5 space-y-3">
                        <legend class="sr-only">Pilihan jawaban</legend>
                        <template x-for="(option, optIndex) in questions[current].options" :key="optIndex">
                            <label
                                :class="answers[current] === optIndex ? 'border-teal-600 bg-teal-600/5 ring-1 ring-teal-600' : 'border-border bg-surface hover:bg-warm/70'"
                                class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition-colors"
                            >
                                <input
                                    type="radio"
                                    :name="'question-' + current"
                                    :value="optIndex"
                                    :checked="answers[current] === optIndex"
                                    @change="selectOption(current, optIndex)"
                                    class="mt-1 h-4 w-4 accent-teal-600"
                                >
                                <span class="text-sm leading-relaxed text-ink" x-text="option"></span>
                            </label>
                        </template>
                    </fieldset>
                </div>

                <div class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-border pt-6">
                    <x-ui.button
                        type="button"
                        @click="if (current > 0) current--"
                        x-bind:disabled="current === 0"
                        variant="outline"
                    >
                        Sebelumnya
                    </x-ui.button>

                    <div class="flex items-center gap-2.5">
                        <template x-if="current < questions.length - 1">
                            <x-ui.button type="button" @click="current++" variant="secondary">
                                Berikutnya
                            </x-ui.button>
                        </template>
                        <template x-if="current === questions.length - 1">
                            <x-ui.button
                                type="button"
                                @click="submitQuiz()"
                                x-bind:disabled="answeredCount() < questions.length"
                                variant="primary"
                            >
                                Selesai &amp; Lihat Hasil
                            </x-ui.button>
                        </template>
                    </div>
                </div>
            </div>

            {{-- STAGE 3: RESULT --}}
            <div x-show="stage === 'result'" x-cloak class="space-y-6">
                <div class="rounded-2xl border border-border bg-surface p-6 sm:p-10">
                    <x-ui.badge tone="teal">Hasil Evaluasi Kuis</x-ui.badge>
                    <h1 class="mt-3 text-2xl font-bold text-ink sm:text-3xl">
                        Skor Anda: <span x-text="scorePercent() + '%'"></span>
                    </h1>
                    <p class="mt-2 text-base text-slate-600">
                        Anda menjawab benar <strong class="text-ink" x-text="correctCount()"></strong> dari <strong class="text-ink" x-text="questions.length"></strong> pertanyaan.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <x-ui.button type="button" @click="resetQuiz()" variant="outline">
                            Ulangi Kuis
                        </x-ui.button>
                        <x-ui.button :href="route('courses.index')" variant="primary">
                            Jelajahi Kelas Terkait
                        </x-ui.button>
                    </div>
                </div>

                <div class="space-y-4">
                    <h2 class="text-lg font-bold text-ink">Pembahasan Jawaban</h2>
                    <template x-for="(q, idx) in questions" :key="idx">
                        <div class="rounded-2xl border border-border bg-surface p-6">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-semibold text-slate-600" x-text="'Soal ' + (idx + 1)"></span>
                                <span
                                    :class="answers[idx] === q.correct ? 'bg-emerald-50 text-success border-emerald-200' : 'bg-amber-50 text-warning border-amber-200'"
                                    class="inline-flex items-center gap-1.5 rounded-md border px-2.5 py-0.5 text-xs font-semibold"
                                >
                                    <span x-text="answers[idx] === q.correct ? '✓ Benar' : '! Perlu Tinjauan'"></span>
                                </span>
                            </div>

                            <p class="mt-2.5 text-base font-bold text-ink" x-text="q.question"></p>

                            <p class="mt-3 text-sm text-slate-600">
                                Jawaban Anda:
                                <strong class="text-ink" x-text="answers[idx] !== undefined ? q.options[answers[idx]] : 'Tidak dijawab'"></strong>
                            </p>
                            <p class="mt-1 text-sm text-success">
                                Kunci jawaban:
                                <strong x-text="q.options[q.correct]"></strong>
                            </p>
                            <p class="mt-3 rounded-xl bg-warm p-3.5 text-sm leading-relaxed text-slate-600" x-text="q.explanation"></p>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
