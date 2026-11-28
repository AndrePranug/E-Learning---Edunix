@props([
    'tone' => 'neutral',
])

@php
    $tones = [
        'neutral' => 'bg-warm-alt text-ink border-border',
        'teal' => 'bg-teal-600/10 text-teal-700 border-teal-600/20',
        'navy' => 'bg-navy-900 text-white border-navy-900',
        'navy-soft' => 'bg-navy-950/8 text-navy-900 border-navy-950/15',
        'success' => 'bg-emerald-50 text-success border-emerald-200',
        'warning' => 'bg-amber-50 text-warning border-amber-200',
        'error' => 'bg-red-50 text-error border-red-200',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-md border px-2.5 py-0.5 text-xs font-medium ' . ($tones[$tone] ?? $tones['neutral'])]) }}>
    {{ $slot }}
</span>
