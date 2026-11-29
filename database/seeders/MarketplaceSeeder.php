<?php

namespace Database\Seeders;

use App\Enums\CourseLevel;
use App\Enums\EnrollmentStatus;
use App\Enums\LedgerEntryType;
use App\Enums\ListingStatus;
use App\Enums\MentorStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\PayoutStatus;
use App\Enums\ProductType;
use App\Enums\QuestionType;
use App\Enums\QuizDifficulty;
use App\Enums\RoleName;
use App\Enums\UserStatus;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\CommissionRule;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\DownloadEntitlement;
use App\Models\Enrollment;
use App\Models\LedgerEntry;
use App\Models\Lesson;
use App\Models\MentorProfile;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PayoutRequest;
use App\Models\Product;
use App\Models\Quiz;
use App\Models\QuizOption;
use App\Models\QuizQuestion;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@edunix.id'],
            [
                'name' => 'Admin Edunix',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => UserStatus::Active,
            ],
        );
        $admin->assignRole(RoleName::Admin);

        $raka = User::query()->firstOrCreate(
            ['email' => 'raka.mentor@edunix.test'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => UserStatus::Active,
            ],
        );
        $raka->assignRole(RoleName::Mentor);
        $raka->assignRole(RoleName::Buyer);

        MentorProfile::query()->firstOrCreate(
            ['user_id' => $raka->id],
            [
                'slug' => 'raka-pratama',
                'display_name' => 'Raka Pratama',
                'headline' => 'Principal Backend Engineer',
                'expertise' => 'Laravel & Arsitektur Sistem',
                'bio' => 'Membantu developer membangun aplikasi Laravel yang terstruktur, aman, dan mudah dirawat jangka panjang.',
                'avatar_path' => 'images/course-dev.jpg',
                'status' => MentorStatus::Approved,
                'approved_at' => now(),
            ],
        );

        $nadia = User::query()->firstOrCreate(
            ['email' => 'nadia.mentor@edunix.test'],
            [
                'name' => 'Nadia Kusuma',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => UserStatus::Active,
            ],
        );
        $nadia->assignRole(RoleName::Mentor);
        $nadia->assignRole(RoleName::Buyer);

        MentorProfile::query()->firstOrCreate(
            ['user_id' => $nadia->id],
            [
                'slug' => 'nadia-kusuma',
                'display_name' => 'Nadia Kusuma',
                'headline' => 'Lead Product Designer',
                'expertise' => 'Design System & UI/UX',
                'bio' => 'Berpengalaman merancang antarmuka produk digital dan sistem desain lintas platform.',
                'avatar_path' => 'images/course-design.svg',
                'status' => MentorStatus::Approved,
                'approved_at' => now(),
            ],
        );

        $bagus = User::query()->firstOrCreate(
            ['email' => 'bagus.demo@edunix.test'],
            [
                'name' => 'Bagus Santoso',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => UserStatus::Active,
            ],
        );
        $bagus->assignRole(RoleName::Buyer);
        UserProfile::query()->firstOrCreate(['user_id' => $bagus->id], ['city' => 'Jakarta']);

        $catWeb = Category::query()->firstOrCreate(
            ['slug' => 'pengembangan-web'],
            [
                'name' => 'Pengembangan Web & Backend',
                'type' => 'course',
                'description' => 'Bangun aplikasi web modern dengan Laravel, arsitektur API, dan praktik database yang rapi.',
                'image_path' => 'images/course-dev.jpg',
                'is_active' => true,
                'sort_order' => 1,
            ],
        );

        $catDesign = Category::query()->firstOrCreate(
            ['slug' => 'desain-produk-uiux'],
            [
                'name' => 'Desain Produk & UI/UX',
                'type' => 'course',
                'description' => 'Pelajari riset pengguna, sistem desain, tipografi antarmuka, hingga prototipe siap produksi.',
                'image_path' => 'images/course-design.svg',
                'is_active' => true,
                'sort_order' => 2,
            ],
        );

        $catData = Category::query()->firstOrCreate(
            ['slug' => 'data-bisnis-digital'],
            [
                'name' => 'Data, Analitik & Produk Digital',
                'type' => 'product',
                'description' => 'Olah data bisnis, susun laporan keuangan, dan rancang produk digital yang siap dipasarkan.',
                'image_path' => 'images/course-data.svg',
                'is_active' => true,
                'sort_order' => 3,
            ],
        );

        $laravelCourse = Course::query()->firstOrCreate(
            ['slug' => 'laravel-13-monolith-untuk-marketplace'],
            [
                'mentor_id' => $raka->id,
                'category_id' => $catWeb->id,
                'title' => 'Laravel 13 Monolith: Dari Fondasi hingga Arsitektur Marketplace',
                'short_description' => 'Pelajari cara merancang aplikasi marketplace multi-role dengan Blade, Eloquent, Policy, dan pemisahan service yang bersih.',
                'description' => 'Kelas komprehensif membangun aplikasi marketplace e-learning menggunakan Laravel 13 monolith.',
                'thumbnail_path' => 'images/course-dev.jpg',
                'level' => CourseLevel::Intermediate,
                'duration_minutes' => 560,
                'learning_outcomes' => [
                    'Menyusun struktur routing, controller, dan Form Request sesuai konvensi Laravel 13.',
                    'Menerapkan Policy dan middleware untuk pemisahan akses Pembeli, Mentor, dan Admin.',
                ],
                'requirements' => ['Memahami dasar PHP 8+ dan konsep OOP.'],
                'target_audience' => ['Backend atau full-stack developer.'],
                'price' => 349000,
                'discount_price' => 249000,
                'status' => ListingStatus::Published,
                'is_featured' => true,
                'published_at' => now()->subDays(10),
            ],
        );

        $section1 = CourseSection::query()->firstOrCreate(
            ['course_id' => $laravelCourse->id, 'title' => 'Bagian 1: Fondasi Proyek & Struktur Aplikasi'],
            ['sort_order' => 1],
        );

        $lesson1 = Lesson::query()->firstOrCreate(
            ['course_id' => $laravelCourse->id, 'slug' => 'mengatur-struktur-folder'],
            [
                'course_section_id' => $section1->id,
                'title' => 'Mengatur struktur folder dan konfigurasi environment',
                'content' => 'Membahas struktur direktori Laravel 13 dan konfigurasi environment.',
                'duration_seconds' => 840,
                'is_preview' => true,
                'sort_order' => 1,
            ],
        );

        Course::query()->firstOrCreate(
            ['slug' => 'sql-praktis-untuk-analitik-bisnis'],
            [
                'mentor_id' => $raka->id,
                'category_id' => $catData->id,
                'title' => 'SQL Praktis untuk Analitik Bisnis & Laporan Keuangan',
                'short_description' => 'Kuasai query agregasi, join, window function, dan penyusunan laporan bisnis berbasis MySQL.',
                'thumbnail_path' => 'images/course-data.svg',
                'level' => CourseLevel::Beginner,
                'duration_minutes' => 320,
                'price' => 249000,
                'discount_price' => 179000,
                'status' => ListingStatus::Published,
                'is_featured' => true,
                'published_at' => now()->subDays(5),
            ],
        );

        Course::query()->firstOrCreate(
            ['slug' => 'design-system-dan-tipografi-aplikasi'],
            [
                'mentor_id' => $nadia->id,
                'category_id' => $catDesign->id,
                'title' => 'Design System & Tipografi Antarmuka untuk Produk Digital',
                'short_description' => 'Bangun sistem desain konsisten dari palet warna fungsional hingga komponen UI.',
                'thumbnail_path' => 'images/course-design.svg',
                'level' => CourseLevel::Beginner,
                'duration_minutes' => 280,
                'price' => 279000,
                'discount_price' => null,
                'status' => ListingStatus::Published,
                'is_featured' => true,
                'published_at' => now()->subDays(3),
            ],
        );

        Course::query()->firstOrCreate(
            ['slug' => 'pola-komponen-blade-tailwind'],
            [
                'mentor_id' => $raka->id,
                'category_id' => $catWeb->id,
                'title' => 'Pola Komponen Blade & Tailwind CSS yang Terukur',
                'thumbnail_path' => 'images/course-dev.jpg',
                'level' => CourseLevel::Intermediate,
                'duration_minutes' => 240,
                'price' => 229000,
                'status' => ListingStatus::PendingReview,
            ],
        );

        $workbookProduct = Product::query()->firstOrCreate(
            ['slug' => 'template-keuangan-freelancer-2026'],
            [
                'mentor_id' => $raka->id,
                'category_id' => $catData->id,
                'title' => 'Workbook Keuangan & Arus Kas Kreator Digital',
                'short_description' => 'Template spreadsheet & panduan PDF untuk memantau arus kas, pajak, dan margin produk.',
                'thumbnail_path' => 'images/course-data.svg',
                'product_type' => ProductType::Spreadsheet,
                'price' => 149000,
                'discount_price' => 99000,
                'is_bundle' => false,
                'status' => ListingStatus::Published,
                'is_featured' => true,
                'published_at' => now()->subDays(7),
            ],
        );

        Product::query()->firstOrCreate(
            ['slug' => 'bundle-komponen-desain-tailwind'],
            [
                'mentor_id' => $nadia->id,
                'category_id' => $catDesign->id,
                'title' => 'Bundle Komponen Desain & Wireframe UI/UX',
                'short_description' => 'Paket lengkap wireframe, token warna, dan komponen UI siap pakai.',
                'thumbnail_path' => 'images/course-design.svg',
                'product_type' => ProductType::Bundle,
                'price' => 249000,
                'discount_price' => 179000,
                'is_bundle' => true,
                'bundle_contents' => ['File Figma UI Kit', 'Panduan Tipografi PDF', 'Checklist Aksesibilitas'],
                'status' => ListingStatus::Published,
                'is_featured' => true,
                'published_at' => now()->subDays(4),
            ],
        );

        $quiz = Quiz::query()->firstOrCreate(
            ['slug' => 'dasar-arsitektur-web-modern'],
            [
                'creator_id' => $admin->id,
                'category_id' => $catWeb->id,
                'title' => 'Dasar Arsitektur Web Modern & MVC',
                'description' => 'Uji pemahaman Anda mengenai siklus HTTP, routing, controller, dan pemisahan layer.',
                'instructions' => 'Pilih satu jawaban paling tepat untuk setiap pertanyaan.',
                'difficulty' => QuizDifficulty::Beginner,
                'duration_minutes' => 10,
                'passing_score' => 70,
                'is_public' => true,
                'status' => ListingStatus::Published,
                'published_at' => now()->subDays(6),
            ],
        );

        if ($quiz->questions()->count() === 0) {
            $q1 = QuizQuestion::query()->create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Di dalam pola MVC Laravel, komponen mana yang bertugas menangani validasi otorisasi akses model?',
                'question_type' => QuestionType::SingleChoice,
                'explanation' => 'Policy memusatkan logika otorisasi aksi terhadap suatu model.',
                'points' => 10,
                'sort_order' => 1,
            ]);
            QuizOption::query()->create(['quiz_question_id' => $q1->id, 'option_text' => 'Policy', 'is_correct' => true, 'sort_order' => 1]);
            QuizOption::query()->create(['quiz_question_id' => $q1->id, 'option_text' => 'Blade View', 'is_correct' => false, 'sort_order' => 2]);
        }

        CommissionRule::query()->firstOrCreate(
            ['scope_type' => 'default', 'is_active' => true],
            [
                'mentor_percentage' => 85,
                'platform_percentage' => 15,
                'hold_days' => 7,
                'updated_by' => $admin->id,
            ],
        );

        $order = Order::query()->firstOrCreate(
            ['order_number' => 'ORD-DEMO-20261122'],
            [
                'user_id' => $bagus->id,
                'subtotal' => 349000,
                'discount' => 100000,
                'total' => 249000,
                'order_status' => OrderStatus::Paid,
                'payment_status' => PaymentStatus::Paid,
                'payment_method' => 'bank_transfer',
                'payment_reference' => 'PAY-DEMO-20261122',
                'terms_accepted_at' => now()->subDays(8),
                'paid_at' => now()->subDays(8),
            ],
        );

        if ($order->items()->count() === 0) {
            OrderItem::query()->create([
                'order_id' => $order->id,
                'purchasable_type' => $laravelCourse->getMorphClass(),
                'purchasable_id' => $laravelCourse->id,
                'item_title' => $laravelCourse->title,
                'mentor_id' => $raka->id,
                'original_price' => 349000,
                'discount_amount' => 100000,
                'sale_price' => 249000,
                'commission_percentage' => 85,
                'mentor_earnings' => 211650,
                'platform_share' => 37350,
            ]);

            LedgerEntry::query()->create([
                'user_id' => $raka->id,
                'entry_type' => LedgerEntryType::MentorEarning,
                'amount' => 211650,
                'order_id' => $order->id,
                'available_at' => now()->subDay(),
                'description' => "Pendapatan mentor dari {$laravelCourse->title} ({$order->order_number})",
            ]);

            LedgerEntry::query()->create([
                'user_id' => null,
                'entry_type' => LedgerEntryType::PlatformCommission,
                'amount' => 37350,
                'order_id' => $order->id,
                'available_at' => now()->subDays(8),
                'description' => "Komisi platform ({$order->order_number})",
            ]);
        }

        Enrollment::query()->firstOrCreate(
            ['user_id' => $bagus->id, 'course_id' => $laravelCourse->id],
            [
                'order_id' => $order->id,
                'status' => EnrollmentStatus::Active,
                'enrolled_at' => now()->subDays(8),
                'last_lesson_id' => $lesson1->id,
                'progress_percentage' => 50,
            ],
        );

        DownloadEntitlement::query()->firstOrCreate(
            ['user_id' => $bagus->id, 'product_id' => $workbookProduct->id],
            [
                'order_id' => $order->id,
                'status' => EnrollmentStatus::Active,
                'granted_at' => now()->subDays(8),
            ],
        );

        PayoutRequest::query()->firstOrCreate(
            ['payout_number' => 'PO-DEMO-20261125'],
            [
                'mentor_id' => $raka->id,
                'amount' => 150000,
                'bank_name' => 'BCA',
                'account_holder' => 'Raka Pratama',
                'account_number' => '1234567890',
                'status' => PayoutStatus::Pending,
                'requested_at' => now()->subDays(2),
            ],
        );

        AuditLog::query()->firstOrCreate(
            ['action' => 'commission.updated', 'entity_type' => CommissionRule::class],
            [
                'user_id' => $admin->id,
                'details' => ['mentor_percentage' => 85, 'platform_percentage' => 15],
            ],
        );
    }
}
