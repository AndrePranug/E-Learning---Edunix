<x-layouts.auth
    title="Verifikasi Email — Learnix"
    asideTitle="Konfirmasi Alamat Email Anda"
    asideSubtitle="Verifikasi email membantu menjaga keamanan akun serta memastikan notifikasi kelas dan bukti pembelian terkirim dengan benar."
>
    <div x-data="{ resent: false }">
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-600/10 text-teal-700">
            <x-ui.icon name="mail" class="h-6 w-6" />
        </div>

        <h1 class="mt-4 text-2xl font-bold tracking-tight text-ink">Periksa Kotak Masuk Email Anda</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">
            Sebelum melanjutkan, silakan klik tautan verifikasi yang telah kami kirimkan ke alamat email Anda. Jika belum menerimanya, Anda dapat meminta pengiriman ulang di bawah ini.
        </p>

        <div x-show="resent" x-cloak class="mt-5">
            <x-ui.alert tone="info" title="Simulasi Kirim Ulang (UI-First)">
                Tombol kirim ulang terverifikasi secara antarmuka. Pengiriman email verifikasi aktual akan aktif pada fase backend.
            </x-ui.alert>
        </div>

        <div class="mt-7 flex flex-wrap items-center gap-3">
            <x-ui.button type="button" @click="resent = true" variant="primary" size="lg">
                Kirim Ulang Email Verifikasi
            </x-ui.button>
            <x-ui.button :href="route('login')" variant="outline" size="lg">
                Kembali ke Masuk
            </x-ui.button>
        </div>
    </div>
</x-layouts.auth>
