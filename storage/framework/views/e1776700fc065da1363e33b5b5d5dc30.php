<?php $__env->startSection('title', 'Daftar Berita'); ?>
<?php $__env->startSection('page-title', 'Manajemen Berita'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-file-earmark-text me-2 text-primary"></i>Daftar Berita</h6>
        <a href="<?php echo e(route('admin.news.create')); ?>" class="btn btn-primary btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Berita
        </a>
    </div>
    <div class="card-body p-0">
        <?php if($news->isEmpty()): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                Belum ada berita. <a href="<?php echo e(route('admin.news.create')); ?>">Tambah sekarang</a>
            </div>
        <?php else: ?>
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
                    <?php $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-muted small"><?php echo e($loop->iteration); ?></td>
                        <td>
                            <?php if($item->thumbnail): ?>
                                <img src="<?php echo e(asset('storage/' . $item->thumbnail)); ?>"
                                     alt="thumb" class="rounded"
                                     style="width:60px;height:45px;object-fit:cover;">
                            <?php else: ?>
                                <div class="rounded bg-light d-flex align-items-center justify-content-center"
                                     style="width:60px;height:45px;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-semibold"><?php echo e(Str::limit($item->title, 60)); ?></div>
                            <small class="text-muted"><?php echo e(Str::limit($item->excerpt, 60)); ?></small>
                        </td>
                        <td>
                            <span class="badge bg-secondary rounded-pill">
                                <?php echo e($item->category->name ?? '-'); ?>

                            </span>
                        </td>
                        <td>
                            <?php if($item->status === 'published'): ?>
                                <span class="badge bg-success rounded-pill">Published</span>
                            <?php elseif($item->status === 'draft'): ?>
                                <span class="badge bg-warning text-dark rounded-pill">Draft</span>
                            <?php else: ?>
                                <span class="badge bg-secondary rounded-pill">Archived</span>
                            <?php endif; ?>
                        </td>
                        <td class="small text-muted">
                            <?php echo e($item->created_at->format('d M Y')); ?>

                        </td>
                        <td>
                            <a href="<?php echo e(route('admin.news.edit', $item->id)); ?>"
                               class="btn btn-sm btn-outline-primary px-2 py-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="<?php echo e(route('admin.news.destroy', $item->id)); ?>" method="POST"
                                  class="d-inline" onsubmit="return confirmDelete(this)">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
    <?php if($news->hasPages()): ?>
    <div class="card-footer bg-white">
        <?php echo e($news->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function confirmDelete(form) {
    if (confirm('Yakin ingin menghapus berita ini? Tindakan ini tidak bisa dibatalkan.')) {
        return true;
    }
    return false;
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\New folder\news-web\resources\views/admin/news/index.blade.php ENDPATH**/ ?>