<x-layouts.mentor title="Pendapatan & Komisi — Dashboard Mentor Learnix" heading="Pendapatan &amp; Buku Besar">
    <div x-data="{ selectedTx: null }" class="space-y-6">
        <x-ui.alert tone="info" title="Transparansi Komisi (Data Demo)">
            Setiap transaksi mencatat nilai penjualan kotor, potongan komisi platform ({{ $balances['default_commission_rate'] }}% default), dan pendapatan bersih mentor secara terpisah.
        </x-ui.alert>

        <div class="grid gap-4 sm:grid-cols-4">
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs font-medium text-slate-600">Penjualan Kotor (Gross)</p>
                <p class="mt-1.5 text-2xl font-extrabold text-ink">Rp {{ number_format($balances['gross_sales'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs font-medium text-slate-600">Diskon &amp; Penyesuaian (Demo)</p>
                <p class="mt-1.5 text-2xl font-extrabold text-slate-600">Rp 0</p>
            </div>
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs font-medium text-slate-600">Komisi Platform ({{ $balances['default_commission_rate'] }}%)</p>
                <p class="mt-1.5 text-2xl font-extrabold text-slate-600">Rp {{ number_format($balances['platform_commission'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs font-medium text-slate-600">Pendapatan Bersih Mentor</p>
                <p class="mt-1.5 text-2xl font-extrabold text-teal-700">Rp {{ number_format($balances['net_earnings'], 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Ledger Table (Desktop) --}}
        <div class="hidden overflow-hidden rounded-2xl border border-border bg-surface lg:block">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-warm text-xs font-semibold text-slate-600">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal &amp; Order</th>
                        <th class="px-5 py-3.5">Item</th>
                        <th class="px-5 py-3.5">Kotor</th>
                        <th class="px-5 py-3.5">Komisi</th>
                        <th class="px-5 py-3.5">Bersih Mentor</th>
                        <th class="px-5 py-3.5">Status Saldo</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($ledger as $row)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-mono text-xs font-semibold text-ink">{{ $row['order_number'] }}</p>
                                <p class="text-xs text-slate-600">{{ $row['date'] }}</p>
                            </td>
                            <td class="px-5 py-4 font-medium text-ink">{{ $row['item'] }}</td>
                            <td class="px-5 py-4 text-slate-600">Rp {{ number_format($row['gross'], 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $row['commission_rate'] }}% (Rp {{ number_format($row['commission_amount'], 0, ',', '.') }})</td>
                            <td class="px-5 py-4 font-bold text-ink">Rp {{ number_format($row['net'], 0, ',', '.') }}</td>
                            <td class="px-5 py-4">
                                <x-ui.badge :tone="$row['tone']">{{ $row['balance_state'] }}</x-ui.badge>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <button type="button" @click="selectedTx = @js($row)" class="text-xs font-semibold text-teal-700 hover:underline cursor-pointer">Detail</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="space-y-4 lg:hidden">
            @foreach ($ledger as $row)
                <article class="rounded-2xl border border-border bg-surface p-5 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-xs font-semibold text-slate-600">{{ $row['order_number'] }}</span>
                        <x-ui.badge :tone="$row['tone']">{{ $row['balance_state'] }}</x-ui.badge>
                    </div>
                    <p class="text-sm font-bold text-ink">{{ $row['item'] }}</p>
                    <p class="text-xs text-slate-600">Kotor Rp {{ number_format($row['gross'], 0, ',', '.') }} &bull; Komisi {{ $row['commission_rate'] }}%</p>
                    <p class="text-base font-extrabold text-teal-700">Bersih: Rp {{ number_format($row['net'], 0, ',', '.') }}</p>
                </article>
            @endforeach
        </div>
        <div class="rounded-2xl border border-border bg-surface p-6">
            <h2 class="text-base font-bold text-ink">Rincian Pendapatan per Produk / Kelas (Demo)</h2>
            <div class="mt-4 divide-y divide-border text-sm">
                <div class="flex items-center justify-between py-3">
                    <span>Laravel 13 Monolith: Dari Fondasi hingga Arsitektur Marketplace</span>
                    <span class="font-bold text-ink">Rp 2.539.800 (12 penjualan)</span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <span>Ebook Praktis: Checklist Keamanan &amp; Performa Laravel</span>
                    <span class="font-bold text-ink">Rp 1.059.950 (18 penjualan)</span>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-border bg-surface p-6">
            <h2 class="text-base font-bold text-ink">Riwayat Refund &amp; Penyesuaian Saldo (Demo)</h2>
            <p class="mt-2 text-sm text-slate-600">Tidak ada refund atau penyesuaian saldo pada periode demo saat ini.</p>
        </div>

        <div x-show="selectedTx !== null" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/70 p-4">
            <div @click.outside="selectedTx = null" class="w-full max-w-md rounded-2xl border border-border bg-surface p-6 shadow-xl space-y-3">
                <h3 class="text-lg font-bold text-ink" x-text="selectedTx?.order_number"></h3>
                <p class="text-sm text-ink" x-text="selectedTx?.item"></p>
                <p class="text-xs text-slate-600" x-text="'Penjualan Kotor: Rp ' + Number(selectedTx?.gross || 0).toLocaleString('id-ID') + ' • Komisi ' + (selectedTx?.commission_rate || 0) + '%'"></p>
                <p class="text-base font-extrabold text-teal-700" x-text="'Bersih Mentor: Rp ' + Number(selectedTx?.net || 0).toLocaleString('id-ID')"></p>
                <div class="flex justify-end pt-2">
                    <x-ui.button type="button" @click="selectedTx = null" variant="outline" size="sm">Tutup</x-ui.button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.mentor>
