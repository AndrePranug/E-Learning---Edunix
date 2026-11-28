<x-layouts.auth
    title="Daftar Akun — Learnix"
    asideTitle="Mulai Belajar atau Terbitkan Materi Anda"
    asideSubtitle="Satu akun Learnix memberi Anda akses untuk membeli kelas dan produk digital, serta mengajukan diri sebagai mentor."
>
    <div
        x-data="{
            name: '',
            email: '',
            roleIntent: 'buyer',
            password: '',
            passwordConfirmation: '',
            agree: false,
            showPassword: false,
            loading: false,
            error: '',
            uiNotice: '',
            submitRegister() {
                this.error = '';
                this.uiNotice = '';
                if (!this.name.trim()) {
                    this.error = 'Nama lengkap wajib diisi.';
                    return;
                }
                if (!this.email.trim() || !this.email.includes('@')) {
                    this.error = 'Masukkan alamat email yang valid.';
                    return;
                }
                if (this.password.length < 8) {
                    this.error = 'Kata sandi minimal 8 karakter.';
                    return;
                }
                if (this.password !== this.passwordConfirmation) {
                    this.error = 'Konfirmasi kata sandi tidak cocok.';
                    return;
                }
                if (!this.agree) {
                    this.error = 'Anda perlu menyetujui Syarat & Ketentuan terlebih dahulu.';
                    return;
                }
                this.loading = true;
                setTimeout(() => {
                    this.loading = false;
                    this.uiNotice = 'Validasi pendaftaran berhasil. Pembuatan akun dan pengiriman email verifikasi akan aktif pada fase backend.';
                }, 350);
            },
            triggerGoogleNotice() {
                this.error = '';
                this.uiNotice = 'Daftar dengan Google (UI-only): akan terhubung ke Laravel Socialite pada fase integrasi backend.';
            }
        }"
    >
        <h1 class="text-2xl font-bold tracking-tight text-ink">Buat Akun Learnix</h1>
        <p class="mt-1.5 text-sm text-slate-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-teal-700 hover:underline">Masuk di sini</a>
        </p>

        <div class="mt-6">
            <button
                type="button"
                @click="triggerGoogleNotice()"
                class="flex w-full items-center justify-center gap-2.5 rounded-[10px] border border-border bg-surface px-4 py-2.5 text-sm font-semibold text-ink transition-colors hover:bg-warm cursor-pointer"
            >
                <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                </svg>
                Daftar dengan Google (UI Preview)
            </button>
        </div>

        <div class="my-6 flex items-center gap-3 text-xs text-slate-600">
            <span class="h-px flex-1 bg-border"></span>
            <span>atau lengkapi formulir</span>
            <span class="h-px flex-1 bg-border"></span>
        </div>

        <div x-show="error !== ''" x-cloak class="mb-5">
            <x-ui.alert tone="error" title="Periksa isian Anda">
                <span x-text="error"></span>
            </x-ui.alert>
        </div>

        <div x-show="uiNotice !== ''" x-cloak class="mb-5">
            <x-ui.alert tone="info" title="Status Antarmuka (UI-First)">
                <span x-text="uiNotice"></span>
            </x-ui.alert>
        </div>

        <form @submit.prevent="submitRegister()" novalidate class="space-y-4">
            <div>
                <label for="register-name" class="block text-sm font-semibold text-ink">Nama Lengkap</label>
                <input
                    id="register-name"
                    type="text"
                    x-model="name"
                    autocomplete="name"
                    required
                    placeholder="Contoh: Bagus Santoso"
                    class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                >
            </div>

            <div>
                <label for="register-email" class="block text-sm font-semibold text-ink">Alamat Email</label>
                <input
                    id="register-email"
                    type="email"
                    x-model="email"
                    autocomplete="email"
                    required
                    placeholder="nama@email.com"
                    class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                >
            </div>

            <div>
                <span class="block text-sm font-semibold text-ink">Tujuan Bergabung</span>
                <div class="mt-1.5 grid grid-cols-2 gap-2.5">
                    <label
                        :class="roleIntent === 'buyer' ? 'border-teal-600 bg-teal-600/5 text-ink' : 'border-border bg-surface text-slate-600'"
                        class="flex cursor-pointer items-center gap-2 rounded-[10px] border px-3 py-2.5 text-xs font-semibold"
                    >
                        <input type="radio" value="buyer" x-model="roleIntent" class="accent-teal-600">
                        <span>Belajar &amp; Beli Produk</span>
                    </label>
                    <label
                        :class="roleIntent === 'mentor' ? 'border-teal-600 bg-teal-600/5 text-ink' : 'border-border bg-surface text-slate-600'"
                        class="flex cursor-pointer items-center gap-2 rounded-[10px] border px-3 py-2.5 text-xs font-semibold"
                    >
                        <input type="radio" value="mentor" x-model="roleIntent" class="accent-teal-600">
                        <span>Mengajar Sebagai Mentor</span>
                    </label>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="register-password" class="block text-sm font-semibold text-ink">Kata Sandi</label>
                    <div class="relative mt-1.5">
                        <input
                            id="register-password"
                            :type="showPassword ? 'text' : 'password'"
                            x-model="password"
                            autocomplete="new-password"
                            required
                            placeholder="Minimal 8 karakter"
                            class="w-full rounded-[10px] border border-border bg-warm/50 py-2.5 pr-10 pl-3.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-600 hover:text-ink cursor-pointer"
                        >
                            <span x-show="!showPassword"><x-ui.icon name="eye" class="h-4 w-4" /></span>
                            <span x-show="showPassword" x-cloak><x-ui.icon name="eye-off" class="h-4 w-4" /></span>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="register-password-confirm" class="block text-sm font-semibold text-ink">Konfirmasi Sandi</label>
                    <input
                        id="register-password-confirm"
                        :type="showPassword ? 'text' : 'password'"
                        x-model="passwordConfirmation"
                        autocomplete="new-password"
                        required
                        placeholder="Ulangi kata sandi"
                        class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                    >
                </div>
            </div>

            <label class="flex cursor-pointer items-start gap-2.5 pt-1 text-xs leading-relaxed text-slate-600">
                <input type="checkbox" x-model="agree" class="mt-0.5 h-4 w-4 rounded border-border accent-teal-600">
                <span>
                    Saya menyetujui
                    <a href="{{ route('terms') }}" class="font-semibold text-ink hover:underline">Syarat &amp; Ketentuan</a>
                    serta
                    <a href="{{ route('privacy') }}" class="font-semibold text-ink hover:underline">Kebijakan Privasi</a>
                    Learnix.
                </span>
            </label>

            <x-ui.button
                type="submit"
                x-bind:disabled="loading"
                variant="primary"
                size="lg"
                class="w-full"
            >
                <span x-show="!loading">Daftar Akun</span>
                <span x-show="loading" x-cloak>Memproses...</span>
            </x-ui.button>
        </form>
    </div>
</x-layouts.auth>
