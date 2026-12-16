
<?php $__env->startSection('title', 'Daftar Peralatan Lab'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Daftar Peralatan Laboratorium</h2>
    <a href="<?php echo e(route('equipments.create')); ?>" class="btn btn-primary">+ Tambah Peralatan</a>
</div>

<form method="GET" action="<?php echo e(route('equipments.index')); ?>" class="card card-body mb-3 shadow-sm">
    <div class="row g-2">
        <div class="col-md-4">
            <input type="text" name="search" value="<?php echo e($search); ?>"
                class="form-control" placeholder="Cari kode, nama, atau merek...">
        </div>
        <div class="col-md-3">
            <select name="category_id" class="form-select">
                <option value="">-- Semua Kategori --</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->id); ?>" <?php if($categoryId == $cat->id): echo 'selected'; endif; ?>>
                        <?php echo e($cat->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="condition" class="form-select">
                <option value="">-- Semua Kondisi --</option>
                <?php $__currentLoopData = ['baik', 'perlu servis', 'rusak']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cond): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cond); ?>" <?php if($condition === $cond): echo 'selected'; endif; ?>>
                        <?php echo e(ucfirst($cond)); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-dark w-100">Cari</button>
            <a href="<?php echo e(route('equipments.index')); ?>" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Peralatan</th>
                    <th>Kategori</th>
                    <th>Merek</th>
                    <th>Kondisi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $equipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><code><?php echo e($item->code); ?></code></td>
                        <td><?php echo e($item->name); ?></td>
                        <td><?php echo e($item->category->name); ?></td>
                        <td><?php echo e($item->brand ?? '-'); ?></td>
                        <td><span class="badge bg-secondary"><?php echo e($item->condition); ?></span></td>
                        <td class="text-end">
                            <a href="<?php echo e(route('equipments.edit', $item->id)); ?>"
                                class="btn btn-sm btn-warning">Edit</a>
                            <form action="<?php echo e(route('equipments.destroy', $item->id)); ?>"
                                method="POST" class="d-inline"
                                onsubmit="return confirm('Hapus peralatan ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Tidak ada data peralatan yang sesuai dengan kriteria pencarian.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?php echo e($equipments->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_projects\inventaris-lab\resources\views/equipments/index.blade.php ENDPATH**/ ?>