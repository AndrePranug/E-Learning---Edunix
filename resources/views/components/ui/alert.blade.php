@props([
    'tone' => 'info',
    'title' => null,
])

@php
    $tones = [
        'info' => 'bg-navy-950/5 border-navy-950/15 text-ink',
        'success' => 'bg-emerald-50 border-emerald-200 text-emerald-950',
        'warning' => 'bg-amber-50 border-amber-200 text-amber-950',
        'error' => 'bg-red-50 border-red-200 text-red-950',
    ];
@endphp

<div role="status" {{ $attributes->merge(['class' => 'rounded-xl border px-4 py-3.5 text-sm ' . ($tones[$tone] ?? $tones['info'])]) }}>
    @if ($title)
        <p class="font-semibold">{{ $title }}</p>
    @endif
    <div class="{{ $title ? 'mt-1 text-slate-600' : '' }}">
        {{ $slot }}
    </div>
</div>
