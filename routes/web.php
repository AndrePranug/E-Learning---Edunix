<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthUiController;
use App\Http\Controllers\BuyerDashboardController;
use App\Http\Controllers\CartCheckoutController;
use App\Http\Controllers\MentorDashboardController;
use App\Http\Controllers\PublicController;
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
| Phase 4 — Authentication UI (UI-first, pending backend auth)
|--------------------------------------------------------------------------
*/
Route::get('/masuk', [AuthUiController::class, 'login'])->name('login');
Route::get('/daftar', [AuthUiController::class, 'register'])->name('register');
Route::get('/lupa-password', [AuthUiController::class, 'forgotPassword'])->name('password.request');
Route::get('/reset-password', [AuthUiController::class, 'resetPassword'])->name('password.reset');
Route::get('/verifikasi-email', [AuthUiController::class, 'verifyEmail'])->name('verification.notice');

/*
|--------------------------------------------------------------------------
| Phase 5 — Buyer Dashboard UI (UI-first with DemoBuyerData)
|--------------------------------------------------------------------------
*/
Route::prefix('dashboard')->name('buyer.')->group(function (): void {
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
| Phase 6 — Mentor Dashboard UI (UI-first with DemoMentorData)
|--------------------------------------------------------------------------
*/
Route::prefix('mentor-dashboard')->name('mentor.')->group(function (): void {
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
| Phase 7 — Admin Dashboard UI (UI-first with DemoAdminData)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function (): void {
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
