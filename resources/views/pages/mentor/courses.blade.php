<x-layouts.mentor title="Kelola Kelas — Dashboard Mentor Learnix" heading="Kelola Kelas">
    <div x-data="{ query: '', statusFilter: 'all', deleteTarget: null, deleteNotice: '' }" class="space-y-6">
        <div class="flex flex-col gap-4 rounded-2xl border border-border bg-surface p-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-1 flex-wrap items-center gap-3">
                <div class="w-full sm:w-64">
                    <label for="mentor-course-search" class="sr-only">Cari kelas</label>
                    <input
                        id="mentor-course-search"
                        type="search"
                        x-model="query"
                        placeholder="Cari judul kelas..."
                        class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                    >
                </div>

                <div class="flex flex-wrap gap-1.5">
                    @foreach (['all' => 'Semua', 'Published' => 'Published', 'Pending Review' => 'Pending Review', 'Draft' => 'Draft', 'Rejected' => 'Rejected', 'Archived' => 'Archived'] as $key => $label)
                        <button
                            type="button"
                            @click="statusFilter = '{{ $key }}'"
                            :class="statusFilter === '{{ $key }}' ? 'bg-navy-900 text-white border-navy-900' : 'bg-warm text-ink border-border'"
                            class="rounded-lg border px-3 py-1.5 text-xs font-semibold cursor-pointer"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <x-ui.button :href="route('mentor.course-builder')" variant="primary" size="sm" class="shrink-0">
                + Buat Kelas Baru
            </x-ui.button>
        </div>

        <div class="space-y-4">
            @foreach ($courses as $course)
                <article
                    x-show="(statusFilter === 'all' || statusFilter === @js($course['status'])) && @js(mb_strtolower($course['title'])).includes(query.toLowerCase())"
                    class="flex flex-col justify-between gap-4 rounded-2xl border border-border bg-surface p-6 sm:flex-row sm:items-center"
                >
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-ui.badge :tone="$course['tone']">{{ $course['status'] }}</x-ui.badge>
                            <span class="text-xs text-slate-600">{{ $course['category'] }} &bull; {{ $course['level'] }}</span>
                        </div>
                        <h2 class="mt-2 text-base font-bold text-ink">{{ $course['title'] }}</h2>
                        <p class="mt-1 text-xs text-slate-600">
                            Rp {{ number_format($course['price'], 0, ',', '.') }} &bull; {{ $course['lessons_count'] }} materi &bull; {{ $course['learners_count'] }} peserta &bull; Diperbarui {{ $course['updated_at'] }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <x-ui.button :href="route('mentor.course-builder', $course['slug'])" variant="outline" size="sm">
                            Buka Course Builder
                        </x-ui.button>
                        <button
                            type="button"
                            @click="deleteTarget = @js($course['title'])"
                            class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-error hover:bg-red-50 cursor-pointer"
                        >
                            Hapus
                        </button>
                    </div>
                </article>
            @endforeach
        </div>

        <div x-show="deleteNotice !== ''" x-cloak>
            <x-ui.alert tone="info" title="Simulasi Hapus Kelas (UI-First)">
                <span x-text="deleteNotice"></span>
            </x-ui.alert>
        </div>

        <x-pagination :currentPage="1" :totalPages="1" :baseUrl="route('mentor.courses')" />

        <div x-show="deleteTarget !== null" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/70 p-4">
            <div @click.outside="deleteTarget = null" class="w-full max-w-md rounded-2xl border border-border bg-surface p-6 shadow-xl space-y-4">
                <h3 class="text-lg font-bold text-ink">Konfirmasi Hapus Kelas</h3>
                <p class="text-sm text-slate-600">
                    Anda yakin ingin menghapus <strong class="text-ink" x-text="deleteTarget"></strong>? Penghapusan permanen hanya dijalankan di backend.
                </p>
                <div class="flex justify-end gap-2">
                    <x-ui.button type="button" @click="deleteTarget = null" variant="outline" size="sm">Batal</x-ui.button>
                    <x-ui.button type="button" @click="deleteNotice = 'Konfirmasi hapus UI untuk ' + deleteTarget + ' dicatat.'; deleteTarget = null" variant="primary" size="sm">Hapus (UI Demo)</x-ui.button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.mentor>
