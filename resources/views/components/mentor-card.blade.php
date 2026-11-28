@props([
    'mentor',
])

<article class="flex flex-col justify-between rounded-2xl border border-border bg-surface p-6">
    <div>
        <div class="flex items-center gap-3.5">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-navy-900 text-sm font-bold text-teal-400">
                {{ $mentor['initials'] }}
            </div>
            <div>
                <h3 class="text-base font-bold text-ink">
                    <a href="{{ route('mentors.show', $mentor['slug']) }}" class="hover:text-teal-700 transition-colors">
                        {{ $mentor['name'] }}
                    </a>
                </h3>
                <p class="text-xs font-medium text-teal-700">{{ $mentor['expertise'] }}</p>
            </div>
        </div>

        <p class="mt-4 text-sm leading-relaxed text-slate-600">
            {{ $mentor['bio'] }}
        </p>
    </div>

    <div class="mt-5 flex items-center justify-between border-t border-border pt-4 text-xs">
        <span class="text-slate-600">{{ $mentor['courses_count'] }} kelas tersedia</span>
        <a href="{{ route('mentors.show', $mentor['slug']) }}" class="font-semibold text-navy-900 hover:text-teal-700">
            Lihat profil
        </a>
    </div>
</article>
