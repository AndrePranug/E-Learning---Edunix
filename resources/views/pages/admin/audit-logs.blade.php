<x-layouts.admin title="Audit Log — Admin Learnix" heading="Audit Log Aktivitas">
    <div class="space-y-6">
        <div class="hidden overflow-hidden rounded-2xl border border-border bg-surface md:block">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-warm text-xs font-semibold text-slate-600">
                    <tr>
                        <th class="px-6 py-3.5">Waktu</th>
                        <th class="px-6 py-3.5">Aktor</th>
                        <th class="px-6 py-3.5">Aksi</th>
                        <th class="px-6 py-3.5">Entitas</th>
                        <th class="px-6 py-3.5">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($logs as $log)
                        <tr>
                            <td class="px-6 py-4 text-xs text-slate-600">{{ $log['time'] }}</td>
                            <td class="px-6 py-4 font-semibold text-ink">{{ $log['actor'] }}</td>
                            <td class="px-6 py-4 font-mono text-xs text-teal-700">{{ $log['action'] }}</td>
                            <td class="px-6 py-4 font-medium text-ink">{{ $log['entity'] }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $log['detail'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="space-y-4 md:hidden">
            @foreach ($logs as $log)
                <article class="rounded-2xl border border-border bg-surface p-5 space-y-1.5">
                    <div class="flex items-center justify-between text-xs text-slate-600">
                        <span class="font-mono font-semibold text-teal-700">{{ $log['action'] }}</span>
                        <span>{{ $log['time'] }}</span>
                    </div>
                    <p class="text-sm font-bold text-ink">{{ $log['entity'] }}</p>
                    <p class="text-xs text-slate-600">{{ $log['detail'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
