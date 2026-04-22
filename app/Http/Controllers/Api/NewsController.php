<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class NewsController extends Controller
{
    /**
     * GET /api/news
     * Ambil semua berita (dengan filter opsional)
     */
    public function index(Request $request)
    {
        $query = News::with(['category', 'author'])
                     ->orderByDesc('published_at');

        // Filter berdasarkan status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan category_id
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Pencarian berdasarkan judul
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $news = $query->paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Daftar berita berhasil diambil.',
            'data'    => $news,
        ], 200);
    }

    /**
     * POST /api/news
     * Tambah berita baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'content'     => 'required|string',
            'excerpt'     => 'nullable|string|max:500',
            'thumbnail'   => 'nullable|url|max:255',
            'category_id' => 'required|exists:categories,id',
            'author_id'   => 'required|exists:users,id',
            'status'      => 'required|in:draft,published,archived',
            'published_at'=> 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data          = $validator->validated();
        $data['slug']  = Str::slug($data['title']) . '-' . time();

        // Otomatis set published_at jika status published dan belum diset
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $news = News::create($data);
        $news->load(['category', 'author']);

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil ditambahkan.',
            'data'    => $news,
        ], 201);
    }

    /**
     * GET /api/news/{id}
     * Ambil detail berita berdasarkan ID
     */
    public function show($id)
    {
        $news = News::with(['category', 'author'])->find($id);

        if (!$news) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail berita berhasil diambil.',
            'data'    => $news,
        ], 200);
    }

    /**
     * PUT/PATCH /api/news/{id}
     * Update berita berdasarkan ID
     */
    public function update(Request $request, $id)
    {
        $news = News::find($id);

        if (!$news) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title'       => 'sometimes|required|string|max:255',
            'content'     => 'sometimes|required|string',
            'excerpt'     => 'nullable|string|max:500',
            'thumbnail'   => 'nullable|url|max:255',
            'category_id' => 'sometimes|required|exists:categories,id',
            'author_id'   => 'sometimes|required|exists:users,id',
            'status'      => 'sometimes|required|in:draft,published,archived',
            'published_at'=> 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // Update slug jika title berubah
        if (isset($data['title'])) {
            $data['slug'] = Str::slug($data['title']) . '-' . time();
        }

        // Otomatis set published_at jika status berubah ke published
        if (isset($data['status']) && $data['status'] === 'published' && !$news->published_at) {
            $data['published_at'] = now();
        }

        $news->update($data);
        $news->load(['category', 'author']);

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil diperbarui.',
            'data'    => $news,
        ], 200);
    }

    /**
     * DELETE /api/news/{id}
     * Hapus berita berdasarkan ID
     */
    public function destroy($id)
    {
        $news = News::find($id);

        if (!$news) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan.',
            ], 404);
        }

        $news->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil dihapus.',
        ], 200);
    }
}
