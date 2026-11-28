@props([
    'title' => 'Learnix — Platform E-Learning & Produk Digital',
    'description' => 'Belajar keterampilan praktis bersama mentor berpengalaman melalui kelas online, produk digital, dan kuis gratis.',
    'headerDark' => true,
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description }}">
    <title>{{ $title }}</title>

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-warm text-ink antialiased flex flex-col">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-teal-600 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white"
    >
        Lewati ke konten utama
    </a>

    <x-public.header :dark="$headerDark" />

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <x-public.footer />
</body>
</html>
