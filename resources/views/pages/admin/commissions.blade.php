<x-layouts.admin title="Pengaturan Komisi — Admin Learnix" heading="Konfigurasi Komisi Platform">
    <div
        x-data="{
            defaultRate: {{ $defaultRate }},
            samplePrice: 250000,
            saved: false,
            error: '',
            platformShare() {
                return Math.round((this.samplePrice * (this.defaultRate || 0)) / 100);
            },
            mentorShare() {
                return Math.max(0, this.samplePrice - this.platformShare());
            },
            saveRate() {
                this.error = '';
                this.saved = false;
                if (this.defaultRate < 0 || this.defaultRate > 50) {
                    this.error = 'Persentase komisi harus berada di antara 0% hingga 50%.';
                    return;
                }
                this.saved = true;
            }
        }"
        class="space-y-6"
    >
        <x-ui.alert tone="info" title="Aturan Perubahan Komisi">
            Perubahan persentase komisi hanya berlaku untuk transaksi baru di masa mendatang dan tidak mengubah snapshot komisi pada transaksi historis.
        </x-ui.alert>

        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Default Rate Form --}}
            <div class="rounded-2xl border border-border bg-surface p-6 sm:p-8 lg:col-span-6">
                <h2 class="text-lg font-bold text-ink">Komisi Default Platform</h2>
                <p class="mt-1 text-sm text-slate-600">Berlaku untuk seluruh kelas dan produk digital kecuali memiliki override khusus.</p>

                <div x-show="error !== ''" x-cloak class="mt-4">
                    <x-ui.alert tone="error" title="Validasi gagal"><span x-text="error"></span></x-ui.alert>
                </div>
                <div x-show="saved" x-cloak class="mt-4">
                    <x-ui.alert tone="info" title="Simulasi Simpan Komisi (UI-First)">
                        Persentase komisi divalidasi secara antarmuka. Penyimpanan ke database akan aktif pada fase backend.
                    </x-ui.alert>
                </div>

                <form @submit.prevent="saveRate()" class="mt-6 space-y-4">
                    <div>
                        <label for="comm-default" class="block text-sm font-semibold text-ink">Persentase Komisi Platform (%)</label>
                        <div class="mt-1.5 flex items-center gap-2">
                            <input
                                id="comm-default"
                                type="number"
                                x-model.number="defaultRate"
                                min="0"
                                max="50"
                                step="1"
                                class="w-32 rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm font-bold text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                            >
                            <span class="text-sm font-semibold text-slate-600">%</span>
                        </div>
                    </div>

                    <x-ui.button type="submit" variant="primary">Simpan Komisi Default (UI Demo)</x-ui.button>
                </form>
            </div>

            {{-- Preview Calculator --}}
            <div class="rounded-2xl border border-border bg-surface p-6 sm:p-8 lg:col-span-6">
                <h2 class="text-lg font-bold text-ink">Kalkulator Pratinjau Komisi</h2>
                <p class="mt-1 text-sm text-slate-600">Simulasi pembagian pendapatan berdasarkan harga jual.</p>

                <div class="mt-5">
                    <label for="comm-sample" class="block text-xs font-semibold text-ink mb-1">Harga Jual Contoh (Rp)</label>
                    <input id="comm-sample" type="number" x-model.number="samplePrice" min="0" step="10000" class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink">
                </div>

                <dl class="mt-5 space-y-3 rounded-xl border border-border bg-warm p-4 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-slate-600">Bagian Platform (<span x-text="defaultRate"></span>%)</dt>
                        <dd class="font-bold text-ink" x-text="'Rp ' + platformShare().toLocaleString('id-ID')"></dd>
                    </div>
                    <div class="flex justify-between border-t border-border pt-3">
                        <dt class="text-slate-600">Pendapatan Bersih Mentor</dt>
                        <dd class="font-extrabold text-teal-700" x-text="'Rp ' + mentorShare().toLocaleString('id-ID')"></dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Overrides Table --}}
        <div class="rounded-2xl border border-border bg-surface p-6">
            <h2 class="text-base font-bold text-ink">Override Komisi Khusus (Demo)</h2>
            <div class="mt-4 divide-y divide-border">
                @foreach ($overrides as $ov)
                    <div class="flex flex-col justify-between gap-2 py-3.5 sm:flex-row sm:items-center">
                        <div>
                            <p class="text-sm font-semibold text-ink">{{ $ov['target'] }}</p>
                            <p class="text-xs text-slate-600">{{ $ov['scope'] }} &bull; Mentor: {{ $ov['mentor'] }}</p>
                        </div>
                        <x-ui.badge tone="teal">{{ $ov['rate'] }}% Platform</x-ui.badge>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Commission Transaction Breakdown --}}
        <div class="rounded-2xl border border-border bg-surface p-6">
            <h2 class="text-base font-bold text-ink">Rincian Komisi per Transaksi (Demo)</h2>
            <div class="mt-4 divide-y divide-border text-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 py-3">
                    <div>
                        <p class="font-semibold text-ink">ORD-DEMO-20261122 &mdash; Laravel 13 Monolith</p>
                        <p class="text-xs text-slate-600">Gross Rp 249.000 &bull; Komisi 15%</p>
                    </div>
                    <div class="text-right text-xs">
                        <p class="font-bold text-ink">Platform: Rp 37.350</p>
                        <p class="font-bold text-teal-700">Mentor: Rp 211.650</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Commission History --}}
        <div class="rounded-2xl border border-border bg-surface p-6">
            <h2 class="text-base font-bold text-ink">Riwayat Perubahan Komisi (Demo)</h2>
            <div class="mt-4 divide-y divide-border text-sm">
                <div class="flex items-center justify-between py-3">
                    <div>
                        <p class="font-semibold text-ink">Komisi Default Platform ditetapkan 15%</p>
                        <p class="text-xs text-slate-600">28 Nov 2026 &bull; Oleh Admin Demo</p>
                    </div>
                    <x-ui.badge tone="neutral">Aktif</x-ui.badge>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
