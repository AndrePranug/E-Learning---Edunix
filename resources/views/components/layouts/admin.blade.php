@props([
    'title' => 'Admin Panel — Learnix',
    'heading' => 'Ringkasan Platform',
])

@php
    $navItems = [
        ['label' => 'Overview', 'icon' => 'layout-dashboard', 'href' => '#', 'active' => true],
        ['label' => 'Pengguna & Mentor', 'icon' => 'users', 'href' => '#'],
        ['label' => 'Moderasi Kelas', 'icon' => 'shield-check', 'href' => '#'],
        ['label' => 'Produk Digital', 'icon' => 'folder-archive', 'href' => '#'],
        ['label' => 'Order & Refund', 'icon' => 'file-text', 'href' => '#'],
        ['label' => 'Komisi & Payout', 'icon' => 'wallet', 'href' => '#'],
    ];
@endphp

<x-layouts.dashboard :title="$title" roleLabel="Admin" :navItems="$navItems" :heading="$heading">
    {{ $slot }}
</x-layouts.dashboard>
