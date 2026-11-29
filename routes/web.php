<?php

use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CmsController as AdminCmsController;
use App\Http\Controllers\Admin\CommissionController as AdminCommissionController;
use App\Http\Controllers\Admin\CourseModerationController as AdminCourseModerationController;
use App\Http\Controllers\Admin\MentorManagementController as AdminMentorManagementController;
use App\Http\Controllers\Admin\PayoutController as AdminPayoutController;
use App\Http\Controllers\Admin\ProductModerationController as AdminProductModerationController;
use App\Http\Controllers\Admin\QuizModerationController as AdminQuizModerationController;
use App\Http\Controllers\Admin\RefundController as AdminRefundController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserManagementController as AdminUserManagementController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\GoogleOAuthController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Buyer\LearningController as BuyerLearningController;
use App\Http\Controllers\Buyer\ProductDownloadController as BuyerProductDownloadController;
use App\Http\Controllers\BuyerDashboardController;
use App\Http\Controllers\CartCheckoutController;
use App\Http\Controllers\Commerce\CartController as CommerceCartController;
use App\Http\Controllers\Commerce\CheckoutController as CommerceCheckoutController;
use App\Http\Controllers\Commerce\PaymentWebhookController;
use App\Http\Controllers\Mentor\CourseController as MentorCourseController;
use App\Http\Controllers\Mentor\CourseCurriculumController as MentorCourseCurriculumController;
use App\Http\Controllers\Mentor\EarningsController as MentorEarningsController;
use App\Http\Controllers\Mentor\PayoutController as MentorPayoutController;
use App\Http\Controllers\Mentor\ProductController as MentorProductController;
use App\Http\Controllers\Mentor\QuizController as MentorQuizController;
use App\Http\Controllers\Mentor\ReportController as MentorReportController;
use App\Http\Controllers\MentorDashboardController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\QuizExecutionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Phase 2 — Public Homepage
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');

/*
|--------------------------------------------------------------------------
| Phase 3 — Public Catalogs, Details, Quiz, Blog & Static Pages
|--------------------------------------------------------------------------
*/
Route::get('/kelas', [PublicController::class, 'coursesIndex'])->name('courses.index');
Route::get('/kelas/{slug}', [PublicController::class, 'coursesShow'])->name('courses.show');

Route::get('/produk-digital', [PublicController::class, 'productsIndex'])->name('products.index');
Route::get('/produk-digital/{slug}', [PublicController::class, 'productsShow'])->name('products.show');

Route::get('/kuis', [PublicController::class, 'quizzesIndex'])->name('quizzes.index');
Route::get('/kuis/{slug}', [PublicController::class, 'quizzesShow'])->name('quizzes.show');

Route::get('/mentor', [PublicController::class, 'mentorsIndex'])->name('mentors.index');
Route::get('/mentor/{slug}', [PublicController::class, 'mentorsShow'])->name('mentors.show');

Route::get('/blog', [PublicController::class, 'blogIndex'])->name('blog.index');
Route::get('/blog/{slug}', [PublicController::class, 'blogShow'])->name('blog.show');

Route::get('/tentang', [PublicController::class, 'about'])->name('about');
Route::get('/kontak', [PublicController::class, 'contact'])->name('contact');
Route::get('/syarat-ketentuan', [PublicController::class, 'terms'])->name('terms');
Route::get('/kebijakan-privasi', [PublicController::class, 'privacy'])->name('privacy');

/*
|--------------------------------------------------------------------------
| Cart & Checkout UI (PROGRESS.md Phase 6 Frontend — UI-first)
|--------------------------------------------------------------------------
*/
Route::get('/keranjang', [CartCheckoutController::class, 'cart'])->name('cart.index');
Route::get('/checkout', [CartCheckoutController::class, 'checkout'])->name('checkout.index');
Route::get('/checkout/menunggu', [CartCheckoutController::class, 'pending'])->name('checkout.pending');
Route::get('/checkout/berhasil', [CartCheckoutController::class, 'success'])->name('checkout.success');
Route::get('/checkout/gagal', [CartCheckoutController::class, 'failed'])->name('checkout.failed');

