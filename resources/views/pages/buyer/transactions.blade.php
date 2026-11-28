<x-layouts.buyer title="Riwayat Transaksi — Dashboard Pembeli Learnix" heading="Riwayat Transaksi">
    <div x-data="{ selectedOrder: null }" class="space-y-6">
        {{-- Desktop Table --}}
        <div class="hidden overflow-hidden rounded-2xl border border-border bg-surface md:block">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-warm text-xs font-semibold text-slate-600">
                    <tr>
                        <th class="px-6 py-3.5">No. Order</th>
                        <th class="px-6 py-3.5">Item</th>
                        <th class="px-6 py-3.5">Tanggal</th>
                        <th class="px-6 py-3.5">Nominal</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($transactions as $tx)
                        <tr class="hover:bg-warm/40">
                            <td class="px-6 py-4 font-mono text-xs font-semibold text-ink">{{ $tx['order_number'] }}</td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-ink">{{ $tx['item'] }}</p>
                                <p class="text-xs text-slate-600">{{ $tx['type'] }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $tx['date'] }}</td>
                            <td class="px-6 py-4 font-bold text-ink">Rp {{ number_format($tx['amount'], 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <x-ui.badge :tone="$tx['tone']">{{ $tx['status'] }}</x-ui.badge>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button
                                    type="button"
                                    @click="selectedOrder = @js($tx)"
                                    class="text-xs font-semibold text-teal-700 hover:underline cursor-pointer"
                                >
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Stacked Cards --}}
        <div class="space-y-4 md:hidden">
            @foreach ($transactions as $tx)
                <article class="rounded-2xl border border-border bg-surface p-5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-xs font-semibold text-slate-600">{{ $tx['order_number'] }}</span>
                        <x-ui.badge :tone="$tx['tone']">{{ $tx['status'] }}</x-ui.badge>
                    </div>
                    <h2 class="mt-2.5 text-sm font-bold text-ink">{{ $tx['item'] }}</h2>
                    <p class="mt-1 text-xs text-slate-600">{{ $tx['type'] }} &bull; {{ $tx['date'] }}</p>
                    <div class="mt-4 flex items-center justify-between border-t border-border pt-3">
                        <span class="text-base font-extrabold text-ink">Rp {{ number_format($tx['amount'], 0, ',', '.') }}</span>
                        <button
                            type="button"
                            @click="selectedOrder = @js($tx)"
                            class="text-xs font-semibold text-teal-700 hover:underline cursor-pointer"
                        >
                            Lihat Detail
                        </button>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Order Detail Panel --}}
        <div x-show="selectedOrder !== null" x-cloak class="rounded-2xl border border-border bg-surface p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <x-ui.badge tone="neutral">Ringkasan Order (Demo)</x-ui.badge>
                    <h3 class="mt-2 text-lg font-bold text-ink" x-text="selectedOrder?.order_number"></h3>
                </div>
                <button type="button" @click="selectedOrder = null" class="text-xs font-semibold text-slate-600 hover:text-ink cursor-pointer">
                    Tutup
                </button>
            </div>
            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs text-slate-600">Produk / Kelas</dt>
                    <dd class="font-semibold text-ink" x-text="selectedOrder?.item"></dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-600">Metode Pembayaran</dt>
                    <dd class="font-semibold text-ink" x-text="selectedOrder?.method"></dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-600">Tanggal</dt>
                    <dd class="font-semibold text-ink" x-text="selectedOrder?.date"></dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-600">Status</dt>
                    <dd class="font-semibold text-ink" x-text="selectedOrder?.status"></dd>
                </div>
            </dl>
            <div class="mt-5 flex items-center justify-between border-t border-border pt-4">
                <span class="text-xs text-slate-600">Invoice resmi tersedia setelah pembayaran terverifikasi.</span>
                <x-ui.button type="button" @click="window.print()" variant="outline" size="sm">
                    Cetak Invoice (UI)
                </x-ui.button>
            </div>
        </div>
    </div>
</x-layouts.buyer>
