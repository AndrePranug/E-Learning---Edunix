<x-layouts.mentor title="Course Builder — Dashboard Mentor Learnix" :heading="$course ? 'Edit Kelas' : 'Buat Kelas Baru'">
    <div
        x-data="{
            tab: 'info',
            title: @js($course['title'] ?? ''),
            category: @js($course['category'] ?? 'Pengembangan Web & Backend'),
            level: @js($course['level'] ?? 'Pemula'),
            price: @js($course['price'] ?? 249000),
            description: 'Deskripsi ringkas kelas yang menjelaskan manfaat praktis bagi peserta.',
            sections: [
                {
                    title: 'Bagian 1: Pengenalan Materi',
                    lessons: [
                        { title: 'Gambaran Umum & Persiapan', type: 'Video', duration: '12m', preview: true },
                        { title: 'Ringkasan Konsep Utama', type: 'Teks', duration: '8m', preview: false }
                    ]
                }
            ],
            notice: '',
            addSection() {
                this.sections.push({
                    title: 'Bagian ' + (this.sections.length + 1) + ': Topik Baru',
                    lessons: [{ title: 'Pelajaran Baru', type: 'Video', duration: '10m', preview: false }]
                });
            },
            addLesson(sIdx) {
                this.sections[sIdx].lessons.push({
                    title: 'Pelajaran ' + (this.sections[sIdx].lessons.length + 1),
                    type: 'Video',
                    duration: '10m',
                    preview: false
                });
            },
            removeLesson(sIdx, lIdx) {
                this.sections[sIdx].lessons.splice(lIdx, 1);
            },
            submitForReview() {
                if (!this.title.trim()) {
                    this.tab = 'info';
                    this.notice = 'Mohon isi judul kelas terlebih dahulu.';
                    return;
                }
                this.notice = 'Validasi Course Builder (UI-First) berhasil. Pengiriman kelas ke antrean moderasi admin akan aktif pada fase backend.';
            }
        }"
        class="space-y-6"
    >
        {{-- Step Tabs --}}
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-border bg-surface p-4">
            <div class="flex flex-wrap gap-2" role="tablist" aria-label="Tahap pembuatan kelas">
                <button
                    type="button"
                    role="tab"
                    @click="tab = 'info'"
                    :aria-selected="(tab === 'info').toString()"
                    :class="tab === 'info' ? 'bg-navy-900 text-white' : 'bg-warm text-ink hover:bg-warm-alt'"
                    class="rounded-lg px-4 py-2 text-xs font-semibold cursor-pointer"
                >
                    1. Informasi Kelas
                </button>
                <button
                    type="button"
                    role="tab"
                    @click="tab = 'curriculum'"
                    :aria-selected="(tab === 'curriculum').toString()"
                    :class="tab === 'curriculum' ? 'bg-navy-900 text-white' : 'bg-warm text-ink hover:bg-warm-alt'"
                    class="rounded-lg px-4 py-2 text-xs font-semibold cursor-pointer"
                >
                    2. Kurikulum &amp; Materi
                </button>
                <button
                    type="button"
                    role="tab"
                    @click="tab = 'publish'"
                    :aria-selected="(tab === 'publish').toString()"
                    :class="tab === 'publish' ? 'bg-navy-900 text-white' : 'bg-warm text-ink hover:bg-warm-alt'"
                    class="rounded-lg px-4 py-2 text-xs font-semibold cursor-pointer"
                >
                    3. Pratinjau &amp; Ajukan Review
                </button>
            </div>

            <a href="{{ route('mentor.courses') }}" class="text-xs font-semibold text-slate-600 hover:text-ink">
                Kembali ke Daftar Kelas
            </a>
        </div>

        <div x-show="notice !== ''" x-cloak>
            <x-ui.alert tone="info" title="Status Course Builder (UI-First)">
                <span x-text="notice"></span>
            </x-ui.alert>
        </div>

        {{-- TAB 1: INFO --}}
        <div x-show="tab === 'info'" class="rounded-2xl border border-border bg-surface p-6 sm:p-8 space-y-5">
            <h2 class="text-lg font-bold text-ink">Informasi Dasar Kelas</h2>

            <div>
                <label for="cb-title" class="block text-sm font-semibold text-ink">Judul Kelas</label>
                <input id="cb-title" type="text" x-model="title" placeholder="Contoh: Arsitektur Laravel 13" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none">
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="cb-category" class="block text-sm font-semibold text-ink">Kategori</label>
                    <select id="cb-category" x-model="category" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none">
                        <option>Pengembangan Web &amp; Backend</option>
                        <option>Desain Produk &amp; UI/UX</option>
                        <option>Data, Analitik &amp; Produk Digital</option>
                    </select>
                </div>
                <div>
                    <label for="cb-level" class="block text-sm font-semibold text-ink">Level</label>
                    <select id="cb-level" x-model="level" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none">
                        <option>Pemula</option>
                        <option>Menengah</option>
                        <option>Lanjutan</option>
                    </select>
                </div>
                <div>
                    <label for="cb-price" class="block text-sm font-semibold text-ink">Harga Reguler (Rp)</label>
                    <input id="cb-price" type="number" x-model="price" min="0" step="1000" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none">
                </div>
            </div>

            <div>
                <label for="cb-desc" class="block text-sm font-semibold text-ink">Deskripsi Singkat</label>
                <textarea id="cb-desc" rows="3" x-model="description" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"></textarea>
            </div>

            <div class="flex justify-end">
                <x-ui.button type="button" @click="tab = 'curriculum'" variant="primary">
                    Lanjut ke Kurikulum
                </x-ui.button>
            </div>
        </div>

        {{-- TAB 2: CURRICULUM --}}
        <div x-show="tab === 'curriculum'" x-cloak class="space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-ink">Susunan Kurikulum</h2>
                <x-ui.button type="button" @click="addSection()" variant="outline" size="sm">
                    + Tambah Bagian
                </x-ui.button>
            </div>

            <template x-for="(section, sIdx) in sections" :key="sIdx">
                <div class="rounded-2xl border border-border bg-surface p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <input
                            type="text"
                            x-model="section.title"
                            aria-label="Judul bagian"
                            class="flex-1 rounded-lg border border-border bg-warm/50 px-3 py-2 text-sm font-bold text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                        >
                        <x-ui.button type="button" @click="addLesson(sIdx)" variant="outline" size="sm">
                            + Tambah Materi
                        </x-ui.button>
                    </div>

                    <div class="space-y-2.5">
                        <template x-for="(lesson, lIdx) in section.lessons" :key="lIdx">
                            <div class="grid gap-2.5 rounded-xl border border-border bg-warm/50 p-3 sm:grid-cols-12 sm:items-center">
                                <input
                                    type="text"
                                    x-model="lesson.title"
                                    aria-label="Judul materi"
                                    class="sm:col-span-5 rounded-lg border border-border bg-surface px-3 py-1.5 text-sm text-ink"
                                >
                                <select x-model="lesson.type" aria-label="Tipe materi" class="sm:col-span-2 rounded-lg border border-border bg-surface px-2.5 py-1.5 text-xs text-ink">
                                    <option>Video</option>
                                    <option>Teks</option>
                                    <option>Kuis</option>
                                </select>
                                <input type="text" x-model="lesson.duration" aria-label="Durasi" class="sm:col-span-2 rounded-lg border border-border bg-surface px-2.5 py-1.5 text-xs text-ink">
                                <label class="sm:col-span-2 flex items-center gap-1.5 text-xs text-slate-600 cursor-pointer">
                                    <input type="checkbox" x-model="lesson.preview" class="accent-teal-600">
                                    <span>Pratinjau</span>
                                </label>
                                <button type="button" @click="removeLesson(sIdx, lIdx)" class="sm:col-span-1 text-xs font-semibold text-error hover:underline cursor-pointer">
                                    Hapus
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </template>

            <div class="flex justify-between">
                <x-ui.button type="button" @click="tab = 'info'" variant="outline">Kembali</x-ui.button>
                <x-ui.button type="button" @click="tab = 'publish'" variant="primary">Lanjut ke Pratinjau</x-ui.button>
            </div>
        </div>

        {{-- TAB 3: PUBLISH --}}
        <div x-show="tab === 'publish'" x-cloak class="rounded-2xl border border-border bg-surface p-6 sm:p-8 space-y-5">
            <h2 class="text-lg font-bold text-ink">Ringkasan Sebelum Pengajuan Review</h2>
            <dl class="grid gap-4 rounded-xl border border-border bg-warm p-5 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs text-slate-600">Judul Kelas</dt>
                    <dd class="font-bold text-ink" x-text="title || '(Belum diisi)'"></dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-600">Kategori &amp; Level</dt>
                    <dd class="font-semibold text-ink" x-text="category + ' • ' + level"></dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-600">Harga</dt>
                    <dd class="font-bold text-ink" x-text="'Rp ' + Number(price || 0).toLocaleString('id-ID')"></dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-600">Total Bagian Kurikulum</dt>
                    <dd class="font-semibold text-ink" x-text="sections.length + ' bagian'"></dd>
                </div>
            </dl>

            <div class="flex flex-wrap justify-between gap-3">
                <x-ui.button type="button" @click="tab = 'curriculum'" variant="outline">Kembali ke Kurikulum</x-ui.button>
                <x-ui.button type="button" @click="submitForReview()" variant="primary">Ajukan Review Admin (UI Demo)</x-ui.button>
            </div>
        </div>
    </div>
</x-layouts.mentor>
