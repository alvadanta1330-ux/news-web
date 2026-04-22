<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\CategoryController;



// ── Informasi user yang sedang login (via Sanctum) ──
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ── CRUD Berita ──────────────────────────────────────
// GET    /api/news              → index   (daftar semua berita, bisa difilter)
// POST   /api/news              → store   (tambah berita baru)
// GET    /api/news/{id}         → show    (detail berita)
// PUT    /api/news/{id}         → update  (update berita)
// DELETE /api/news/{id}         → destroy (hapus berita)
Route::apiResource('news', NewsController::class);

// ── CRUD Kategori ─────────────────────────────────────
// GET    /api/categories        → index
// POST   /api/categories        → store
// GET    /api/categories/{id}   → show
// PUT    /api/categories/{id}   → update
// DELETE /api/categories/{id}   → destroy
Route::apiResource('categories', CategoryController::class);
