@props([
    'title' => 'Dashboard — Learnix',
    'roleLabel' => 'Pembeli',
    'heading' => null,
    'navItems' => [],
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="min-h-screen bg-warm text-ink antialiased">
    <div class="flex min-h-screen">
        {{-- Mobile overlay --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-navy-950/50 lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-navy-800 bg-navy-950 text-white transition-transform duration-200 lg:static lg:shrink-0"
            aria-label="Navigasi dashboard"
        >
            <div class="flex h-16 items-center justify-between border-b border-white/10 px-5">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-600 text-white">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20" />
                        </svg>
                    </span>
                    <span class="font-bold tracking-tight">Learnix</span>
                </a>
                <div class="flex items-center gap-2">
                    <span class="rounded-md bg-white/10 px-2 py-0.5 text-xs font-medium text-teal-400">
                        {{ $roleLabel }}
                    </span>
                    <button
                        type="button"
                        @click="sidebarOpen = false"
                        aria-label="Tutup menu dashboard"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-300 hover:bg-white/10 hover:text-white lg:hidden cursor-pointer"
                    >
                        <x-ui.icon name="x" class="h-4 w-4" />
                    </button>
                </div>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['href'] ?? '#' }}"
                        @class([
                            'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors',
                            'bg-teal-600 text-white' => ! empty($item['active']),
                            'text-slate-300 hover:bg-white/10 hover:text-white' => empty($item['active']),
                        ])
                    >
                        <x-ui.icon :name="$item['icon'] ?? 'layout-dashboard'" class="h-4.5 w-4.5 shrink-0" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-white/10 p-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-xs font-medium text-slate-300 hover:text-white">
                    <x-ui.icon name="chevron-left" class="h-4 w-4" />
                    Kembali ke beranda publik
                </a>
            </div>
        </aside>

        {{-- Main content --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-border bg-surface px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        aria-label="Buka menu dashboard"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-border text-ink hover:bg-warm lg:hidden cursor-pointer"
                    >
                        <x-ui.icon name="menu" class="h-5 w-5" />
                    </button>
                    <h1 class="text-base font-semibold text-ink sm:text-lg">{{ $heading ?? $roleLabel }}</h1>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden text-sm text-slate-600 sm:inline">Akun Demo</span>
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-navy-900 text-xs font-semibold text-white">
                        LX
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
