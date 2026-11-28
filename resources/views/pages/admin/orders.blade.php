<x-layouts.admin title="Order & Refund — Admin Learnix" heading="Manajemen Order &amp; Refund">
    <div x-data="{ query: '', detailOrder: null, refundOrder: null, refundNotice: '' }" class="space-y-6">
        <div class="rounded-2xl border border-border bg-surface p-5">
            <label for="admin-order-search" class="sr-only">Cari order</label>
            <input
                id="admin-order-search"
                type="search"
                x-model="query"
                placeholder="Cari nomor order, pembeli, atau item..."
                class="w-full max-w-md rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
            >
        </div>

        <div x-show="refundNotice !== ''" x-cloak>
            <x-ui.alert tone="warning" title="Simulasi Refund (UI-First)">
                <span x-text="refundNotice"></span>
            </x-ui.alert>
        </div>

        <div class="hidden overflow-hidden rounded-2xl border border-border bg-surface md:block">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-warm text-xs font-semibold text-slate-600">
                    <tr>
                        <th class="px-6 py-3.5">Order</th>
                        <th class="px-6 py-3.5">Pembeli</th>
                        <th class="px-6 py-3.5">Item</th>
                        <th class="px-6 py-3.5">Nominal</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($orders as $order)
                        <tr x-show="@js(mb_strtolower($order['order_number'] . ' ' . $order['buyer'] . ' ' . $order['item'])).includes(query.toLowerCase())">
                            <td class="px-6 py-4">
                                <p class="font-mono text-xs font-semibold text-ink">{{ $order['order_number'] }}</p>
                                <p class="text-xs text-slate-600">{{ $order['date'] }}</p>
                            </td>
                            <td class="px-6 py-4 text-ink">{{ $order['buyer'] }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $order['item'] }}</td>
                            <td class="px-6 py-4 font-bold text-ink">Rp {{ number_format($order['amount'], 0, ',', '.') }}</td>
                            <td class="px-6 py-4"><x-ui.badge :tone="$order['tone']">{{ $order['status'] }}</x-ui.badge></td>
                            <td class="px-6 py-4 text-right space-x-3">
                                <button
                                    type="button"
                                    @click="detailOrder = @js($order)"
                                    class="text-xs font-semibold text-teal-700 hover:underline cursor-pointer"
                                >
                                    Detail
                                </button>
                                @if ($order['status'] === 'Lunas')
                                    <button
                                        type="button"
                                        @click="refundOrder = @js($order)"
                                        class="text-xs font-semibold text-error hover:underline cursor-pointer"
                                    >
                                        Refund / Penyesuaian
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="space-y-4 md:hidden">
            @foreach ($orders as $order)
                <article x-show="@js(mb_strtolower($order['order_number'] . ' ' . $order['buyer'] . ' ' . $order['item'])).includes(query.toLowerCase())" class="rounded-2xl border border-border bg-surface p-5">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-xs font-semibold text-slate-600">{{ $order['order_number'] }}</span>
                        <x-ui.badge :tone="$order['tone']">{{ $order['status'] }}</x-ui.badge>
                    </div>
                    <p class="mt-2 text-sm font-bold text-ink">{{ $order['item'] }}</p>
                    <p class="mt-1 text-xs text-slate-600">{{ $order['buyer'] }} &bull; Rp {{ number_format($order['amount'], 0, ',', '.') }}</p>
                </article>
            @endforeach
        </div>

        <div x-show="detailOrder !== null" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/70 p-4">
            <div @click.outside="detailOrder = null" class="w-full max-w-md rounded-2xl border border-border bg-surface p-6 shadow-xl space-y-3">
                <h3 class="text-lg font-bold text-ink" x-text="detailOrder?.order_number"></h3>
                <p class="text-sm font-semibold text-ink" x-text="detailOrder?.item"></p>
                <p class="text-xs text-slate-600" x-text="'Pembeli: ' + (detailOrder?.buyer ?? '') + ' • ' + (detailOrder?.date ?? '')"></p>
                <p class="text-base font-extrabold text-teal-700" x-text="'Rp ' + Number(detailOrder?.amount || 0).toLocaleString('id-ID')"></p>
                <div class="flex justify-end pt-2">
                    <x-ui.button type="button" @click="detailOrder = null" variant="outline" size="sm">Tutup</x-ui.button>
                </div>
            </div>
        </div>

        <div x-show="refundOrder !== null" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/70 p-4">
            <div @click.outside="refundOrder = null" class="w-full max-w-md rounded-2xl border border-border bg-surface p-6 shadow-xl space-y-4">
                <h3 class="text-lg font-bold text-ink">Konfirmasi Refund Order</h3>
                <p class="text-sm text-slate-600">
                    Anda akan menandai order <strong class="text-ink" x-text="refundOrder?.order_number"></strong> untuk proses refund. Perubahan ledger dan penyesuaian saldo mentor hanya dijalankan pada fase backend.
                </p>
                <div class="flex justify-end gap-2">
                    <x-ui.button type="button" @click="refundOrder = null" variant="outline" size="sm">Batal</x-ui.button>
                    <x-ui.button
                        type="button"
                        @click="refundNotice = 'Konfirmasi refund UI untuk ' + refundOrder.order_number + ' dicatat (belum mengubah saldo aktual).'; refundOrder = null"
                        variant="primary"
                        size="sm"
                    >
                        Konfirmasi (UI Demo)
                    </x-ui.button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
