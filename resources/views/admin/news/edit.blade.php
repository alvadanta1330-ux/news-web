@extends('layouts.admin')

@section('title', 'Edit Berita')
@section('page-title', 'Edit Berita')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Berita</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.news.update', $news->id) }}" method="POST"
                      enctype="multipart/form-data" id="newsForm">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Berita <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $news->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Slug</label>
                        <input type="text" name="slug" id="slug"
                               class="form-control @error('slug') is-invalid @enderror"
                               value="{{ old('slug', $news->slug) }}">
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Konten Berita <span class="text-danger">*</span></label>
                        <textarea name="content" id="summernote"
                                  class="@error('content') is-invalid @enderror">{{ old('content', $news->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ringkasan / Excerpt</label>
                        <textarea name="excerpt" class="form-control" rows="3">{{ old('excerpt', $news->excerpt) }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" name="action" value="publish" class="btn btn-primary">
                            <i class="bi bi-send me-1"></i> Update & Publish
                        </button>
                        <button type="submit" name="action" value="draft" class="btn btn-outline-secondary">
                            <i class="bi bi-floppy me-1"></i> Update Draft
                        </button>
                        <a href="{{ route('admin.news.index') }}" class="btn btn-outline-danger ms-auto">
                            <i class="bi bi-x-lg me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-gear me-2 text-secondary"></i>Pengaturan</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                    <select name="category_id" form="newsForm" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('category_id', $news->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Thumbnail</label>
                    @if($news->thumbnail)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $news->thumbnail) }}" alt="thumbnail"
                                 class="img-fluid rounded" style="max-height:160px;width:100%;object-fit:cover;">
                            <div class="form-check mt-1">
                                <input class="form-check-input" type="checkbox" name="remove_thumbnail"
                                       id="removeThumbnail" value="1">
                                <label class="form-check-label text-danger small" for="removeThumbnail">
                                    Hapus thumbnail
                                </label>
                            </div>
                        </div>
                    @endif
                    <input type="file" name="thumbnail" form="newsForm"
                           class="form-control @error('thumbnail') is-invalid @enderror"
                           accept="image/*" onchange="previewImage(this)">
                    <div class="form-text">Upload baru untuk mengganti thumbnail.</div>
                    @error('thumbnail')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div id="imagePreview" class="mt-2 d-none">
                        <img id="previewImg" src="" alt="Preview" class="img-fluid rounded"
                             style="max-height:160px;width:100%;object-fit:cover;">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Saat Ini</label>
                    <div>
                        @if($news->status === 'published')
                            <span class="badge bg-success">Published</span>
                        @elseif($news->status === 'draft')
                            <span class="badge bg-warning text-dark">Draft</span>
                        @else
                            <span class="badge bg-secondary">Archived</span>
                        @endif
                        <span class="text-muted small ms-2">{{ $news->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js"></script>
<script>
$(document).ready(function() {
    $('#summernote').summernote({
        height: 350,
        placeholder: 'Tulis konten berita di sini...',
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'italic', 'clear']],
            ['fontname', ['fontname']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
            onImageUpload: function(files) {
                uploadImageToServer(files[0], this);
            }
        }
    });

    $('input[name="title"]').on('input', function() {
        var title = $(this).val();
        var slug = title.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim('-');
        $('#slug').val(slug);
    });
});

function uploadImageToServer(file, editor) {
    var data = new FormData();
    data.append('image', file);
    data.append('_token', '{{ csrf_token() }}');
    $.ajax({
        url: '{{ route("admin.news.upload-image") }}',
        method: 'POST',
        data: data,
        processData: false,
        contentType: false,
        success: function(response) {
            $(editor).summernote('insertImage', response.url);
        },
        error: function() {
            alert('Gagal upload gambar.');
        }
    });
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#previewImg').attr('src', e.target.result);
            $('#imagePreview').removeClass('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
