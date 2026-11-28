<x-layouts.admin title="Pengguna & Mentor — Admin Learnix" heading="Manajemen Pengguna &amp; Mentor">
    <div x-data="{ query: '', role: 'all', actionNotice: '' }" class="space-y-6">
        <div class="flex flex-col gap-4 rounded-2xl border border-border bg-surface p-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="w-full sm:max-w-xs">
                <label for="admin-user-search" class="sr-only">Cari pengguna</label>
                <input
                    id="admin-user-search"
                    type="search"
                    x-model="query"
                    placeholder="Cari nama atau email..."
                    class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink focus:border-teal-600 focus:bg-surface focus:outline-none"
                >
            </div>

            <div class="flex flex-wrap gap-1.5">
                @foreach (['all' => 'Semua Role', 'Pembeli' => 'Pembeli', 'Mentor' => 'Mentor'] as $key => $label)
                    <button
                        type="button"
                        @click="role = '{{ $key }}'"
                        :class="role === '{{ $key }}' ? 'bg-navy-900 text-white border-navy-900' : 'bg-warm text-ink border-border'"
                        class="rounded-lg border px-3 py-1.5 text-xs font-semibold cursor-pointer"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div x-show="actionNotice !== ''" x-cloak>
            <x-ui.alert tone="info" title="Aksi Manajemen Pengguna (UI-First)">
                <span x-text="actionNotice"></span>
            </x-ui.alert>
        </div>

        <div class="hidden overflow-hidden rounded-2xl border border-border bg-surface md:block">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-warm text-xs font-semibold text-slate-600">
                    <tr>
                        <th class="px-6 py-3.5">Pengguna</th>
                        <th class="px-6 py-3.5">Role</th>
                        <th class="px-6 py-3.5">Bergabung</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($users as $user)
                        <tr x-show="(role === 'all' || role === @js($user['role'])) && @js(mb_strtolower($user['name'] . ' ' . $user['email'])).includes(query.toLowerCase())">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-ink">{{ $user['name'] }}</p>
                                <p class="text-xs text-slate-600">{{ $user['email'] }}</p>
                            </td>
                            <td class="px-6 py-4 text-ink">{{ $user['role'] }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $user['joined_at'] }}</td>
                            <td class="px-6 py-4"><x-ui.badge :tone="$user['tone']">{{ $user['status'] }}</x-ui.badge></td>
                            <td class="px-6 py-4 text-right">
                                <button
                                    type="button"
                                    @click="actionNotice = 'Konfirmasi perubahan status untuk ' + @js($user['name']) + ' akan dijalankan di server pada fase backend.'"
                                    class="text-xs font-semibold text-teal-700 hover:underline cursor-pointer"
                                >
                                    {{ $user['status'] === 'Suspended' ? 'Aktifkan' : ($user['status'] === 'Menunggu Persetujuan' ? 'Tinjau Mentor' : 'Kelola') }}
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="space-y-4 md:hidden">
            @foreach ($users as $user)
                <article x-show="(role === 'all' || role === @js($user['role'])) && @js(mb_strtolower($user['name'] . ' ' . $user['email'])).includes(query.toLowerCase())" class="rounded-2xl border border-border bg-surface p-5">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-bold text-ink">{{ $user['name'] }}</p>
                        <x-ui.badge :tone="$user['tone']">{{ $user['status'] }}</x-ui.badge>
                    </div>
                    <p class="mt-1 text-xs text-slate-600">{{ $user['email'] }} &bull; {{ $user['role'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
