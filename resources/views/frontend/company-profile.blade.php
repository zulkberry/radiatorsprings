<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Company Profile | SPD Vocational Centre</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">

    {{-- HERO SECTION --}}
    <section class="relative bg-gray-900 text-white">
        <div class="absolute inset-0 bg-black/50"></div>
        <img src="/img/spdvc-cover.jpg" class="w-full h-[380px] object-cover opacity-50">

        <div class="absolute inset-0 flex flex-col justify-center items-center text-center px-6">
            <h1 class="text-4xl font-bold mb-4">SPD Vocational Centre</h1>
            <p class="text-lg max-w-2xl">
                Empowering Skills for Future Careers
            </p>
        </div>
    </section>

    {{-- ABOUT SECTION --}}
    <section class="max-w-6xl mx-auto px-6 py-16">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">Tentang SPDVC</h2>
        <p class="text-lg leading-relaxed text-gray-700">
            SPD Vocational Centre (SPDVC) adalah pusat pelatihan vokasi yang berfokus pada pengembangan 
            kompetensi siswa, mahasiswa, dan tenaga kerja pemula agar siap menghadapi kebutuhan industri modern. 
            Dengan fasilitas lengkap dan instruktur berpengalaman, SPDVC menciptakan pengalaman 
            pembelajaran berbasis praktik dan proyek.
        </p>
    </section>

    {{-- VISI & MISI --}}
    <section class="bg-white py-16">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12">
            <div>
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Visi</h3>
                <p class="text-gray-700">
                    Menjadi pusat vokasi unggulan yang mencetak talenta profesional, kompetitif, 
                    dan siap kerja di era digital.
                </p>
            </div>

            <div>
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Misi</h3>
                <ul class="space-y-3 text-gray-700">
                    <li>• Menyediakan pelatihan berkualitas standar industri.</li>
                    <li>• Mengembangkan keterampilan praktis yang relevan.</li>
                    <li>• Menjadi jembatan antara sekolah & dunia kerja.</li>
                    <li>• Mendorong kreativitas dan inovasi peserta.</li>
                </ul>
            </div>
        </div>
    </section>

    {{-- PROGRAM UNGGULAN --}}
    <section class="py-16 bg-gray-100">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-3xl font-bold mb-10 text-gray-900">Program Unggulan</h2>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                <div class="bg-white p-6 rounded-xl shadow">
                    <h4 class="font-semibold text-xl mb-2 text-gray-900">Program Magang Industri</h4>
                    <p class="text-gray-700">
                        Memberikan pengalaman kerja nyata di dunia profesional dengan pendampingan intensif.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <h4 class="font-semibold text-xl mb-2 text-gray-900">Teaching Factory</h4>
                    <p class="text-gray-700">
                        Kolaborasi berbasis produksi antara SPDVC dan sekolah/universitas.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <h4 class="font-semibold text-xl mb-2 text-gray-900">Pelatihan Vokasi</h4>
                    <p class="text-gray-700">
                        Digital marketing, desain grafis, web development, administrasi, multimedia, dan lainnya.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <h4 class="font-semibold text-xl mb-2 text-gray-900">Sertifikasi Kompetensi</h4>
                    <p class="text-gray-700">
                        Sertifikasi resmi untuk meningkatkan daya saing peserta.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <h4 class="font-semibold text-xl mb-2 text-gray-900">Tes Psikologi Karier</h4>
                    <p class="text-gray-700">
                        Tes minat & bakat, kesiapan kerja, dan tes karier lainnya.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- FASILITAS --}}
    <section class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-3xl font-bold mb-10 text-gray-900">Fasilitas SPDVC</h2>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                <div class="p-6 border rounded-xl bg-gray-50">
                    <h4 class="font-semibold text-xl mb-2 text-gray-900">Ruang Training</h4>
                    <p class="text-gray-700">Nyaman, bersih, dan ber-AC.</p>
                </div>

                <div class="p-6 border rounded-xl bg-gray-50">
                    <h4 class="font-semibold text-xl mb-2 text-gray-900">Lab Komputer</h4>
                    <p class="text-gray-700">Didukung koneksi internet cepat.</p>
                </div>

                <div class="p-6 border rounded-xl bg-gray-50">
                    <h4 class="font-semibold text-xl mb-2 text-gray-900">Studio Multimedia</h4>
                    <p class="text-gray-700">Mendukung produksi foto & video.</p>
                </div>

                <div class="p-6 border rounded-xl bg-gray-50">
                    <h4 class="font-semibold text-xl mb-2 text-gray-900">Meeting Room</h4>
                    <p class="text-gray-700">Ruang diskusi & presentasi profesional.</p>
                </div>

            </div>
        </div>
    </section>

    {{-- VIDEO COMPANY PROFILE --}}
    <section class="py-16 bg-gray-100">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-6 text-gray-900">Video Profile SPDVC</h2>

            <div class="aspect-w-16 aspect-h-9 rounded-xl overflow-hidden shadow-lg">
                <iframe 
                    src="https://www.youtube.com/embed/VIDEO_ID"
                    class="w-full h-full"
                    allowfullscreen>
                </iframe>
            </div>

            <p class="mt-4 text-gray-700">
                (Ganti VIDEO_ID dengan link video SPDVC)
            </p>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-gray-300 py-10">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <p class="text-sm">&copy; {{ date('Y') }} SPD Vocational Centre — All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>
