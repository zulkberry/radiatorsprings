<?php $__env->startSection('content'); ?>
    
    <section class="max-w-4xl mx-auto text-center space-y-8">
        <div class="px-4 max-w-7xl mx-auto text-center">
            <div class="text-center mt-4">
                <div class="relative inline-block">
                    <img src="<?php echo e(asset('images/Visi.png')); ?>" 
                         alt="Judul Background" 
                         class="h-[120px] md:h-[120px] lg:h-[164px]">
                </div>
            </div>
            <p class="mt-4 text-lg leading-relaxed">
                Menjadi pusat pengembangan vokasi unggulan yang menghubungkan dunia pendidikan dengan dunia industri melalui pembelajaran berbasis praktik, pelatihan keahlian, dan pengembangan karir yang berkelanjutan.
            </p>

        <div class="px-4 max-w-7xl mx-auto text-center">
            <div class="text-center mt-4">
                <div class="relative inline-block">
                    <img src="<?php echo e(asset('images/Misi.png')); ?>" 
                         alt="Judul Background" 
                         class="h-[120px] md:h-[120px] lg:h-[164px]">
                </div>
            </div>
            <ol class="mt-4 text-left space-y-2 text-lg list-decimal list-inside">
                <li><strong>Menyelenggarakan program teaching factory</strong> yang relevan dengan kebutuhan industri modern.</li>
                <li><strong>Membuka akses magang berkualitas</strong> bagi siswa/mahasiswa vokasi dengan sistem yang terstruktur dan terukur.</li>
                <li><strong>Menyediakan layanan asesmen dan pengembangan karir</strong> melalui tes psikologi dan penyaluran kerja.</li>
                <li><strong>Mengembangkan pusat pelatihan dan sertifikasi</strong> yang meningkatkan daya saing lulusan vokasi.</li>
                <li><strong>Membangun kemitraan strategis</strong> dengan sekolah, industri, dan lembaga sertifikasi untuk memperkuat ekosistem vokasi di Indonesia.</li>
            </ol>
        </div>
    </section>

        <div class="px-4 max-w-7xl mx-auto text-center">
            <div class="text-centar mt-4">
                <div class="relative inline-block">
                    <img src="<?php echo e(asset('images/Sejarah.png')); ?>" 
                         alt="Judul Background" 
                         class="h-[120px] md:h-[120px] lg:h-[164px]">
                </div>
            </div>

<div class="max-w-7xl mx-auto px-4 md:px-8 text-left"> 
    <p class="text-lg leading-relaxed text-justify">
        <strong>SPD Vocational Centre</strong> lahir dari kebutuhan untuk menjembatani kesenjangan antara kurikulum vokasi dengan tuntutan dunia kerja yang dinamis dan kompetitif. Berawal dari kolaborasi SPD Speedometer dengan beberapa SMK dan Universitas sejak tahun 2017, kami menyadari bahwa:
    </p>

    <ol class="text-lg space-y-2 list-decimal list-inside">
        <li>Banyak siswa SMK/ mahasiswa vokasi yang <strong>belum siap kerja</strong> meskipun memiliki dasar teori kuat.</li>
        <li>Industri membutuhkan <strong>lulusan vokasi yang siap pakai</strong>, tangguh, dan adaptif.</li>
        <li>Sekolah membutuhkan mitra industri untuk <strong>teaching factory, magang, dan pelatihan kompetensi</strong>.</li>
    </ol>

    <p class="text-lg leading-relaxed text-justify">
        Sejak itulah, SPD Vocational Centre dikembangkan sebagai wadah formal untuk:
    </p>

    <ol class="text-lg space-y-2 list-decimal list-inside">
        <li>Menyusun kurikulum kolaboratif</li>
        <li>Memberi ruang praktik nyata bagi siswa dan mahasiswa</li>
        <li>Menyediakan pelatihan dan tes karier berbasis psikologi industri organisasi</li>
        <li>Menyalurkan lulusan ke dunia kerja sesuai potensi dan minat mereka</li>
    </ol>
    
</div>

<!-- SECTION: Company Profile -->
<section class="py-16">
    <div class="max-w-4xl mx-auto px-6 text-center">

        <!-- JUDUL -->
        <div class="inline-block px-6 py-1 bg-gradient-to-r from-orange-500 to-orange-600 text-white font-bold text-xl rounded-md">
            Company Profile
        </div>

        <h2 class="text-3xl font-extrabold mt-4 mb-8">SPD Vocational Centre</h2>

        <p class="text-gray-700 leading-relaxed mb-10">
            Untuk memberikan gambaran lengkap mengenai visi, program, fasilitas, dan layanan SPD Vocational Centre, 
            berikut adalah dokumen dan video profil resmi yang dapat Anda lihat.
        </p>

        <!-- VIDEO PROFIL -->
       <div class="w-full max-w-5xl mx-auto mt-6">
    <iframe 
        width="100%" 
        height="450"
        src="https://www.youtube.com/embed/cYXCEsoDPos"
        title="Video Profile SPDVC"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        allowfullscreen>
    </iframe>
</div>


        <!-- DOWNLOAD COMPANY PROFILE PDF -->
        <div class="mt-8">
            <h3 class="text-xl font-semibold mb-3">Download Company Profile (PDF)</h3>
            <a 
                href="/pdf/company-profile.pdf" 
                target="_blank"
                class="inline-block bg-orange-600 hover:bg-orange-700 text-white font-semibold px-6 py-3 rounded-lg shadow transition">
                📄 Download PDF
            </a>
        </div>

    </div>



    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/spdvc.radiatorsprings.id/resources/views/tentang-kami.blade.php ENDPATH**/ ?>