@props([
    'category',
])

<a
    href="{{ route('courses.index', ['kategori' => $category['slug']]) }}"
    class="group flex flex-col overflow-hidden rounded-2xl border border-border bg-surface transition-colors hover:border-teal-600/50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-600"
>
    <div class="aspect-[16/10] w-full overflow-hidden bg-navy-900">
        <img
            src="{{ asset($category['image']) }}"
            alt="{{ $category['image_alt'] }}"
            loading="lazy"
            class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
        >
    </div>

    <div class="flex flex-1 flex-col justify-between p-5 sm:p-6">
        <div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-teal-700">
                    {{ $category['course_count'] }} kelas demo
                </span>
                <x-ui.icon name="chevron-right" class="h-4 w-4 text-slate-600 transition-transform group-hover:translate-x-0.5 group-hover:text-teal-700" />
            </div>
            <h3 class="mt-2 text-lg font-bold text-ink group-hover:text-teal-700 transition-colors">
                {{ $category['name'] }}
            </h3>
            <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                {{ $category['description'] }}
            </p>
        </div>
    </div>
</a>
