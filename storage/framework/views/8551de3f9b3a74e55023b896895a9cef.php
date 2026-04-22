<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel'); ?> - News Web</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Summernote -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            width: 260px;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            padding-top: 20px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.3);
        }
        .sidebar .nav-link {
            color: #a0aec0;
            padding: 10px 20px;
            border-radius: 8px;
            margin: 2px 10px;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        .sidebar .brand {
            color: #fff;
            font-size: 1.4rem;
            font-weight: 700;
            padding: 10px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 10px;
            display: block;
        }
        .main-content {
            margin-left: 260px;
            padding: 20px;
        }
        .topbar {
            background: #fff;
            padding: 12px 24px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.07); }
        .card-header { border-radius: 12px 12px 0 0 !important; }
        .btn { border-radius: 8px; }
        .sidebar-section { font-size: 0.7rem; text-transform: uppercase; color: #718096; padding: 12px 20px 4px; letter-spacing: 1px; }
    </style>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <a href="<?php echo e(route('admin.news.index')); ?>" class="brand text-decoration-none">
        <i class="bi bi-newspaper me-2"></i>News Admin
    </a>
    <div class="sidebar-section">Menu</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="<?php echo e(route('admin.news.index')); ?>"
               class="nav-link <?php echo e(request()->routeIs('admin.news.*') ? 'active' : ''); ?>">
                <i class="bi bi-file-earmark-text me-2"></i> Berita
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo e(route('home')); ?>" class="nav-link" target="_blank">
                <i class="bi bi-eye me-2"></i> Lihat Website
            </a>
        </li>
    </ul>
    <div class="sidebar-section mt-4">Akun</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="topbar">
        <h5 class="mb-0 fw-semibold"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h5>
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted small"><i class="bi bi-person-circle me-1"></i><?php echo e(auth()->user()->name ?? 'Admin'); ?></span>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Summernote -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js"></script>

<?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\New folder\news-web\resources\views/layouts/admin.blade.php ENDPATH**/ ?>