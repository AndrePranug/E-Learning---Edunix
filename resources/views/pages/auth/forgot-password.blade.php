<x-layouts.auth
    title="Lupa Kata Sandi — Edunix"
    asideTitle="Pulihkan Akses Akun Anda"
    asideSubtitle="Masukkan alamat email yang terdaftar untuk menerima tautan pengaturan ulang kata sandi."
>
    <div x-data="{ loading: false }">
        <h1 class="text-2xl font-bold tracking-tight text-ink">Lupa Kata Sandi</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">
            Kami akan mengirimkan tautan pemulihan kata sandi ke alamat email yang terdaftar pada akun Anda.
        </p>

        @if (session('status'))
            <div class="mt-5">
                <x-ui.alert tone="success" title="Tautan Terkirim">
                    {{ session('status') }}
                </x-ui.alert>
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-5">
                <x-ui.alert tone="error" title="Validasi gagal">
                    {{ $errors->first() }}
                </x-ui.alert>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" @submit="loading = true" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="forgot-email" class="block text-sm font-semibold text-ink">Alamat Email Terdaftar</label>
                <input
                    id="forgot-email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    placeholder="nama@email.com"
                    class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                >
                @error('email')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <x-ui.button type="submit" x-bind:disabled="loading" variant="primary" size="lg" class="w-full">
                <span x-show="!loading">Kirim Tautan Pemulihan</span>
                <span x-show="loading" x-cloak>Memproses...</span>
            </x-ui.button>
        </form>

        <div class="mt-6 border-t border-border pt-4 text-sm">
            <a href="{{ route('login') }}" class="font-semibold text-teal-700 hover:underline">
                Kembali ke halaman Masuk
            </a>
        </div>
    </div>
</x-layouts.auth>
