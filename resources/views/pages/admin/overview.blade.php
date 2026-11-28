<x-layouts.admin title="Admin Overview — Learnix" heading="Ringkasan Platform">
    <div class="space-y-8">
        <x-ui.alert tone="info" title="Panel Operasional Admin (Data Demo)">
            Seluruh metrik, antrean moderasi, dan permintaan payout di bawah ini adalah data demo UI-first.
        </x-ui.alert>

        {{-- Key Metrics --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs font-medium text-slate-600">Total Pengguna (Demo)</p>
                <p class="mt-1.5 text-2xl font-extrabold text-ink">{{ $metrics['total_users'] }}</p>
                <a href="{{ route('admin.users') }}" class="mt-1.5 inline-block text-xs font-semibold text-teal-700 hover:underline">Kelola pengguna</a>
            </div>
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs font-medium text-slate-600">Antrean Moderasi</p>
                <p class="mt-1.5 text-2xl font-extrabold text-warning">{{ $metrics['pending_moderation'] }}</p>
                <a href="{{ route('admin.moderation') }}" class="mt-1.5 inline-block text-xs font-semibold text-teal-700 hover:underline">Tinjau konten</a>
            </div>
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs font-medium text-slate-600">Permintaan Payout</p>
                <p class="mt-1.5 text-2xl font-extrabold text-ink">{{ $metrics['pending_payouts'] }}</p>
                <a href="{{ route('admin.payouts') }}" class="mt-1.5 inline-block text-xs font-semibold text-teal-700 hover:underline">Proses payout</a>
            </div>
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs font-medium text-slate-600">Pendapatan Platform (Demo)</p>
                <p class="mt-1.5 text-2xl font-extrabold text-teal-700">Rp {{ number_format($metrics['platform_revenue_demo'], 0, ',', '.') }}</p>
                <a href="{{ route('admin.commissions') }}" class="mt-1.5 inline-block text-xs font-semibold text-navy-900 hover:underline">Atur komisi</a>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-4">
            <div class="rounded-2xl border border-border bg-surface px-5 py-4">
                <p class="text-xs text-slate-600">Total Pembeli (Demo)</p>
                <p class="mt-1 text-lg font-bold text-ink">136</p>
            </div>
            <div class="rounded-2xl border border-border bg-surface px-5 py-4">
                <p class="text-xs text-slate-600">Total Mentor (Demo)</p>
                <p class="mt-1 text-lg font-bold text-ink">{{ $metrics['total_mentors'] }}</p>
            </div>
            <div class="rounded-2xl border border-border bg-surface px-5 py-4">
                <p class="text-xs text-slate-600">Total Kelas (Demo)</p>
                <p class="mt-1 text-lg font-bold text-ink">6</p>
            </div>
            <div class="rounded-2xl border border-border bg-surface px-5 py-4">
                <p class="text-xs text-slate-600">Produk Digital (Demo)</p>
                <p class="mt-1 text-lg font-bold text-ink">4</p>
            </div>
        </div>

        <div class="rounded-2xl border border-border bg-surface p-6">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base font-bold text-ink">Ringkasan Penjualan &amp; Pendapatan Mentor (Chart Demo)</h2>
                <span class="text-xs text-slate-600">Estimasi Mentor: Rp 15.682.500</span>
            </div>
            <div class="mt-5 grid grid-cols-6 items-end gap-3 h-28">
                @foreach ([['Jun', 40], ['Jul', 52], ['Agu', 48], ['Sep', 70], ['Okt', 82], ['Nov', 94]] as [$mon, $pct])
                    <div class="flex flex-col items-center gap-1.5 h-full justify-end">
                        <div class="w-full max-w-10 rounded-t-md bg-navy-900" style="height: {{ $pct }}%"></div>
                        <span class="text-[11px] font-medium text-slate-600">{{ $mon }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Pending Moderation --}}
            <div class="rounded-2xl border border-border bg-surface p-6 lg:col-span-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-ink">Antrean Moderasi Konten</h2>
                    <a href="{{ route('admin.moderation') }}" class="text-xs font-semibold text-teal-700 hover:underline">Lihat semua</a>
                </div>
                <ul class="mt-4 divide-y divide-border">
                    @foreach ($moderationQueue as $item)
                        <li class="flex items-center justify-between gap-3 py-3.5">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink">{{ $item['title'] }}</p>
                                <p class="text-xs text-slate-600">{{ $item['type'] }} &bull; {{ $item['mentor'] }}</p>
                            </div>
                            <x-ui.badge :tone="$item['tone']">{{ $item['status'] }}</x-ui.badge>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Recent Orders --}}
            <div class="rounded-2xl border border-border bg-surface p-6 lg:col-span-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-ink">Transaksi Terbaru</h2>
                    <a href="{{ route('admin.orders') }}" class="text-xs font-semibold text-teal-700 hover:underline">Lihat semua</a>
                </div>
                <ul class="mt-4 divide-y divide-border">
                    @foreach ($orders as $order)
                        <li class="flex items-center justify-between gap-3 py-3.5">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink">{{ $order['item'] }}</p>
                                <p class="text-xs text-slate-600">{{ $order['order_number'] }} &bull; {{ $order['buyer'] }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-sm font-bold text-ink">Rp {{ number_format($order['amount'], 0, ',', '.') }}</p>
                                <x-ui.badge :tone="$order['tone']" class="mt-1">{{ $order['status'] }}</x-ui.badge>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-layouts.admin>
