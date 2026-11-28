<x-layouts.admin title="Laporan Platform — Admin Learnix" heading="Laporan & Ringkasan Penjualan">
    <div x-data="{ reportType: 'sales', dateFrom: '2026-11-01', dateTo: '2026-11-30', exportNotice: '' }" class="space-y-6">
        <div class="flex flex-col gap-4 rounded-2xl border border-border bg-surface p-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap gap-2">
                @foreach (['sales' => 'Penjualan & Order', 'courses' => 'Kelas', 'products' => 'Produk Digital', 'mentors' => 'Mentor', 'commissions' => 'Komisi', 'payouts' => 'Payout', 'refunds' => 'Refund'] as $key => $label)
                    <button
                        type="button"
                        @click="reportType = '{{ $key }}'"
                        :class="reportType === '{{ $key }}' ? 'bg-navy-900 text-white border-navy-900' : 'bg-warm text-ink border-border'"
                        class="rounded-lg border px-3 py-1.5 text-xs font-semibold cursor-pointer"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <input type="date" x-model="dateFrom" aria-label="Tanggal mulai" class="rounded-lg border border-border bg-warm/50 px-2.5 py-1.5 text-xs text-ink">
                <span class="text-xs text-slate-600">&ndash;</span>
                <input type="date" x-model="dateTo" aria-label="Tanggal selesai" class="rounded-lg border border-border bg-warm/50 px-2.5 py-1.5 text-xs text-ink">
                <x-ui.button
                    type="button"
                    @click="exportNotice = 'Simulasi ekspor laporan (' + reportType + ' • ' + dateFrom + ' s/d ' + dateTo + '). Pengunduhan CSV dari MySQL akan aktif pada fase backend.'"
                    variant="outline"
                    size="sm"
                >
                    <x-ui.icon name="download" class="h-4 w-4" />
                    Ekspor CSV
                </x-ui.button>
            </div>
        </div>

        <div x-show="exportNotice !== ''" x-cloak>
            <x-ui.alert tone="info" title="Ekspor Laporan (UI-First)">
                <span x-text="exportNotice"></span>
            </x-ui.alert>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs text-slate-600">Total Penjualan Kotor (Demo)</p>
                <p class="mt-1.5 text-2xl font-extrabold text-ink">Rp {{ number_format($metrics['gross_sales_demo'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs text-slate-600">Pendapatan Komisi Platform (Demo)</p>
                <p class="mt-1.5 text-2xl font-extrabold text-teal-700">Rp {{ number_format($metrics['platform_revenue_demo'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs text-slate-600">Total Mentor Aktif (Demo)</p>
                <p class="mt-1.5 text-2xl font-extrabold text-ink">{{ $metrics['total_mentors'] }}</p>
            </div>
        </div>

        <div class="rounded-2xl border border-border bg-surface p-6">
            <h2 class="text-base font-bold text-ink">Rincian Data Laporan (Demo)</h2>
            <div x-show="reportType === 'sales'" class="mt-4 divide-y divide-border">
                @foreach ($orders as $order)
                    <div class="flex items-center justify-between py-3 text-sm">
                        <div>
                            <p class="font-semibold text-ink">{{ $order['order_number'] }} &mdash; {{ $order['item'] }}</p>
                            <p class="text-xs text-slate-600">{{ $order['buyer'] }} &bull; {{ $order['date'] }}</p>
                        </div>
                        <span class="font-bold text-ink">Rp {{ number_format($order['amount'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div x-show="reportType === 'commissions'" x-cloak class="mt-4 text-sm text-slate-600">
                Estimasi rata-rata komisi platform pada dataset demo: <strong class="text-ink">15%</strong> dari transaksi lunas.
            </div>

            <div x-show="reportType === 'payouts'" x-cloak class="mt-4 divide-y divide-border">
                @foreach ($payouts as $payout)
                    <div class="flex items-center justify-between py-3 text-sm">
                        <div>
                            <p class="font-semibold text-ink">{{ $payout['reference'] }} &mdash; {{ $payout['mentor'] }}</p>
                            <p class="text-xs text-slate-600">{{ $payout['status'] }}</p>
                        </div>
                        <span class="font-bold text-ink">Rp {{ number_format($payout['amount'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.admin>
