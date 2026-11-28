@props([
    'product',
])

@php
    $hasDiscount = ! empty($product['discount_price']) && $product['discount_price'] < $product['price'];
    $finalPrice = $hasDiscount ? $product['discount_price'] : $product['price'];
@endphp

<article class="flex flex-col overflow-hidden rounded-2xl border border-border bg-surface">
    <a href="{{ route('products.show', $product['slug']) }}" class="block aspect-[16/10] w-full overflow-hidden bg-navy-900">
        <img
            src="{{ asset($product['image']) }}"
            alt="{{ $product['image_alt'] }}"
            loading="lazy"
            class="h-full w-full object-cover"
        >
    </a>

    <div class="flex flex-1 flex-col justify-between p-5">
        <div>
            <div class="flex items-center justify-between gap-2">
                <x-ui.badge :tone="$product['is_bundle'] ? 'navy' : 'neutral'">
                    {{ $product['is_bundle'] ? 'Bundle File' : $product['type'] }}
                </x-ui.badge>
                <span class="text-xs text-slate-600">{{ $product['format'] }}</span>
            </div>

            <h3 class="mt-3 text-base font-bold leading-snug text-ink">
                <a href="{{ route('products.show', $product['slug']) }}" class="hover:text-teal-700 transition-colors">
                    {{ $product['title'] }}
                </a>
            </h3>

            <p class="mt-1.5 text-sm text-slate-600">
                Kreator: <span class="font-medium text-ink">{{ $product['creator'] }}</span>
            </p>
        </div>

        <div class="mt-4 flex items-center justify-between gap-3 border-t border-border pt-4">
            <div>
                <p class="text-base font-bold text-ink">
                    Rp {{ number_format($finalPrice, 0, ',', '.') }}
                </p>
                @if ($hasDiscount)
                    <p class="text-xs text-slate-600 line-through">
                        Rp {{ number_format($product['price'], 0, ',', '.') }}
                    </p>
                @endif
            </div>

            <x-ui.button :href="route('products.show', $product['slug'])" variant="outline" size="sm">
                Detail Produk
            </x-ui.button>
        </div>
    </div>
</article>
