<x-layouts.mentor title="Ringkasan Mentor — Learnix" heading="Ringkasan Mentor">
    <div class="space-y-8">
        <x-ui.alert tone="info" title="Pratinjau Dashboard Mentor (Data Demo)">
            Seluruh angka penjualan, saldo, dan komisi di bawah ini merupakan data contoh untuk pratinjau antarmuka Phase 6.
        </x-ui.alert>

        {{-- Financial Balance Cards --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs font-medium text-slate-600">Pendapatan Bersih (Demo)</p>
                <p class="mt-1.5 text-2xl font-extrabold text-ink">Rp {{ number_format($balances['net_earnings'], 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-600">Setelah komisi {{ $balances['default_commission_rate'] }}%</p>
            </div>
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs font-medium text-slate-600">Saldo Tersedia (Siap Payout)</p>
                <p class="mt-1.5 text-2xl font-extrabold text-teal-700">Rp {{ number_format($balances['available_balance'], 0, ',', '.') }}</p>
                <a href="{{ route('mentor.payouts') }}" class="mt-1 inline-block text-xs font-semibold text-teal-700 hover:underline">Ajukan payout</a>
            </div>
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs font-medium text-slate-600">Saldo Pending</p>
                <p class="mt-1.5 text-2xl font-extrabold text-warning">Rp {{ number_format($balances['pending_balance'], 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-600">Masa tunggu verifikasi transaksi</p>
            </div>
            <div class="rounded-2xl border border-border bg-surface p-5">
                <p class="text-xs font-medium text-slate-600">Sudah Dibayarkan</p>
                <p class="mt-1.5 text-2xl font-extrabold text-ink">Rp {{ number_format($balances['paid_balance'], 0, ',', '.') }}</p>
                <a href="{{ route('mentor.earnings') }}" class="mt-1 inline-block text-xs font-semibold text-navy-900 hover:underline">Lihat buku besar</a>
            </div>
        </div>

        <div class="rounded-2xl border border-border bg-surface p-6">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base font-bold text-ink">Tren Penjualan Bulanan (Chart Demo)</h2>
                <span class="text-xs text-slate-600">6 bulan terakhir</span>
            </div>
            <div class="mt-5 grid grid-cols-6 items-end gap-3 h-32">
                @foreach ([['Jun', 35], ['Jul', 50], ['Agu', 42], ['Sep', 68], ['Okt', 75], ['Nov', 90]] as [$mon, $pct])
                    <div class="flex flex-col items-center gap-1.5 h-full justify-end">
                        <div class="w-full max-w-10 rounded-t-md bg-teal-600/85" style="height: {{ $pct }}%"></div>
                        <span class="text-[11px] font-medium text-slate-600">{{ $mon }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Courses Summary --}}
            <div class="rounded-2xl border border-border bg-surface p-6 lg:col-span-7">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-base font-bold text-ink">Status Kelas Anda</h2>
                    <x-ui.button :href="route('mentor.course-builder')" variant="primary" size="sm">
                        + Buat Kelas Baru
                    </x-ui.button>
                </div>

                <ul class="mt-4 divide-y divide-border">
                    @foreach ($courses as $course)
                        <li class="flex flex-col justify-between gap-2 py-3.5 sm:flex-row sm:items-center">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink">{{ $course['title'] }}</p>
                                <p class="text-xs text-slate-600">{{ $course['lessons_count'] }} materi &bull; {{ $course['learners_count'] }} peserta</p>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <x-ui.badge :tone="$course['tone']">{{ $course['status'] }}</x-ui.badge>
                                <a href="{{ route('mentor.course-builder', $course['slug']) }}" class="text-xs font-semibold text-teal-700 hover:underline">Edit</a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Recent Learner Activity --}}
            <div class="rounded-2xl border border-border bg-surface p-6 lg:col-span-5">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-base font-bold text-ink">Aktivitas Peserta Terbaru</h2>
                    <a href="{{ route('mentor.learners') }}" class="text-xs font-semibold text-teal-700 hover:underline">Semua peserta</a>
                </div>

                <ul class="mt-4 divide-y divide-border">
                    @foreach ($learners as $learner)
                        <li class="py-3.5">
                            <div class="flex items-center justify-between text-sm">
                                <span class="font-semibold text-ink">{{ $learner['name'] }}</span>
                                <span class="text-xs font-semibold text-teal-700">{{ $learner['progress'] }}%</span>
                            </div>
                            <p class="mt-0.5 truncate text-xs text-slate-600">{{ $learner['course'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-layouts.mentor>
