<x-layouts.public :title="$title . ' — Learnix'" :headerDark="false">
    <section class="bg-warm py-16 sm:py-24">
        <div class="mx-auto max-w-xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-border bg-surface p-6 sm:p-10 text-center">
                <x-ui.badge :tone="$tone">{{ $badge }}</x-ui.badge>

                <h1 class="mt-4 text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                    {{ $title }}
                </h1>

                <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                    {{ $message }}
                </p>

                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    @if ($statusType === 'failed')
                        <x-ui.button :href="route('checkout.index')" variant="primary">Coba Checkout Lagi</x-ui.button>
                    @else
                        <x-ui.button :href="route('buyer.overview')" variant="primary">Lihat Dashboard Pembeli</x-ui.button>
                    @endif
                    <x-ui.button :href="route('home')" variant="outline">Kembali ke Beranda</x-ui.button>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
