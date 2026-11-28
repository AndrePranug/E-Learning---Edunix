<x-layouts.public
    title="Checkout — Learnix"
    description="Selesaikan ringkasan pembayaran untuk kelas dan produk digital pilihan Anda."
    :headerDark="false"
>
    @php
        $subtotal = collect($items)->sum('price');
    @endphp

    <section
        x-data="{
            name: 'Bagus Santoso',
            email: 'bagus.demo@learnix.test',
            method: 'va',
            agree: false,
            error: '',
            submitCheckout() {
                this.error = '';
                if (!this.name.trim() || !this.email.trim()) {
                    this.error = 'Nama dan alamat email pembeli wajib diisi.';
                    return;
                }
                if (!this.agree) {
                    this.error = 'Mohon setujui Syarat & Ketentuan sebelum melanjutkan.';
                    return;
                }
                window.location.href = @js(route('checkout.pending'));
            }
        }"
        class="bg-warm py-10 sm:py-16"
    >
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-teal-700 hover:underline">
                <x-ui.icon name="chevron-left" class="h-4 w-4" />
                Kembali ke Keranjang
            </a>

            <h1 class="mt-3 text-2xl font-bold tracking-tight text-ink sm:text-3xl">Checkout Pesanan</h1>

            <div x-show="error !== ''" x-cloak class="mt-5">
                <x-ui.alert tone="error" title="Periksa isian checkout">
                    <span x-text="error"></span>
                </x-ui.alert>
            </div>

            <div class="mt-6 grid gap-8 lg:grid-cols-12 lg:items-start">
                {{-- Left: Buyer & Payment Selection --}}
                <div class="space-y-6 lg:col-span-7">
                    <div class="rounded-2xl border border-border bg-surface p-6">
                        <h2 class="text-base font-bold text-ink">1. Informasi Pembeli</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="co-name" class="block text-xs font-semibold text-ink mb-1">Nama Lengkap</label>
                                <input id="co-name" type="text" x-model="name" class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink">
                            </div>
                            <div>
                                <label for="co-email" class="block text-xs font-semibold text-ink mb-1">Email Akun</label>
                                <input id="co-email" type="email" x-model="email" class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink">
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-border bg-surface p-6">
                        <h2 class="text-base font-bold text-ink">2. Pilih Metode Pembayaran (UI Preview)</h2>
                        <div class="mt-4 space-y-3">
                            <label :class="method === 'va' ? 'border-teal-600 bg-teal-600/5' : 'border-border'" class="flex cursor-pointer items-center justify-between rounded-xl border p-4">
                                <span class="flex items-center gap-3">
                                    <input type="radio" value="va" x-model="method" class="accent-teal-600">
                                    <span>
                                        <span class="block text-sm font-bold text-ink">Virtual Account Bank</span>
                                        <span class="block text-xs text-slate-600">Verifikasi otomatis (simulasi UI)</span>
                                    </span>
                                </span>
                                <x-ui.badge tone="neutral">VA</x-ui.badge>
                            </label>

                            <label :class="method === 'qris' ? 'border-teal-600 bg-teal-600/5' : 'border-border'" class="flex cursor-pointer items-center justify-between rounded-xl border p-4">
                                <span class="flex items-center gap-3">
                                    <input type="radio" value="qris" x-model="method" class="accent-teal-600">
                                    <span>
                                        <span class="block text-sm font-bold text-ink">QRIS</span>
                                        <span class="block text-xs text-slate-600">Pindai melalui aplikasi pembayaran</span>
                                    </span>
                                </span>
                                <x-ui.badge tone="neutral">QRIS</x-ui.badge>
                            </label>

                            <label :class="method === 'ewallet' ? 'border-teal-600 bg-teal-600/5' : 'border-border'" class="flex cursor-pointer items-center justify-between rounded-xl border p-4">
                                <span class="flex items-center gap-3">
                                    <input type="radio" value="ewallet" x-model="method" class="accent-teal-600">
                                    <span>
                                        <span class="block text-sm font-bold text-ink">E-Wallet</span>
                                        <span class="block text-xs text-slate-600">Pembayaran instan dompet digital</span>
                                    </span>
                                </span>
                                <x-ui.badge tone="neutral">E-Wallet</x-ui.badge>
                            </label>
                        </div>

                        <label class="mt-5 flex cursor-pointer items-start gap-2.5 text-xs text-slate-600">
                            <input type="checkbox" x-model="agree" class="mt-0.5 h-4 w-4 accent-teal-600">
                            <span>
                                Saya menyetujui <a href="{{ route('terms') }}" class="font-semibold text-ink underline">Syarat &amp; Ketentuan</a> pembelian satuan Learnix.
                            </span>
                        </label>
                    </div>
                </div>

                {{-- Right: Summary --}}
                <aside class="rounded-2xl border border-border bg-surface p-6 lg:col-span-5 lg:sticky lg:top-24">
                    <h2 class="text-lg font-bold text-ink">Ringkasan Pembayaran</h2>

                    <ul class="mt-4 divide-y divide-border">
                        @foreach ($items as $item)
                            <li class="flex items-start justify-between gap-3 py-3 text-sm">
                                <div>
                                    <p class="font-semibold text-ink">{{ $item['title'] }}</p>
                                    <p class="text-xs text-slate-600">{{ $item['kind'] }}</p>
                                </div>
                                <span class="shrink-0 font-bold text-ink">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-4 border-t border-border pt-4 flex items-center justify-between">
                        <span class="text-base font-bold text-ink">Total Tagihan (Demo)</span>
                        <span class="text-xl font-extrabold text-teal-700">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>

                    <div class="mt-6 space-y-2.5">
                        <x-ui.button type="button" @click="submitCheckout()" variant="primary" size="lg" class="w-full">
                            Lanjutkan Pembayaran (UI Demo)
                        </x-ui.button>
                    </div>

                    <div class="mt-5 border-t border-border pt-4 text-xs text-slate-600">
                        <p class="font-semibold text-ink mb-2">Pratinjau Halaman Status Pembayaran:</p>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('checkout.pending') }}" class="text-teal-700 hover:underline">Pending</a>
                            <span>&bull;</span>
                            <a href="{{ route('checkout.success') }}" class="text-teal-700 hover:underline">Berhasil (Preview)</a>
                            <span>&bull;</span>
                            <a href="{{ route('checkout.failed') }}" class="text-teal-700 hover:underline">Gagal</a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>
