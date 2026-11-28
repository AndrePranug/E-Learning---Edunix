<x-layouts.public
    :title="$sectionTitle . ' — Learnix'"
    :headerDark="false"
>
    <section class="mx-auto max-w-3xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
        <div class="rounded-2xl border border-border bg-surface p-6 sm:p-10">
            <x-ui.badge tone="teal">{{ $phaseLabel }}</x-ui.badge>

            <h1 class="mt-4 text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                {{ $sectionTitle }}
            </h1>

            <p class="mt-3 text-base leading-relaxed text-slate-600">
                {{ $description }}
            </p>

            @if ($searchQuery !== '' || $categoryFilter !== '')
                <x-ui.alert tone="info" title="Parameter navigasi diterima" class="mt-6">
                    <div class="space-y-1 text-sm">
                        @if ($searchQuery !== '')
                            <p>Kata kunci pencarian: <span class="font-semibold text-ink">{{ $searchQuery }}</span></p>
                        @endif
                        @if ($categoryFilter !== '')
                            <p>Filter kategori: <span class="font-semibold text-ink">{{ $categoryFilter }}</span></p>
                        @endif
                    </div>
                </x-ui.alert>
            @endif

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <x-ui.button :href="route('home')" variant="primary">
                    <x-ui.icon name="chevron-left" class="h-4 w-4" />
                    Kembali ke Beranda
                </x-ui.button>
                <x-ui.button :href="route('home') . '#katalog-unggulan'" variant="outline">
                    Lihat Kelas Unggulan
                </x-ui.button>
            </div>
        </div>
    </section>
</x-layouts.public>
