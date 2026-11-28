<x-layouts.mentor title="Produk Digital Mentor — Learnix" heading="Produk Digital Saya">
    <div x-data="{ showForm: false, notice: '' }" class="space-y-6">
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
            @submit.prevent="notice = 'Validasi produk digital berhasil di antarmuka. Unggah file dan penyimpanan akan aktif pada fase backend.'; showForm = false"
            class="rounded-2xl border border-border bg-surface p-6 space-y-4"
        >
            <h2 class="text-base font-bold text-ink">Tambah Produk Digital Baru (UI Demo)</h2>
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <label for="mp-title" class="block text-xs font-semibold text-ink mb-1">Judul Produk</label>
                    <input id="mp-title" type="text" required placeholder="Contoh: Checklist Audit SEO PDF" class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink">
                </div>
                <div>
                    <label for="mp-type" class="block text-xs font-semibold text-ink mb-1">Tipe</label>
                    <select id="mp-type" class="w-full rounded-[10px] border border-border bg-warm/50 px-3 py-2 text-sm text-ink">
                        <option>Ebook</option>
                        <option>Template</option>
                        <option>Spreadsheet</option>
                        <option>Bundle</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2">
                <x-ui.button type="button" @click="showForm = false" variant="outline" size="sm">Batal</x-ui.button>
                <x-ui.button type="submit" variant="primary" size="sm">Simpan Draft (UI Demo)</x-ui.button>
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
                        <button
                            type="button"
                            @click="notice = 'Mode edit produk ' + @js($product['title']) + ' siap dihubungkan ke form backend.'"
                            class="text-xs font-semibold text-teal-700 hover:underline cursor-pointer"
                        >
                            Edit Produk
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</x-layouts.mentor>
