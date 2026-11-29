<x-layouts.auth
    title="Verifikasi Email — Edunix"
    asideTitle="Konfirmasi Alamat Email Anda"
    asideSubtitle="Verifikasi email membantu menjaga keamanan akun serta memastikan notifikasi kelas dan bukti pembelian terkirim dengan benar."
>
    <div>
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-600/10 text-teal-700">
            <x-ui.icon name="mail" class="h-6 w-6" />
        </div>

        <h1 class="mt-4 text-2xl font-bold tracking-tight text-ink">Periksa Kotak Masuk Email Anda</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">
            Sebelum melanjutkan, silakan klik tautan verifikasi yang telah kami kirimkan ke alamat email Anda. Jika belum menerimanya, Anda dapat meminta pengiriman ulang di bawah ini.
        </p>

        @if (session('status'))
            <div class="mt-5">
                <x-ui.alert tone="success" title="Email Verifikasi Terkirim">
                    {{ session('status') }}
                </x-ui.alert>
            </div>
        @endif

        <div class="mt-7 flex flex-wrap items-center gap-3">
            @auth
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <x-ui.button type="submit" variant="primary" size="lg">
                        Kirim Ulang Email Verifikasi
                    </x-ui.button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-ui.button type="submit" variant="outline" size="lg">
                        Keluar
                    </x-ui.button>
                </form>
            @else
                <x-ui.button :href="route('login')" variant="primary" size="lg">
                    Masuk ke Akun
                </x-ui.button>
            @endauth
        </div>
    </div>
</x-layouts.auth>
