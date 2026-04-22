<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============================================================
// PUBLIC ROUTES
// ============================================================

// Halaman utama - tampilkan daftar berita
Route::get('/', [NewsController::class, 'index'])->name('home');

// ============================================================
// ADMIN AUTH ROUTES (guest only)
// ============================================================

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
});

// Logout (bisa diakses meski tidak guest)
Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->name('admin.logout')
    ->middleware('auth');

// ============================================================
// ADMIN PANEL ROUTES (auth protected)
// ============================================================

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Redirect /admin ke daftar berita
        Route::get('/', fn() => redirect()->route('admin.news.index'));

        // Upload gambar dari Summernote (harus sebelum resource agar tidak bentrok)
        Route::post('news/upload-image', [AdminNewsController::class, 'uploadImage'])
            ->name('news.upload-image');

        // CRUD Berita
        Route::resource('news', AdminNewsController::class);
    });
