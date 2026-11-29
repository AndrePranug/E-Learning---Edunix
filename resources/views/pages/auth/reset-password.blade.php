<x-layouts.auth
    title="Atur Ulang Kata Sandi — Edunix"
    asideTitle="Buat Kata Sandi Baru"
    asideSubtitle="Gunakan kombinasi kata sandi minimal 8 karakter yang belum pernah digunakan pada layanan lain."
>
    <div x-data="{ showPassword: false, loading: false }">
        <h1 class="text-2xl font-bold tracking-tight text-ink">Atur Ulang Kata Sandi</h1>
        <p class="mt-1.5 text-sm text-slate-600">
            Masukkan email dan kata sandi baru untuk akun Anda.
        </p>

        @if ($errors->any())
            <div class="mt-5">
                <x-ui.alert tone="error" title="Validasi gagal">
                    {{ $errors->first() }}
                </x-ui.alert>
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}" @submit="loading = true" class="mt-6 space-y-4">
            @csrf

            <input type="hidden" name="token" value="{{ $token ?? '' }}">

            <div>
                <label for="reset-email" class="block text-sm font-semibold text-ink">Alamat Email</label>
                <input
                    id="reset-email"
                    name="email"
                    type="email"
                    value="{{ old('email', $email ?? '') }}"
                    required
                    placeholder="nama@email.com"
                    class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                >
                @error('email')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="reset-password" class="block text-sm font-semibold text-ink">Kata Sandi Baru</label>
                <div class="relative mt-1.5">
                    <input
                        id="reset-password"
                        name="password"
                        :type="showPassword ? 'text' : 'password'"
                        required
                        placeholder="Minimal 8 karakter"
                        class="w-full rounded-[10px] border border-border bg-warm/50 py-2.5 pr-11 pl-3.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                    >
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-600 hover:text-ink cursor-pointer"
                    >
                        <span x-show="!showPassword"><x-ui.icon name="eye" class="h-4.5 w-4.5" /></span>
                        <span x-show="showPassword" x-cloak><x-ui.icon name="eye-off" class="h-4.5 w-4.5" /></span>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="reset-password-confirm" class="block text-sm font-semibold text-ink">Konfirmasi Kata Sandi Baru</label>
                <input
                    id="reset-password-confirm"
                    name="password_confirmation"
                    :type="showPassword ? 'text' : 'password'"
                    required
                    placeholder="Ulangi kata sandi baru"
                    class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                >
            </div>

            <x-ui.button type="submit" x-bind:disabled="loading" variant="primary" size="lg" class="w-full">
                <span x-show="!loading">Simpan Kata Sandi Baru</span>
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
