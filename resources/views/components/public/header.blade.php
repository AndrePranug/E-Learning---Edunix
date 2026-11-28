@props([
    'dark' => true,
])

@php
    $navItems = [
        ['label' => 'Home', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Kelas', 'route' => 'courses.index', 'active' => request()->routeIs('courses.*')],
        ['label' => 'Produk Digital', 'route' => 'products.index', 'active' => request()->routeIs('products.*')],
        ['label' => 'Kuis Gratis', 'route' => 'quizzes.index', 'active' => request()->routeIs('quizzes.*')],
        ['label' => 'Mentor', 'route' => 'mentors.index', 'active' => request()->routeIs('mentors.*')],
        ['label' => 'Blog', 'route' => 'blog.index', 'active' => request()->routeIs('blog.*')],
    ];
@endphp

<header
    x-data="{ mobileOpen: false }"
    @keydown.escape.window="mobileOpen = false"
    class="sticky top-0 z-40 border-b {{ $dark ? 'border-white/10 bg-navy-950/95 text-white' : 'border-border bg-surface/95 text-ink' }} backdrop-blur-sm"
>
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-teal-400 rounded-md">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-600 text-white">
                <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20" />
                </svg>
            </span>
            <span class="text-lg font-bold tracking-tight">Learnix</span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:flex">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                        'bg-white/10 text-teal-400' => $dark && $item['active'],
                        'text-slate-200 hover:bg-white/10 hover:text-white' => $dark && ! $item['active'],
                        'bg-warm text-teal-700' => ! $dark && $item['active'],
                        'text-slate-600 hover:bg-warm hover:text-ink' => ! $dark && ! $item['active'],
                    ])
                    @if ($item['active']) aria-current="page" @endif
                >
                    {{ $item['label'] }}
                </a>
            @endforeach

            <div x-data="{ open: false }" @keydown.escape.window="open = false" class="relative">
                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    @class([
                        'inline-flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-medium transition-colors cursor-pointer',
                        'text-slate-200 hover:bg-white/10 hover:text-white' => $dark,
                        'text-slate-600 hover:bg-warm hover:text-ink' => ! $dark,
                    ])
                >
                    <span>Lainnya</span>
                    <x-ui.icon name="chevron-down" class="h-3.5 w-3.5" />
                </button>
                <div
                    x-show="open"
                    x-cloak
                    @click.outside="open = false"
                    class="absolute left-0 mt-2 w-44 rounded-xl border border-border bg-surface p-1.5 text-ink shadow-lg"
                >
                    <a href="{{ route('about') }}" class="block rounded-lg px-3 py-2 text-xs font-medium hover:bg-warm">Tentang Kami</a>
                    <a href="{{ route('contact') }}" class="block rounded-lg px-3 py-2 text-xs font-medium hover:bg-warm">Kontak</a>
                    <a href="{{ route('cart.index') }}" class="block rounded-lg px-3 py-2 text-xs font-medium hover:bg-warm">Keranjang Belanja</a>
                </div>
            </div>
        </nav>

        <div class="hidden items-center gap-2.5 lg:flex">
            <a
                href="{{ route('cart.index') }}"
                aria-label="Keranjang belanja"
                @class([
                    'inline-flex h-9 w-9 items-center justify-center rounded-lg transition-colors',
                    'text-slate-200 hover:bg-white/10 hover:text-white' => $dark,
                    'text-ink hover:bg-warm' => ! $dark,
                ])
            >
                <x-ui.icon name="shopping-cart" class="h-4.5 w-4.5" />
            </a>
            <a
                href="{{ route('login') }}"
                @class([
                    'inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-sm font-medium transition-colors',
                    'text-slate-200 hover:bg-white/10 hover:text-white' => $dark,
                    'text-ink hover:bg-warm' => ! $dark,
                ])
            >
                <x-ui.icon name="user" class="h-4 w-4" />
                Masuk
            </a>
            <x-ui.button :href="route('register')" variant="primary" size="sm">
                Daftar
            </x-ui.button>
        </div>

        <button
            type="button"
            @click="mobileOpen = !mobileOpen"
            :aria-expanded="mobileOpen.toString()"
            aria-controls="mobile-navigation"
            aria-label="Buka menu navigasi"
            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border lg:hidden cursor-pointer {{ $dark ? 'border-white/15 text-white hover:bg-white/10' : 'border-border text-ink hover:bg-warm' }}"
        >
            <span x-show="!mobileOpen"><x-ui.icon name="menu" class="h-5 w-5" /></span>
            <span x-show="mobileOpen" x-cloak><x-ui.icon name="x" class="h-5 w-5" /></span>
        </button>
    </div>

    <div
        id="mobile-navigation"
        x-show="mobileOpen"
        x-cloak
        x-transition.opacity.duration.150ms
        class="border-t lg:hidden {{ $dark ? 'border-white/10 bg-navy-950 text-white' : 'border-border bg-surface text-ink' }}"
    >
        <div class="mx-auto max-w-7xl space-y-1 px-4 py-4 sm:px-6">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @click="mobileOpen = false"
                    @class([
                        'block rounded-lg px-3.5 py-2.5 text-sm font-medium',
                        'bg-white/10 text-teal-400' => $dark && $item['active'],
                        'text-slate-200 hover:bg-white/10' => $dark && ! $item['active'],
                        'bg-warm text-teal-700' => ! $dark && $item['active'],
                        'text-slate-600 hover:bg-warm' => ! $dark && ! $item['active'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach

            <div class="mt-4 grid grid-cols-2 gap-2.5 border-t pt-4 {{ $dark ? 'border-white/10' : 'border-border' }}">
                <x-ui.button :href="route('login')" :variant="$dark ? 'outline-light' : 'outline'" class="w-full">
                    Masuk
                </x-ui.button>
                <x-ui.button :href="route('register')" variant="primary" class="w-full">
                    Daftar
                </x-ui.button>
            </div>
        </div>
    </div>
</header>
