<x-layouts.public
    title="Tentang Learnix — Platform E-Learning & Produk Digital"
    description="Mengenal visi, model pembelian satuan, dan ekosistem peran Pembeli, Mentor, serta Admin di Learnix."
    :headerDark="false"
>
    <section class="bg-navy-950 text-white py-14 sm:py-18">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold text-teal-400">Tentang Platform</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                Belajar Terarah dan Marketplace Produk Digital dalam Satu Ekosistem.
            </h1>
            <p class="mt-4 text-base leading-relaxed text-slate-300 sm:text-lg">
                Learnix dibangun untuk menghubungkan pembelajar yang membutuhkan keterampilan praktis dengan mentor yang ingin menerbitkan kelas online dan produk digital secara transparan.
            </p>
        </div>
    </section>

    <section class="bg-warm py-14 sm:py-18">
        <div class="mx-auto max-w-4xl space-y-10 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 sm:grid-cols-3">
                <div class="rounded-2xl border border-border bg-surface p-6">
                    <h2 class="text-base font-bold text-ink">Untuk Pembeli</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Beli kelas atau produk digital secara satuan tanpa langganan wajib, akses materi video dan teks, serta pantau progres belajar.
                    </p>
                </div>
                <div class="rounded-2xl border border-border bg-surface p-6">
                    <h2 class="text-base font-bold text-ink">Untuk Mentor</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Susun kurikulum kelas, unggah produk digital atau bundle, tetapkan harga, dan pantau komisi serta saldo pendapatan secara transparan.
                    </p>
                </div>
                <div class="rounded-2xl border border-border bg-surface p-6">
                    <h2 class="text-base font-bold text-ink">Kurasi &amp; Keamanan</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Setiap materi melalui peninjauan kualitas sebelum terbit, dengan hak akses unduhan dan kelas yang diverifikasi di sisi server.
                    </p>
                </div>
            </div>

            <div class="rounded-2xl border border-border bg-surface p-6 sm:p-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-ink">Ingin mulai menjelajahi materi?</h2>
                    <p class="mt-1 text-sm text-slate-600">Lihat katalog kelas atau coba kuis gratis publik terlebih dahulu.</p>
                </div>
                <div class="flex flex-wrap gap-2.5 shrink-0">
                    <x-ui.button :href="route('courses.index')" variant="primary">Katalog Kelas</x-ui.button>
                    <x-ui.button :href="route('quizzes.index')" variant="outline">Kuis Gratis</x-ui.button>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
