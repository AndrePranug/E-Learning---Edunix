<x-layouts.public title="Halaman Tidak Ditemukan (404) — Learnix" :headerDark="false">
    <section class="bg-warm py-20 sm:py-28">
        <div class="mx-auto max-w-xl px-4 text-center sm:px-6">
            <x-ui.badge tone="navy">404</x-ui.badge>
            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Halaman Tidak Ditemukan</h1>
            <p class="mt-3 text-base text-slate-600">
                Tautan yang Anda buka mungkin sudah dipindahkan atau tidak tersedia.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <x-ui.button :href="route('home')" variant="primary">Kembali ke Beranda</x-ui.button>
                <x-ui.button :href="route('courses.index')" variant="outline">Jelajahi Kelas</x-ui.button>
            </div>
        </div>
    </section>
</x-layouts.public>
