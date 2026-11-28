<x-layouts.admin title="Moderasi Konten — Admin Learnix" heading="Moderasi Kelas &amp; Produk Digital">
    <div
        x-data="{
            selectedItem: null,
            decision: 'approve',
            reason: '',
            notice: '',
            submitReview() {
                if (this.decision === 'reject' && !this.reason.trim()) {
                    this.notice = 'Alasan penolakan wajib diisi sebelum menolak konten.';
                    return;
                }
                this.notice = 'Simulasi keputusan moderasi (' + this.decision.toUpperCase() + ') untuk ' + this.selectedItem.title + ' tercatat di UI. Perubahan status database akan aktif pada fase backend.';
                this.selectedItem = null;
                this.reason = '';
            }
        }"
        class="space-y-6"
    >
        <div x-show="notice !== ''" x-cloak>
            <x-ui.alert tone="info" title="Status Moderasi (UI-First)">
                <span x-text="notice"></span>
            </x-ui.alert>
        </div>

        <div class="space-y-4">
            @foreach ($items as $item)
                <article class="flex flex-col justify-between gap-4 rounded-2xl border border-border bg-surface p-6 sm:flex-row sm:items-center">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-ui.badge tone="neutral">{{ $item['type'] }}</x-ui.badge>
                            <x-ui.badge :tone="$item['tone']">{{ $item['status'] }}</x-ui.badge>
                        </div>
                        <h2 class="mt-2.5 text-base font-bold text-ink">{{ $item['title'] }}</h2>
                        <p class="mt-1 text-xs text-slate-600">
                            Mentor: {{ $item['mentor'] }} &bull; Rp {{ number_format($item['price'], 0, ',', '.') }} &bull; Diajukan {{ $item['submitted_at'] }}
                        </p>
                    </div>

                    <x-ui.button
                        type="button"
                        @click="selectedItem = @js($item); decision = 'approve'; reason = ''"
                        variant="outline"
                        size="sm"
                        class="shrink-0"
                    >
                        Tinjau Konten
                    </x-ui.button>
                </article>
            @endforeach
        </div>

        {{-- Review Modal --}}
        <div x-show="selectedItem !== null" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/70 p-4">
            <div @click.outside="selectedItem = null" class="w-full max-w-lg rounded-2xl border border-border bg-surface p-6 shadow-xl space-y-4">
                <h3 class="text-lg font-bold text-ink" x-text="'Moderasi: ' + (selectedItem?.title ?? '')"></h3>
                <div class="rounded-xl border border-border bg-warm p-3.5 text-xs text-slate-600 space-y-1">
                    <p><strong class="text-ink">Tipe:</strong> <span x-text="selectedItem?.type"></span> &bull; <strong class="text-ink">Mentor:</strong> <span x-text="selectedItem?.mentor"></span></p>
                    <p><strong class="text-ink">Harga:</strong> <span x-text="'Rp ' + Number(selectedItem?.price || 0).toLocaleString('id-ID')"></span> &bull; <strong class="text-ink">Status:</strong> <span x-text="selectedItem?.status"></span></p>
                </div>

                <div>
                    <label for="mod-edit-title" class="block text-xs font-semibold text-ink mb-1">Edit Judul / Catatan Admin (UI Demo)</label>
                    <input id="mod-edit-title" type="text" x-model="selectedItem.title" class="w-full rounded-[10px] border border-border bg-warm/50 px-3 py-2 text-xs text-ink">
                </div>

                <div class="space-y-2">
                    <label class="flex items-center gap-2 text-sm text-ink cursor-pointer">
                        <input type="radio" value="approve" x-model="decision" class="accent-teal-600">
                        <span>Setujui &amp; Publikasikan</span>
                    </label>
                    <label class="flex items-center gap-2 text-sm text-ink cursor-pointer">
                        <input type="radio" value="reject" x-model="decision" class="accent-teal-600">
                        <span>Tolak / Minta Perbaikan</span>
                    </label>
                    <label class="flex items-center gap-2 text-sm text-ink cursor-pointer">
                        <input type="radio" value="unpublish" x-model="decision" class="accent-teal-600">
                        <span>Unpublish / Arsipkan Konten</span>
                    </label>
                </div>

                <div x-show="decision === 'reject'">
                    <label for="mod-reason" class="block text-xs font-semibold text-ink mb-1">Alasan Penolakan (Wajib)</label>
                    <textarea id="mod-reason" rows="3" x-model="reason" placeholder="Jelaskan bagian materi yang perlu diperbaiki mentor..." class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <x-ui.button type="button" @click="selectedItem = null" variant="outline" size="sm">Batal</x-ui.button>
                    <x-ui.button type="button" @click="submitReview()" variant="primary" size="sm">Simpan Keputusan (UI Demo)</x-ui.button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
