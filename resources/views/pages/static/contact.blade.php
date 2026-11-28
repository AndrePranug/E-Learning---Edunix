<x-layouts.public
    title="Hubungi Kami — Learnix"
    description="Kirim pertanyaan seputar kelas, produk digital, atau kemitraan mentor di Learnix."
    :headerDark="false"
>
    <section class="bg-warm py-12 sm:py-16">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <div
                x-data="{
                    name: '',
                    email: '',
                    subject: '',
                    message: '',
                    error: '',
                    sent: false,
                    submitForm() {
                        this.error = '';
                        if (!this.name.trim() || !this.email.trim() || !this.message.trim()) {
                            this.error = 'Mohon lengkapi nama, alamat email, dan pesan Anda.';
                            return;
                        }
                        this.sent = true;
                    }
                }"
                class="rounded-2xl border border-border bg-surface p-6 sm:p-10"
            >
                <p class="text-xs font-semibold text-teal-700">Bantuan Pengguna</p>
                <h1 class="mt-1.5 text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                    Hubungi Tim Learnix
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Punya pertanyaan mengenai kelas, produk digital, atau pendaftaran mentor? Gunakan formulir di bawah ini.
                </p>

                <div x-show="sent" x-cloak class="mt-6">
                    <x-ui.alert tone="info" title="Simulasi Antarmuka (UI-Only)">
                        Validasi formulir berhasil. Pengiriman pesan ke email/tiket dukungan akan aktif setelah integrasi backend selesai.
                    </x-ui.alert>
                </div>

                <div x-show="error !== ''" x-cloak class="mt-6">
                    <x-ui.alert tone="error" title="Periksa isian formulir">
                        <span x-text="error"></span>
                    </x-ui.alert>
                </div>

                <form @submit.prevent="submitForm()" novalidate class="mt-6 space-y-5">
                    <div>
                        <label for="contact-name" class="block text-sm font-semibold text-ink">Nama Lengkap</label>
                        <input
                            id="contact-name"
                            type="text"
                            x-model="name"
                            required
                            placeholder="Nama Anda"
                            class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="contact-email" class="block text-sm font-semibold text-ink">Alamat Email</label>
                        <input
                            id="contact-email"
                            type="email"
                            x-model="email"
                            required
                            placeholder="nama@email.com"
                            class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="contact-subject" class="block text-sm font-semibold text-ink">Topik</label>
                        <select
                            id="contact-subject"
                            x-model="subject"
                            class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                        >
                            <option value="">Pilih topik pertanyaan</option>
                            <option value="kelas">Pertanyaan Kelas &amp; Akses</option>
                            <option value="produk">Produk Digital &amp; Unduhan</option>
                            <option value="mentor">Pendaftaran Mentor</option>
                        </select>
                    </div>

                    <div>
                        <label for="contact-message" class="block text-sm font-semibold text-ink">Pesan</label>
                        <textarea
                            id="contact-message"
                            rows="4"
                            x-model="message"
                            required
                            placeholder="Tuliskan pertanyaan atau kebutuhan Anda..."
                            class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                        ></textarea>
                    </div>

                    <x-ui.button type="submit" variant="primary" size="lg" class="w-full sm:w-auto">
                        Kirim Pesan (UI Demo)
                    </x-ui.button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.public>
