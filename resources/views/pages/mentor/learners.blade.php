<x-layouts.mentor title="Peserta Kelas — Dashboard Mentor Learnix" heading="Peserta Kelas">
    <div x-data="{ query: '' }" class="space-y-6">
        <div class="rounded-2xl border border-border bg-surface p-5">
            <label for="mentor-learner-search" class="sr-only">Cari peserta</label>
            <input
                id="mentor-learner-search"
                type="search"
                x-model="query"
                placeholder="Cari nama peserta atau judul kelas..."
                class="w-full max-w-md rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
            >
        </div>

        <div class="hidden overflow-hidden rounded-2xl border border-border bg-surface md:block">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-warm text-xs font-semibold text-slate-600">
                    <tr>
                        <th class="px-6 py-3.5">Peserta (Demo)</th>
                        <th class="px-6 py-3.5">Kelas Diikuti</th>
                        <th class="px-6 py-3.5">Tanggal Daftar</th>
                        <th class="px-6 py-3.5">Progres</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($learners as $learner)
                        <tr x-show="(@js(mb_strtolower($learner['name'] . ' ' . $learner['course']))).includes(query.toLowerCase())">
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
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="space-y-4 md:hidden">
            @foreach ($learners as $learner)
                <article x-show="(@js(mb_strtolower($learner['name'] . ' ' . $learner['course']))).includes(query.toLowerCase())" class="rounded-2xl border border-border bg-surface p-5">
                    <div class="flex items-center justify-between">
                        <p class="font-bold text-ink">{{ $learner['name'] }}</p>
                        <span class="text-xs font-bold text-teal-700">{{ $learner['progress'] }}%</span>
                    </div>
                    <p class="mt-1 text-xs text-slate-600">{{ $learner['course'] }}</p>
                    <p class="mt-2 text-xs text-slate-600">Terdaftar: {{ $learner['enrolled_at'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</x-layouts.mentor>
