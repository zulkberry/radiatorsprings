<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SPDVC - Beranda</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
   <style>
        :root {
            --spd-orange: #ff7408;
        }
    </style>
</head>
<body class="font-sans bg-white text-gray-800">

    <header class="bg-[#121212] text-white">
        <div class="max-w-9xl mx-auto flex items-center justify-between px-4 py-3">
            
            <img src="<?php echo e(asset('images/Logo SPDVC.webp')); ?>" alt="SPDVC" class="h-8 md:h-10">

            <nav class="flex space-x-6 text-sm md:text-base font-medium">
                <a href="#" class="hover:text-[var(--spd-orange)]">BERANDA</a>
                <a href="/tentang-kami" class="hover:text-[var(--spd-orange)]">TENTANG KAMI</a>
                <a href="/program" class="hover:text-[var(--spd-orange)]">PROGRAM</a>
                <a href="/berita" class="hover:text-[var(--spd-orange)]">BERITA</a>
                <a href="/kontak" class="hover:text-[var(--spd-orange)]">KONTAK</a>
                <a href="/login" class="hover:text-[var(--spd-orange)]">LOGIN</a>
            </nav>

        </div>
    </header>

    <section class="relative w-full h-auto md:h-[450px] overflow-hidden">
        <img src="<?php echo e(asset('images/Foto 1.webp')); ?>" alt="Foto Diskusi"
            class="absolute inset-0 w-full h-auto object-right z-0" />

        <img src="<?php echo e(asset('images/BG 1.webp')); ?>" alt="Overlay Orange"
            class="absolute left-0 top-0 h-full z-10 pointer-events-none" />

        <div class="relative z-20 h-full flex items-center px-6 md:px-20">
            <div class="text-white max-w-md">
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-poppins italic font-bold leading-snug drop-shadow mb-24">
                    “Menghubungkan<br>Pendidikan Vokasi<br>dengan Dunia Industri”
                </h1>
                <div class="mt-6 flex justify-center gap-3 max-w-full flex-nowrap">
<a href="#" onclick="openProgramModal(event)"
   class="inline-flex items-center justify-center w-[220px] h-[48px] text-white font-poppins font-bold leading-none rounded-md shadow-md"
   style="background-image: url('<?php echo e(asset('images/Button 1.webp')); ?>'); background-size: cover; background-position: center;">
   <span class="-mt-[10px]">Ajukan Kerja Sama</span>
</a>

<div id="programModal" class="fixed inset-0 bg-black bg-opacity-60 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-lg max-w-lg w-full p-8 relative">
        <button onclick="closeProgramModal()" class="absolute top-3 right-3 text-gray-600 hover:text-black text-2xl">&times;</button>

        <h3 class="text-center text-2xl font-bold mb-6 text-gray-800">Pilih Program Kerja Sama</h3>

        <div class="grid grid-cols-2 gap-4">
            <a href="<?php echo e(route('program.teaching-factory.create')); ?>" class="flex flex-col items-center p-4 border rounded-xl hover:bg-orange-100 transition">
                <img src="<?php echo e(asset('images/Icon 1.webp')); ?>" class="h-14 mb-3" alt="">
                <p class="font-bold text-gray-800 text-center">Teaching Factory</p>
            </a>

            <a href="<?php echo e(route('program.form.magang')); ?>" class="flex flex-col items-center p-4 border rounded-xl hover:bg-orange-100 transition">
                <img src="<?php echo e(asset('images/Icon 2.webp')); ?>" class="h-14 mb-3" alt="">
                <p class="font-bold text-gray-800 text-center">Magang Bersertifikat</p>
            </a>

            <a href="<?php echo e(route('program.form.psikologi')); ?>" class="flex flex-col items-center p-4 border rounded-xl hover:bg-orange-100 transition">
                <img src="<?php echo e(asset('images/Icon 3.webp')); ?>" class="h-14 mb-3" alt="">
                <p class="font-bold text-gray-800 text-center">Career Development</p>
            </a>

            <a href="<?php echo e(route('program.form.pelatihan')); ?>" class="flex flex-col items-center p-4 border rounded-xl hover:bg-orange-100 transition">
                <img src="<?php echo e(asset('images/Icon 4.webp')); ?>" class="h-14 mb-3" alt="">
                <p class="font-bold text-gray-800 text-center">Training & Sertifikasi</p>
            </a>
        </div>
    </div>
</div>


                   <a href="https://wa.me/6289630731281" target="_blank"
    class="inline-flex items-center justify-center w-[220px] h-[48px] text-orange-600 font-poppins font-bold px-5 py-2"
    style="background-image: url('<?php echo e(asset('images/Button 2.webp')); ?>'); background-size: cover; background-position: center;">
    <span class="-mt-[10px]">Jadwalkan Konsultasi</span>
