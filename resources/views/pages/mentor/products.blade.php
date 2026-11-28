<x-layouts.mentor title="Produk Digital Mentor — Learnix" heading="Produk Digital Saya">
    <div x-data="{ showForm: false, isBundle: false, bundleFiles: ['modul-utama.pdf', 'template-kerja.xlsx'], newFile: '', previewItem: null, notice: '' }" class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <p class="text-sm text-slate-600">Kelola ebook, template, worksheet, dan bundle file Anda (data demo).</p>
            <x-ui.button type="button" @click="showForm = !showForm" variant="primary" size="sm">
                <span x-text="showForm ? 'Tutup Form' : '+ Tambah Produk Digital'"></span>
            </x-ui.button>
        </div>

        <div x-show="notice !== ''" x-cloak>
            <x-ui.alert tone="info" title="Simulasi Produk Digital (UI-First)">
                <span x-text="notice"></span>
            </x-ui.alert>
        </div>

        <form
            x-show="showForm"
            x-cloak
            @submit.prevent="notice = 'Produk digital beserta lampiran/bundle berhasil divalidasi di UI dan siap diajukan ke antrean review.'; showForm = false"
            class="rounded-2xl border border-border bg-surface p-6 space-y-4"
        >
            <h2 class="text-base font-bold text-ink">Form Produk Digital &amp; Bundle (UI Demo)</h2>
            <div class="grid gap-4 sm:grid-cols-4">
                <div class="sm:col-span-2">
                    <label for="mp-title" class="block text-xs font-semibold text-ink mb-1">Judul Produk</label>
                    <input id="mp-title" type="text" required placeholder="Contoh: Checklist Audit SEO PDF" class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink">
                </div>
                <div>
                    <label for="mp-type" class="block text-xs font-semibold text-ink mb-1">Tipe</label>
                    <select id="mp-type" @change="isBundle = ($event.target.value === 'Bundle')" class="w-full rounded-[10px] border border-border bg-warm/50 px-3 py-2 text-sm text-ink">
                        <option>Ebook</option>
                        <option>Template</option>
                        <option>Spreadsheet</option>
                        <option>Bundle</option>
                    </select>
                </div>
                <div>
                    <label for="mp-price" class="block text-xs font-semibold text-ink mb-1">Harga &amp; Diskon (Rp)</label>
                    <input id="mp-price" type="number" value="95000" class="w-full rounded-[10px] border border-border bg-warm/50 px-3 py-2 text-sm text-ink">
                </div>
            </div>

            <div>
                <label for="mp-desc" class="block text-xs font-semibold text-ink mb-1">Deskripsi Produk</label>
                <textarea id="mp-desc" rows="2" placeholder="Jelaskan isi file dan manfaat produk digital..." class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink"></textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="mp-thumb" class="block text-xs font-semibold text-ink mb-1">Thumbnail Produk</label>
                    <input id="mp-thumb" type="file" accept="image/*" class="block w-full text-xs text-slate-600">
                </div>
                <div>
                    <label for="mp-file" class="block text-xs font-semibold text-ink mb-1">Unggah File Produk / Pratinjau</label>
                    <input id="mp-file" type="file" class="block w-full text-xs text-slate-600">
                </div>
            </div>

            <div x-show="isBundle" x-cloak class="rounded-xl border border-border bg-warm p-4 space-y-2.5">
                <p class="text-xs font-bold text-ink">Daftar File dalam Bundle</p>
                <ul class="space-y-1 text-xs text-slate-600">
                    <template x-for="(f, idx) in bundleFiles" :key="idx">
                        <li class="flex items-center justify-between">
                            <span x-text="f"></span>
                            <button type="button" @click="bundleFiles.splice(idx, 1)" class="text-error hover:underline cursor-pointer">Hapus</button>
                        </li>
                    </template>
                </ul>
                <div class="flex gap-2">
                    <input type="text" x-model="newFile" placeholder="Nama file tambahan..." class="flex-1 rounded-lg border border-border bg-surface px-2.5 py-1 text-xs">
                    <x-ui.button type="button" @click="if (newFile.trim()) { bundleFiles.push(newFile.trim()); newFile = ''; }" variant="outline" size="sm">+ Tambah File</x-ui.button>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-2">
                <x-ui.button type="button" @click="showForm = false" variant="outline" size="sm">Batal</x-ui.button>
                <x-ui.button type="submit" variant="primary" size="sm">Ajukan Review (UI Demo)</x-ui.button>
            </div>
        </form>

        <div class="grid gap-6 md:grid-cols-2">
            @foreach ($products as $product)
                <article class="flex flex-col justify-between rounded-2xl border border-border bg-surface p-6">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <x-ui.badge tone="neutral">{{ $product['type'] }}</x-ui.badge>
                            <x-ui.badge :tone="$product['tone']">{{ $product['status'] }}</x-ui.badge>
                        </div>
                        <h2 class="mt-3 text-base font-bold text-ink">{{ $product['title'] }}</h2>
                        <p class="mt-1 text-xs text-slate-600">{{ $product['format'] }} &bull; {{ $product['sales_count'] }} penjualan (demo)</p>
                    </div>
                    <div class="mt-5 flex items-center justify-between border-t border-border pt-4">
                        <span class="text-base font-extrabold text-ink">Rp {{ number_format($product['price'], 0, ',', '.') }}</span>
                        <div class="flex items-center gap-3">
                            <button type="button" @click="previewItem = @js($product)" class="text-xs font-semibold text-navy-900 hover:underline cursor-pointer">Pratinjau</button>
                            <button type="button" @click="showForm = true" class="text-xs font-semibold text-teal-700 hover:underline cursor-pointer">Edit</button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div x-show="previewItem !== null" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/70 p-4">
            <div @click.outside="previewItem = null" class="w-full max-w-md rounded-2xl border border-border bg-surface p-6 shadow-xl space-y-4">
                <h3 class="text-lg font-bold text-ink" x-text="'Pratinjau: ' + (previewItem?.title ?? '')"></h3>
                <p class="text-sm text-slate-600" x-text="(previewItem?.type ?? '') + ' • ' + (previewItem?.format ?? '')"></p>
                <div class="flex justify-end">
                    <x-ui.button type="button" @click="previewItem = null" variant="outline" size="sm">Tutup</x-ui.button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.mentor>
