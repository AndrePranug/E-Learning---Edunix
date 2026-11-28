<?php

namespace App\Support;

/**
 * Centralized demo dataset for Mentor Dashboard (UI-first Phase 6).
 * Financial numbers and balances are strictly demo placeholders.
 */
final class DemoMentorData
{
    public static function profile(): array
    {
        return [
            'name' => 'Raka Pratama',
            'email' => 'raka.mentor@learnix.test',
            'expertise' => 'Principal Backend Engineer',
            'bio' => 'Membantu developer membangun aplikasi Laravel yang terstruktur, aman, dan mudah dirawat jangka panjang.',
            'website' => 'https://learnix.test/mentor/raka-pratama',
        ];
    }

    public static function balances(): array
    {
        return [
            'gross_sales' => 4235000,
            'platform_commission' => 635250,
            'net_earnings' => 3599750,
            'pending_balance' => 423300,
            'available_balance' => 1176450,
            'paid_balance' => 2000000,
            'default_commission_rate' => 15,
        ];
    }

    public static function courses(): array
    {
        return [
            [
                'slug' => 'laravel-13-monolith-untuk-marketplace',
                'title' => 'Laravel 13 Monolith: Dari Fondasi hingga Arsitektur Marketplace',
                'category' => 'Pengembangan Web & Backend',
                'level' => 'Menengah',
                'price' => 249000,
                'lessons_count' => 38,
                'learners_count' => 12,
                'status' => 'Published',
                'tone' => 'success',
                'updated_at' => '18 Nov 2026 (Demo)',
            ],
            [
                'slug' => 'tailwind-css-blade-component-patterns',
                'title' => 'Pola Komponen Blade & Tailwind CSS yang Terukur',
                'category' => 'Pengembangan Web & Backend',
                'level' => 'Menengah',
                'price' => 229000,
                'lessons_count' => 22,
                'learners_count' => 7,
                'status' => 'Pending Review',
                'tone' => 'warning',
                'updated_at' => '24 Nov 2026 (Demo)',
            ],
            [
                'slug' => 'pengujian-otomatis-laravel-phpunit',
                'title' => 'Pengujian Otomatis Aplikasi Laravel dengan PHPUnit',
                'category' => 'Pengembangan Web & Backend',
                'level' => 'Lanjutan',
                'price' => 279000,
                'lessons_count' => 14,
                'learners_count' => 0,
                'status' => 'Draft',
                'tone' => 'neutral',
                'updated_at' => '27 Nov 2026 (Demo)',
            ],
        ];
    }

    public static function products(): array
    {
        return [
            [
                'slug' => 'panduan-arsitektur-laravel-monolith',
                'title' => 'Ebook Praktis: Checklist Keamanan & Performa Laravel',
                'type' => 'Ebook',
                'format' => 'PDF (112 Halaman)',
                'price' => 95000,
                'sales_count' => 18,
                'status' => 'Published',
                'tone' => 'success',
            ],
            [
                'slug' => 'starter-kit-form-request-policy',
                'title' => 'Bundle Template Form Request & Policy Laravel',
                'type' => 'Bundle',
                'format' => 'ZIP (8 File)',
                'price' => 120000,
                'sales_count' => 0,
                'status' => 'Draft',
                'tone' => 'neutral',
            ],
        ];
    }

    public static function learners(): array
    {
        return [
            [
                'name' => 'Bagus Santoso',
                'course' => 'Laravel 13 Monolith: Dari Fondasi hingga Arsitektur Marketplace',
                'enrolled_at' => '08 Nov 2026',
                'progress' => 62,
            ],
            [
                'name' => 'Dewi Anggraini',
                'course' => 'Laravel 13 Monolith: Dari Fondasi hingga Arsitektur Marketplace',
                'enrolled_at' => '11 Nov 2026',
                'progress' => 88,
            ],
            [
                'name' => 'Fajar Nugroho',
                'course' => 'Laravel 13 Monolith: Dari Fondasi hingga Arsitektur Marketplace',
                'enrolled_at' => '19 Nov 2026',
                'progress' => 25,
            ],
        ];
    }

    public static function ledger(): array
    {
        return [
            [
                'date' => '22 Nov 2026',
                'order_number' => 'ORD-DEMO-20261122',
                'item' => 'Laravel 13 Monolith: Dari Fondasi hingga Arsitektur Marketplace',
                'gross' => 249000,
                'commission_rate' => 15,
                'commission_amount' => 37350,
                'net' => 211650,
                'balance_state' => 'Pending (Masa Tunggu)',
                'tone' => 'warning',
            ],
            [
                'date' => '18 Nov 2026',
                'order_number' => 'ORD-DEMO-20261118',
                'item' => 'Laravel 13 Monolith: Dari Fondasi hingga Arsitektur Marketplace',
                'gross' => 249000,
                'commission_rate' => 15,
                'commission_amount' => 37350,
                'net' => 211650,
                'balance_state' => 'Tersedia',
                'tone' => 'success',
            ],
            [
                'date' => '10 Nov 2026',
                'order_number' => 'ORD-DEMO-20261110',
                'item' => 'Ebook Praktis: Checklist Keamanan & Performa Laravel',
                'gross' => 95000,
                'commission_rate' => 15,
                'commission_amount' => 14250,
                'net' => 80750,
                'balance_state' => 'Tersedia',
                'tone' => 'success',
            ],
        ];
    }

    public static function payouts(): array
    {
        return [
            [
                'reference' => 'PO-DEMO-20261105',
                'date' => '05 Nov 2026',
                'destination' => 'Bank BCA •••• 4821 (Contoh)',
                'amount' => 2000000,
                'status' => 'Dibayarkan',
                'tone' => 'success',
            ],
            [
                'reference' => 'PO-DEMO-20261125',
                'date' => '25 Nov 2026',
                'destination' => 'Bank BCA •••• 4821 (Contoh)',
                'amount' => 450000,
                'status' => 'Menunggu Verifikasi Admin',
                'tone' => 'warning',
            ],
        ];
    }
}