</a>

                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="px-4 max-w-7xl mx-auto text-center">

        <div class="mb-6">
            <div class="relative inline-block text-left">
                <img src="<?php echo e(asset('images/Shape 1.webp')); ?>" alt="PROGRAM background" class="h-[64px] md:h-[80px]">
                <span class="absolute inset-0 flex items-center justify-center text-white font-poppins italic font-extrabold uppercase text-3xl md:text-6xl">
                    PROGRAM
                </span>
            </div>

            <h3 class="text-3xl md:text-6xl font-poppins italic font-extrabold text-[#111827] mt-2">
                KERJA SAMA
            </h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-white shadow-md rounded-xl p-6 min-h-[310px] flex flex-col items-center justify-center">
                <img src="<?php echo e(asset('images/Icon 1.webp')); ?>" alt="Teaching Factory" class="h-20 mb-10">
                <h4 class="text-black text-xl font-bold">Teaching Factory</h4>
                <p class="text-base text-gray-600 mt-2">Pembelajaran Berbasis Industri</p>
            </div>

            <div class="bg-white shadow-md rounded-xl p-6 min-h-[310px] flex flex-col items-center justify-center">
                <img src="<?php echo e(asset('images/Icon 2.webp')); ?>" alt="Magang Bersertifikat" class="h-20 mb-10">
                <h4 class="text-black text-xl font-bold">Magang Bersertifikat</h4>
            </div>

            <div class="bg-white shadow-md rounded-xl p-6 min-h-[310px] flex flex-col items-center justify-center">
                <img src="<?php echo e(asset('images/Icon 3.webp')); ?>" alt="Career Development" class="h-20 mb-10">
                <h4 class="text-black text-xl font-bold">Career Development</h4>            </div>

            <div class="bg-white shadow-md rounded-xl p-6 min-h-[310px] flex flex-col items-center justify-center">
                <img src="<?php echo e(asset('images/Icon 4.webp')); ?>" alt="Training dan Sertifikasi" class="h-20 mb-10">
                <h4 class="text-black text-xl font-bold">Training dan Sertifikasi</h4>            </div>
            </div>
        </section>

    <section class="relative py-16 px-4 w-full mx-full" style="background-image: url('<?php echo e(asset('images/Shape 3.webp')); ?>'); background-repeat: no-repeat; background-size: 100% auto; background-position: bottom left;">
        <h2 class="text-2xl md:text-4xl font-montserrat font-bold italic text-black mb-6">
            <img src="<?php echo e(asset('images/Shape 2.webp')); ?>" alt="" class="inline-block w-8 mr-2 align-middle">
            <h>Keunggulan Bermitra Dengan Kami</h>
        </h2>

        <div class="overflow-x-auto px-4 md:px-0">
    <div class="max-w-6xl mx-auto shadow-lg rounded-xl overflow-hidden bg-white bg-opacity-90 backdrop-blur-md">
 
            <table class="relative w-full text-sm text-gray-800 z-10">
                <thead>
                    <tr class="bg-gradient-to-r from-[#f97300] to-[#ff9900] text-white">
                        <th class="p-4 text-center text-xl md:text-3xl text-lg font-poppins font-bold">Keunggulan</th>
                        <th class="p-4 text-center text-xl md:text-3xl text-lg font-poppins font-bold">Penjelasan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-l border-orange-200">
                        <td class="p-4 text-base md:text-lg font-bold text-left bg-white border border-orange-200">
                            Berbasis Industri Nyata
                        </td>
                        <td class="p-4 text-base md:text-lg text-left bg-white border border-orange-200">
                            Program teaching factory dan magang langsung berbasis proses kerja aktual di industri.
                        </td>
                    </tr>
                    <tr class="border-t border-orange-200">
                        <td class="p-4 text-base md:text-lg font-bold text-left bg-orange-50 border border-orange-200">
                            Dua Jalur Magang Terstruktur
                        </td>
                        <td class="p-4 text-base md:text-lg text-left bg-orange-50 border border-orange-200">
                            Siswa dapat memilih jalur magang reguler atau projek akhir yang menghasilkan prototype nyata.
                        </td>
                    </tr>
                    <tr class="border-t border-orange-200">
                        <td class="p-4 text-base md:text-lg font-bold text-left bg-white border border-orange-200">
                            Asesmen Psikologi Karir
                        </td>
                        <td class="p-4 text-base md:text-lg text-left bg-white border border-orange-200">
                            Tersedia tes minat, bakat, dan kesiapan kerja untuk membantu arah karir siswa.
                        </td>
                    </tr>
                    <tr class="border-t border-orange-200">
                        <td class="p-4 text-base md:text-lg font-bold text-left bg-orange-50 border border-orange-200">
                            Pelatihan + Sertifikasi
                        </td>
                        <td class="p-4 text-base md:text-lg text-left bg-orange-50 border border-orange-200">
                            Kami menyediakan program pelatihan teknis dan soft skill lengkap dengan sertifikasi industri.
                        </td>
                    </tr>
                    <tr class="border-t border-orange-200">
                        <td class="p-4 text-base md:text-lg font-bold text-left bg-white border border-orange-200">
                            Pendampingan & Monitoring
                        </td>
                        <td class="p-4 text-base md:text-lg text-left bg-white border border-orange-200">
                            Setiap program disertai pelaporan, evaluasi, dan feedback ke sekolah/universitas serta siswa/mahasiswa.
                        </td>
                    </tr>
                    <tr class="border-t border-orange-200">
                        <td class="p-4 text-base md:text-lg font-bold text-left bg-orange-50 border border-orange-200">
                            Akses Penyaluran Kerja
                        </td>
                        <td class="p-4 text-base md:text-lg text-left bg-orange-50 border border-orange-200">
                            Lulusan program kami diprioritaskan untuk rekrutmen internal dan mitra industri.
                        </td>
                    </tr>
        </tbody>
    </table>
    </div>
