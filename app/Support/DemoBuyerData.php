<?php

namespace App\Support;

/**
 * Centralized demo dataset for Buyer Dashboard (UI-first Phase 5).
 * Clearly separated from backend enrollment, order, and progress logic.
 */
final class DemoBuyerData
{
    public static function profile(): array
    {
        return [
            'name' => 'Bagus Santoso',
            'email' => 'bagus.demo@learnix.test',
            'initials' => 'BS',
            'role_label' => 'Pembeli (Akun Demo)',
        ];
    }

    public static function enrolledCourses(): array
    {
        return [
            [
                'slug' => 'laravel-13-monolith-untuk-marketplace',
                'title' => 'Laravel 13 Monolith: Dari Fondasi hingga Arsitektur Marketplace',
                'mentor' => 'Raka Pratama',
                'progress' => 62,
                'completed_lessons' => 5,
                'total_lessons' => 8,
                'last_lesson' => 'Membuat Policy dan Gate untuk multi-role',
                'access_status' => 'Aktif (Seumur Hidup)',
                'image' => 'images/course-dev.jpg',
                'sections' => [
                    [
                        'title' => 'Bagian 1: Fondasi Proyek & Struktur Aplikasi',
                        'lessons' => [
                            ['id' => 1, 'title' => 'Mengatur struktur folder dan konfigurasi environment', 'type' => 'Video', 'duration' => '14m', 'completed' => true, 'summary' => 'Membahas struktur direktori Laravel 13, pemisahan konfigurasi environment, serta praktik penamaan route.'],
                            ['id' => 2, 'title' => 'Pola Routing dan Controller yang ramping', 'type' => 'Video', 'duration' => '18m', 'completed' => true, 'summary' => 'Menjaga controller tetap tipis dan memindahkan logika kompleks ke Action atau Service class.'],
                            ['id' => 3, 'title' => 'Checklist standar kode proyek Laravel', 'type' => 'Teks', 'duration' => '8m', 'completed' => true, 'summary' => 'Daftar periksa konvensi penamaan, type hints PHP 8.4, dan penggunaan Blade components.'],
                        ],
                    ],
                    [
                        'title' => 'Bagian 2: Otorisasi, Role & Keamanan Data',
                        'lessons' => [
                            ['id' => 4, 'title' => 'Membuat Policy dan Gate untuk multi-role', 'type' => 'Video', 'duration' => '22m', 'completed' => false, 'summary' => 'Implementasi Policy untuk memisahkan hak akses Pembeli, Mentor, dan Admin di sisi server.'],
                            ['id' => 5, 'title' => 'Validasi input dengan Form Request', 'type' => 'Video', 'duration' => '16m', 'completed' => false, 'summary' => 'Memusatkan aturan validasi dan pesan error yang jelas menggunakan Laravel Form Request.'],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'design-system-dan-tipografi-aplikasi',
                'title' => 'Design System & Tipografi Antarmuka untuk Produk Digital',
                'mentor' => 'Nadia Kusuma',
                'progress' => 100,
                'completed_lessons' => 4,
                'total_lessons' => 4,
                'last_lesson' => 'Menyerahkan spesifikasi desain ke tim developer',
                'access_status' => 'Selesai',
                'image' => 'images/course-design.svg',
                'sections' => [
                    [
                        'title' => 'Bagian 1: Warna, Kontras & Tipografi',
                        'lessons' => [
                            ['id' => 1, 'title' => 'Memilih palet warna fungsional vs dekoratif', 'type' => 'Video', 'duration' => '15m', 'completed' => true, 'summary' => 'Menetapkan warna utama, warna permukaan netral, dan warna status aksesibel.'],
                            ['id' => 2, 'title' => 'Skala ukuran huruf dan panjang baris ideal', 'type' => 'Teks', 'duration' => '10m', 'completed' => true, 'summary' => 'Panduan keterbacaan paragraf dan hierarki judul di layar kecil maupun lebar.'],
                        ],
                    ],
                ],
            ],
        ];
    }

    public static function purchasedProducts(): array
    {
        return [
            [
                'slug' => 'template-keuangan-freelancer-2026',
                'title' => 'Workbook Keuangan & Arus Kas Kreator Digital',
                'type' => 'Spreadsheet',
                'creator' => 'Dimas Wijaya',
                'format' => 'XLSX + Panduan PDF',
                'file_size' => '4.2 MB',
                'purchased_at' => '14 Nov 2026 (Demo)',
                'status' => 'Tersedia',
            ],
            [
                'slug' => 'panduan-arsitektur-laravel-monolith',
                'title' => 'Ebook Praktis: Checklist Keamanan & Performa Laravel',
                'type' => 'Ebook',
                'creator' => 'Raka Pratama',
                'format' => 'PDF (112 Halaman)',
                'file_size' => '6.8 MB',
                'purchased_at' => '02 Nov 2026 (Demo)',
                'status' => 'Tersedia',
            ],
        ];
    }

    public static function quizHistory(): array
    {
        return [
            [
                'quiz_title' => 'Dasar Arsitektur Web & HTTP',
                'category' => 'Pengembangan Web',
                'date' => '20 Nov 2026 (Demo)',
                'score' => 100,
                'correct' => 4,
                'total' => 4,
                'passed' => true,
            ],
            [
                'quiz_title' => 'Fundamental Hirarki Visual & Kontras UI',
                'category' => 'Desain Produk',
                'date' => '12 Nov 2026 (Demo)',
                'score' => 67,
                'correct' => 2,
                'total' => 3,
                'passed' => false,
            ],
        ];
    }

    public static function transactions(): array
    {
        return [
            [
                'order_number' => 'ORD-DEMO-20261114',
                'item' => 'Workbook Keuangan & Arus Kas Kreator Digital',
                'type' => 'Produk Digital',
                'date' => '14 Nov 2026',
                'amount' => 69000,
                'status' => 'Lunas',
                'tone' => 'success',
                'method' => 'Virtual Account (Demo)',
            ],
            [
                'order_number' => 'ORD-DEMO-20261108',
                'item' => 'Laravel 13 Monolith: Dari Fondasi hingga Arsitektur Marketplace',
                'type' => 'Kelas Online',
                'date' => '08 Nov 2026',
                'amount' => 249000,
                'status' => 'Lunas',
                'tone' => 'success',
                'method' => 'QRIS (Demo)',
            ],
            [
                'order_number' => 'ORD-DEMO-20261101',
                'item' => 'SQL Praktis & Pemodelan Data untuk Analis Bisnis',
                'type' => 'Kelas Online',
                'date' => '01 Nov 2026',
                'amount' => 199000,
                'status' => 'Menunggu Pembayaran',
                'tone' => 'warning',
                'method' => 'Virtual Account (Demo)',
            ],
        ];
    }
}
