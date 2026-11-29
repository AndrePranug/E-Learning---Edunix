<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Seed the default roles and permissions.
     */
    public function run(): void
    {
        $roles = [];

        foreach (RoleName::cases() as $roleCase) {
            $roles[$roleCase->value] = Role::query()->firstOrCreate(
                ['name' => $roleCase->value],
                [
                    'label' => $roleCase->label(),
                    'description' => match ($roleCase) {
                        RoleName::Admin => 'Pengelola penuh marketplace, moderasi, komisi, payout, dan CMS.',
                        RoleName::Mentor => 'Pembuat kelas, kuis, produk digital, dan penerima pendapatan.',
                        RoleName::Buyer => 'Pembeli dan peserta kelas serta produk digital.',
                    },
                ],
            );
        }

        $permissionsByRole = [
            RoleName::Admin->value => [
                ['name' => 'users.manage', 'label' => 'Kelola Pengguna', 'group' => 'identity'],
                ['name' => 'mentors.manage', 'label' => 'Kelola & Moderasi Mentor', 'group' => 'identity'],
                ['name' => 'courses.moderate', 'label' => 'Moderasi Kelas', 'group' => 'catalog'],
                ['name' => 'products.moderate', 'label' => 'Moderasi Produk Digital', 'group' => 'catalog'],
                ['name' => 'quizzes.manage', 'label' => 'Kelola Kuis', 'group' => 'learning'],
                ['name' => 'orders.manage', 'label' => 'Kelola Pesanan & Refund', 'group' => 'commerce'],
                ['name' => 'commissions.manage', 'label' => 'Kelola Aturan Komisi', 'group' => 'finance'],
                ['name' => 'payouts.manage', 'label' => 'Kelola Payout Mentor', 'group' => 'finance'],
                ['name' => 'cms.manage', 'label' => 'Kelola Konten & CMS', 'group' => 'platform'],
                ['name' => 'reports.view', 'label' => 'Lihat Laporan Platform', 'group' => 'platform'],
                ['name' => 'audit_logs.view', 'label' => 'Lihat Audit Log', 'group' => 'platform'],
            ],
            RoleName::Mentor->value => [
                ['name' => 'courses.create', 'label' => 'Buat & Kelola Kelas Sendiri', 'group' => 'catalog'],
                ['name' => 'products.create', 'label' => 'Buat & Kelola Produk Digital Sendiri', 'group' => 'catalog'],
                ['name' => 'quizzes.create', 'label' => 'Buat & Kelola Kuis Kelas', 'group' => 'learning'],
                ['name' => 'earnings.view', 'label' => 'Lihat Pendapatan Mentor', 'group' => 'finance'],
                ['name' => 'payouts.request', 'label' => 'Ajukan Payout', 'group' => 'finance'],
            ],
            RoleName::Buyer->value => [
                ['name' => 'courses.learn', 'label' => 'Akses Kelas yang Dibeli', 'group' => 'learning'],
                ['name' => 'products.download', 'label' => 'Unduh Produk Digital yang Dibeli', 'group' => 'catalog'],
                ['name' => 'orders.view_own', 'label' => 'Lihat Riwayat Transaksi Sendiri', 'group' => 'commerce'],
            ],
        ];

        foreach ($permissionsByRole as $roleName => $items) {
            $permissionIds = [];

            foreach ($items as $item) {
                $permission = Permission::query()->firstOrCreate(
                    ['name' => $item['name']],
                    [
                        'label' => $item['label'],
                        'group' => $item['group'],
                    ],
                );
                $permissionIds[] = $permission->id;
            }

            $roles[$roleName]->permissions()->syncWithoutDetaching($permissionIds);
        }
    }
}
