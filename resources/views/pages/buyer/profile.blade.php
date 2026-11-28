<x-layouts.buyer title="Profil & Akun — Dashboard Pembeli Learnix" heading="Profil & Pengaturan Akun">
    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Profile Information --}}
        <div
            x-data="{ name: @js($profile['name']), email: @js($profile['email']), saved: false }"
            class="rounded-2xl border border-border bg-surface p-6 sm:p-8 lg:col-span-7"
        >
            <h2 class="text-lg font-bold text-ink">Informasi Profil</h2>
            <p class="mt-1 text-sm text-slate-600">Perbarui nama tampilan dan alamat email akun Anda.</p>

            <div x-show="saved" x-cloak class="mt-5">
                <x-ui.alert tone="info" title="Simulasi Simpan Profil (UI-First)">
                    Perubahan profil divalidasi secara antarmuka. Penyimpanan ke database akan aktif pada fase backend.
                </x-ui.alert>
            </div>

            <form @submit.prevent="saved = true" class="mt-6 space-y-4">
                <div>
                    <label for="buyer-name" class="block text-sm font-semibold text-ink">Nama Lengkap</label>
                    <input
                        id="buyer-name"
                        type="text"
                        x-model="name"
                        required
                        class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                    >
                </div>
                <div>
                    <label for="buyer-email" class="block text-sm font-semibold text-ink">Alamat Email</label>
                    <input
                        id="buyer-email"
                        type="email"
                        x-model="email"
                        required
                        class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                    >
                </div>
                <x-ui.button type="submit" variant="primary">
                    Simpan Perubahan
                </x-ui.button>
            </form>
        </div>

        {{-- Security / Password --}}
        <div
            x-data="{ current: '', next: '', confirm: '', error: '', saved: false }"
            class="rounded-2xl border border-border bg-surface p-6 sm:p-8 lg:col-span-5"
        >
            <h2 class="text-lg font-bold text-ink">Keamanan Kata Sandi</h2>
            <p class="mt-1 text-sm text-slate-600">Ubah kata sandi secara berkala untuk menjaga keamanan akun.</p>

            <div x-show="error !== ''" x-cloak class="mt-5">
                <x-ui.alert tone="error" title="Periksa isian">
                    <span x-text="error"></span>
                </x-ui.alert>
            </div>

            <div x-show="saved" x-cloak class="mt-5">
                <x-ui.alert tone="info" title="Simulasi Ubah Sandi (UI-First)">
                    Validasi sandi baru berhasil di antarmuka.
                </x-ui.alert>
            </div>

            <form
                @submit.prevent="
                    error = ''; saved = false;
                    if (next.length < 8) { error = 'Kata sandi baru minimal 8 karakter.'; return; }
                    if (next !== confirm) { error = 'Konfirmasi kata sandi tidak cocok.'; return; }
                    saved = true;
                "
                class="mt-6 space-y-4"
            >
                <div>
                    <label for="buyer-pass-current" class="block text-sm font-semibold text-ink">Kata Sandi Saat Ini</label>
                    <input id="buyer-pass-current" type="password" x-model="current" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none">
                </div>
                <div>
                    <label for="buyer-pass-new" class="block text-sm font-semibold text-ink">Kata Sandi Baru</label>
                    <input id="buyer-pass-new" type="password" x-model="next" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none">
                </div>
                <div>
                    <label for="buyer-pass-confirm" class="block text-sm font-semibold text-ink">Konfirmasi Sandi Baru</label>
                    <input id="buyer-pass-confirm" type="password" x-model="confirm" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none">
                </div>
                <x-ui.button type="submit" variant="secondary" class="w-full">
                    Perbarui Kata Sandi
                </x-ui.button>
            </form>
        </div>
    </div>
</x-layouts.buyer>
