@props([
    'course',
])

@php
    $hasDiscount = ! empty($course['discount_price']) && $course['discount_price'] < $course['price'];
    $finalPrice = $hasDiscount ? $course['discount_price'] : $course['price'];
@endphp

<article class="flex flex-col overflow-hidden rounded-2xl border border-border bg-surface">
    <a href="{{ route('courses.show', $course['slug']) }}" class="block aspect-[16/10] w-full overflow-hidden bg-navy-900">
        <img
            src="{{ asset($course['image']) }}"
            alt="{{ $course['image_alt'] }}"
            loading="lazy"
            class="h-full w-full object-cover transition-transform duration-300 hover:scale-[1.02]"
        >
    </a>

    <div class="flex flex-1 flex-col justify-between p-5">
        <div>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <x-ui.badge tone="teal">{{ $course['category'] }}</x-ui.badge>
                @if (! empty($course['rating']))
                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-ink">
                        <x-ui.icon name="star" class="h-3.5 w-3.5 fill-amber-500 text-amber-500" />
                        {{ number_format($course['rating'], 1) }}
                    </span>
                @endif
            </div>

            <h3 class="mt-3 text-base font-bold leading-snug text-ink">
                <a href="{{ route('courses.show', $course['slug']) }}" class="hover:text-teal-700 transition-colors">
                    {{ $course['title'] }}
                </a>
            </h3>

            <p class="mt-1.5 text-sm text-slate-600">
                Oleh <a href="{{ route('mentors.show', $course['mentor_slug']) }}" class="font-medium text-ink hover:text-teal-700">{{ $course['mentor'] }}</a>
            </p>
        </div>

        <div class="mt-4">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 border-t border-border pt-3.5 text-xs text-slate-600">
                <span class="inline-flex items-center gap-1">
                    <x-ui.icon name="layers" class="h-3.5 w-3.5" />
                    {{ $course['level'] }}
                </span>
                <span class="inline-flex items-center gap-1">
                    <x-ui.icon name="book-open" class="h-3.5 w-3.5" />
                    {{ $course['lessons_count'] }} materi
                </span>
                <span class="inline-flex items-center gap-1">
                    <x-ui.icon name="clock" class="h-3.5 w-3.5" />
                    {{ $course['duration'] }}
                </span>
            </div>

            <div class="mt-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-base font-bold text-ink">
                        Rp {{ number_format($finalPrice, 0, ',', '.') }}
                    </p>
                    @if ($hasDiscount)
                        <p class="text-xs text-slate-600 line-through">
                            Rp {{ number_format($course['price'], 0, ',', '.') }}
                        </p>
                    @endif
                </div>

                <x-ui.button :href="route('courses.show', $course['slug'])" variant="outline" size="sm">
                    Lihat Kelas
                </x-ui.button>
            </div>
        </div>
    </div>
</article>
