
<?php $__env->startSection('title', 'Tambah Peralatan'); ?>

<?php $__env->startSection('content'); ?>
<div class="card shadow-sm">
    <div class="card-header fw-semibold">Tambah Peralatan Baru</div>
    <div class="card-body">
        <form method="POST" action="<?php echo e(route('equipments.store')); ?>">
            <?php echo csrf_field(); ?>
            <?php echo $__env->make('equipments._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?php echo e(route('equipments.index')); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon_projects\inventaris-lab\resources\views/equipments/create.blade.php ENDPATH**/ ?>