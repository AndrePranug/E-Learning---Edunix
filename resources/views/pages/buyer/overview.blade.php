<x-layouts.buyer title="Dashboard Pembeli — Learnix" heading="Ringkasan Belajar">
    <div class="space-y-8">
        <x-ui.alert tone="info" title="Pratinjau Dashboard Pembeli (Data Demo)">
            Menampilkan data contoh untuk akun demo ({{ $profile['name'] }}). Integrasi enrollment, progres database, dan unduhan terproteksi akan aktif pada fase backend.
        </x-ui.alert>

        {{-- Welcome + Continue Learning --}}
        @php
            $activeCourse = $courses[0] ?? null;
        @endphp

        <div class="grid gap-6 lg:grid-cols-12">
            <div class="rounded-2xl border border-border bg-surface p-6 lg:col-span-8">
                <p class="text-xs font-semibold text-teal-700">Lanjutkan Belajar</p>
                <h2 class="mt-1 text-xl font-bold text-ink">Selamat datang kembali, {{ $profile['name'] }}</h2>

                @if ($activeCourse)
                    <div class="mt-5 flex flex-col gap-5 rounded-xl border border-border bg-warm p-5 sm:flex-row sm:items-center">
                        <div class="aspect-[16/10] w-full shrink-0 overflow-hidden rounded-lg bg-navy-900 sm:w-44">
                            <img src="{{ asset($activeCourse['image']) }}" alt="{{ $activeCourse['title'] }}" class="h-full w-full object-cover">
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-slate-600">Materi terakhir: {{ $activeCourse['last_lesson'] }}</p>
                            <h3 class="mt-1 text-base font-bold text-ink">{{ $activeCourse['title'] }}</h3>
                            <div class="mt-3 flex items-center gap-3">
                                <div class="h-2 flex-1 overflow-hidden rounded-full bg-border">
                                    <div class="h-full bg-teal-600" style="width: {{ $activeCourse['progress'] }}%"></div>
                                </div>
                                <span class="text-xs font-semibold text-ink">{{ $activeCourse['progress'] }}%</span>
                            </div>
                            <div class="mt-4">
                                <x-ui.button :href="route('buyer.player', $activeCourse['slug'])" variant="primary" size="sm">
                                    <x-ui.icon name="play-circle" class="h-4 w-4" />
                                    Lanjutkan Belajar
                                </x-ui.button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Summary Stats --}}
            <div class="grid gap-4 sm:grid-cols-3 lg:col-span-4 lg:grid-cols-1">
                <div class="rounded-2xl border border-border bg-surface p-5">
                    <p class="text-xs font-medium text-slate-600">Kelas Dimiliki (Demo)</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-ink">{{ count($courses) }}</p>
                    <a href="{{ route('buyer.courses') }}" class="mt-2 inline-block text-xs font-semibold text-teal-700 hover:underline">Lihat semua kelas</a>
                </div>
                <div class="rounded-2xl border border-border bg-surface p-5">
                    <p class="text-xs font-medium text-slate-600">Produk Digital (Demo)</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-ink">{{ count($products) }}</p>
                    <a href="{{ route('buyer.products') }}" class="mt-2 inline-block text-xs font-semibold text-teal-700 hover:underline">Lihat unduhan</a>
                </div>
                <div class="rounded-2xl border border-border bg-surface p-5">
                    <p class="text-xs font-medium text-slate-600">Riwayat Kuis (Demo)</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-ink">{{ count($quizzes) }}</p>
                    <a href="{{ route('buyer.quizzes') }}" class="mt-2 inline-block text-xs font-semibold text-teal-700 hover:underline">Lihat hasil kuis</a>
                </div>
            </div>
        </div>

        {{-- Recent Products & Transactions --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-border bg-surface p-6">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-ink">Produk Digital Terbaru</h2>
                    <a href="{{ route('buyer.products') }}" class="text-xs font-semibold text-teal-700 hover:underline">Semua produk</a>
                </div>
                <ul class="mt-4 divide-y divide-border">
                    @foreach ($products as $product)
                        <li class="flex items-center justify-between gap-3 py-3.5">
                            <div>
                                <p class="text-sm font-semibold text-ink">{{ $product['title'] }}</p>
                                <p class="text-xs text-slate-600">{{ $product['format'] }} &bull; {{ $product['file_size'] }}</p>
                            </div>
                            <x-ui.badge tone="success">{{ $product['status'] }}</x-ui.badge>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="rounded-2xl border border-border bg-surface p-6">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-ink">Transaksi Terakhir</h2>
                    <a href="{{ route('buyer.transactions') }}" class="text-xs font-semibold text-teal-700 hover:underline">Riwayat lengkap</a>
                </div>
                <ul class="mt-4 divide-y divide-border">
                    @foreach ($transactions as $tx)
                        <li class="flex items-center justify-between gap-3 py-3.5">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink">{{ $tx['item'] }}</p>
                                <p class="text-xs text-slate-600">{{ $tx['order_number'] }} &bull; {{ $tx['date'] }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-sm font-bold text-ink">Rp {{ number_format($tx['amount'], 0, ',', '.') }}</p>
                                <x-ui.badge :tone="$tx['tone']" class="mt-1">{{ $tx['status'] }}</x-ui.badge>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-layouts.buyer>
