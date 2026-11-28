@props([
    'title' => 'Dashboard Pembeli — Learnix',
    'heading' => 'Ringkasan Belajar',
])

@php
    $navItems = [
        ['label' => 'Ringkasan', 'icon' => 'layout-dashboard', 'href' => route('buyer.overview'), 'active' => request()->routeIs('buyer.overview')],
        ['label' => 'Kelas Saya', 'icon' => 'book-open', 'href' => route('buyer.courses'), 'active' => request()->routeIs('buyer.courses') || request()->routeIs('buyer.player')],
        ['label' => 'Produk Digital', 'icon' => 'folder-archive', 'href' => route('buyer.products'), 'active' => request()->routeIs('buyer.products')],
        ['label' => 'Riwayat Kuis', 'icon' => 'award', 'href' => route('buyer.quizzes'), 'active' => request()->routeIs('buyer.quizzes')],
        ['label' => 'Transaksi', 'icon' => 'wallet', 'href' => route('buyer.transactions'), 'active' => request()->routeIs('buyer.transactions')],
        ['label' => 'Profil & Akun', 'icon' => 'user', 'href' => route('buyer.profile'), 'active' => request()->routeIs('buyer.profile')],
    ];
@endphp

<x-layouts.dashboard :title="$title" roleLabel="Pembeli" :navItems="$navItems" :heading="$heading">
    {{ $slot }}
</x-layouts.dashboard>
