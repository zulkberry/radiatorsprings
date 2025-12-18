<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.public')] class extends Component {
    //
};

?>

<div>
    <section class="max-w-6xl h-163 mx-auto bg-white rounded-xl shadow px-8 py-10 mt-15">
        <h2 class="text-2xl font-bold italic text-black mb-8 flex items-center">
            <img src="{{ asset('images/Shape 2.webp') }}" class="h-8 mr-2" alt="">
            Hubungi Kami :
        </h2>

        <div class="grid md:grid-cols-2 gap-10 items-start">
            <div class="space-y-5">

                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/Icon 6.webp') }}" class="h-6" alt="WA">
                    <span class="text-lg font-semibold text-gray-800">
                        {{ $nomor->phone_number ?? '089630731281' }}
                    </span>
                </div>

                <div class="flex items-start space-x-3">
                    <img src="{{ asset('images/Icon 7.webp') }}" class="h-6 mt-1" alt="Maps">
                    <div>
                        <p class="text-lg font-bold text-[var(--spd-orange)]">SPDVC</p>
                        <p class="text-sm italic text-gray-700 leading-snug">
                            Blok, Jl. Affandi No.18 CTX, Kabupaten Sleman, <br>
                            Daerah Istimewa Yogyakarta 55281
                        </p>
                    </div>
                </div>

                <!-- Google Maps -->
                <div class="mt-6">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.242136864389!2d110.3908648740492!3d-7.764126477003776!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a59b64c5e17f1%3A0x491317cfbcb74c0b!2sSPD%20Speedometer!5e0!3m2!1sen!2sid!4v1760216566652!5m2!1sen!2sid" 
                        width="100%" 
                        height="300" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        class="rounded-lg shadow-lg">
                    </iframe>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 md:px-8 md:py-4 border border-gray-200">
                <h3 class="text-xl font-bold mb-3 text-center text-[var(--spd-orange)]">Kirim Pesan</h3>

                <form action="#" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold mb-1 text-gray-700">Nama</label>
                            <input type="text" name="nama" placeholder="Masukkan nama Anda.." 
                                class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold mb-1 text-gray-700">No. WhatsApp</label>
                            <input type="text" name="whatsapp" placeholder="Masukkan nomor WhatsApp Anda.." 
                                class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Email</label>
                        <input type="email" name="email" placeholder="Masukkan email Anda.." 
                            class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Subject</label>
                        <input type="text" name="subject" placeholder="Masukkan subject.." 
                            class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1 text-gray-700">Pesan</label>
                        <textarea name="pesan" rows="4" placeholder="Masukkan pesan Anda.." 
                            class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-orange-500"></textarea>
                    </div>

                    <div class="text-center pt-2">
                        <button type="submit" 
                            class="bg-orange-500 hover:bg-orange-600 text-white font-bold px-6 py-2 rounded-full transition duration-200">
                            KIRIM PESAN
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>