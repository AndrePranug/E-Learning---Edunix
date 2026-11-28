@props([
    'title' => 'Dashboard Pembeli — Learnix',
    'heading' => 'Ringkasan Belajar',
])

@php
    $navItems = [
        ['label' => 'Ringkasan', 'icon' => 'layout-dashboard', 'href' => '#', 'active' => true],
        ['label' => 'Kelas Saya', 'icon' => 'book-open', 'href' => '#'],
        ['label' => 'Produk Digital', 'icon' => 'folder-archive', 'href' => '#'],
        ['label' => 'Riwayat Kuis', 'icon' => 'award', 'href' => '#'],
        ['label' => 'Transaksi', 'icon' => 'wallet', 'href' => '#'],
        ['label' => 'Profil & Akun', 'icon' => 'user', 'href' => '#'],
    ];
@endphp

<x-layouts.dashboard :title="$title" roleLabel="Pembeli" :navItems="$navItems" :heading="$heading">
    {{ $slot }}
</x-layouts.dashboard>
