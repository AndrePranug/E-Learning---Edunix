@props([
    'title' => 'Admin Panel — Learnix',
    'heading' => 'Ringkasan Platform',
])

@php
    $navItems = [
        ['label' => 'Overview', 'icon' => 'layout-dashboard', 'href' => route('admin.overview'), 'active' => request()->routeIs('admin.overview')],
        ['label' => 'Pengguna & Mentor', 'icon' => 'users', 'href' => route('admin.users'), 'active' => request()->routeIs('admin.users')],
        ['label' => 'Moderasi Konten', 'icon' => 'shield-check', 'href' => route('admin.moderation'), 'active' => request()->routeIs('admin.moderation')],
        ['label' => 'Order & Refund', 'icon' => 'file-text', 'href' => route('admin.orders'), 'active' => request()->routeIs('admin.orders')],
        ['label' => 'Pengaturan Komisi', 'icon' => 'wallet', 'href' => route('admin.commissions'), 'active' => request()->routeIs('admin.commissions')],
        ['label' => 'Payout Mentor', 'icon' => 'download', 'href' => route('admin.payouts'), 'active' => request()->routeIs('admin.payouts')],
        ['label' => 'Kategori, Kuis & CMS', 'icon' => 'layers', 'href' => route('admin.content'), 'active' => request()->routeIs('admin.content')],
        ['label' => 'Laporan', 'icon' => 'file-text', 'href' => route('admin.reports'), 'active' => request()->routeIs('admin.reports')],
        ['label' => 'Audit Log', 'icon' => 'info', 'href' => route('admin.audit-logs'), 'active' => request()->routeIs('admin.audit-logs')],
    ];
@endphp

<x-layouts.dashboard :title="$title" roleLabel="Admin" :navItems="$navItems" :heading="$heading">
    {{ $slot }}
</x-layouts.dashboard>
