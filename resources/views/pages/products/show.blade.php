@php
    $hasDiscount = ! empty($product['discount_price']) && $product['discount_price'] < $product['price'];
    $finalPrice = $hasDiscount ? $product['discount_price'] : $product['price'];
@endphp

<x-layouts.public
    :title="$product['title'] . ' — Learnix'"
    :description="$product['description']"
    :headerDark="false"
>
    <div x-data="{ purchaseNotice: false }">
        <section class="bg-warm py-10 sm:py-14">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-600">
                    <a href="{{ route('home') }}" class="hover:text-ink">Home</a>
                    <x-ui.icon name="chevron-right" class="h-3.5 w-3.5" />
                    <a href="{{ route('products.index') }}" class="hover:text-ink">Produk Digital</a>
                    <x-ui.icon name="chevron-right" class="h-3.5 w-3.5" />
                    <span class="font-medium text-ink">{{ $product['title'] }}</span>
                </nav>

                <div class="mt-6 grid gap-8 lg:grid-cols-12 lg:items-start">
                    {{-- Left: Preview & Contents --}}
                    <div class="space-y-8 lg:col-span-7">
                        <div class="overflow-hidden rounded-2xl border border-border bg-navy-900">
                            <div class="aspect-[16/10] w-full overflow-hidden">
                                <img
                                    src="{{ asset($product['image']) }}"
                                    alt="{{ $product['image_alt'] }}"
                                    class="h-full w-full object-cover"
                                >
                            </div>
                        </div>

                        <div class="rounded-2xl border border-border bg-surface p-6 sm:p-8">
                            <h2 class="text-xl font-bold text-ink">Deskripsi Produk</h2>
                            <p class="mt-3 text-base leading-relaxed text-slate-600">
                                {{ $product['description'] }}
                            </p>

                            <h3 class="mt-8 text-lg font-bold text-ink">
                                {{ $product['is_bundle'] ? 'Isi Paket Bundle' : 'Yang Termasuk dalam File' }}
                            </h3>
                            <ul class="mt-3 space-y-2.5">
                                @foreach ($product['contents'] as $item)
                                    <li class="flex items-start gap-2.5 text-sm text-slate-600">
                                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-teal-600/10 text-teal-700">
                                            <x-ui.icon name="check" class="h-3.5 w-3.5" />
                                        </span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    {{-- Right: Purchase Summary --}}
                    <aside class="lg:col-span-5 lg:sticky lg:top-24">
                        <div class="rounded-2xl border border-border bg-surface p-6 sm:p-8">
                            <div class="flex items-center gap-2">
                                <x-ui.badge :tone="$product['is_bundle'] ? 'navy' : 'teal'">
                                    {{ $product['is_bundle'] ? 'Bundle File' : $product['type'] }}
                                </x-ui.badge>
                                <x-ui.badge tone="neutral">Data Demo</x-ui.badge>
                            </div>

                            <h1 class="mt-4 text-2xl font-bold tracking-tight text-ink">
                                {{ $product['title'] }}
                            </h1>

                            <p class="mt-2 text-sm text-slate-600">
                                Dibuat oleh
                                <a href="{{ route('mentors.show', $product['creator_slug']) }}" class="font-semibold text-ink hover:text-teal-700">
                                    {{ $product['creator'] }}
                                </a>
                            </p>

                            <div class="mt-6 border-y border-border py-4">
                                <div class="flex items-baseline gap-2.5">
                                    <p class="text-2xl font-extrabold text-ink">
                                        Rp {{ number_format($finalPrice, 0, ',', '.') }}
                                    </p>
                                    @if ($hasDiscount)
                                        <p class="text-sm text-slate-600 line-through">
                                            Rp {{ number_format($product['price'], 0, ',', '.') }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <dl class="mt-4 space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <dt class="text-slate-600">Format File</dt>
                                    <dd class="font-semibold text-ink">{{ $product['format'] }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-slate-600">Estimasi Ukuran</dt>
                                    <dd class="font-semibold text-ink">{{ $product['file_size'] }}</dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt class="text-slate-600">Pengiriman</dt>
                                    <dd class="font-semibold text-ink">Unduhan terproteksi di akun</dd>
                                </div>
                            </dl>

                            <div class="mt-6 space-y-2.5">
                                <x-ui.button
                                    type="button"
                                    @click="purchaseNotice = !purchaseNotice"
                                    variant="primary"
                                    size="lg"
                                    class="w-full"
                                >
                                    <x-ui.icon name="download" class="h-4.5 w-4.5" />
                                    Beli Produk Digital
                                </x-ui.button>
                                <x-ui.button :href="route('login')" variant="outline" class="w-full">
                                    Masuk untuk Cek Hak Unduh
                                </x-ui.button>
                            </div>

                            <div x-show="purchaseNotice" x-cloak class="mt-4">
                                <x-ui.alert tone="warning" title="Mode Antarmuka (UI-First)">
                                    Tautan unduhan aktif setelah pembelian terkonfirmasi di fase integrasi backend.
                                </x-ui.alert>
                            </div>
                        </div>
                    </aside>
                </div>

                @if (count($relatedProducts) > 0)
                    <div class="mt-16 border-t border-border pt-12">
                        <x-section-heading title="Produk Digital Lainnya" />
                        <div class="mt-7 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($relatedProducts as $related)
                                <x-product-card :product="$related" />
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-layouts.public>
