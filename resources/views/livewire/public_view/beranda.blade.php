<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Review;

new #[Layout('components.layouts.public')] class extends Component {

    public $reviews;

    public function mount()
    {
        // Ambil data testimoni dari database
        $this->reviews = Review::latest()->get();
    }
};
?>

<div>
    {{-- HERO SECTION --}}
    <section class="relative w-full h-auto md:h-[450px] overflow-hidden">
        <img src="{{ asset('images/Foto 1.webp') }}" alt="Foto Diskusi"
             class="absolute inset-0 w-full h-auto object-right z-0" />

        <img src="{{ asset('images/BG 1.webp') }}" alt="Overlay Orange"
             class="absolute left-0 top-0 h-full z-10 pointer-events-none" />

        <div class="relative z-20 h-full flex items-center px-6 md:px-20">
            <div class="text-white max-w-md">
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-poppins italic font-bold leading-snug drop-shadow mb-24">
                    “Menghubungkan<br>Pendidikan Vokasi<br>dengan Dunia Industri”
                </h1>

                <div class="mt-6 flex justify-center gap-3 max-w-full flex-nowrap">

                    {{-- BUTTON AJUKAN KERJA SAMA (MODAL) --}}
                    <a href="{{ route('program') }}" class="inline-flex items-center justify-center w-[220px] h-[48px] text-white font-poppins font-bold leading-none rounded-md shadow-md"
                        style="background-image: url('{{ asset('images/Button 1.webp') }}'); background-size: cover; background-position: center;">
                        <span class="-mt-[10px]">Ajukan Kerja Sama</span>
                    </a>

                    {{-- MODAL PROGRAM
                    <div id="programModal" class="fixed inset-0 bg-black bg-opacity-60 hidden z-50 flex items-center justify-center">
                        <div class="bg-white rounded-2xl shadow-lg max-w-lg w-full p-8 relative">
                            <button onclick="closeProgramModal()" class="absolute top-3 right-3 text-gray-600 hover:text-black text-2xl">&times;</button>

                            <h3 class="text-center text-2xl font-bold mb-6 text-gray-800">Pilih Program Kerja Sama</h3>

                            <div class="grid grid-cols-2 gap-4">
                                <a href="{{ route('program.teaching') }}" class="flex flex-col items-center p-4 border rounded-xl hover:bg-orange-100 transition">
                                    <img src="{{ asset('images/Icon 1.webp') }}" class="h-14 mb-3" alt="">
                                    <p class="font-bold text-gray-800 text-center">Teaching Factory</p>
                                </a>

                                <a href="{{ route('program.magang') }}" class="flex flex-col items-center p-4 border rounded-xl hover:bg-orange-100 transition">
                                    <img src="{{ asset('images/Icon 2.webp') }}" class="h-14 mb-3" alt="">
                                    <p class="font-bold text-gray-800 text-center">Magang Bersertifikat</p>
                                </a>

                                <a href="{{ route('program.karir') }}" class="flex flex-col items-center p-4 border rounded-xl hover:bg-orange-100 transition">
                                    <img src="{{ asset('images/Icon 3.webp') }}" class="h-14 mb-3" alt="">
                                    <p class="font-bold text-gray-800 text-center">Career Development</p>
                                </a>

                                <a href="{{ route('program.training') }}" class="flex flex-col items-center p-4 border rounded-xl hover:bg-orange-100 transition">
                                    <img src="{{ asset('images/Icon 4.webp') }}" class="h-14 mb-3" alt="">
                                    <p class="font-bold text-gray-800 text-center">Training & Sertifikasi</p>
                                </a>
                            </div>
                        </div>
                    </div> --}}

                    <a href="https://wa.me/6289630731281" target="_blank"
                       class="inline-flex items-center justify-center w-[220px] h-[48px] text-orange-600 font-poppins font-bold px-5 py-2"
                       style="background-image: url('{{ asset('images/Button 2.webp') }}'); background-size: cover; background-position: center;">
                        <span class="-mt-[10px]">Jadwalkan Konsultasi</span>
                    </a>

                </div>
            </div>
        </div>
    </section>

    {{-- SECTION PROGRAM KERJASAMA --}}
    <section class="py-16 bg-gray-50">
        <div class="px-4 max-w-7xl mx-auto text-center">

            <div class="mb-6">
                <div class="relative inline-block text-left">
                    <img src="{{ asset('images/Shape 1.webp') }}" alt="PROGRAM background" class="h-[64px] md:h-[80px]">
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
                    <img src="{{ asset('images/Icon 1.webp') }}" alt="Teaching Factory" class="h-20 mb-10">
                    <h4 class="text-black text-xl font-bold">Teaching Factory</h4>
                    <p class="text-base text-gray-600 mt-2">Pembelajaran Berbasis Industri</p>
                </div>

                <div class="bg-white shadow-md rounded-xl p-6 min-h-[310px] flex flex-col items-center justify-center">
                    <img src="{{ asset('images/Icon 2.webp') }}" alt="Magang Bersertifikat" class="h-20 mb-10">
                    <h4 class="text-black text-xl font-bold">Magang Bersertifikat</h4>
                </div>

                <div class="bg-white shadow-md rounded-xl p-6 min-h-[310px] flex flex-col items-center justify-center">
                    <img src="{{ asset('images/Icon 3.webp') }}" alt="Career Development" class="h-20 mb-10">
                    <h4 class="text-black text-xl font-bold">Career Development</h4>
                </div>

                <div class="bg-white shadow-md rounded-xl p-6 min-h-[310px] flex flex-col items-center justify-center">
                    <img src="{{ asset('images/Icon 4.webp') }}" alt="Training dan Sertifikasi" class="h-20 mb-10">
                    <h4 class="text-black text-xl font-bold">Training dan Sertifikasi</h4>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION KEUNGGULAN --}}
    <section class="relative py-16 px-4 w-full mx-full"
             style="background-image: url('{{ asset('images/Shape 3.webp') }}'); background-repeat: no-repeat; background-size: 100% auto; background-position: bottom left;">
        <h2 class="text-2xl md:text-4xl font-montserrat font-bold italic text-black mb-6">
            <img src="{{ asset('images/Shape 2.webp') }}" alt="" class="inline-block w-8 mr-2 align-middle">
            <span>Keunggulan Bermitra Dengan Kami</span>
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

    {{-- SECTION TESTIMONI --}}
    <section class="bg-gray-100 py-24 px-4">
        <div class="max-w-6xl mx-auto text-left relative">

            <h2 class="text-2xl md:text-4xl font-montserrat font-bold italic text-black mb-6">
                <img src="{{ asset('images/Shape 2.webp') }}" alt="" class="inline-block w-8 mr-2 align-middle">
                <span>Testimoni dari Sekolah, Universitas, dan Industri</span>
            </h2>

            <div class="relative w-full overflow-hidden">
                <div id="carousel-items" class="flex transition-transform duration-700 ease-in-out w-full">
                    @foreach ($reviews->chunk(3) as $chunk)
                        <div class="flex w-full shrink-0 justify-center gap-4">
                            @foreach ($chunk as $t)
                                <div class="w-full sm:w-1/2 lg:w-1/3 px-2 box-border">
                                    <div class="bg-white p-6 rounded-xl shadow-md flex flex-col items-center text-center min-h-[300px] max-w-[320px] mx-auto">
                                        
                                        <img src="{{ $t->profil ? asset('storage/'.$t->profil) : asset('images/default.png') }}"
                                             alt="Profile"
                                             class="w-16 h-16 rounded-full object-cover border-2 border-white shadow-md">

                                        <div class="flex justify-center mb-2 text-yellow-400 mt-2">
                                            @for ($i = 0; $i < ($t->rating ?? 5); $i++)
                                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                                    <path d="M10 15l-5.878 3.09 1.122-6.545L.487 6.91l6.561-.955L10 0l2.952 5.955 6.561.955-4.757 4.635 1.122 6.545z"/>
                                                </svg>
                                            @endfor
                                        </div>

                                        <p class="font-bold text-sm text-gray-700 mt-6 mb-5">“{{ $t->review }}”</p>

                                        <p class="italic text-gray-800 text-[13px] mt-auto">– {{ $t->nama }} –</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <button onclick="prevSlide()" class="absolute top-1/2 -translate-y-1/2 left-0 bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-2 rounded-full shadow">←</button>
                <button onclick="nextSlide()" class="absolute top-1/2 -translate-y-1/2 right-0 bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-2 rounded-full shadow">→</button>
            </div>
        </div>
    </section>

    <script>
        const carousel = document.getElementById('carousel-items');
        const totalSlides = carousel ? carousel.children.length : 0;
        let currentSlide = 0;

        function updateCarousel() {
            if (!carousel) return;
            const offset = currentSlide * 100;
            carousel.style.transform = `translateX(-${offset}%)`;
        }

        function nextSlide() {
            if (!carousel) return;
            currentSlide = (currentSlide + 1) % totalSlides;
            updateCarousel();
        }

        function prevSlide() {
            if (!carousel) return;
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateCarousel();
        }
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

</div>
