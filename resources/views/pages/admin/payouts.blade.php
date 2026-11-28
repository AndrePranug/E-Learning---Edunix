<x-layouts.admin title="Payout Mentor — Admin Learnix" heading="Administrasi Payout Mentor">
    <div
        x-data="{
            selectedPayout: null,
            transferRef: '',
            notice: '',
            processPayout(actionLabel) {
                if (actionLabel === 'Dibayarkan' && !this.transferRef.trim()) {
                    this.notice = 'Nomor referensi transfer wajib diisi saat menandai payout telah dibayarkan.';
                    return;
                }
                this.notice = 'Simulasi aksi payout (' + actionLabel + ') untuk ' + this.selectedPayout.reference + ' dicatat di UI (belum mengubah ledger backend).';
                this.selectedPayout = null;
                this.transferRef = '';
            }
        }"
        class="space-y-6"
    >
        <div x-show="notice !== ''" x-cloak>
            <x-ui.alert tone="info" title="Status Administrasi Payout (UI-First)">
                <span x-text="notice"></span>
            </x-ui.alert>
        </div>

        <div class="space-y-4">
            @foreach ($payouts as $payout)
                <article class="flex flex-col justify-between gap-4 rounded-2xl border border-border bg-surface p-6 sm:flex-row sm:items-center">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold text-ink">{{ $payout['reference'] }}</span>
                            <x-ui.badge :tone="$payout['tone']">{{ $payout['status'] }}</x-ui.badge>
                        </div>
                        <p class="mt-2 text-base font-bold text-ink">{{ $payout['mentor'] }} &mdash; Rp {{ number_format($payout['amount'], 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-600">{{ $payout['destination'] }} &bull; Diajukan {{ $payout['requested_at'] }}</p>
                    </div>

                    @if ($payout['status'] !== 'Dibayarkan')
                        <x-ui.button
                            type="button"
                            @click="selectedPayout = @js($payout); transferRef = ''"
                            variant="outline"
                            size="sm"
                            class="shrink-0"
                        >
                            Proses Payout
                        </x-ui.button>
                    @else
                        <x-ui.button
                            type="button"
                            @click="selectedPayout = @js($payout); transferRef = 'TRF-DEMO-20261105'"
                            variant="ghost"
                            size="sm"
                            class="shrink-0"
                        >
                            Detail Payout
                        </x-ui.button>
                    @endif
                </article>
            @endforeach
        </div>

        {{-- Payout Modal --}}
        <div x-show="selectedPayout !== null" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/70 p-4">
            <div @click.outside="selectedPayout = null" class="w-full max-w-md rounded-2xl border border-border bg-surface p-6 shadow-xl space-y-4">
                <h3 class="text-lg font-bold text-ink" x-text="'Proses Payout ' + (selectedPayout?.reference ?? '')"></h3>
                <p class="text-sm text-slate-600">
                    Mentor: <strong class="text-ink" x-text="selectedPayout?.mentor"></strong><br>
                    Tujuan: <strong class="text-ink" x-text="selectedPayout?.destination"></strong>
                </p>

                <div>
                    <label for="admin-transfer-ref" class="block text-xs font-semibold text-ink mb-1">Nomor Referensi Transfer (Jika menandai dibayarkan)</label>
                    <input id="admin-transfer-ref" type="text" x-model="transferRef" placeholder="Contoh: TRF-20261128-001" class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink">
                </div>

                <div class="flex flex-wrap justify-end gap-2 pt-2">
                    <x-ui.button type="button" @click="selectedPayout = null" variant="outline" size="sm">Batal</x-ui.button>
                    <x-ui.button type="button" @click="processPayout('Ditolak')" variant="outline" size="sm">Tolak</x-ui.button>
                    <x-ui.button type="button" @click="processPayout('Disetujui')" variant="secondary" size="sm">Setujui</x-ui.button>
                    <x-ui.button type="button" @click="processPayout('Dibayarkan')" variant="primary" size="sm">Tandai Dibayarkan</x-ui.button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
