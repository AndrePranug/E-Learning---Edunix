@props([
    'title',
    'subtitle' => null,
    'align' => 'left',
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div class="{{ $align === 'center' ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl' }}">
        <h2 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">
            {{ $title }}
        </h2>
        @if ($subtitle)
            <p class="mt-2.5 text-base leading-relaxed text-slate-600">
                {{ $subtitle }}
            </p>
        @endif
    </div>
    @if (isset($action))
        <div class="shrink-0">
            {{ $action }}
        </div>
    @endif
</div>
