<x-layouts.mentor title="Payout Mentor — Learnix" heading="Penarikan Dana (Payout)">
    <div
        x-data="{
            available: {{ $balances['available_balance'] }},
            amount: {{ $balances['available_balance'] }},
            destination: 'Bank BCA •••• 4821 (Contoh)',
            error: '',
            submitted: false,
            submitPayout() {
                this.error = '';
                this.submitted = false;
                if (!this.amount || this.amount < 50000) {
                    this.error = 'Minimal pengajuan payout adalah Rp 50.000.';
                    return;
                }
                if (this.amount > this.available) {
                    this.error = 'Nominal melebihi saldo tersedia saat ini.';
                    return;
                }
                this.submitted = true;
            }
        }"
        class="grid gap-6 lg:grid-cols-12"
    >
        {{-- Request Form --}}
        <div class="rounded-2xl border border-border bg-surface p-6 sm:p-8 lg:col-span-5">
            <p class="text-xs font-medium text-slate-600">Saldo Tersedia (Demo)</p>
            <p class="mt-1 text-3xl font-extrabold text-teal-700">Rp {{ number_format($balances['available_balance'], 0, ',', '.') }}</p>

            <div x-show="error !== ''" x-cloak class="mt-5">
                <x-ui.alert tone="error" title="Validasi gagal">
                    <span x-text="error"></span>
                </x-ui.alert>
            </div>

            <div x-show="submitted" x-cloak class="mt-5">
                <x-ui.alert tone="info" title="Pengajuan UI-First (Belum Diproses)">
                    Validasi nominal payout berhasil di antarmuka. Pengajuan aktual dan verifikasi transfer manual oleh Admin akan aktif pada fase backend.
                </x-ui.alert>
            </div>

            <form @submit.prevent="submitPayout()" class="mt-6 space-y-4">
                <div>
                    <label for="payout-dest" class="block text-sm font-semibold text-ink">Rekening Tujuan</label>
                    <input id="payout-dest" type="text" x-model="destination" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink">
                </div>
                <div>
                    <label for="payout-amount" class="block text-sm font-semibold text-ink">Nominal Payout (Rp)</label>
                    <input id="payout-amount" type="number" x-model.number="amount" min="50000" step="1000" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink">
                </div>
                <x-ui.button type="submit" variant="primary" class="w-full">
                    Ajukan Payout (UI Demo)
                </x-ui.button>
            </form>
        </div>

        {{-- Payout History --}}
        <div x-data="{ detailPayout: null }" class="rounded-2xl border border-border bg-surface p-6 sm:p-8 lg:col-span-7">
            <h2 class="text-lg font-bold text-ink">Riwayat Payout (Demo)</h2>
            <div class="mt-4 divide-y divide-border">
                @foreach ($payouts as $payout)
                    <div class="flex flex-col justify-between gap-2 py-4 sm:flex-row sm:items-center">
                        <div>
                            <p class="font-mono text-xs font-semibold text-ink">{{ $payout['reference'] }}</p>
                            <p class="text-sm font-medium text-ink">{{ $payout['destination'] }}</p>
                            <p class="text-xs text-slate-600">{{ $payout['date'] }}</p>
                        </div>
                        <div class="sm:text-right">
                            <p class="text-base font-extrabold text-ink">Rp {{ number_format($payout['amount'], 0, ',', '.') }}</p>
                            <div class="mt-1 flex items-center gap-2 sm:justify-end">
                                <x-ui.badge :tone="$payout['tone']">{{ $payout['status'] }}</x-ui.badge>
                                <button type="button" @click="detailPayout = @js($payout)" class="text-xs font-semibold text-teal-700 hover:underline cursor-pointer">Detail</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div x-show="detailPayout !== null" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/70 p-4">
                <div @click.outside="detailPayout = null" class="w-full max-w-md rounded-2xl border border-border bg-surface p-6 shadow-xl space-y-3">
                    <h3 class="text-lg font-bold text-ink" x-text="detailPayout?.reference"></h3>
                    <p class="text-sm text-slate-600" x-text="(detailPayout?.destination ?? '') + ' • ' + (detailPayout?.date ?? '')"></p>
                    <p class="text-base font-extrabold text-ink" x-text="'Rp ' + Number(detailPayout?.amount || 0).toLocaleString('id-ID')"></p>
                    <div class="flex justify-end pt-2">
                        <x-ui.button type="button" @click="detailPayout = null" variant="outline" size="sm">Tutup</x-ui.button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.mentor>
