<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.public')] class extends Component {
    //
}; ?>

<div>
    <a href="/program" class="text-gray-500 font-semibold hover:underline">&larr; Kembali</a>

    <div class="max-w-6xl mx-auto px-4 py-6 text-[15px] leading-relaxed">

        <div class="text-center mt-4">
            <div class="relative inline-block">
                <img src="{{ asset('images/sertif.png') }}" 
                    alt="Judul Background" 
                    class="h-[96px] md:h-[100px] lg:h-[144px]">
            </div>
        </div>

        <!-- Bagian Konten -->
        <div class="space-y-6">
            <!-- Deskripsi -->
            <div>
                <div class="flex items-center space-x-2 mb-1">
                    <img src="{{ asset('images/Shape 2.webp') }}" class="h-5" alt="icon">
                    <p class="font-bold italic text-black">Mempersiapkan Siswa/Mahasiswa Siap Kerja Lewat Pengalaman Nyata</p>
                </div>
                <p>SPDVC menawarkan program magang terstruktur dengan dua jalur pilihan yang dapat disesuaikan dengan tujuan pembelajaran siswa.</p>
            </div>

            <!-- Jalur Reguler -->
            <div>
                <div class="flex items-center space-x-2 mb-1">
                    <img src="{{ asset('images/Shape 2.webp') }}" class="h-5" alt="icon">
                    <p class="font-bold italic text-black">Jalur Reguler</p>
                </div>
                <p><strong>Tujuan:</strong> Memberikan pengalaman kerja dasar di unit-unit fungsional industri.</p>
                <ul class="list-disc pl-5">
                    <li><strong>Durasi:</strong> 3 bulan, 6 bulan, dan 12 bulan</li>
                    <li><strong>Divisi Tersedia:</strong> Produksi, Operasional, Marketing, Konten Kreatif, Human Resources, Finance, IT, dan R&D</li>
                    <li><strong>Kegiatan:</strong> Observasi, asistensi, eksekusi tugas-tugas rutin</li>
                    <li><strong>Output:</strong> Laporan magang & evaluasi kinerja</li>
                </ul>
            </div>

            <!-- Jalur Capstone -->
            <div>
                <div class="flex items-center space-x-2 mb-1">
                    <img src="{{ asset('images/Shape 2.webp') }}" class="h-5" alt="icon">
                    <p class="font-bold italic text-black">Jalur Projek Akhir (Capstone Internship)</p>
                </div>
                <p><strong>Tujuan:</strong> Memberi tantangan akhir berupa proyek nyata yang dapat dijadikan portofolio.</p>
                <ul class="list-disc pl-5">
                    <li><strong>Penguasaan Individu atau Tim:</strong> Contoh: pembuatan alat ukur kecepatan digital, sistem tracking produksi, katalog online produk</li>
                    <li><strong>Pendampingan:</strong> Mentor dari teknisi ahli + supervisor</li>
                    <li><strong>Output:</strong> Prototype, presentasi hasil, dan pitching ke mitra industri</li>
                </ul>
            </div>

            <!-- Contoh Proyek -->
            <div>
                <div class="flex items-center space-x-2 mb-1">
                    <img src="{{ asset('images/Shape 2.webp') }}" class="h-5" alt="icon">
                    <p class="font-bold italic text-black">Contoh Hasil Proyek:</p>
                </div>
                <ul class="list-disc pl-5">
                    <li>Speedometer berbasis IoT</li>
                    <li>Sistem reservasi online untuk bengkel</li>
                    <li>ERP untuk perusahaan manufaktur</li>
                </ul>
            </div>

            <!-- Syarat -->
            <div>
                <div class="flex items-center space-x-2 mb-1">
                    <img src="{{ asset('images/Shape 2.webp') }}" class="h-5" alt="icon">
                    <p class="font-bold italic text-black">Syarat & Alur Pendaftaran:</p>
                </div>
                <ul class="list-disc pl-5">
                    <li>Pengajuan oleh SMK/Universitas</li>
                    <li>Seleksi siswa oleh SPDVC (psikotes/tes minat)</li>
                    <li>Penempatan dan kontrak pelatihan</li>
                    <li>Monitoring & laporan berkala</li>
                </ul>
            </div>

            <!-- Tombol Ajukan Magang -->
            <div class="text-center mt-6">
                <a href="#"
                    class="bg-orange-500 text-white px-6 py-3 rounded font-semibold hover:bg-orange-600 transition text-center">
                    Ajukan Magang
                </a>
            </div>
        </div>
    </div>
</div>
