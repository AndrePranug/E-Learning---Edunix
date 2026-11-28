<?php

namespace App\Support;

/**
 * Centralized demo dataset for Admin Dashboard (UI-first Phase 7).
 * All operational metrics, moderation queues, commissions, and payouts
 * are strictly demo placeholders.
 */
final class DemoAdminData
{
    public static function metrics(): array
    {
        return [
            'total_users' => 148,
            'total_mentors' => 12,
            'pending_moderation' => 3,
            'pending_payouts' => 2,
            'gross_sales_demo' => 18450000,
            'platform_revenue_demo' => 2767500,
        ];
    }

    public static function users(): array
    {
        return [
            [
                'name' => 'Bagus Santoso',
                'email' => 'bagus.demo@learnix.test',
                'role' => 'Pembeli',
                'status' => 'Aktif',
                'tone' => 'success',
                'joined_at' => '02 Nov 2026',
            ],
            [
                'name' => 'Raka Pratama',
                'email' => 'raka.mentor@learnix.test',
                'role' => 'Mentor',
                'status' => 'Aktif',
                'tone' => 'success',
                'joined_at' => '15 Okt 2026',
            ],
            [
                'name' => 'Nadia Kusuma',
                'email' => 'nadia.mentor@learnix.test',
                'role' => 'Mentor',
                'status' => 'Menunggu Persetujuan',
                'tone' => 'warning',
                'joined_at' => '25 Nov 2026',
            ],
            [
                'name' => 'Akun Uji Nonaktif',
                'email' => 'uji.nonaktif@learnix.test',
                'role' => 'Pembeli',
                'status' => 'Suspended',
                'tone' => 'error',
                'joined_at' => '10 Okt 2026',
            ],
        ];
    }

    public static function moderationQueue(): array
    {
        return [
            [
                'type' => 'Kelas',
                'title' => 'Pola Komponen Blade & Tailwind CSS yang Terukur',
                'mentor' => 'Raka Pratama',
                'price' => 229000,
                'submitted_at' => '24 Nov 2026',
                'status' => 'Pending Review',
                'tone' => 'warning',
            ],
            [
                'type' => 'Produk Digital',
                'title' => 'Bundle Template Form Request & Policy Laravel',
                'mentor' => 'Raka Pratama',
                'price' => 120000,
                'submitted_at' => '26 Nov 2026',
                'status' => 'Pending Review',
                'tone' => 'warning',
            ],
            [
                'type' => 'Kelas',
                'title' => 'Laravel 13 Monolith: Dari Fondasi hingga Arsitektur Marketplace',
                'mentor' => 'Raka Pratama',
                'price' => 249000,
                'submitted_at' => '10 Nov 2026',
                'status' => 'Published',
                'tone' => 'success',
            ],
        ];
    }

    public static function orders(): array
    {
        return [
            [
                'order_number' => 'ORD-DEMO-20261122',
                'buyer' => 'Bagus Santoso',
                'item' => 'Laravel 13 Monolith: Dari Fondasi hingga Arsitektur Marketplace',
                'amount' => 249000,
                'status' => 'Lunas',
                'tone' => 'success',
                'date' => '22 Nov 2026',
            ],
            [
                'order_number' => 'ORD-DEMO-20261114',
                'buyer' => 'Dewi Anggraini',
                'item' => 'Workbook Keuangan & Arus Kas Kreator Digital',
                'amount' => 69000,
                'status' => 'Lunas',
                'tone' => 'success',
                'date' => '14 Nov 2026',
            ],
            [
                'order_number' => 'ORD-DEMO-20261101',
                'buyer' => 'Fajar Nugroho',
                'item' => 'SQL Praktis & Pemodelan Data untuk Analis Bisnis',
                'amount' => 199000,
                'status' => 'Menunggu Pembayaran',
                'tone' => 'warning',
                'date' => '01 Nov 2026',
            ],
        ];
    }

    public static function commissionOverrides(): array
    {
        return [
            [
                'target' => 'Laravel 13 Monolith: Dari Fondasi hingga Arsitektur Marketplace',
                'scope' => 'Per Kelas',
                'mentor' => 'Raka Pratama',
                'rate' => 12,
            ],
            [
                'target' => 'Nadia Kusuma',
                'scope' => 'Per Mentor',
                'mentor' => 'Nadia Kusuma',
                'rate' => 15,
            ],
        ];
    }

    public static function payoutRequests(): array
    {
        return [
            [
                'reference' => 'PO-DEMO-20261125',
                'mentor' => 'Raka Pratama',
                'destination' => 'Bank BCA •••• 4821',
                'amount' => 450000,
                'requested_at' => '25 Nov 2026',
                'status' => 'Menunggu Verifikasi',
                'tone' => 'warning',
            ],
            [
                'reference' => 'PO-DEMO-20261120',
                'mentor' => 'Dimas Wijaya',
                'destination' => 'Bank Mandiri •••• 1904',
                'amount' => 620000,
                'requested_at' => '20 Nov 2026',
                'status' => 'Disetujui (Siap Transfer)',
                'tone' => 'teal',
            ],
            [
                'reference' => 'PO-DEMO-20261105',
                'mentor' => 'Raka Pratama',
                'destination' => 'Bank BCA •••• 4821',
                'amount' => 2000000,
                'requested_at' => '05 Nov 2026',
                'status' => 'Dibayarkan',
                'tone' => 'success',
            ],
        ];
    }

    public static function auditLogs(): array
    {
        return [
            [
                'time' => '28 Nov 2026, 10:15',
                'actor' => 'Admin Demo',
                'action' => 'commission.updated',
                'entity' => 'Platform Default (15%)',
                'detail' => 'Simulasi perubahan aturan komisi untuk transaksi mendatang.',
            ],
            [
                'time' => '25 Nov 2026, 16:40',
                'actor' => 'Admin Demo',
                'action' => 'course.approved',
                'entity' => 'Laravel 13 Monolith',
                'detail' => 'Kelas disetujui dan diterbitkan ke katalog publik (demo).',
            ],
            [
                'time' => '20 Nov 2026, 09:20',
                'actor' => 'Admin Demo',
                'action' => 'payout.approved',
                'entity' => 'PO-DEMO-20261120',
                'detail' => 'Pengajuan payout disetujui untuk proses transfer manual.',
            ],
        ];
    }
}
