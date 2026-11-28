<x-layouts.public
    :title="$title . ' — Learnix'"
    :headerDark="false"
>
    <section class="bg-warm py-12 sm:py-16">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-border bg-surface p-6 sm:p-10">
                <x-ui.badge tone="neutral">{{ $updatedLabel }}</x-ui.badge>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-ink sm:text-3xl">{{ $title }}</h1>

                <div class="mt-8 space-y-6">
                    @foreach ($sections as $section)
                        <div>
                            <h2 class="text-base font-bold text-ink">{{ $section['heading'] }}</h2>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $section['body'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8 border-t border-border pt-6">
                    <x-ui.button :href="route('home')" variant="outline" size="sm">
                        Kembali ke Beranda
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