</div>
</section>

<section class="bg-gray-100 py-24 px-4">
    <div class="max-w-6xl mx-auto text-left relative">

        <h2 class="text-2xl md:text-4xl font-montserrat font-bold italic text-black mb-6">
            <img src="<?php echo e(asset('images/Shape 2.webp')); ?>" alt="" class="inline-block w-8 mr-2 align-middle">
            <h>Testimoni dari Sekolah, Universitas, dan Industri</h>
        </h2>

        <div class="relative w-full overflow-hidden">
            <div id="carousel-items" class="flex transition-transform duration-700 ease-in-out w-full">
                <?php $__currentLoopData = $reviews->chunk(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex w-full shrink-0 justify-center gap-4">
                        <?php $__currentLoopData = $chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="w-full sm:w-1/2 lg:w-1/3 px-2 box-border">
                                <div class="bg-white p-6 rounded-xl shadow-md flex flex-col items-center text-center min-h-[300px] max-w-[320px] mx-auto">
                                    
                                    <img src="<?php echo e($t->profil ? asset('storage/'.$t->profil) : asset('images/default.png')); ?>"
                                         alt="Profile"
                                         class="w-16 h-16 rounded-full object-cover border-2 border-white shadow-md">

                                    <div class="flex justify-center mb-2 text-yellow-400 mt-2">
                                        <?php for($i = 0; $i < ($t->rating ?? 5); $i++): ?>
                                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                                <path d="M10 15l-5.878 3.09 1.122-6.545L.487 6.91l6.561-.955L10 0l2.952 5.955 6.561.955-4.757 4.635 1.122 6.545z"/>
                                            </svg>
                                        <?php endfor; ?>
                                    </div>

                                    
                                    <p class="font-bold text-sm text-gray-700 mt-6 mb-5">“<?php echo e($t->review); ?>”</p>

                                    
                                    <p class="italic text-gray-800 text-[13px] mt-auto">– <?php echo e($t->nama); ?> –</p>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <button onclick="prevSlide()" class="absolute top-1/2 -translate-y-1/2 left-0 bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-2 rounded-full shadow">←</button>
            <button onclick="nextSlide()" class="absolute top-1/2 -translate-y-1/2 right-0 bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-2 rounded-full shadow">→</button>
        </div>
    </div>
</section>

<script>
    const carousel = document.getElementById('carousel-items');
    const totalSlides = carousel.children.length;
    let currentSlide = 0;

    function updateCarousel() {
        const offset = currentSlide * 100;
        carousel.style.transform = `translateX(-${offset}%)`;
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % totalSlides;
        updateCarousel();
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
        updateCarousel();
    }

    // setInterval(nextSlide, 8000);
</script>

<script>
    function openProgramModal(event) {
        event.preventDefault();
        const modal = document.getElementById("programModal");
        if (modal) modal.classList.remove("hidden");
    }

    function closeProgramModal() {
        const modal = document.getElementById("programModal");
        if (modal) modal.classList.add("hidden");
    }
</script>

    <footer class="bg-[#121212] text-white text-center py-4">
        <p>@2025 SPD Vocational Centre. All rights reserved.</p>
    </footer>

</body>
</html>
<?php /**PATH /www/wwwroot/spdvc.radiatorsprings.id/resources/views/welcome.blade.php ENDPATH**/ ?>