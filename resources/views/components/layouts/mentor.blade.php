@props([
    'title' => 'Dashboard Mentor — Learnix',
    'heading' => 'Ringkasan Mentor',
])

@php
    $navItems = [
        ['label' => 'Ringkasan', 'icon' => 'layout-dashboard', 'href' => route('mentor.overview'), 'active' => request()->routeIs('mentor.overview')],
        ['label' => 'Kelas Saya', 'icon' => 'book-open', 'href' => route('mentor.courses'), 'active' => request()->routeIs('mentor.courses')],
        ['label' => 'Buat Kelas', 'icon' => 'layers', 'href' => route('mentor.course-builder'), 'active' => request()->routeIs('mentor.course-builder')],
        ['label' => 'Quiz Builder', 'icon' => 'help-circle', 'href' => route('mentor.quizzes'), 'active' => request()->routeIs('mentor.quizzes')],
        ['label' => 'Produk Digital', 'icon' => 'folder-archive', 'href' => route('mentor.products'), 'active' => request()->routeIs('mentor.products')],
        ['label' => 'Peserta', 'icon' => 'users', 'href' => route('mentor.learners'), 'active' => request()->routeIs('mentor.learners')],
        ['label' => 'Pendapatan', 'icon' => 'wallet', 'href' => route('mentor.earnings'), 'active' => request()->routeIs('mentor.earnings')],
        ['label' => 'Payout', 'icon' => 'download', 'href' => route('mentor.payouts'), 'active' => request()->routeIs('mentor.payouts')],
        ['label' => 'Profil Mentor', 'icon' => 'user', 'href' => route('mentor.profile'), 'active' => request()->routeIs('mentor.profile')],
    ];
@endphp

<x-layouts.dashboard :title="$title" roleLabel="Mentor" :navItems="$navItems" :heading="$heading">
    {{ $slot }}
</x-layouts.dashboard>
