<x-layouts.public
    title="Keranjang Belanja — Learnix"
    description="Tinjau kelas dan produk digital yang akan Anda beli di Learnix."
    :headerDark="false"
>
    <section
        x-data="{
            items: @js($items),
            promoCode: '',
            promoApplied: false,
            promoError: '',
            removeItem(id) {
                this.items = this.items.filter(item => item.id !== id);
            },
            subtotal() {
                return this.items.reduce((sum, item) => sum + Number(item.price), 0);
            },
            discount() {
                return this.promoApplied ? Math.round(this.subtotal() * 0.10) : 0;
            },
            total() {
                return Math.max(0, this.subtotal() - this.discount());
            },
            applyPromo() {
                this.promoError = '';
                if (this.promoCode.trim().toUpperCase() === 'LEARNIX10') {
                    this.promoApplied = true;
                } else {
                    this.promoApplied = false;
                    this.promoError = 'Kode promo demo tidak dikenali. Gunakan LEARNIX10 untuk simulasi diskon 10%.';
                }
            }
        }"
        class="bg-warm py-10 sm:py-16"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Keranjang Belanja</h1>
            <p class="mt-1.5 text-sm text-slate-600">
                Item di bawah ini menggunakan data demo UI-first. Perhitungan harga final selalu diverifikasi oleh server saat checkout backend aktif.
            </p>

            {{-- Empty State --}}
            <div x-show="items.length === 0" x-cloak class="mt-8">
                <x-ui.empty-state
                    icon="shopping-cart"
                    title="Keranjang Anda kosong"
                    description="Tambahkan kelas online atau produk digital untuk melanjutkan pembelian."
                >
                    <div class="flex flex-wrap gap-3">
                        <x-ui.button :href="route('courses.index')" variant="primary">Jelajahi Kelas</x-ui.button>
                        <x-ui.button :href="route('products.index')" variant="outline">Lihat Produk Digital</x-ui.button>
                    </div>
                </x-ui.empty-state>
            </div>

            {{-- Cart Grid --}}
            <div x-show="items.length > 0" class="mt-8 grid gap-8 lg:grid-cols-12 lg:items-start">
                <div class="space-y-4 lg:col-span-8">
                    <template x-for="item in items" :key="item.id">
                        <article class="flex flex-col gap-4 rounded-2xl border border-border bg-surface p-5 sm:flex-row sm:items-center">
                            <div class="aspect-[16/10] w-full shrink-0 overflow-hidden rounded-xl bg-navy-900 sm:w-40">
                                <img :src="'/' + item.image" :alt="item.title" class="h-full w-full object-cover">
                            </div>

                            <div class="flex-1 min-w-0">
                                <span class="inline-flex rounded-md bg-teal-600/10 px-2 py-0.5 text-xs font-semibold text-teal-700" x-text="item.kind"></span>
                                <h2 class="mt-1.5 text-base font-bold text-ink">
                                    <a :href="item.url" class="hover:text-teal-700" x-text="item.title"></a>
                                </h2>
                                <p class="mt-1 text-xs text-slate-600" x-text="'Oleh ' + item.author"></p>
                            </div>

                            <div class="flex items-center justify-between gap-4 sm:flex-col sm:items-end">
                                <div class="sm:text-right">
                                    <p class="text-base font-extrabold text-ink" x-text="'Rp ' + Number(item.price).toLocaleString('id-ID')"></p>
                                    <p
                                        x-show="item.original_price > item.price"
                                        class="text-xs text-slate-600 line-through"
                                        x-text="'Rp ' + Number(item.original_price).toLocaleString('id-ID')"
                                    ></p>
                                </div>

                                <button
                                    type="button"
                                    @click="removeItem(item.id)"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-error hover:underline cursor-pointer"
                                >
                                    <x-ui.icon name="trash" class="h-3.5 w-3.5" />
                                    Hapus
                                </button>
                            </div>
                        </article>
                    </template>
                </div>

                {{-- Order Summary --}}
                <aside class="rounded-2xl border border-border bg-surface p-6 lg:col-span-4 lg:sticky lg:top-24">
                    <h2 class="text-lg font-bold text-ink">Ringkasan Pesanan</h2>

                    <div class="mt-5">
                        <label for="cart-promo" class="block text-xs font-semibold text-ink mb-1.5">Kode Promo (Opsional — Demo: LEARNIX10)</label>
                        <div class="flex gap-2">
                            <input
                                id="cart-promo"
                                type="text"
                                x-model="promoCode"
                                placeholder="LEARNIX10"
                                class="flex-1 rounded-[10px] border border-border bg-warm/50 px-3 py-2 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                            >
                            <x-ui.button type="button" @click="applyPromo()" variant="outline" size="sm">Pakai</x-ui.button>
                        </div>
                        <p x-show="promoError !== ''" x-cloak class="mt-1.5 text-xs text-error" x-text="promoError"></p>
                        <p x-show="promoApplied" x-cloak class="mt-1.5 text-xs font-semibold text-success">Diskon simulasi 10% diterapkan.</p>
                    </div>

                    <dl class="mt-6 space-y-2.5 border-t border-border pt-4 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-slate-600">Subtotal (<span x-text="items.length"></span> item)</dt>
                            <dd class="font-semibold text-ink" x-text="'Rp ' + subtotal().toLocaleString('id-ID')"></dd>
                        </div>
                        <div x-show="promoApplied" x-cloak class="flex justify-between text-success">
                            <dt>Diskon Simulasi (10%)</dt>
                            <dd class="font-semibold" x-text="'- Rp ' + discount().toLocaleString('id-ID')"></dd>
                        </div>
                        <div class="flex justify-between border-t border-border pt-3 text-base">
                            <dt class="font-bold text-ink">Total Estimasi</dt>
                            <dd class="font-extrabold text-ink" x-text="'Rp ' + total().toLocaleString('id-ID')"></dd>
                        </div>
                    </dl>

                    <div class="mt-6 space-y-2.5">
                        <x-ui.button :href="route('checkout.index')" variant="primary" size="lg" class="w-full">
                            Lanjut ke Checkout
                        </x-ui.button>
                        <x-ui.button :href="route('courses.index')" variant="outline" class="w-full">
                            Tambah Kelas Lain
                        </x-ui.button>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>
