<x-layouts.admin title="Kategori, Kuis & CMS — Admin Learnix" heading="Kategori, Kuis &amp; Konten CMS">
    <div x-data="{ tab: 'categories', newCat: '', quizDetail: null, notice: '' }" class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-border bg-surface p-4">
            <div class="flex flex-wrap gap-2" role="tablist">
                <button type="button" @click="tab = 'categories'" :class="tab === 'categories' ? 'bg-navy-900 text-white' : 'bg-warm text-ink'" class="rounded-lg px-4 py-2 text-xs font-semibold cursor-pointer">
                    Kategori ({{ count($categories) }})
                </button>
                <button type="button" @click="tab = 'quizzes'" :class="tab === 'quizzes' ? 'bg-navy-900 text-white' : 'bg-warm text-ink'" class="rounded-lg px-4 py-2 text-xs font-semibold cursor-pointer">
                    Kuis Gratis ({{ count($quizzes) }})
                </button>
                <button type="button" @click="tab = 'blog'" :class="tab === 'blog' ? 'bg-navy-900 text-white' : 'bg-warm text-ink'" class="rounded-lg px-4 py-2 text-xs font-semibold cursor-pointer">
                    Artikel Blog ({{ count($articles) }})
                </button>
                <button type="button" @click="tab = 'cms'" :class="tab === 'cms' ? 'bg-navy-900 text-white' : 'bg-warm text-ink'" class="rounded-lg px-4 py-2 text-xs font-semibold cursor-pointer">
                    CMS &amp; Pengaturan Situs
                </button>
            </div>

            <form
                x-show="tab === 'categories'"
                @submit.prevent="if (newCat.trim()) { notice = 'Kategori baru (' + newCat + ') divalidasi di UI.'; newCat = ''; }"
                class="flex items-center gap-2"
            >
                <input type="text" x-model="newCat" placeholder="Nama kategori baru..." aria-label="Nama kategori baru" class="rounded-lg border border-border bg-warm/50 px-3 py-1.5 text-xs text-ink">
                <x-ui.button type="submit" variant="primary" size="sm">+ Tambah</x-ui.button>
            </form>
        </div>

        <div x-show="notice !== ''" x-cloak>
            <x-ui.alert tone="info" title="Manajemen Konten (UI-First)"><span x-text="notice"></span></x-ui.alert>
        </div>

        {{-- Categories --}}
        <div x-show="tab === 'categories'" class="rounded-2xl border border-border bg-surface p-6 divide-y divide-border">
            @foreach ($categories as $cat)
                <div class="flex flex-wrap items-center justify-between gap-4 py-3.5">
                    <div>
                        <p class="text-sm font-bold text-ink">{{ $cat['name'] }}</p>
                        <p class="text-xs text-slate-600">Slug: {{ $cat['slug'] }} &bull; {{ $cat['course_count'] }} kelas demo</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-ui.badge tone="success">Aktif</x-ui.badge>
                        <button type="button" @click="notice = 'Urutan kategori ' + @js($cat['name']) + ' digeser naik (UI Demo).'" aria-label="Geser naik" class="rounded border border-border px-1.5 py-0.5 text-xs text-ink hover:bg-warm cursor-pointer">↑</button>
                        <button type="button" @click="notice = 'Urutan kategori ' + @js($cat['name']) + ' digeser turun (UI Demo).'" aria-label="Geser turun" class="rounded border border-border px-1.5 py-0.5 text-xs text-ink hover:bg-warm cursor-pointer">↓</button>
                        <button type="button" @click="notice = 'Mode edit kategori ' + @js($cat['name']) + ' (UI Demo).'" class="text-xs font-semibold text-teal-700 hover:underline cursor-pointer">Edit</button>
                        <button type="button" @click="notice = 'Konfirmasi hapus kategori ' + @js($cat['name']) + ' (UI Demo).'" class="text-xs font-semibold text-error hover:underline cursor-pointer">Hapus</button>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Quizzes --}}
        <div x-show="tab === 'quizzes'" x-cloak class="rounded-2xl border border-border bg-surface p-6 divide-y divide-border">
            @foreach ($quizzes as $quiz)
                <div class="flex flex-wrap items-center justify-between gap-4 py-3.5">
                    <div>
                        <p class="text-sm font-bold text-ink">{{ $quiz['title'] }}</p>
                        <p class="text-xs text-slate-600">{{ $quiz['category'] }} &bull; {{ $quiz['difficulty'] }} &bull; {{ $quiz['questions_count'] }} soal</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-ui.badge tone="teal">Publik</x-ui.badge>
                        <button type="button" @click="quizDetail = @js($quiz)" class="text-xs font-semibold text-navy-900 hover:underline cursor-pointer">Detail</button>
                        <button type="button" @click="notice = 'Kuis ' + @js($quiz['title']) + ' disetujui (UI Demo).'" class="text-xs font-semibold text-teal-700 hover:underline cursor-pointer">Setujui</button>
                        <button type="button" @click="notice = 'Kuis ' + @js($quiz['title']) + ' dinonaktifkan (UI Demo).'" class="text-xs font-semibold text-error hover:underline cursor-pointer">Tolak</button>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Blog --}}
        <div x-show="tab === 'blog'" x-cloak class="rounded-2xl border border-border bg-surface p-6 divide-y divide-border">
            @foreach ($articles as $article)
                <div class="flex items-center justify-between gap-4 py-3.5">
                    <div>
                        <p class="text-sm font-bold text-ink">{{ $article['title'] }}</p>
                        <p class="text-xs text-slate-600">{{ $article['category'] }} &bull; {{ $article['reading_time'] }}</p>
                    </div>
                    <x-ui.badge tone="neutral">{{ $article['published_label'] }}</x-ui.badge>
                </div>
            @endforeach
        </div>

        {{-- CMS & Site Settings --}}
        <form
            x-show="tab === 'cms'"
            x-cloak
            @submit.prevent="notice = 'Pengaturan homepage & situs divalidasi di UI (belum tersimpan ke database).'"
            class="rounded-2xl border border-border bg-surface p-6 space-y-4"
        >
            <h2 class="text-base font-bold text-ink">Pengaturan Konten Homepage &amp; Situs (UI Demo)</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="cms-hero" class="block text-xs font-semibold text-ink mb-1">Judul Hero Homepage</label>
                    <input id="cms-hero" type="text" value="Belajar Kapan Saja, Tingkatkan Keahlian Nyata." class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink">
                </div>
                <div>
                    <label for="cms-site" class="block text-xs font-semibold text-ink mb-1">Nama Platform</label>
                    <input id="cms-site" type="text" value="Learnix" class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink">
                </div>
            </div>
            <div class="flex flex-wrap gap-4 text-xs text-ink">
                <label class="flex items-center gap-2"><input type="checkbox" checked class="accent-teal-600"> Tampilkan Banner Hero</label>
                <label class="flex items-center gap-2"><input type="checkbox" checked class="accent-teal-600"> Tampilkan Kelas Unggulan</label>
                <label class="flex items-center gap-2"><input type="checkbox" checked class="accent-teal-600"> Tampilkan Produk Digital</label>
                <label class="flex items-center gap-2"><input type="checkbox" checked class="accent-teal-600"> Tampilkan Mentor Pilihan</label>
                <label class="flex items-center gap-2"><input type="checkbox" checked class="accent-teal-600"> Tampilkan Kuis Gratis</label>
                <label class="flex items-center gap-2"><input type="checkbox" checked class="accent-teal-600"> Tampilkan FAQ</label>
            </div>
            <div>
                <label for="cms-static" class="block text-xs font-semibold text-ink mb-1">Ringkasan Halaman Statis (Tentang / Legal)</label>
                <input id="cms-static" type="text" value="Tentang Kami, Syarat & Ketentuan, Kebijakan Privasi" class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-xs text-ink">
            </div>
            <x-ui.button type="submit" variant="primary" size="sm">Simpan Pengaturan CMS (UI Demo)</x-ui.button>
        </form>

        <div x-show="quizDetail !== null" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/70 p-4">
            <div @click.outside="quizDetail = null" class="w-full max-w-md rounded-2xl border border-border bg-surface p-6 shadow-xl space-y-3">
                <x-ui.badge tone="teal" x-text="quizDetail?.category"></x-ui.badge>
                <h3 class="text-lg font-bold text-ink" x-text="quizDetail?.title"></h3>
                <p class="text-sm text-slate-600" x-text="quizDetail?.description"></p>
                <p class="text-xs font-semibold text-ink" x-text="(quizDetail?.questions_count ?? 0) + ' soal • ' + (quizDetail?.difficulty ?? '') + ' • ' + (quizDetail?.duration ?? '')"></p>
                <div class="flex justify-end pt-2">
                    <x-ui.button type="button" @click="quizDetail = null" variant="outline" size="sm">Tutup</x-ui.button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
