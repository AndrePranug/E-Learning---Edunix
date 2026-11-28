@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-semibold rounded-[10px] transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-600 disabled:opacity-50 disabled:pointer-events-none cursor-pointer';

    $variants = [
        'primary' => 'bg-teal-600 text-white hover:bg-teal-700 shadow-xs',
        'secondary' => 'bg-navy-900 text-white hover:bg-navy-800',
        'outline' => 'border border-border bg-surface text-ink hover:bg-warm',
        'outline-light' => 'border border-white/25 bg-transparent text-white hover:bg-white/10',
        'ghost' => 'text-ink hover:bg-warm-alt',
        'ghost-light' => 'text-white/90 hover:text-white hover:bg-white/10',
    ];

    $sizes = [
        'sm' => 'px-3.5 py-2 text-xs',
        'md' => 'px-4.5 py-2.5 text-sm',
        'lg' => 'px-6 py-3 text-sm sm:text-base',
    ];

    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
