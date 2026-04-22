@extends('layouts.admin')

@section('title', 'Daftar Berita')
@section('page-title', 'Manajemen Berita')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-file-earmark-text me-2 text-primary"></i>Daftar Berita</h6>
        <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Berita
        </a>
    </div>
    <div class="card-body p-0">
        @if($news->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                Belum ada berita. <a href="{{ route('admin.news.create') }}">Tambah sekarang</a>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th width="80">Thumbnail</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($news as $item)
                    <tr>
                        <td class="text-muted small">{{ $loop->iteration }}</td>
                        <td>
                            @if($item->thumbnail)
                                <img src="{{ asset('storage/' . $item->thumbnail) }}"
                                     alt="thumb" class="rounded"
                                     style="width:60px;height:45px;object-fit:cover;">
                            @else
                                <div class="rounded bg-light d-flex align-items-center justify-content-center"
                                     style="width:60px;height:45px;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ Str::limit($item->title, 60) }}</div>
                            <small class="text-muted">{{ Str::limit($item->excerpt, 60) }}</small>
                        </td>
                        <td>
                            <span class="badge bg-secondary rounded-pill">
                                {{ $item->category->name ?? '-' }}
                            </span>
                        </td>
                        <td>
                            @if($item->status === 'published')
                                <span class="badge bg-success rounded-pill">Published</span>
                            @elseif($item->status === 'draft')
                                <span class="badge bg-warning text-dark rounded-pill">Draft</span>
                            @else
                                <span class="badge bg-secondary rounded-pill">Archived</span>
                            @endif
                        </td>
                        <td class="small text-muted">
                            {{ $item->created_at->format('d M Y') }}
                        </td>
                        <td>
                            <a href="{{ route('admin.news.edit', $item->id) }}"
                               class="btn btn-sm btn-outline-primary px-2 py-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST"
                                  class="d-inline" onsubmit="return confirmDelete(this)">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
    @if($news->hasPages())
    <div class="card-footer bg-white">
        {{ $news->links() }}
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
function confirmDelete(form) {
    if (confirm('Yakin ingin menghapus berita ini? Tindakan ini tidak bisa dibatalkan.')) {
        return true;
    }
    return false;
}
</script>
@endsection