/*
|--------------------------------------------------------------------------
| Phase 8 — Backend Authentication & Google OAuth
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/masuk', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/daftar', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('/lupa-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token?}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');

    Route::get('/auth/google/redirect', [GoogleOAuthController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [GoogleOAuthController::class, 'callback'])->name('auth.google.callback');
});

Route::post('/keluar', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/verifikasi-email', [EmailVerificationController::class, 'notice'])
    ->name('verification.notice');

Route::get('/verifikasi-email/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware(['auth', 'signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('verification.send');

Route::middleware(['auth', 'active'])->prefix('akun')->name('account.')->group(function (): void {
    Route::put('/profil', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::get('/profil/{userProfile}', [ProfileController::class, 'showProfile'])->name('profile.show');

    Route::put('/mentor/{mentorProfile}', [ProfileController::class, 'updateMentorProfile'])
        ->middleware('role:mentor,admin')
        ->name('mentor-profile.update');

    Route::post('/mentor/{mentorProfile}/approve', [ProfileController::class, 'approveMentor'])
        ->middleware('role:admin')
        ->name('mentor-profile.approve');
});

/*
|--------------------------------------------------------------------------
| Phase 5 — Buyer Dashboard UI (UI-first with DemoBuyerData)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active'])->prefix('dashboard')->name('buyer.')->group(function (): void {
    Route::get('/', [BuyerDashboardController::class, 'overview'])->name('overview');
    Route::get('/kelas', [BuyerDashboardController::class, 'courses'])->name('courses');
    Route::get('/belajar/{slug}', [BuyerDashboardController::class, 'player'])->name('player');
    Route::get('/produk-digital', [BuyerDashboardController::class, 'products'])->name('products');
    Route::get('/kuis', [BuyerDashboardController::class, 'quizzes'])->name('quizzes');
    Route::get('/transaksi', [BuyerDashboardController::class, 'transactions'])->name('transactions');
    Route::get('/profil', [BuyerDashboardController::class, 'profile'])->name('profile');
});

/*
|--------------------------------------------------------------------------
| Phase 6 — Mentor Dashboard (Integrated with Backend & Role Middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:mentor,admin'])->prefix('mentor-dashboard')->name('mentor.')->group(function (): void {
    Route::get('/', [MentorDashboardController::class, 'overview'])->name('overview');
    Route::get('/kelas', [MentorDashboardController::class, 'courses'])->name('courses');
    Route::get('/kelas/buat/{slug?}', [MentorDashboardController::class, 'courseBuilder'])->name('course-builder');
    Route::get('/kuis', [MentorDashboardController::class, 'quizzes'])->name('quizzes');
    Route::get('/produk-digital', [MentorDashboardController::class, 'products'])->name('products');
    Route::get('/peserta', [MentorDashboardController::class, 'learners'])->name('learners');
    Route::get('/pendapatan', [MentorDashboardController::class, 'earnings'])->name('earnings');
    Route::get('/payout', [MentorDashboardController::class, 'payouts'])->name('payouts');
    Route::get('/profil', [MentorDashboardController::class, 'profile'])->name('profile');
});

/*
|--------------------------------------------------------------------------
| Phase 7 — Admin Dashboard (Integrated with Backend & Role Middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminDashboardController::class, 'overview'])->name('overview');
    Route::get('/pengguna', [AdminDashboardController::class, 'users'])->name('users');
    Route::get('/moderasi', [AdminDashboardController::class, 'moderation'])->name('moderation');
    Route::get('/transaksi', [AdminDashboardController::class, 'orders'])->name('orders');
    Route::get('/komisi', [AdminDashboardController::class, 'commissions'])->name('commissions');
    Route::get('/payout', [AdminDashboardController::class, 'payouts'])->name('payouts');
    Route::get('/konten', [AdminDashboardController::class, 'content'])->name('content');
    Route::get('/laporan', [AdminDashboardController::class, 'reports'])->name('reports');
    Route::get('/audit-log', [AdminDashboardController::class, 'auditLogs'])->name('audit-logs');
});

Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::post('/kategori', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::post('/kelas/{course}/approve', [AdminCourseModerationController::class, 'approve'])->name('courses.approve');
    Route::post('/kelas/{course}/reject', [AdminCourseModerationController::class, 'reject'])->name('courses.reject');
    Route::post('/kelas/{course}/unpublish', [AdminCourseModerationController::class, 'unpublish'])->name('courses.unpublish');
    Route::post('/kelas/{course}/archive', [AdminCourseModerationController::class, 'archive'])->name('courses.archive');

    Route::post('/kuis/{quiz}/publish', [AdminQuizModerationController::class, 'publish'])->name('quizzes.publish');
    Route::post('/kuis/{quiz}/unpublish', [AdminQuizModerationController::class, 'unpublish'])->name('quizzes.unpublish');
    Route::post('/kuis/{quiz}/reject', [AdminQuizModerationController::class, 'reject'])->name('quizzes.reject');

    Route::post('/produk/{product}/approve', [AdminProductModerationController::class, 'approve'])->name('products.approve');
    Route::post('/produk/{product}/reject', [AdminProductModerationController::class, 'reject'])->name('products.reject');
    Route::post('/produk/{product}/unpublish', [AdminProductModerationController::class, 'unpublish'])->name('products.unpublish');
    Route::post('/produk/{product}/archive', [AdminProductModerationController::class, 'archive'])->name('products.archive');

    Route::post('/pesanan/{order}/refund', [AdminRefundController::class, 'store'])->name('orders.refund');

    Route::post('/komisi/default', [AdminCommissionController::class, 'updateDefault'])->name('commissions.default');
    Route::post('/komisi/kelas/{course}', [AdminCommissionController::class, 'updateCourseOverride'])->name('commissions.course');
    Route::get('/komisi/preview', [AdminCommissionController::class, 'preview'])->name('commissions.preview');

    Route::post('/payout/{payout}/approve', [AdminPayoutController::class, 'approve'])->name('payouts.approve');
    Route::post('/payout/{payout}/reject', [AdminPayoutController::class, 'reject'])->name('payouts.reject');
    Route::post('/payout/{payout}/mark-paid', [AdminPayoutController::class, 'markPaid'])->name('payouts.mark-paid');

    Route::get('/manage/overview', [AdminUserManagementController::class, 'overview'])->name('manage.overview');
    Route::get('/manage/pengguna', [AdminUserManagementController::class, 'index'])->name('manage.users.index');
    Route::post('/manage/pengguna/{user}/roles', [AdminUserManagementController::class, 'syncRoles'])->name('manage.users.roles');
    Route::post('/manage/pengguna/{user}/suspend', [AdminUserManagementController::class, 'suspend'])->name('manage.users.suspend');
    Route::post('/manage/pengguna/{user}/activate', [AdminUserManagementController::class, 'activate'])->name('manage.users.activate');

    Route::post('/manage/mentor/{mentorProfile}/reject', [AdminMentorManagementController::class, 'reject'])->name('manage.mentors.reject');
    Route::post('/manage/mentor/{mentorProfile}/suspend', [AdminMentorManagementController::class, 'suspend'])->name('manage.mentors.suspend');

    Route::post('/manage/cms/settings', [AdminCmsController::class, 'updateSettings'])->name('manage.cms.settings');
    Route::post('/manage/cms/pages', [AdminCmsController::class, 'storePage'])->name('manage.cms.pages.store');
    Route::put('/manage/cms/sections/{key}', [AdminCmsController::class, 'updateHomepageSection'])->name('manage.cms.sections.update');
    Route::post('/manage/cms/banners', [AdminCmsController::class, 'storeBanner'])->name('manage.cms.banners.store');

    Route::get('/manage/audit-logs', [AdminAuditLogController::class, 'index'])->name('manage.audit-logs.index');

    Route::get('/manage/laporan/penjualan', [AdminReportController::class, 'sales'])->name('manage.reports.sales');
    Route::get('/manage/laporan/penjualan/export', [AdminReportController::class, 'exportSalesCsv'])->name('manage.reports.sales.export');
});

Route::prefix('commerce')->name('commerce.')->group(function (): void {
    Route::post('/keranjang/tambah', [CommerceCartController::class, 'add'])->name('cart.add');
    Route::delete('/keranjang/{cartItem}', [CommerceCartController::class, 'remove'])->name('cart.remove');

    Route::middleware(['auth', 'active'])->group(function (): void {
        Route::post('/checkout', [CommerceCheckoutController::class, 'store'])
            ->middleware('throttle:20,1')
            ->name('checkout.store');
        Route::get('/pesanan/{order}', [CommerceCheckoutController::class, 'showOrder'])->name('orders.show');
    });
});

Route::post('/webhooks/payment', [PaymentWebhookController::class, 'handle'])
    ->middleware('throttle:60,1')
    ->name('webhooks.payment');

Route::middleware(['auth', 'active', 'role:mentor,admin'])->prefix('mentor-dashboard/manage')->name('mentor.manage.')->group(function (): void {
    Route::post('/kelas', [MentorCourseController::class, 'store'])->name('courses.store');
    Route::put('/kelas/{course}', [MentorCourseController::class, 'update'])->name('courses.update');
    Route::delete('/kelas/{course}', [MentorCourseController::class, 'destroy'])->name('courses.destroy');
    Route::post('/kelas/{course}/submit-review', [MentorCourseController::class, 'submitForReview'])->name('courses.submit');

    Route::post('/kelas/{course}/sections', [MentorCourseCurriculumController::class, 'storeSection'])->name('sections.store');
    Route::put('/kelas/{course}/sections/{section}', [MentorCourseCurriculumController::class, 'updateSection'])->name('sections.update');
    Route::delete('/kelas/{course}/sections/{section}', [MentorCourseCurriculumController::class, 'destroySection'])->name('sections.destroy');

    Route::post('/kelas/{course}/sections/{section}/lessons', [MentorCourseCurriculumController::class, 'storeLesson'])->name('lessons.store');
    Route::put('/kelas/{course}/lessons/{lesson}', [MentorCourseCurriculumController::class, 'updateLesson'])->name('lessons.update');
    Route::delete('/kelas/{course}/lessons/{lesson}', [MentorCourseCurriculumController::class, 'destroyLesson'])->name('lessons.destroy');
    Route::post('/kelas/{course}/sections/{section}/lessons/reorder', [MentorCourseCurriculumController::class, 'reorderLessons'])->name('lessons.reorder');

    Route::post('/kuis', [MentorQuizController::class, 'store'])->name('quizzes.store');
    Route::put('/kuis/{quiz}', [MentorQuizController::class, 'update'])->name('quizzes.update');
    Route::delete('/kuis/{quiz}', [MentorQuizController::class, 'destroy'])->name('quizzes.destroy');
    Route::post('/kuis/{quiz}/pertanyaan', [MentorQuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::delete('/kuis/{quiz}/pertanyaan/{question}', [MentorQuizController::class, 'destroyQuestion'])->name('quizzes.questions.destroy');

    Route::post('/produk', [MentorProductController::class, 'store'])->name('products.store');
    Route::put('/produk/{product}', [MentorProductController::class, 'update'])->name('products.update');
    Route::delete('/produk/{product}', [MentorProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/produk/{product}/submit-review', [MentorProductController::class, 'submitForReview'])->name('products.submit');
    Route::post('/produk/{product}/files', [MentorProductController::class, 'storeFile'])->name('products.files.store');
    Route::delete('/produk/{product}/files/{file}', [MentorProductController::class, 'destroyFile'])->name('products.files.destroy');

    Route::get('/pendapatan/summary', [MentorEarningsController::class, 'summary'])->name('earnings.summary');

    Route::get('/payout', [MentorPayoutController::class, 'index'])->name('payouts.index');
    Route::post('/payout', [MentorPayoutController::class, 'store'])->name('payouts.store');

    Route::get('/laporan/penjualan', [MentorReportController::class, 'sales'])->name('reports.sales');
    Route::get('/laporan/penjualan/export', [MentorReportController::class, 'exportSalesCsv'])->name('reports.sales.export');
});

Route::get('/produk-file/{product}/{file}/download', [BuyerProductDownloadController::class, 'download'])
    ->name('products.files.download');

Route::prefix('kuis-runner')->name('quiz-runner.')->group(function (): void {
    Route::get('/{quiz}', [QuizExecutionController::class, 'show'])->name('show');
    Route::post('/{quiz}/start', [QuizExecutionController::class, 'start'])
        ->middleware('throttle:30,1')
        ->name('start');
    Route::post('/{quiz}/attempts/{attempt}/submit', [QuizExecutionController::class, 'submit'])
        ->middleware('throttle:30,1')
        ->name('submit');
});

Route::prefix('belajar-kelas')->name('learning.')->group(function (): void {
    Route::get('/{course}/materi/{lesson}', [BuyerLearningController::class, 'showLesson'])->name('lessons.show');
    Route::get('/{course}/materi/{lesson}/resource/{resource}/download', [BuyerLearningController::class, 'downloadResource'])->name('resources.download');

    Route::post('/{course}/materi/{lesson}/complete', [BuyerLearningController::class, 'completeLesson'])
        ->middleware(['auth', 'active'])
        ->name('lessons.complete');
});
