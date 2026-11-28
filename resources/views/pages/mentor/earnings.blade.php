<x-layouts.mentor title="Pendapatan & Komisi — Dashboard Mentor Learnix" heading="Pendapatan &amp; Buku Besar">
    <div class="space-y-6">
        <x-ui.alert tone="info" title="Transparansi Komisi (Data Demo)">
            Setiap transaksi mencatat nilai penjualan kotor, potongan komisi platform ({{ $balances['default_commission_rate'] }}% default), dan pendapatan bersih mentor secara terpisah.
        </x-ui.alert>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs font-medium text-slate-600">Penjualan Kotor (Gross)</p>
                <p class="mt-1.5 text-2xl font-extrabold text-ink">Rp {{ number_format($balances['gross_sales'], 0, ',', '.') }}</p>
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
    </div>
</x-layouts.mentor>
