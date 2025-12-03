<?php $__env->startSection('content'); ?>
<section class="pt-24 pb-28 bg-white text-black">
    <div class="max-w-7xl mx-auto px-4 md:px-8">
        
        <div class="text-center mb-16">
            <div class="relative inline-block">
                <img src="<?php echo e(asset('images/zsdxf.png')); ?>" 
                     alt="Judul Background" 
                     class="h-[120px] md:h-[120px] lg:h-[164px]"
                     onerror="this.onerror=null;this.src='<?php echo e(asset('images/berita.png')); ?>';">
            </div>
        </div>
        
        <?php if(isset($berita)): ?>
            <a href="<?php echo e(url()->previous()); ?>"
               class="inline-flex items-center bg-orange-500 text-white px-4 py-2 rounded-lg shadow hover:bg-orange-600 transition mb-8">
                ← Kembali
            </a>
        <?php endif; ?>

        <section class="pt-16 pb-20 bg-white text-black">
            <div class="max-w-7xl mx-auto px-4 md:px-8">
                <div class="flex items-center gap-2 mb-6">
                    <img src="<?php echo e(asset('images/Shape 2.webp')); ?>" alt="Ikon" class="w-4 h-6 object-contain">
                    <h2 class="text-xl md:text-2xl font-bold italic text-black">
                        Liputan Kegiatan SMK/Universitas Mitra
                    </h2>
                </div>

                <div class="slider-container relative">
                    <button class="scroll-btn prev absolute left-0 top-1/2 -translate-y-1/2 
                        bg-orange-500 text-white shadow-md rounded-full p-3 z-10 hover:bg-orange-600 transition">‹</button>
                    <button class="scroll-btn next absolute right-0 top-1/2 -translate-y-1/2 
                        bg-orange-500 text-white shadow-md rounded-full p-3 z-10 hover:bg-orange-600 transition">›</button>

                    <div class="slider flex snap-x snap-mandatory overflow-x-auto space-x-6 no-scrollbar px-10">
                        <?php $__currentLoopData = $liputan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('berita.show', $item->id)); ?>" 
                           class="block snap-start shrink-0 w-[280px] sm:w-[320px] bg-white rounded-xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300">
                    
                            <div class="h-40 overflow-hidden">
                                <img src="<?php echo e(asset('storage/' . $item->konten)); ?>" 
                                     alt="<?php echo e($item->judul); ?>" 
                                     class="object-cover w-full h-full">
                            </div>
                    
                            <div class="p-4">
                                <p class="text-sm text-[#f97300] font-medium mb-1">
                                    <?php echo e($item->created_at->format('d F Y')); ?>

                                </p>
                                <h3 class="text-base font-extrabold text-black mb-1">
                                    <?php echo e($item->judul); ?>

                                </h3>
                                <p class="text-sm text-gray-700 mb-3">
                                    <?php echo e(Str::limit(strip_tags($item->isi), 100)); ?>

                                </p>
                            </div>
                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </section>

        <section class="pt-16 pb-20 bg-white text-black">
            <div class="max-w-7xl mx-auto px-4 md:px-8">
                <div class="flex items-center gap-2 mb-6">
                    <img src="<?php echo e(asset('images/Shape 2.webp')); ?>" alt="Ikon" class="w-4 h-6 object-contain">
                    <h2 class="text-xl md:text-2xl font-bold italic text-black">
                        Showcase Hasil Projek Magang
                    </h2>
                </div>

                <div class="slider-container relative">
                    <button class="scroll-btn prev absolute left-0 top-1/2 -translate-y-1/2 
                        bg-orange-500 text-white shadow-md rounded-full p-3 z-10 hover:bg-orange-600 transition">‹</button>
                    <button class="scroll-btn next absolute right-0 top-1/2 -translate-y-1/2 
                        bg-orange-500 text-white shadow-md rounded-full p-3 z-10 hover:bg-orange-600 transition">›</button>

                    <div class="slider flex snap-x snap-mandatory overflow-x-auto space-x-6 no-scrollbar px-10">
                        <?php $__currentLoopData = $showcase; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('berita.show', $item->id)); ?>" 
                           class="block snap-start shrink-0 w-[280px] sm:w-[320px] bg-white rounded-xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300">
                    
                            <div class="h-40 overflow-hidden">
                                <img src="<?php echo e(asset('storage/' . $item->konten)); ?>" 
                                     alt="<?php echo e($item->judul); ?>" 
                                     class="object-cover w-full h-full">
                            </div>
                    
                            <div class="p-4">
                                <p class="text-sm text-[#f97300] font-medium mb-1">
                                    <?php echo e($item->created_at->format('d F Y')); ?>

                                </p>
                                <h3 class="text-base font-extrabold text-black mb-1">
                                    <?php echo e($item->judul); ?>

                                </h3>
                                <p class="text-sm text-gray-700 mb-3">
                                    <?php echo e(Str::limit(strip_tags($item->isi), 100)); ?>

                                </p>
                            </div>
                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </section>

        <section class="pt-16 pb-20 bg-white text-black">
            <div class="max-w-7xl mx-auto px-4 md:px-8">
                <div class="flex items-center gap-2 mb-6">
                    <img src="<?php echo e(asset('images/Shape 2.webp')); ?>" alt="Ikon" class="w-4 h-6 object-contain">
                    <h2 class="text-xl md:text-2xl font-bold italic text-black">
                        Info Event & Seminar Vokasi
                    </h2>
                </div>

                <div class="slider-container relative">
                    <button class="scroll-btn prev absolute left-0 top-1/2 -translate-y-1/2 
                        bg-orange-500 text-white shadow-md rounded-full p-3 z-10 hover:bg-orange-600 transition">‹</button>
                    <button class="scroll-btn next absolute right-0 top-1/2 -translate-y-1/2 
                        bg-orange-500 text-white shadow-md rounded-full p-3 z-10 hover:bg-orange-600 transition">›</button>

                    <div class="slider flex snap-x snap-mandatory overflow-x-auto space-x-6 no-scrollbar px-10">
                        <?php $__currentLoopData = $info; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('berita.show', $item->id)); ?>" 
                           class="block snap-start shrink-0 w-[280px] sm:w-[320px] bg-white rounded-xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300">
                    
                            <div class="h-40 overflow-hidden">
                                <img src="<?php echo e(asset('storage/' . $item->konten)); ?>" 
                                     alt="<?php echo e($item->judul); ?>" 
                                     class="object-cover w-full h-full">
                            </div>
                    
                            <div class="p-4">
                                <p class="text-sm text-[#f97300] font-medium mb-1">
                                    <?php echo e($item->created_at->format('d F Y')); ?>

                                </p>
                                <h3 class="text-base font-extrabold text-black mb-1">
                                    <?php echo e($item->judul); ?>

                                </h3>
                                <p class="text-sm text-gray-700 mb-3">
                                    <?php echo e(Str::limit(strip_tags($item->isi), 100)); ?>

                                </p>
                            </div>
                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </section>

    </div>
</section>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<script>
    document.querySelectorAll(".slider-container").forEach(container => {
        const slider = container.querySelector(".slider");
        const prev = container.querySelector(".scroll-btn.prev");
        const next = container.querySelector(".scroll-btn.next");

        prev.addEventListener("click", () => {
            const cardWidth = slider.children[0].offsetWidth + 24; // 24px = gap-6
            slider.scrollBy({ left: -cardWidth, behavior: "smooth" });
        });

        next.addEventListener("click", () => {
            const cardWidth = slider.children[0].offsetWidth + 24;
            slider.scrollBy({ left: cardWidth, behavior: "smooth" });
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/spdvc.radiatorsprings.id/resources/views/berita.blade.php ENDPATH**/ ?>