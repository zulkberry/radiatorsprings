<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\Berita;

new #[Layout('components.layouts.public')] class extends Component {

    public $liputan;
    public $showcase;
    public $info;

    public function mount()
    {
        $this->liputan   = Berita::where('kategori', 'liputan')->latest()->get();
        $this->showcase  = Berita::where('kategori', 'showcase')->latest()->get();
        $this->info      = Berita::where('kategori', 'info')->latest()->get();
    }
};

?>

<div>
    <section class="pt-24 pb-28 bg-white text-black">
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            
            <div class="text-center mb-16">
                <div class="relative inline-block">
                    <img src="{{ asset('images/zsdxf.png') }}" 
                        alt="Judul Background" 
                        class="h-[120px] md:h-[120px] lg:h-[164px]"
                        onerror="this.onerror=null;this.src='{{ asset('images/berita.png') }}';">
                </div>
            </div>

            <!-- LIPUTAN -->
            <section class="pt-16 pb-20 bg-white text-black">
                <div class="max-w-7xl mx-auto px-4 md:px-8">
                    <div class="flex items-center gap-2 mb-6">
                        <img src="{{ asset('images/Shape 2.webp') }}" alt="Ikon" class="w-4 h-6 object-contain">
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
                            @foreach ($liputan as $item)
                            <a href="{{ route('berita.show', $item->id) }}" 
                            class="block snap-start shrink-0 w-[280px] sm:w-[320px] bg-white rounded-xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300">
                        
                                <div class="h-40 overflow-hidden">
                                    <img src="{{ asset($item->konten) }}" alt="{{ $item->judul }}" class="object-cover w-full h-full">
                                </div>
                        
                                <div class="p-4">
                                    <p class="text-sm text-[#f97300] font-medium mb-1">
                                        {{ $item->created_at->format('d F Y') }}
                                    </p>
                                    <h3 class="text-base font-extrabold text-black mb-1">
                                        {{ $item->judul }}
                                    </h3>
                                    <p class="text-sm text-gray-700 mb-3">
                                        {{ Str::limit(strip_tags($item->isi), 100) }}
                                    </p>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <!-- SHOWCASE -->
            <section class="pt-16 pb-20 bg-white text-black">
                <div class="max-w-7xl mx-auto px-4 md:px-8">
                    <div class="flex items-center gap-2 mb-6">
                        <img src="{{ asset('images/Shape 2.webp') }}" alt="Ikon" class="w-4 h-6 object-contain">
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
                            @foreach ($showcase as $item)
                            <a href="{{ route('berita.show', $item->id) }}" 
                            class="block snap-start shrink-0 w-[280px] sm:w-[320px] bg-white rounded-xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300">
                        
                                <div class="h-40 overflow-hidden">
                                    <img src="{{ asset($item->konten) }}" alt="{{ $item->judul }}" class="object-cover w-full h-full">
                                </div>
                        
                                <div class="p-4">
                                    <p class="text-sm text-[#f97300] font-medium mb-1">
                                        {{ $item->created_at->format('d F Y') }}
                                    </p>
                                    <h3 class="text-base font-extrabold text-black mb-1">
                                        {{ $item->judul }}
                                    </h3>
                                    <p class="text-sm text-gray-700 mb-3">
                                        {{ Str::limit(strip_tags($item->isi), 100) }}
                                    </p>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <!-- INFO -->
            <section class="pt-16 pb-20 bg-white text-black">
                <div class="max-w-7xl mx-auto px-4 md:px-8">
                    <div class="flex items-center gap-2 mb-6">
                        <img src="{{ asset('images/Shape 2.webp') }}" alt="Ikon" class="w-4 h-6 object-contain">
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
                            @foreach ($info as $item)
                            <a href="{{ route('berita.show', $item->id) }}" 
                            class="block snap-start shrink-0 w-[280px] sm:w-[320px] bg-white rounded-xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300">
                        
                                <div class="h-40 overflow-hidden">
                                    <img src="{{ asset($item->konten) }}" alt="{{ $item->judul }}" class="object-cover w-full h-full">
                                </div>
                        
                                <div class="p-4">
                                    <p class="text-sm text-[#f97300] font-medium mb-1">
                                        {{ $item->created_at->format('d F Y') }}
                                    </p>
                                    <h3 class="text-base font-extrabold text-black mb-1">
                                        {{ $item->judul }}
                                    </h3>
                                    <p class="text-sm text-gray-700 mb-3">
                                        {{ Str::limit(strip_tags($item->isi), 100) }}
                                    </p>
                                </div>
                            </a>
                            @endforeach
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
                const cardWidth = slider.children[0].offsetWidth + 24;
                slider.scrollBy({ left: -cardWidth, behavior: "smooth" });
            });

            next.addEventListener("click", () => {
                const cardWidth = slider.children[0].offsetWidth + 24;
                slider.scrollBy({ left: cardWidth, behavior: "smooth" });
            });
        });
    </script>
</div>
