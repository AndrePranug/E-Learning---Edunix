<x-layouts.public
    title="Direktori Mentor — Learnix"
    description="Kenali mentor praktisi yang menyusun kelas dan produk digital di Learnix."
    :headerDark="false"
>
    <section class="border-b border-border bg-surface py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold text-teal-700">Direktori Pengajar</p>
            <h1 class="mt-1.5 text-2xl font-bold tracking-tight text-ink sm:text-4xl">
                Mentor Praktisi Learnix
            </h1>
            <p class="mt-2.5 max-w-2xl text-base text-slate-600">
                Profil contoh mentor (data demo) yang menerbitkan kelas dan produk digital terkurasi.
            </p>

            <div class="mt-6 max-w-xl">
                <x-search-field
                    :action="route('mentors.index')"
                    :value="$q"
                    placeholder="Cari nama mentor atau bidang keahlian..."
                    label="Cari mentor"
                    buttonLabel="Cari"
                />
            </div>

            @if ($q !== '')
                <div class="mt-3 flex items-center gap-3 text-sm text-slate-600">
                    <span>Menampilkan hasil untuk <strong class="text-ink">{{ $q }}</strong></span>
                    <a href="{{ route('mentors.index') }}" class="font-semibold text-teal-700 hover:underline">Reset</a>
                </div>
            @endif
        </div>
    </section>

    <section class="bg-warm py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (count($mentors) === 0)
                <x-ui.empty-state
                    icon="users"
                    title="Mentor tidak ditemukan"
                    description="Tidak ada profil mentor yang cocok dengan kata kunci pencarian Anda."
                >
                    <x-ui.button :href="route('mentors.index')" variant="primary">
                        Lihat Semua Mentor
                    </x-ui.button>
                </x-ui.empty-state>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($mentors as $mentor)
                        <x-mentor-card :mentor="$mentor" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
