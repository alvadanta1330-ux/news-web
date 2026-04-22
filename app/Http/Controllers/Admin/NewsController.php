<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Tampilkan daftar semua berita (index)
     */
    public function index()
    {
        $news = News::with(['category', 'author'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('admin.news.index', compact('news'));
    }

    /**
     * Tampilkan form tambah berita (create)
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.news.create', compact('categories'));
    }

    /**
     * Simpan berita baru ke database (store)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255|unique:news,slug',
            'content'     => 'required|string',
            'excerpt'     => 'nullable|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'thumbnail'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Generate slug jika kosong
        $slug = $validated['slug']
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']);

        // Pastikan slug unik
        $originalSlug = $slug;
        $counter = 1;
        while (News::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        // Upload thumbnail ke storage
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')
                ->store('thumbnails', 'public');
        }

        // Tentukan status berdasarkan tombol yang ditekan
        $status = $request->input('action') === 'publish' ? 'published' : 'draft';
        $publishedAt = $status === 'published' ? now() : null;

        News::create([
            'title'        => $validated['title'],
            'slug'         => $slug,
            'content'      => $validated['content'],
            'excerpt'      => $validated['excerpt'],
            'category_id'  => $validated['category_id'],
            'author_id'    => Auth::id(),
            'thumbnail'    => $thumbnailPath,
            'status'       => $status,
            'published_at' => $publishedAt,
        ]);

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil ' . ($status === 'published' ? 'dipublikasikan' : 'disimpan sebagai draft') . '!');
    }

    /**
     * Tampilkan form edit berita (edit)
     */
    public function edit($id)
    {
        $news       = News::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        return view('admin.news.edit', compact('news', 'categories'));
    }

    /**
     * Update berita di database (update)
     */
    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255|unique:news,slug,' . $news->id,
            'content'     => 'required|string',
            'excerpt'     => 'nullable|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'thumbnail'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Generate slug jika kosong
        $slug = $validated['slug']
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']);

        // Handle thumbnail
        $thumbnailPath = $news->thumbnail;

        // Hapus thumbnail jika diminta
        if ($request->boolean('remove_thumbnail') && $thumbnailPath) {
            Storage::disk('public')->delete($thumbnailPath);
            $thumbnailPath = null;
        }

        // Upload thumbnail baru
        if ($request->hasFile('thumbnail')) {
            // Hapus thumbnail lama
            if ($thumbnailPath) {
                Storage::disk('public')->delete($thumbnailPath);
            }
            $thumbnailPath = $request->file('thumbnail')
                ->store('thumbnails', 'public');
        }

        // Tentukan status
        $status = $request->input('action') === 'publish' ? 'published' : 'draft';
        $publishedAt = $news->published_at;
        if ($status === 'published' && !$publishedAt) {
            $publishedAt = now();
        }

        $news->update([
            'title'        => $validated['title'],
            'slug'         => $slug,
            'content'      => $validated['content'],
            'excerpt'      => $validated['excerpt'],
            'category_id'  => $validated['category_id'],
            'thumbnail'    => $thumbnailPath,
            'status'       => $status,
            'published_at' => $publishedAt,
        ]);

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui!');
    }

    /**
     * Hapus berita (destroy)
     */
    public function destroy($id)
    {
        $news = News::findOrFail($id);

        // Hapus thumbnail dari storage
        if ($news->thumbnail) {
            Storage::disk('public')->delete($news->thumbnail);
        }

        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus!');
    }

    /**
     * Upload gambar dari Summernote editor
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $path = $request->file('image')->store('news-images', 'public');

        return response()->json([
            'url' => asset('storage/' . $path),
        ]);
    }
}
