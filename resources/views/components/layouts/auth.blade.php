@props([
    'title' => 'Akun — Learnix',
    'asideTitle' => 'Belajar Terarah Bersama Mentor Praktisi',
    'asideSubtitle' => 'Akses kelas video, materi bacaan, produk digital, dan riwayat kuis Anda dalam satu akun.',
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
<body class="min-h-screen bg-warm text-ink antialiased flex flex-col">
    <header class="border-b border-border bg-surface">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 rounded-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-teal-600">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-600 text-white">
                    <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20" />
                    </svg>
                </span>
                <span class="text-lg font-bold tracking-tight text-ink">Learnix</span>
            </a>

            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 hover:text-ink transition-colors">
                <x-ui.icon name="chevron-left" class="h-4 w-4" />
                Kembali ke Beranda
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
        <div class="w-full max-w-5xl overflow-hidden rounded-2xl border border-border bg-surface lg:grid lg:grid-cols-12">
            {{-- Restrained Brand Panel (Desktop) --}}
            <aside class="hidden lg:col-span-5 lg:flex lg:flex-col lg:justify-between bg-navy-950 p-10 text-white">
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-md bg-white/10 px-2.5 py-1 text-xs font-medium text-cyan-300">
                        Learnix Platform
                    </span>
                    <h2 class="mt-5 text-2xl font-bold leading-snug text-white">
                        {{ $asideTitle }}
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">
                        {{ $asideSubtitle }}
                    </p>
                </div>

                <ul class="space-y-3 border-t border-white/10 pt-6 text-xs text-slate-300">
                    <li class="flex items-center gap-2.5">
                        <x-ui.icon name="check" class="h-4 w-4 shrink-0 text-teal-400" />
                        <span>Beli kelas atau produk digital secara satuan</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <x-ui.icon name="check" class="h-4 w-4 shrink-0 text-teal-400" />
                        <span>Progres belajar dan riwayat kuis tersimpan</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <x-ui.icon name="check" class="h-4 w-4 shrink-0 text-teal-400" />
                        <span>Satu akun dapat belajar sekaligus menjadi mentor</span>
                    </li>
                </ul>
            </aside>

            {{-- Focused Form Area --}}
            <div class="p-6 sm:p-10 lg:col-span-7">
                {{ $slot }}
            </div>
        </div>
    </main>
</body>
</html>
