<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News Web - Portal Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .navbar { background: linear-gradient(135deg, #1a1a2e, #0f3460); }
        .news-card { border: none; border-radius: 14px; overflow: hidden; transition: transform 0.2s, box-shadow 0.2s; }
        .news-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); }
        .news-card img { height: 200px; object-fit: cover; width: 100%; }
        .news-card .card-img-placeholder { height: 200px; background: linear-gradient(135deg, #e2e8f0, #cbd5e0); display: flex; align-items: center; justify-content: center; }
        .badge-category { font-size: 0.7rem; }
        .hero { background: linear-gradient(135deg, #1a1a2e 0%, #0f3460 100%); color: white; padding: 60px 0 40px; margin-bottom: 40px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <i class="bi bi-newspaper me-2"></i>News Web
        </a>
        <div class="ms-auto">
            <a href="{{ route('admin.login') }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-person-lock me-1"></i>Admin
            </a>
        </div>
    </div>
</nav>

<div class="hero">
    <div class="container text-center">
        <h1 class="display-5 fw-bold">Portal Berita Terkini</h1>
        <p class="lead text-white-50">Temukan berita terbaru dan terpercaya</p>
    </div>
</div>

<div class="container pb-5">
    @if($news->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
            <h5>Belum ada berita yang dipublikasikan</h5>
            <a href="{{ route('admin.login') }}" class="btn btn-primary mt-2">Login Admin untuk menambah berita</a>
        </div>
    @else
        <div class="row g-4">
            @foreach($news as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card news-card h-100">
                    @if($item->thumbnail)
                        <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}">
                    @else
                        <div class="card-img-placeholder">
                            <i class="bi bi-image fs-1 text-muted"></i>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        @if($item->category)
                            <span class="badge bg-primary badge-category mb-2 align-self-start rounded-pill px-2">
                                {{ $item->category->name }}
                            </span>
                        @endif
                        <h6 class="fw-bold">{{ $item->title }}</h6>
                        @if($item->excerpt)
                            <p class="text-muted small flex-grow-1">{{ Str::limit($item->excerpt, 100) }}</p>
                        @else
                            <p class="text-muted small flex-grow-1">{{ Str::limit(strip_tags($item->content), 100) }}</p>
                        @endif
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}
                            </small>
                            @if($item->author)
                                <small class="text-muted">
                                    <i class="bi bi-person me-1"></i>{{ $item->author->name }}
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <small>&copy; {{ date('Y') }} News Web. All rights reserved.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
