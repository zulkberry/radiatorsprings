<?php $__env->startSection('title', 'Career Development'); ?>

<?php $__env->startSection('content'); ?>
<a href="/program" class="text-gray-500 font-semibold hover:underline">&larr; Kembali</a>

<div class="max-w-6xl mx-auto px-4 py-6 text-justify text-[15px] leading-relaxed">

    <div class="text-center mt-4">
        <div class="relative inline-block">
            <img src="<?php echo e(asset('images/karir (1).png')); ?>" 
                 alt="Judul Background" 
                 class="h-[96px] md:h-[100px] lg:h-[144px]">
        </div>
    </div>

    <div class="space-y-8">
        <div>
            <div class="flex items-center space-x-2 mb-2">
                <img src="<?php echo e(asset('images/Shape 2.webp')); ?>" class="h-5" alt="Icon Karir Ideal">
                <h4 class="font-bold italic text-black">Membantu Siswa Menemukan dan Meraih Karir Ideal</h4>
            </div>
            <ul class="list-disc pl-5 space-y-1">
                <li>Program pengembangan karier membantu siswa memahami potensi dirinya, menentukan arah karier, dan mendapatkan akses ke peluang kerja.</li>
            </ul>
        </div>

        <div>
            <div class="flex items-center space-x-2 mb-2">
                <img src="<?php echo e(asset('images/Shape 2.webp')); ?>" class="h-5" alt="Icon Tes Psikologi">
                <h4 class="font-bold italic text-black">Tes Psikologi Karier</h4>
            </div>
            <ul class="list-disc pl-5 space-y-1">
                <li><span class="font-semibold">Tes Minat & Bakat:</span> Menilai kecenderungan karier ideal siswa.</li>
                <li><span class="font-semibold">Tes Kesiapan Kerja:</span> Mengukur aspek seperti ketekunan, kepercayaan diri, kemampuan adaptasi.</li>
                <li><span class="font-semibold">Skema:</span> Bisa dilakukan secara online (CBT) maupun offline.</li>
                <li><span class="font-semibold">Laporan & Rekomendasi:</span> Setiap siswa menerima laporan hasil tes dan rekomendasi jalur karir.</li>
            </ul>
        </div>

        <div>
            <div class="flex items-center space-x-2 mb-2">
                <img src="<?php echo e(asset('images/Shape 2.webp')); ?>" class="h-5" alt="Icon Penyaluran">
                <h4 class="font-bold italic text-black">Penyaluran Tenaga Kerja</h4>
            </div>
            <ul class="list-disc pl-5 space-y-1">
                <li><span class="font-semibold">Info Lowongan:</span> Khusus Alumni SMK/Universitas Mitra.</li>
                <li><span class="font-semibold">Kerja Sama Rekrutmen:</span> Dengan Mitra Industri terpercaya.</li>
                <li><span class="font-semibold">Job Matching:</span> Berdasarkan Tes & Skill siswa.</li>
            </ul>
        </div>
    </div>

    <div class="flex justify-center mt-10">
        <a href="<?php echo e(route('program.form.psikologi')); ?>" 
           class="bg-orange-500 text-white px-6 py-3 rounded font-semibold hover:bg-orange-600 transition">
            Coba Tes Psikologi Gratis
        </a>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/spdvc.radiatorsprings.id/resources/views/program/career-development.blade.php ENDPATH**/ ?>