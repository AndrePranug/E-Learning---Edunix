@php
    $flatLessons = [];
    foreach ($course['sections'] as $sIdx => $section) {
        foreach ($section['lessons'] as $lIdx => $lesson) {
            $flatLessons[] = array_merge($lesson, ['section' => $section['title']]);
        }
    }
@endphp

<x-layouts.buyer :title="$course['title'] . ' — Learning Player'" heading="Learning Player">
    <div
        x-data="{
            lessons: @js($flatLessons),
            activeIndex: 0,
            curriculumOpen: false,
            completedCount() {
                return this.lessons.filter(l => l.completed).length;
            },
            progressPercent() {
                return Math.round((this.completedCount() / this.lessons.length) * 100);
            },
            toggleComplete() {
                this.lessons[this.activeIndex].completed = !this.lessons[this.activeIndex].completed;
            }
        }"
        class="space-y-6"
    >
        {{-- Top Course Progress Bar --}}
        <div class="flex flex-col gap-4 rounded-2xl border border-border bg-surface p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('buyer.courses') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-teal-700 hover:underline">
                    <x-ui.icon name="chevron-left" class="h-3.5 w-3.5" />
                    Kembali ke Kelas Saya
                </a>
                <h2 class="mt-1 text-lg font-bold text-ink">{{ $course['title'] }}</h2>
            </div>

            <div class="flex items-center gap-4">
                <div class="w-40">
                    <div class="flex justify-between text-xs font-semibold text-ink mb-1">
                        <span>Progres (UI)</span>
                        <span x-text="progressPercent() + '%'"></span>
                    </div>
                    <div class="h-2 w-full overflow-hidden rounded-full bg-warm-alt">
                        <div class="h-full bg-teal-600 transition-all duration-200" :style="'width: ' + progressPercent() + '%'"></div>
                    </div>
                </div>

                <button
                    type="button"
                    @click="curriculumOpen = !curriculumOpen"
                    class="rounded-lg border border-border bg-warm px-3 py-2 text-xs font-semibold text-ink lg:hidden cursor-pointer"
                >
                    Daftar Materi
                </button>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-12 lg:items-start">
            {{-- Lesson Player Area --}}
            <div class="space-y-5 lg:col-span-8">
                <div class="overflow-hidden rounded-2xl border border-border bg-surface">
                    <template x-if="lessons[activeIndex].type === 'Video'">
                        <div class="flex aspect-video w-full items-center justify-center bg-navy-950 p-6 text-center text-white">
                            <div class="max-w-md">
                                <x-ui.icon name="play-circle" class="mx-auto h-12 w-12 text-teal-400" />
                                <p class="mt-3 text-base font-bold" x-text="lessons[activeIndex].title"></p>
                                <p class="mt-1.5 text-xs text-slate-300">
                                    Pemutar video (UI-first, tanpa autoplay). Video terproteksi akan dimuat dari server pada fase backend.
                                </p>
                            </div>
                        </div>
                    </template>

                    <template x-if="lessons[activeIndex].type !== 'Video'">
                        <div class="border-b border-border bg-warm p-6 sm:p-8">
                            <x-ui.badge tone="teal">Materi Bacaan</x-ui.badge>
                            <h3 class="mt-3 text-xl font-bold text-ink" x-text="lessons[activeIndex].title"></h3>
                        </div>
                    </template>

                    <div class="p-6 sm:p-8">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-medium text-teal-700" x-text="lessons[activeIndex].section"></p>
                                <h3 class="mt-1 text-xl font-bold text-ink" x-text="lessons[activeIndex].title"></h3>
                            </div>

                            <button
                                type="button"
                                @click="toggleComplete()"
                                :class="lessons[activeIndex].completed ? 'bg-emerald-50 text-success border-emerald-200' : 'bg-warm text-ink border-border hover:bg-warm-alt'"
                                class="inline-flex items-center gap-1.5 rounded-lg border px-3.5 py-2 text-xs font-semibold transition-colors cursor-pointer"
                            >
                                <x-ui.icon name="check" class="h-4 w-4" />
                                <span x-text="lessons[activeIndex].completed ? 'Selesai Dipelajari' : 'Tandai Selesai'"></span>
                            </button>
                        </div>

                        <p class="mt-4 text-sm leading-relaxed text-slate-600" x-text="lessons[activeIndex].summary"></p>

                        {{-- Resource Download & Quiz Navigation --}}
                        <div class="mt-6 grid gap-3 rounded-xl border border-border bg-warm p-4 sm:grid-cols-2">
                            <div class="flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-ink">Lampiran Materi (Demo)</p>
                                    <p class="truncate text-[11px] text-slate-600">Ringkasan-Pelajaran.pdf (1.2 MB)</p>
                                </div>
                                <a href="#lampiran-demo" @click.prevent="$dispatch('resource-notice')" class="shrink-0 rounded-lg border border-border bg-surface px-2.5 py-1.5 text-xs font-semibold text-teal-700 hover:bg-warm-alt">
                                    Unduh
                                </a>
                            </div>
                            <div class="flex items-center justify-between gap-2 sm:border-l sm:border-border sm:pl-4">
                                <div>
                                    <p class="text-xs font-semibold text-ink">Kuis Bagian Ini</p>
                                    <p class="text-[11px] text-slate-600">Evaluasi pemahaman modul</p>
                                </div>
                                <a href="{{ route('quizzes.show', 'dasar-arsitektur-web-modern') }}" class="shrink-0 rounded-lg bg-navy-900 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-navy-800">
                                    Buka Kuis
                                </a>
                            </div>
                        </div>

                        <div class="mt-8 flex items-center justify-between border-t border-border pt-5">
                            <x-ui.button
                                type="button"
                                @click="if (activeIndex > 0) activeIndex--"
                                x-bind:disabled="activeIndex === 0"
                                variant="outline"
                                size="sm"
                            >
                                Pelajaran Sebelumnya
                            </x-ui.button>

                            <x-ui.button
                                type="button"
                                @click="if (activeIndex < lessons.length - 1) activeIndex++"
                                x-bind:disabled="activeIndex === lessons.length - 1"
                                variant="primary"
                                size="sm"
                            >
                                Pelajaran Berikutnya
                            </x-ui.button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Curriculum Sidebar --}}
            <aside
                :class="curriculumOpen ? 'block' : 'hidden lg:block'"
                class="rounded-2xl border border-border bg-surface p-5 lg:col-span-4"
            >
                <h3 class="text-base font-bold text-ink">Kurikulum Kelas</h3>
                <p class="mt-1 text-xs text-slate-600">
                    <span x-text="completedCount()"></span> dari <span x-text="lessons.length"></span> materi selesai
                </p>

                <ul class="mt-4 space-y-2">
                    <template x-for="(lesson, idx) in lessons" :key="idx">
                        <li>
                            <button
                                type="button"
                                @click="activeIndex = idx; curriculumOpen = false"
                                :class="activeIndex === idx ? 'border-teal-600 bg-teal-600/8 text-ink' : 'border-border bg-warm/40 text-slate-600 hover:bg-warm'"
                                class="flex w-full items-start gap-3 rounded-xl border p-3 text-left transition-colors cursor-pointer"
                            >
                                <span
                                    :class="lesson.completed ? 'bg-success text-white' : 'bg-surface border border-border text-slate-600'"
                                    class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[11px] font-bold"
                                >
                                    <span x-show="lesson.completed">✓</span>
                                    <span x-show="!lesson.completed" x-text="idx + 1"></span>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-xs font-semibold text-ink" x-text="lesson.title"></span>
                                    <span class="mt-0.5 block text-[11px] text-slate-600" x-text="lesson.type + ' • ' + lesson.duration"></span>
                                </span>
                            </button>
                        </li>
                    </template>
                </ul>
            </aside>
        </div>
    </div>
</x-layouts.buyer>
