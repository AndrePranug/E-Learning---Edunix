<x-layouts.mentor title="Course Builder — Dashboard Mentor Learnix" :heading="$course ? 'Edit Kelas' : 'Buat Kelas Baru'">
    <div
        x-data="{
            tab: 'info',
            title: @js($course['title'] ?? ''),
            slug: @js($course['slug'] ?? ''),
            category: @js($course['category'] ?? 'Pengembangan Web & Backend'),
            level: @js($course['level'] ?? 'Pemula'),
            price: @js($course['price'] ?? 249000),
            discountPrice: 199000,
            thumbnailName: '',
            description: 'Deskripsi ringkas kelas yang menjelaskan manfaat praktis bagi peserta.',
            outcomes: 'Memahami arsitektur aplikasi\nMenerapkan validasi dan otorisasi',
            requirements: 'Dasar PHP dan pemrograman web',
            audience: 'Developer pemula hingga menengah',
            sections: [
                {
                    title: 'Bagian 1: Pengenalan Materi',
                    lessons: [
                        { title: 'Gambaran Umum & Persiapan', type: 'Video', duration: '12m', preview: true, resource: 'slide-pengenalan.pdf' },
                        { title: 'Ringkasan Konsep Utama', type: 'Teks', duration: '8m', preview: false, resource: '' }
                    ]
                }
            ],
            notice: '',
            syncSlug() {
                if (!@js((bool) $course)) {
                    this.slug = this.title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
                }
            },
            addSection() {
                this.sections.push({
                    title: 'Bagian ' + (this.sections.length + 1) + ': Topik Baru',
                    lessons: [{ title: 'Pelajaran Baru', type: 'Video', duration: '10m', preview: false, resource: '' }]
                });
            },
            addLesson(sIdx) {
                this.sections[sIdx].lessons.push({
                    title: 'Pelajaran ' + (this.sections[sIdx].lessons.length + 1),
                    type: 'Video',
                    duration: '10m',
                    preview: false,
                    resource: ''
                });
            },
            moveLesson(sIdx, lIdx, dir) {
                const list = this.sections[sIdx].lessons;
                const target = lIdx + dir;
                if (target < 0 || target >= list.length) return;
                const item = list.splice(lIdx, 1)[0];
                list.splice(target, 0, item);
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
                <button type="button" role="tab" @click="tab = 'info'" :aria-selected="(tab === 'info').toString()" :class="tab === 'info' ? 'bg-navy-900 text-white' : 'bg-warm text-ink hover:bg-warm-alt'" class="rounded-lg px-4 py-2 text-xs font-semibold cursor-pointer">
                    1. Informasi Kelas
                </button>
                <button type="button" role="tab" @click="tab = 'curriculum'" :aria-selected="(tab === 'curriculum').toString()" :class="tab === 'curriculum' ? 'bg-navy-900 text-white' : 'bg-warm text-ink hover:bg-warm-alt'" class="rounded-lg px-4 py-2 text-xs font-semibold cursor-pointer">
                    2. Kurikulum &amp; Materi
                </button>
                <button type="button" role="tab" @click="tab = 'publish'" :aria-selected="(tab === 'publish').toString()" :class="tab === 'publish' ? 'bg-navy-900 text-white' : 'bg-warm text-ink hover:bg-warm-alt'" class="rounded-lg px-4 py-2 text-xs font-semibold cursor-pointer">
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

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="cb-title" class="block text-sm font-semibold text-ink">Judul Kelas</label>
                    <input id="cb-title" type="text" x-model="title" @input="syncSlug()" placeholder="Contoh: Arsitektur Laravel 13" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none">
                </div>
                <div>
                    <label for="cb-slug" class="block text-sm font-semibold text-ink">Slug URL</label>
                    <input id="cb-slug" type="text" x-model="slug" placeholder="arsitektur-laravel-13" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 font-mono text-xs text-ink focus:border-teal-600 focus:bg-surface focus:outline-none">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-4">
                <div>
                    <label for="cb-category" class="block text-sm font-semibold text-ink">Kategori</label>
                    <select id="cb-category" x-model="category" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3 py-2.5 text-sm text-ink">
                        <option>Pengembangan Web &amp; Backend</option>
                        <option>Desain Produk &amp; UI/UX</option>
                        <option>Data, Analitik &amp; Produk Digital</option>
                    </select>
                </div>
                <div>
                    <label for="cb-level" class="block text-sm font-semibold text-ink">Level</label>
                    <select id="cb-level" x-model="level" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3 py-2.5 text-sm text-ink">
                        <option>Pemula</option>
                        <option>Menengah</option>
                        <option>Lanjutan</option>
                    </select>
                </div>
                <div>
                    <label for="cb-price" class="block text-sm font-semibold text-ink">Harga Reguler (Rp)</label>
                    <input id="cb-price" type="number" x-model.number="price" min="0" step="1000" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink">
                </div>
                <div>
                    <label for="cb-discount" class="block text-sm font-semibold text-ink">Harga Diskon (Rp)</label>
                    <input id="cb-discount" type="number" x-model.number="discountPrice" min="0" step="1000" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink">
                </div>
            </div>

            <div>
                <label for="cb-thumb" class="block text-sm font-semibold text-ink">Thumbnail Kelas (UI Upload)</label>
                <input id="cb-thumb" type="file" accept="image/*" @change="thumbnailName = $event.target.files[0]?.name || ''" class="mt-1.5 block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border file:border-border file:bg-warm file:px-3 py-1.5 file:text-xs file:font-semibold file:text-ink">
                <p x-show="thumbnailName !== ''" x-cloak class="mt-1 text-xs text-teal-700" x-text="'File dipilih: ' + thumbnailName"></p>
            </div>

            <div>
                <label for="cb-desc" class="block text-sm font-semibold text-ink">Deskripsi Singkat</label>
                <textarea id="cb-desc" rows="2" x-model="description" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink"></textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="cb-outcomes" class="block text-xs font-semibold text-ink">Capaian Belajar (1 per baris)</label>
                    <textarea id="cb-outcomes" rows="3" x-model="outcomes" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3 py-2 text-xs text-ink"></textarea>
                </div>
                <div>
                    <label for="cb-req" class="block text-xs font-semibold text-ink">Persyaratan</label>
                    <textarea id="cb-req" rows="3" x-model="requirements" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3 py-2 text-xs text-ink"></textarea>
                </div>
                <div>
                    <label for="cb-aud" class="block text-xs font-semibold text-ink">Target Peserta</label>
                    <textarea id="cb-aud" rows="3" x-model="audience" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3 py-2 text-xs text-ink"></textarea>
                </div>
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
                        <input type="text" x-model="section.title" aria-label="Judul bagian" class="flex-1 rounded-lg border border-border bg-warm/50 px-3 py-2 text-sm font-bold text-ink">
                        <x-ui.button type="button" @click="addLesson(sIdx)" variant="outline" size="sm">+ Tambah Materi</x-ui.button>
                    </div>

                    <div class="space-y-2.5">
                        <template x-for="(lesson, lIdx) in section.lessons" :key="lIdx">
                            <div class="grid gap-2.5 rounded-xl border border-border bg-warm/50 p-3 sm:grid-cols-12 sm:items-center">
                                <input type="text" x-model="lesson.title" aria-label="Judul materi" class="sm:col-span-4 rounded-lg border border-border bg-surface px-3 py-1.5 text-sm text-ink">
                                <select x-model="lesson.type" aria-label="Tipe materi" class="sm:col-span-2 rounded-lg border border-border bg-surface px-2.5 py-1.5 text-xs text-ink">
                                    <option>Video</option>
                                    <option>Teks</option>
                                    <option>Kuis</option>
                                </select>
                                <input type="text" x-model="lesson.duration" aria-label="Durasi" class="sm:col-span-1 rounded-lg border border-border bg-surface px-2 py-1.5 text-xs text-ink">
                                <input type="text" x-model="lesson.resource" placeholder="Lampiran file..." aria-label="Lampiran resource" class="sm:col-span-2 rounded-lg border border-border bg-surface px-2.5 py-1.5 text-xs text-ink">
                                <label class="sm:col-span-1 flex items-center gap-1 text-xs text-slate-600 cursor-pointer">
                                    <input type="checkbox" x-model="lesson.preview" class="accent-teal-600">
                                    <span>Pratinjau</span>
                                </label>
                                <div class="sm:col-span-2 flex items-center justify-end gap-2 text-xs">
                                    <button type="button" @click="moveLesson(sIdx, lIdx, -1)" aria-label="Geser naik" class="rounded border border-border bg-surface px-1.5 py-0.5 text-ink hover:bg-warm cursor-pointer">↑</button>
                                    <button type="button" @click="moveLesson(sIdx, lIdx, 1)" aria-label="Geser turun" class="rounded border border-border bg-surface px-1.5 py-0.5 text-ink hover:bg-warm cursor-pointer">↓</button>
                                    <button type="button" @click="removeLesson(sIdx, lIdx)" class="font-semibold text-error hover:underline cursor-pointer">Hapus</button>
                                </div>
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
                    <dt class="text-xs text-slate-600">Judul &amp; Slug</dt>
                    <dd class="font-bold text-ink" x-text="(title || '(Belum diisi)') + ' (' + (slug || '-') + ')'"></dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-600">Kategori &amp; Level</dt>
                    <dd class="font-semibold text-ink" x-text="category + ' • ' + level"></dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-600">Harga</dt>
                    <dd class="font-bold text-ink" x-text="'Rp ' + Number(price || 0).toLocaleString('id-ID') + (discountPrice ? ' (Diskon Rp ' + Number(discountPrice).toLocaleString('id-ID') + ')' : '')"></dd>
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
