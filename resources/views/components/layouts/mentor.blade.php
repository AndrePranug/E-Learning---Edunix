@props([
    'title' => 'Dashboard Mentor — Learnix',
    'heading' => 'Ringkasan Mentor',
])

@php
    $navItems = [
        ['label' => 'Ringkasan', 'icon' => 'layout-dashboard', 'href' => '#', 'active' => true],
        ['label' => 'Kelas Saya', 'icon' => 'book-open', 'href' => '#'],
        ['label' => 'Produk Digital', 'icon' => 'folder-archive', 'href' => '#'],
        ['label' => 'Peserta', 'icon' => 'users', 'href' => '#'],
        ['label' => 'Pendapatan', 'icon' => 'wallet', 'href' => '#'],
        ['label' => 'Payout', 'icon' => 'download', 'href' => '#'],
        ['label' => 'Profil Mentor', 'icon' => 'user', 'href' => '#'],
    ];
@endphp

<x-layouts.dashboard :title="$title" roleLabel="Mentor" :navItems="$navItems" :heading="$heading">
    {{ $slot }}
</x-layouts.dashboard>
