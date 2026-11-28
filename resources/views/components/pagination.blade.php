@props([
    'currentPage' => 1,
    'totalPages' => 3,
    'baseUrl' => '#',
])

<nav aria-label="Navigasi halaman" {{ $attributes->merge(['class' => 'flex items-center justify-between border-t border-border pt-6']) }}>
    <p class="text-sm text-slate-600">
        Halaman <span class="font-semibold text-ink">{{ $currentPage }}</span> dari <span class="font-semibold text-ink">{{ $totalPages }}</span>
    </p>
    <div class="flex items-center gap-2">
        @if ($currentPage > 1)
            <a href="{{ $baseUrl }}?page={{ $currentPage - 1 }}" class="inline-flex items-center gap-1 rounded-lg border border-border bg-surface px-3 py-2 text-sm font-medium text-ink hover:bg-warm">
                <x-ui.icon name="chevron-left" class="h-4 w-4" />
                Sebelumnya
            </a>
        @else
            <span class="inline-flex items-center gap-1 rounded-lg border border-border bg-warm px-3 py-2 text-sm font-medium text-slate-600 opacity-60">
                <x-ui.icon name="chevron-left" class="h-4 w-4" />
                Sebelumnya
            </span>
        @endif

        @if ($currentPage < $totalPages)
            <a href="{{ $baseUrl }}?page={{ $currentPage + 1 }}" class="inline-flex items-center gap-1 rounded-lg border border-border bg-surface px-3 py-2 text-sm font-medium text-ink hover:bg-warm">
                Berikutnya
                <x-ui.icon name="chevron-right" class="h-4 w-4" />
            </a>
        @else
            <span class="inline-flex items-center gap-1 rounded-lg border border-border bg-warm px-3 py-2 text-sm font-medium text-slate-600 opacity-60">
                Berikutnya
                <x-ui.icon name="chevron-right" class="h-4 w-4" />
            </span>
        @endif
    </div>
</nav>
