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
                <img src="{{ asset('images/treni.png') }}" 
                    alt="Judul Background" 
                    class="h-[64px] md:h-[80px] lg:h-[96px]">
            </div>
        </div>

        <div class="py-6 space-y-6 text-justify">
            <div>
                <div class="flex items-center space-x-2 mb-1">
                    <img src="{{ asset('images/Shape 2.webp') }}" class="h-5" alt="icon">
                    <p class="font-bold italic text-black">Meningkatkan Daya Saing Melalui Kompetensi Tersertifikasi</p>
                </div>
                <p>SPDVC menyelenggarakan pelatihan dan sertifikasi keahlian vokasi yang dirancang sesuai kebutuhan industri terkini.</p>
            </div>

            <div>
                <div class="flex items-center space-x-2 mb-1">
                    <img src="{{ asset('images/Shape 2.webp') }}" class="h-5" alt="icon">
                    <p class="font-bold italic text-black">Daftar Pelatihan:</p>
                </div>
                <ul class="list-disc pl-5">
                    <li>Otomotif</li>
                    <li>Elektronika</li>
                    <li>Komunikasi</li>
                    <li>Marketing & Branding</li>
                </ul>
            </div>

            <div>
                <div class="flex items-center space-x-2 mb-1">
                    <img src="{{ asset('images/Shape 2.webp') }}" class="h-5" alt="icon">
                    <p class="font-bold italic text-black">Sertifikasi Industri:</p>
                </div>
                <ul class="list-disc pl-5">
                    <li>Sertifikasi internal SPDVC</li>
                    <li>Pelatihan pra-sertifikasi BNSP</li>
                </ul>
            </div>

            <div>
                <div class="flex items-center space-x-2 mb-1">
                    <img src="{{ asset('images/Shape 2.webp') }}" class="h-5" alt="icon">
                    <p class="font-bold italic text-black">Jadwal & Skema Biaya:</p>
                </div>
                <ul class="list-disc pl-5">
                    <li>Pelatihan dibuka secara reguler dan on-demand</li>
                    <li>Biaya subsidi untuk mitra SMK/Universitas</li>
                    <li>Disediakan sertifikat pelatihan</li>
                </ul>
            </div>
        </div>

        <div class="flex justify-center mt-6">
        <a href="#">
            <button class="bg-orange-500 text-white px-6 py-3 rounded font-semibold hover:bg-orange-600 transition">
                Ajukan Pelatihan
            </button>
        </a>
        </div>
    </div>
</div>
