<x-layouts.buyer title="Produk Digital Saya — Dashboard Pembeli Learnix" heading="Produk Digital Saya">
    <div x-data="{ query: '', downloadNotice: '' }" class="space-y-6">
        <div class="rounded-2xl border border-border bg-surface p-4">
            <label for="buyer-prod-search" class="sr-only">Cari produk digital</label>
            <input id="buyer-prod-search" type="search" x-model="query" placeholder="Cari produk digital yang Anda miliki..." class="w-full max-w-md rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink">
        </div>

        <div x-show="downloadNotice !== ''" x-cloak>
            <x-ui.alert tone="info" title="Unduhan Terproteksi (UI-First)">
                <span x-text="downloadNotice"></span>
            </x-ui.alert>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            @foreach ($products as $product)
                <article x-show="@js(mb_strtolower($product['title'])).includes(query.toLowerCase())" class="flex flex-col justify-between rounded-2xl border border-border bg-surface p-6">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <x-ui.badge tone="teal">{{ $product['type'] }}</x-ui.badge>
                            <x-ui.badge tone="success">{{ $product['status'] }}</x-ui.badge>
                        </div>

                        <h2 class="mt-3 text-lg font-bold text-ink">{{ $product['title'] }}</h2>
                        <p class="mt-1 text-sm text-slate-600">Kreator: {{ $product['creator'] }}</p>

                        <dl class="mt-4 grid grid-cols-2 gap-3 rounded-xl bg-warm p-3.5 text-xs">
                            <div>
                                <dt class="text-slate-600">Format &amp; Ukuran</dt>
                                <dd class="mt-0.5 font-semibold text-ink">{{ $product['format'] }} ({{ $product['file_size'] }})</dd>
                            </div>
                            <div>
                                <dt class="text-slate-600">Tanggal Pembelian</dt>
                                <dd class="mt-0.5 font-semibold text-ink">{{ $product['purchased_at'] }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-2.5 border-t border-border pt-4">
                        <x-ui.button
                            type="button"
                            @click="downloadNotice = 'Simulasi unduhan untuk ' + @js($product['title']) + '. Verifikasi hak akses file akan dijalankan di server pada fase backend.'"
                            variant="primary"
                            size="sm"
                        >
                            <x-ui.icon name="download" class="h-4 w-4" />
                            Unduh File
                        </x-ui.button>
                        <x-ui.button :href="route('products.show', $product['slug'])" variant="outline" size="sm">
                            Detail Produk
                        </x-ui.button>
                    </div>
                </article>
            @endforeach
        </div>

        <div x-show="query.trim() !== '' && !@js(collect($products)->pluck('title')->all()).some(t => t.toLowerCase().includes(query.toLowerCase()))" x-cloak>
            <x-ui.empty-state icon="folder-archive" title="Produk tidak ditemukan" description="Tidak ada produk digital yang cocok dengan kata kunci pencarian Anda.">
                <x-ui.button type="button" @click="query = ''" variant="primary">Reset Pencarian</x-ui.button>
            </x-ui.empty-state>
        </div>
    </div>
</x-layouts.buyer>
