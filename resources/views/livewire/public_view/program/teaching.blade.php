<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.public')] class extends Component {
    //
}; ?>

<div>
    <a href="/program" class="text-gray-500 font-semibold hover:underline">&larr; Kembali</a>
    <div class="max-w-6xl mx-auto px-4 pt-6 text-start text-[15px] leading-relaxed">

        <div class="text-center mt-4">
            <div class="relative inline-block">
                <img src="{{ asset('images/teaching (1).png') }}" 
                    alt="Judul Background" 
                    class="h-[96px] md:h-[100px] lg:h-[144px]">
            </div>
        </div>

        <div class="py-6 space-y-6 text-justify">
            <!-- Bagian 1 -->
            <div>
                <h4 class="font-bold text-black mb-1 flex items-center gap-2">
                    <img src="{{ asset('images/Shape 2.webp') }}" alt="Icon Kecil" class="w-5 h-5">
                    Integrasi Kurikulum & Dunia Industri Nyata
                </h4>
                <p>
                    Program Teaching Factory (TeFa) merupakan kolaborasi pembelajaran berbasis industri yang terintegrasi dengan kegiatan produksi nyata di lingkungan industri mitra SPDVC.
                </p>
            </div>

            <!-- Bagian 2 -->
            <div>
                <h4 class="font-bold text-black mb-1 flex items-center gap-2">
                    <img src="{{ asset('images/Shape 2.webp') }}" alt="Icon Kecil" class="w-5 h-5">
                    Fitur Utama:
                </h4>
                <ul class="list-disc list-inside space-y-1">
                    <li><strong>Sinkronisasi Kurikulum:</strong> Pembelajaran disesuaikan dengan standar industri.</li>
                    <li><strong>Praktik Produksi Nyata:</strong> Siswa terlibat langsung dalam produksi dan pengendalian mutu.</li>
                    <li><strong>Instruktur Gabungan:</strong> Kombinasi guru/dosen dan teknisi dari industri.</li>
                    <li><strong>Target Output:</strong> Produk/jasa riil siap dijual ke konsumen.</li>
                </ul>
            </div>

            <!-- Bagian 3 -->
            <div>
                <h4 class="font-bold text-black mb-1 flex items-center gap-2">
                    <img src="{{ asset('images/Shape 2.webp') }}" alt="Icon Kecil" class="w-5 h-5">
                    Fasilitas & Skema:
                </h4>
                <ul class="list-disc list-inside space-y-1">
                    <li>Bengkel kerja bersama</li>
                    <li>Mini factory</li>
                    <li>SOP kerja industri</li>
                    <li>Jadwal rotasi praktik siswa</li>
                    <li>Evaluasi berkala</li>
                </ul>
            </div>

            <!-- Bagian 4 -->
            <div>
                <h4 class="font-bold text-black mb-1 flex items-center gap-2">
                    <img src="{{ asset('images/Shape 2.webp') }}" alt="Icon Kecil" class="w-5 h-5">
                    Contoh Teaching Factory yang kami tangani:
                </h4>
                <ul class="list-disc list-inside space-y-1">
                    <li>SMK N 2 Depok Sleman Yogyakarta</li>
                    <li>SMK ISS Wonosari</li>
                    <li>SMK Budi Utomo Jombang</li>
                </ul>
            </div>

            <div class="flex justify-center mt-6">
                <a href="#" class="bg-orange-500 text-white py-2 px-4 rounded hover:bg-orange-600">
                    Ajukan Teaching Factory
                </a>
            </div>
        </div>
    </div>
</div>