<x-layouts.auth
    title="Lupa Kata Sandi — Learnix"
    asideTitle="Pulihkan Akses Akun Anda"
    asideSubtitle="Masukkan alamat email yang terdaftar untuk menerima tautan pengaturan ulang kata sandi."
>
    <div
        x-data="{
            email: '',
            loading: false,
            error: '',
            sent: false,
            submitForgot() {
                this.error = '';
                this.sent = false;
                if (!this.email.trim() || !this.email.includes('@')) {
                    this.error = 'Masukkan alamat email yang valid.';
                    return;
                }
                this.loading = true;
                setTimeout(() => {
                    this.loading = false;
                    this.sent = true;
                }, 350);
            }
        }"
    >
        <h1 class="text-2xl font-bold tracking-tight text-ink">Lupa Kata Sandi</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">
            Kami akan mengirimkan tautan pemulihan ke email Anda setelah integrasi email backend aktif.
        </p>

        <div x-show="error !== ''" x-cloak class="mt-5">
            <x-ui.alert tone="error" title="Validasi gagal">
                <span x-text="error"></span>
            </x-ui.alert>
        </div>

        <div x-show="sent" x-cloak class="mt-5">
            <x-ui.alert tone="info" title="Simulasi Pengiriman Tautan (UI-First)">
                Jika email terdaftar, tautan reset sandi akan dikirim. Untuk pratinjau UI, Anda dapat langsung membuka
                <a href="{{ route('password.reset') }}" class="font-semibold text-teal-700 underline">halaman Reset Kata Sandi</a>.
            </x-ui.alert>
        </div>

        <form @submit.prevent="submitForgot()" novalidate class="mt-6 space-y-4">
            <div>
                <label for="forgot-email" class="block text-sm font-semibold text-ink">Alamat Email Terdaftar</label>
                <input
                    id="forgot-email"
                    type="email"
                    x-model="email"
                    autocomplete="email"
                    required
                    placeholder="nama@email.com"
                    class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                >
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
