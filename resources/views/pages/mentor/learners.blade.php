<x-layouts.mentor title="Peserta Kelas — Dashboard Mentor Learnix" heading="Peserta Kelas">
    <div x-data="{ query: '', courseFilter: 'all', selectedLearner: null }" class="space-y-6">
        <div class="flex flex-col gap-3 rounded-2xl border border-border bg-surface p-5 sm:flex-row sm:items-center sm:justify-between">
            <input
                id="mentor-learner-search"
                type="search"
                x-model="query"
                aria-label="Cari peserta"
                placeholder="Cari nama peserta atau judul kelas..."
                class="w-full max-w-sm rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink"
            >
            <select x-model="courseFilter" aria-label="Filter kelas" class="rounded-[10px] border border-border bg-warm/50 px-3 py-2 text-sm text-ink">
                <option value="all">Semua Kelas</option>
                @foreach ($courses as $c)
                    <option value="{{ $c['title'] }}">{{ $c['title'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="hidden overflow-hidden rounded-2xl border border-border bg-surface md:block">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-warm text-xs font-semibold text-slate-600">
                    <tr>
                        <th class="px-6 py-3.5">Peserta (Demo)</th>
                        <th class="px-6 py-3.5">Kelas Diikuti</th>
                        <th class="px-6 py-3.5">Tanggal Daftar</th>
                        <th class="px-6 py-3.5">Progres</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($learners as $learner)
                        <tr x-show="(courseFilter === 'all' || courseFilter === @js($learner['course'])) && (@js(mb_strtolower($learner['name'] . ' ' . $learner['course']))).includes(query.toLowerCase())">
                            <td class="px-6 py-4 font-semibold text-ink">{{ $learner['name'] }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $learner['course'] }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $learner['enrolled_at'] }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="h-2 w-24 overflow-hidden rounded-full bg-warm-alt">
                                        <div class="h-full bg-teal-600" style="width: {{ $learner['progress'] }}%"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-ink">{{ $learner['progress'] }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button type="button" @click="selectedLearner = @js($learner)" class="text-xs font-semibold text-teal-700 hover:underline cursor-pointer">Detail</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="space-y-4 md:hidden">
            @foreach ($learners as $learner)
                <article x-show="(courseFilter === 'all' || courseFilter === @js($learner['course'])) && (@js(mb_strtolower($learner['name'] . ' ' . $learner['course']))).includes(query.toLowerCase())" class="rounded-2xl border border-border bg-surface p-5">
                    <div class="flex items-center justify-between">
                        <p class="font-bold text-ink">{{ $learner['name'] }}</p>
                        <span class="text-xs font-bold text-teal-700">{{ $learner['progress'] }}%</span>
                    </div>
                    <p class="mt-1 text-xs text-slate-600">{{ $learner['course'] }}</p>
                    <p class="mt-2 text-xs text-slate-600">Terdaftar: {{ $learner['enrolled_at'] }}</p>
                </article>
            @endforeach
        </div>

        <div x-show="selectedLearner !== null" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/70 p-4">
            <div @click.outside="selectedLearner = null" class="w-full max-w-md rounded-2xl border border-border bg-surface p-6 shadow-xl space-y-3">
                <h3 class="text-lg font-bold text-ink" x-text="selectedLearner?.name"></h3>
                <p class="text-sm text-slate-600" x-text="selectedLearner?.course"></p>
                <p class="text-xs text-slate-600" x-text="'Terdaftar: ' + (selectedLearner?.enrolled_at ?? '') + ' • Progres: ' + (selectedLearner?.progress ?? 0) + '%'"></p>
                <div class="flex justify-end pt-2">
                    <x-ui.button type="button" @click="selectedLearner = null" variant="outline" size="sm">Tutup</x-ui.button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.mentor>
