<?php

use App\Http\Controllers\PublicController;
use Illuminate\Http\Request;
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
| Phase 4 — Authentication UI (Scheduled Next)
|--------------------------------------------------------------------------
*/
Route::get('/masuk', fn (Request $request) => app(PublicController::class)->upcoming(
    $request,
    'Masuk ke Akun Learnix',
    'Phase 4 — Authentication UI',
    'Halaman login akun Pembeli, Mentor, dan Admin (termasuk tombol Google OAuth) akan dibangun pada Phase 4.'
))->name('login');

Route::get('/daftar', fn (Request $request) => app(PublicController::class)->upcoming(
    $request,
    'Daftar Akun Baru',
    'Phase 4 — Authentication UI',
    'Halaman registrasi akun baru untuk Pembeli maupun calon Mentor akan dibangun pada Phase 4.'
))->name('register');
