<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Tampilkan semua berita yang sudah published di halaman utama
     */
    public function index()
    {
        $news = News::with(['category', 'author'])
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->get();

        return view('welcome', compact('news'));
    }
}
