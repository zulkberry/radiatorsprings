<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
    <main class="p-6">
        <h1 class="text-2xl font-bold text-gray-900 flex items-center mb-4">
            <img src="<?php echo e(asset('images/Shape 2.webp')); ?>" alt="icon" class="h-10 mr-4">
            Laporan Siswa / Mahasiswa Magang
        </h1>

        
    </main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/spdvc.radiatorsprings.id/resources/views/admins/dashboard.blade.php ENDPATH**/ ?>