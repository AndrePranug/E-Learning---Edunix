<x-layouts.buyer title="Kelas Saya — Dashboard Pembeli Learnix" heading="Kelas Saya">
    <div x-data="{ query: '', filter: 'all' }" class="space-y-6">
        <div class="flex flex-col gap-4 rounded-2xl border border-border bg-surface p-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex-1 max-w-md">
                <label for="buyer-course-search" class="sr-only">Cari kelas saya</label>
                <input
                    id="buyer-course-search"
                    type="search"
                    x-model="query"
                    placeholder="Cari kelas yang Anda ikuti..."
                    class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                >
            </div>

            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    @click="filter = 'all'"
                    :class="filter === 'all' ? 'bg-navy-900 text-white border-navy-900' : 'bg-warm text-ink border-border'"
                    class="rounded-lg border px-3 py-1.5 text-xs font-semibold cursor-pointer"
                >
                    Semua
                </button>
                <button
                    type="button"
                    @click="filter = 'progress'"
                    :class="filter === 'progress' ? 'bg-navy-900 text-white border-navy-900' : 'bg-warm text-ink border-border'"
                    class="rounded-lg border px-3 py-1.5 text-xs font-semibold cursor-pointer"
                >
                    Sedang Berjalan
                </button>
                <button
                    type="button"
                    @click="filter = 'done'"
                    :class="filter === 'done' ? 'bg-navy-900 text-white border-navy-900' : 'bg-warm text-ink border-border'"
                    class="rounded-lg border px-3 py-1.5 text-xs font-semibold cursor-pointer"
                >
                    Selesai
                </button>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            @foreach ($courses as $course)
                @php
                    $isDone = $course['progress'] >= 100;
                @endphp
                <article
                    x-show="(filter === 'all' || (filter === 'done' && {{ $isDone ? 'true' : 'false' }}) || (filter === 'progress' && {{ ! $isDone ? 'true' : 'false' }})) && @js(mb_strtolower($course['title'])).includes(query.toLowerCase())"
                    class="flex flex-col overflow-hidden rounded-2xl border border-border bg-surface"
                >
                    <div class="aspect-[16/9] w-full overflow-hidden bg-navy-900">
                        <img src="{{ asset($course['image']) }}" alt="{{ $course['title'] }}" class="h-full w-full object-cover">
                    </div>
                    <div class="flex flex-1 flex-col justify-between p-6">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <x-ui.badge :tone="$isDone ? 'success' : 'teal'">{{ $course['access_status'] }}</x-ui.badge>
                                <span class="text-xs text-slate-600">{{ $course['completed_lessons'] }}/{{ $course['total_lessons'] }} materi</span>
                            </div>
                            <h2 class="mt-3 text-lg font-bold text-ink">{{ $course['title'] }}</h2>
                            <p class="mt-1 text-sm text-slate-600">Mentor: {{ $course['mentor'] }}</p>

                            <div class="mt-4 flex items-center gap-3">
                                <div class="h-2 flex-1 overflow-hidden rounded-full bg-warm-alt">
                                    <div class="h-full bg-teal-600" style="width: {{ $course['progress'] }}%"></div>
                                </div>
                                <span class="text-xs font-bold text-ink">{{ $course['progress'] }}%</span>
                            </div>
                        </div>

                        <div class="mt-5 flex items-center justify-between border-t border-border pt-4">
                            <span class="text-xs text-slate-600 truncate max-w-[55%]">Terakhir: {{ $course['last_lesson'] }}</span>
                            <x-ui.button :href="route('buyer.player', $course['slug'])" variant="primary" size="sm">
                                {{ $isDone ? 'Tinjau Ulang' : 'Lanjutkan' }}
                            </x-ui.button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div
            x-show="query.trim() !== '' && !@js(collect($courses)->pluck('title')->all()).some(t => t.toLowerCase().includes(query.toLowerCase()))"
            x-cloak
        >
            <x-ui.empty-state
                icon="book-open"
                title="Kelas tidak ditemukan"
                description="Tidak ada kelas yang cocok dengan kata kunci pencarian Anda."
            >
                <x-ui.button type="button" @click="query = ''; filter = 'all'" variant="primary">
                    Reset Pencarian
                </x-ui.button>
            </x-ui.empty-state>
        </div>
    </div>
</x-layouts.buyer>
