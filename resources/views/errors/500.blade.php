<x-layouts.public title="Gangguan Sistem (500) — Learnix" :headerDark="false">
    <section class="bg-warm py-20 sm:py-28">
        <div class="mx-auto max-w-xl px-4 text-center sm:px-6">
            <x-ui.badge tone="error">500</x-ui.badge>
            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Terjadi Gangguan Sementara</h1>
            <p class="mt-3 text-base text-slate-600">
                Sistem sedang mengalami kendala saat memproses permintaan Anda. Silakan coba beberapa saat lagi.
            </p>
            <div class="mt-8 flex justify-center">
                <x-ui.button :href="route('home')" variant="primary">Kembali ke Beranda</x-ui.button>
            </div>
        </div>
    </section>
</x-layouts.public>
