<x-layouts.public
    title="Katalog Produk Digital — Learnix"
    description="Temukan ebook, template, spreadsheet, worksheet, dan bundle file siap pakai di Learnix."
    :headerDark="false"
>
    <section class="border-b border-border bg-surface py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold text-teal-700">Marketplace Aset &amp; Materi</p>
            <h1 class="mt-1.5 text-2xl font-bold tracking-tight text-ink sm:text-4xl">
                Katalog Produk Digital
            </h1>
            <p class="mt-2.5 max-w-2xl text-base text-slate-600">
                Ebook, template kerja, spreadsheet, dan bundle file yang dapat dibeli satuan dan diunduh setelah transaksi terkonfirmasi.
            </p>

            <form action="{{ route('products.index') }}" method="GET" class="mt-6 grid gap-3 rounded-2xl border border-border bg-warm p-4 sm:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <label for="product-q" class="block text-xs font-semibold text-ink mb-1.5">Cari Produk</label>
                    <input
                        id="product-q"
                        type="search"
                        name="q"
                        value="{{ $filters['q'] }}"
                        placeholder="Ebook, template, bundle, atau kreator..."
                        class="w-full rounded-[10px] border border-border bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-slate-600 focus:border-teal-600 focus:outline-none"
                    >
                </div>

                <div class="lg:col-span-3">
                    <label for="product-type" class="block text-xs font-semibold text-ink mb-1.5">Tipe Produk</label>
                    <select
                        id="product-type"
                        name="tipe"
                        class="w-full rounded-[10px] border border-border bg-surface px-3 py-2.5 text-sm text-ink focus:border-teal-600 focus:outline-none"
                    >
                        <option value="">Semua Tipe</option>
                        <option value="ebook" @selected($filters['tipe'] === 'ebook')>Ebook</option>
                        <option value="spreadsheet" @selected($filters['tipe'] === 'spreadsheet')>Spreadsheet</option>
                        <option value="template" @selected($filters['tipe'] === 'template')>Template</option>
                        <option value="bundle" @selected($filters['tipe'] === 'bundle')>Bundle</option>
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label for="product-sort" class="block text-xs font-semibold text-ink mb-1.5">Urutkan</label>
                    <select
                        id="product-sort"
                        name="urutkan"
                        class="w-full rounded-[10px] border border-border bg-surface px-3 py-2.5 text-sm text-ink focus:border-teal-600 focus:outline-none"
                    >
                        <option value="terbaru" @selected($filters['urutkan'] === 'terbaru')>Terbaru</option>
                        <option value="harga-terendah" @selected($filters['urutkan'] === 'harga-terendah')>Harga Terendah</option>
                        <option value="harga-tertinggi" @selected($filters['urutkan'] === 'harga-tertinggi')>Harga Tertinggi</option>
                    </select>
                </div>

                <div class="flex items-end lg:col-span-1">
                    <x-ui.button type="submit" variant="primary" class="w-full">
                        Filter
                    </x-ui.button>
                </div>
            </form>

            @if ($filters['q'] !== '' || $filters['tipe'] !== '')
                <div class="mt-4 flex items-center gap-3 text-sm text-slate-600">
                    <span>Menampilkan <strong class="text-ink">{{ count($products) }}</strong> produk</span>
                    <a href="{{ route('products.index') }}" class="font-semibold text-teal-700 hover:underline">Reset filter</a>
                </div>
            @endif
        </div>
    </section>

    <section class="bg-warm py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (count($products) === 0)
                <x-ui.empty-state
                    icon="folder-archive"
                    title="Produk digital tidak ditemukan"
                    description="Tidak ada produk yang cocok dengan pencarian atau tipe yang Anda pilih."
                >
                    <x-ui.button :href="route('products.index')" variant="primary">
                        Lihat Semua Produk
                    </x-ui.button>
                </x-ui.empty-state>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
