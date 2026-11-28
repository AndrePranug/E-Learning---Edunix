@props([
    'action' => null,
    'name' => 'q',
    'value' => '',
    'placeholder' => 'Cari kelas, topik, atau mentor...',
    'label' => 'Cari kelas',
    'buttonLabel' => 'Cari',
    'dark' => false,
])

<form action="{{ $action ?? route('courses.index') }}" method="GET" role="search" {{ $attributes->merge(['class' => 'w-full']) }}>
    <label for="search-{{ $name }}" class="sr-only">{{ $label }}</label>
    <div class="flex items-center gap-2 rounded-xl border p-1.5 transition-colors {{ $dark ? 'border-white/20 bg-white/10 focus-within:border-teal-400 focus-within:bg-navy-900/90' : 'border-border bg-surface focus-within:border-teal-600' }}">
        <div class="flex flex-1 items-center gap-2.5 pl-3">
            <x-ui.icon name="search" class="h-4.5 w-4.5 shrink-0 {{ $dark ? 'text-cyan-300' : 'text-slate-600' }}" />
            <input
                id="search-{{ $name }}"
                type="search"
                name="{{ $name }}"
                value="{{ $value }}"
                placeholder="{{ $placeholder }}"
                class="w-full bg-transparent py-2 text-sm focus:outline-none {{ $dark ? 'text-white placeholder:text-slate-300' : 'text-ink placeholder:text-slate-600' }}"
            >
        </div>
        <button
            type="submit"
            class="shrink-0 rounded-[9px] bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-teal-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-400 cursor-pointer"
        >
            {{ $buttonLabel }}
        </button>
    </div>
</form>
