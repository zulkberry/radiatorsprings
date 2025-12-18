<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Models\LinkKategori;
use App\Models\YtVideo;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\Testimoni;
use App\Models\Pesan;
use App\Models\KategoriHarga;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;
use App\Traits\Toast;
use App\Models\Faq;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

new #[Layout('components.layouts.public')] class extends Component {
    use Toast;

    public $name, $phone, $email, $tipe_kendaraan, $tanggal, $kota, $pesan, $group, $dataMaps;

    public function with()
    {
        return [
            'layanans' => Layanan::get(),
            'galeri' => Galeri::get(['id', 'title', 'image', 'description']),
            'keunggulan' => [
                [
                    'id' => 1,
                    'name' => 'Lebih Terang, Tidak Silau',
                    'icon' => 'Icon 1.png',
                    'desc' => 'Sudut pencahayaan akurat, tidak membahayakan pengguna jalan lain',
                ],
                [
                    'id' => 2,
                    'name' => 'Teknisi Berpengalaman',
                    'icon' => 'Icon 2.png',
                    'desc' => 'Pemasangan rapi dan aman',
                ],
                [
                    'id' => 3,
                    'name' => 'Garansi Produk dan Pengerjaan',
                    'icon' => 'Icon 3.png',
                    'desc' => 'Garansi produk panjang hingga 2 tahun',
                ],
                [
                    'id' => 4,
                    'name' => 'Cabang Resmi Yoong Motor Indonesia',
                    'icon' => 'Icon 4.png',
                    'desc' => 'Sesepuh perlampuan kendaraan di Indonesia',
                ],
                [
                    'id' => 5,
                    'name' => 'Grup dari Radiator Springs Indonesia',
                    'icon' => 'Icon 5.png',
                    'desc' => 'Tersertifikasi ISO, standar Internasional',
                ],
            ],

            'videos' => YtVideo::latest()->get(),
            'yt_fav' => YtVideo::where('is_favorite', 1)->first(),
            'testimoni' => Testimoni::latest()->get(),
            'kategori_harga' => KategoriHarga::with('harga')->get(),
            'faqs' => Faq::orderBy('urutan', 'asc')->get(),
            'logos' => ['saber.webp', 'HVT.webp', 'hyperion.webp', 'MATRIX.webp', 'osram.webp', 'RUCHI VISION.webp', 'SFL.webp', 'POWER.webp', 'Logo YMJS.png'],
        ];
    }

    public function send()
    {
        $data = $this->validate([
            'name' => 'required|min:3',
            'phone' => 'required|numeric',
            'tipe_kendaraan' => 'required|min:4|max:50',
            'pesan' => 'required|min:5',
            'tanggal' => 'required|date',
            'kota' => 'required|min:3|max:50',
        ]);

        // Format isi pesan WhatsApp
        $message = "*Reservasi dari Website yoongmotorjaksel.com*\n\n" . "*Nama:* {$data['name']}\n" . "*No WA:* {$data['phone']}\n" . "*Tipe Kendaraan:* {$data['tipe_kendaraan']}\n" . "*Kota:* {$data['kota']}\n" . "*Tanggal Booking:* {$data['tanggal']}\n" . "*Pesan:*\n{$data['pesan']}";

        // Kirim ke API WhatsApp
        $response = Http::post('wa.radiatorsprings.id/send-message', [
            'api_key' => '2yKlUS3dxeDEcJgc58ZFIXF0Vi74co',
            'sender' => '6285117459607', // nomor device WA kamu
            'number' => '6282119993133', // penerima
            'message' => $message,
        ]);

        // Cek apakah sukses
        if ($response->successful()) {
            // Simpan ke database jika perlu
            Pesan::create($data);

            $this->reset();
            $this->success('Pesan berhasil dikirim');
        } else {
            $this->error('Gagal mengirim pesan, ' . $response->body());
        }
    }

    public function mount()
    {
        $this->dataMaps = $this->showReviews();
        //dd($this->showReviews());
    }

    public function showReviews()
    {
        $apiKey = env('MAPS_KEY');
        $placeId = $this->getPlaceId();

        return Cache::remember('google_reviews', now()->addDays(14), function () use ($apiKey, $placeId) {
            $response = Http::get('https://maps.googleapis.com/maps/api/place/details/json', [
                'place_id' => $placeId,
                'fields' => 'name,icon,icon_background_color,url,vicinity,formatted_address,review,rating,user_ratings_total',
                'language' => 'id',
                'key' => $apiKey,
            ]);

            $data = $response->json();

            return [
                'reviews' => $data['result']['reviews'] ?? [],
                'rating' => $data['result']['rating'] ?? 0,
                'total' => $data['result']['user_ratings_total'] ?? 0,
                'name' => $data['result']['name'] ?? 'Nama tidak ditemukan',
                'icon' => $data['result']['icon'] ?? null,
                'url' => $data['result']['url'] ?? '#',
            ];
        });
    }

    public function getPlaceId()
    {
        return Cache::remember('google_maps_place_id_yoong', now()->addDays(30), function () {
            $apiKey = env('MAPS_KEY');

            $response = Http::get('https://maps.googleapis.com/maps/api/place/findplacefromtext/json', [
                'input' => 'Yoong Motor Jakarta Selatan Jl. Terogong Raya No.10, RT.10/RW.10, Cilandak Bar., Kec. Cilandak, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12430',
                'inputtype' => 'textquery',
                'fields' => 'place_id',
                'key' => $apiKey,
            ]);

            $json = $response->json();

            if (!empty($json['candidates'][0]['place_id'])) {
                return $json['candidates'][0]['place_id'];
            }

            throw new \Exception('place_id tidak ditemukan');
        });
    }
}; ?>

@section('title', 'Yoong-Motor, Bengkel Lampu Mobil & Custom Headlamp Jakarta Selatan')
<div class="relative">
    {{-- NAVBAR mobile only --}}
    <x-nav class="lg:hidden z-50 fixed top-0 left-0 w-full bg-black" data-theme="dark">
        <x-slot:brand>
            <a href="/">
                <img src="{{ asset('Logo YMJS.png') }}" alt="Logo Yoong Motor Jakarta Selatan" class="h-5" alt="logo"
                    loading="lazy">
            </a>
        </x-slot:brand>
        <x-slot:actions>
            <button id="toggleNavbar" class="lg:hidden me-2">
                <x-heroicon-o-bars-3 class="w-5 h-5" />
            </button>
        </x-slot:actions>
    </x-nav>

    <!-- Mobile Navbar -->
    <nav id="mobileNavbar"
        class="hidden fixed top-[45px] right-0 bg-black shadow-xl z-50 transition-all duration-300 lg:hidden"
        data-theme="dark">
        <div class="flex flex-col items-center py-4 px-4">
            <ul class="flex flex-col text-sm gap-4">
                <li><a href="#home" class="menu-item px-6">BERANDA</a></li>
                <li><a href="#keunggulan" class="menu-item px-6">KEUNGGULAN</a></li>
                <li><a href="#layanan" class="menu-item px-6">LAYANAN</a></li>
                <li><a href="#galeri" class="menu-item px-6">GALERI</a></li>
                <li><a href="#testimoni" class="menu-item px-6">TESTIMONI</a></li>
                <li><a href="#harga" class="menu-item px-6">HARGA</a></li>
                <li><a href="#lokasi" class="menu-item px-6">LOKASI</a></li>
                <li><a href="#faq" class="menu-item px-6">FAQ</a></li>
            </ul>
        </div>
    </nav>

    <nav id="navbar"
        class="bg-black shadow-slate-800 shadow-lg hidden lg:block fixed top-0 left-0 w-full z-50 transition-all duration-500"
        style="" data-theme="dark">
        <div class="flex items-center md:justify-between justify-center py-0 px-4 md:px-10">
            <div class="flex flex-shrink-0 items-center">
                <a href="/">
                    <img src="{{ asset('Logo YMJS.png') }}" class="h-7" alt="logo" loading="lazy">
                </a>
            </div>
            <ul id="navbar-default"
                class="md:flex h-screen max-h-0 w-full flex-col items-center text-sm opacity-0 md:mt-0 md:h-auto md:max-h-screen md:w-auto md:flex-row  md:border-0 md:opacity-100 gap-4">
                <x-menu-item-spd link="#home" title="BERANDA" />
                <x-menu-item-spd link="#keunggulan" title="KEUNGGULAN" />
                <x-menu-item-spd link="#layanan" title="LAYANAN" />
                <x-menu-item-spd link="#galeri" title="GALERI" />
                <x-menu-item-spd link="#testimoni" title="TESTIMONI" />
                <x-menu-item-spd link="#harga" title="HARGA" />
                <x-menu-item-spd link="#lokasi" title="LOKASI" />
                <x-menu-item-spd link="#faq" title="FAQ" />
            </ul>
        </div>
    </nav>

    <a href="https://wa.me/6282119993133" target="_blank"
        class="fixed bottom-3 md:bottom-8 right-3 md:right-8 h-11 w-11 md:h-14 md:w-14 bg-gradient-to-r from-green-400 to-green-600 shadow-xl z-50 rounded-full flex justify-center items-center">
        <svg fill="#f1f1f1" class="w-7 h-7 md:w-9 md:h-9" viewBox="0 0 32 32" version="1.1"
            xmlns="http://www.w3.org/2000/svg">
            <title>whatsapp</title>
            <path
                d="M26.576 5.363c-2.69-2.69-6.406-4.354-10.511-4.354-8.209 0-14.865 6.655-14.865 14.865 0 2.732 0.737 5.291 2.022 7.491l-0.038-0.070-2.109 7.702 7.879-2.067c2.051 1.139 4.498 1.809 7.102 1.809h0.006c8.209-0.003 14.862-6.659 14.862-14.868 0-4.103-1.662-7.817-4.349-10.507l0 0zM16.062 28.228h-0.005c-0 0-0.001 0-0.001 0-2.319 0-4.489-0.64-6.342-1.753l0.056 0.031-0.451-0.267-4.675 1.227 1.247-4.559-0.294-0.467c-1.185-1.862-1.889-4.131-1.889-6.565 0-6.822 5.531-12.353 12.353-12.353s12.353 5.531 12.353 12.353c0 6.822-5.53 12.353-12.353 12.353h-0zM22.838 18.977c-0.371-0.186-2.197-1.083-2.537-1.208-0.341-0.124-0.589-0.185-0.837 0.187-0.246 0.371-0.958 1.207-1.175 1.455-0.216 0.249-0.434 0.279-0.805 0.094-1.15-0.466-2.138-1.087-2.997-1.852l0.010 0.009c-0.799-0.74-1.484-1.587-2.037-2.521l-0.028-0.052c-0.216-0.371-0.023-0.572 0.162-0.757 0.167-0.166 0.372-0.434 0.557-0.65 0.146-0.179 0.271-0.384 0.366-0.604l0.006-0.017c0.043-0.087 0.068-0.188 0.068-0.296 0-0.131-0.037-0.253-0.101-0.357l0.002 0.003c-0.094-0.186-0.836-2.014-1.145-2.758-0.302-0.724-0.609-0.625-0.836-0.637-0.216-0.010-0.464-0.012-0.712-0.012-0.395 0.010-0.746 0.188-0.988 0.463l-0.001 0.002c-0.802 0.761-1.3 1.834-1.3 3.023 0 0.026 0 0.053 0.001 0.079l-0-0.004c0.131 1.467 0.681 2.784 1.527 3.857l-0.012-0.015c1.604 2.379 3.742 4.282 6.251 5.564l0.094 0.043c0.548 0.248 1.25 0.513 1.968 0.74l0.149 0.041c0.442 0.14 0.951 0.221 1.479 0.221 0.303 0 0.601-0.027 0.889-0.078l-0.031 0.004c1.069-0.223 1.956-0.868 2.497-1.749l0.009-0.017c0.165-0.366 0.261-0.793 0.261-1.242 0-0.185-0.016-0.366-0.047-0.542l0.003 0.019c-0.092-0.155-0.34-0.247-0.712-0.434z">
            </path>
        </svg>
    </a>

    <section id="home" class=" text-white mt-11 lg:mt-0 pt-8 lg:pt-0 bg-black ">

        <div class="overflow-hidden relative w-full h-auto lg:h-screen shadow-lg shadow-slate-700">
            <!-- Gambar Background -->
            <img src="{{ asset('Banner Mobil.webp') }}" aalt="Bengkel Custom Lampu Mobil Jakarta Selatan"
                class="absolute -right-28 md:-right-5 -top-4 lg:top-auto lg:bottom-0 h-80 md:h-[91%] z-0 object-contain pointer-events-none" />

            <!-- Overlay Gradient dari kiri (opacity-30) ke kanan (opacity-90) -->
            <div class="absolute inset-0 z-10 pointer-events-none block md:hidden"
                style="background: linear-gradient(to right, rgba(0, 0, 0, 0.98), rgba(0, 0, 0, 0.3));">
            </div>

            <!-- Konten -->
            <div class="relative z-20 h-full w-full flex flex-col items-start md:pl-3 lg:pt-8 ">
                <div class="my-auto p-5">
                    <div>
                        <h1 class="text-sm md:text-xl text-[#ff8912] font-bold mb-6"
                            style="text-shadow: 1px 1px 3px rgba(0,0,0,0.9);">
                            Yoong-Motor, Bengkel Lampu Mobil & Custom Headlamp Jakarta Selatan
                        </h1>
                        <div class="text-xl md:text-3xl lg:text-5xl font-bold md:font-extrabold space-y-2 lg:space-y-4"
                            style="text-shadow: 2px 2px 6px rgba(0,0,0,1);">
                            <div class="">Upgrade Lampu Mobil</div>
                            <div class="">Jadi Lebih Terang,</div>
                            <div class="">Tidak Menyilaukan, Dan Aman</div>
                        </div>
                        <p class="text-sm md:text-xl text-[#ff8912] font-bold mt-6"
                            style="text-shadow: 1px 1px 3px rgba(0,0,0,0.9);">
                            Gunakan BI-LED Projector, Mini Projie, dan Teknologi Terkini
                        </p>
                    </div>

                    <div class="mt-8 md:mt-20 flex gap-2 md:gap-6">
                        <a href="#lokasi"
                            class="bg-gradient-to-l to-[#ff8912] from-orange-500 border-none text-white hover:px-6 transition-all duration-300 btn-sm rounded-sm md:rounded-md md:btn-md flex items-center justify-center font-semibold">
                            Reservasi Sekarang
                        </a>
                        <a href="#galeri"
                            class="border-[#ff8912] bg-black border-2 text-[#ff8912] hover:bg-transparent hover:border-orange-500 transition-all duration-300 hover:px-6 btn-sm rounded-sm md:rounded-md md:btn-md flex items-center justify-center font-semibold">
                            Lihat Galeri Hasil
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden bg-black py-2 md:py-6 px-3 md:px-12 lg:px-20">
            <div class="marquee-group flex items-center gap-8">
                <div class="marquee-track flex whitespace-nowrap animate-marquee">
                    @foreach ($logos as $item)
                        <div class="flex-shrink-0 flex items-center justify-center">
                            <img src="{{ asset('logo/' . $item) }}" class="h-8 md:h-12 mr-4 md:mr-8" alt="">
                        </div>
                    @endforeach
                    {{-- Duplikat untuk looping mulus --}}
                    @foreach ($logos as $item)
                        <div class="flex-shrink-0 flex items-center justify-center">
                            <img src="{{ asset('logo/' . $item) }}" class="h-8 md:h-12 mr-4 md:mr-8" alt="">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>


    </section>



    <section id="keunggulan"
        class="bg-slate-50 pt-4 md:pt-0 grid grid-cols-1 md:grid-cols-2 items-center h-full md:h-screen max-w-screen px-3 md:px-6 lg:px-12">
        <div>
            <div class="flex items-center justify-center relative">
                <img src="{{ asset('title.webp') }}" alt="bg-profil"
                    class="h-8 w-64 md:w-96 lg:h-[50px] intersect:motion-preset-rebound-left delay-700">
                <h2
                    class="absolute text-lg md:text-xl lg:text-3xl font-bold text-white intersect:motion-preset-pop delay-1000">
                    KEUNGGULAN
                </h2>
            </div>

            <div class="mt-4 lg:mt-8">
                @foreach ($keunggulan as $item)
                    <x-list-item :item="$item">
                        <x-slot:avatar>
                            <div
                                class="w-8 h-8 lg:w-10 lg:h-10 rounded-full bg-gradient-to-r from-orange-600 to-orange-500 flex items-center justify-center">
                                <img src="{{ asset($item['icon']) }}" alt="">
                            </div>
                        </x-slot:avatar>
                        <x-slot:value>
                            <div class="text-sm md:text-base">{{ $item['name'] }}</div>
                        </x-slot:value>
                        <x-slot:sub-value>
                            <div class="text-xs md:text-base text-wrap text-slate-500">{{ $item['desc'] }}</div>
                        </x-slot:sub-value>
                    </x-list-item>
                @endforeach
            </div>
        </div>

        <div class="md:pl-16 w-full">
            <div class="w-full aspect-video">
                <iframe class="w-full h-full" src="https://www.youtube.com/embed/{{ $yt_fav->yt_id }}"
                    title="YouTube video" frameborder="0" allowfullscreen>
                </iframe>
            </div>

            <div class="relative" x-data="{
                scrollEl: null,
                init() {
                    this.scrollEl = $refs.videoScroll;
                },
                scrollNext() {
                    if (!this.scrollEl) return;
                    const maxScroll = this.scrollEl.scrollWidth - this.scrollEl.clientWidth;
                    if (this.scrollEl.scrollLeft >= maxScroll - 10) {
                        // Balik ke awal
                        this.scrollEl.scrollTo({ left: 0, behavior: 'smooth' });
                    } else {
                        this.scrollEl.scrollBy({ left: 300, behavior: 'smooth' });
                    }
                },
                scrollPrev() {
                    if (!this.scrollEl) return;
                    if (this.scrollEl.scrollLeft <= 10) {
                        // Lompat ke paling akhir
                        this.scrollEl.scrollTo({ left: this.scrollEl.scrollWidth, behavior: 'smooth' });
                    } else {
                        this.scrollEl.scrollBy({ left: -300, behavior: 'smooth' });
                    }
                }
            }">

                {{-- Tombol Kiri --}}
                <button @click="scrollPrev"
                    class="absolute left-0 top-1/2 -translate-y-1/2 bg-gray-800 text-white p-2 rounded-full z-10">
                    <x-heroicon-o-chevron-left class="w-5 h-5" />
                </button>

                {{-- Area scroll --}}
                <div class="w-full overflow-x-auto mt-8 pb-4" x-ref="videoScroll">
                    <div class="flex gap-3 w-max scroll-smooth">
                        @foreach ($videos as $item)
                            <div class="w-44 aspect-video flex-shrink-0">
                                <iframe class="w-full h-full" src="https://www.youtube.com/embed/{{ $item->yt_id }}"
                                    title="YouTube video" frameborder="0" allowfullscreen>
                                </iframe>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Tombol Kanan --}}
                <button @click="scrollNext"
                    class="absolute right-0 top-1/2 -translate-y-1/2 bg-gray-800 text-white p-2 rounded-full z-10">
                    <x-heroicon-o-chevron-right class="w-5 h-5" />
                </button>
            </div>

        </div>
    </section>

    <section id="layanan" x-data="{
        modalOpen: false,
        modalData: {},
        openModal(data) {
            this.modalData = data;
            this.modalOpen = true;
        }
    }"
        class="bg-slate-200 h-full py-7 md:py-12 relative max-w-screen overflow-hidden flex flex-col items-center justify-center gap-4">
        <div
            class="flex items-center justify-center relative parallelogram-left-sm bg-gradient-to-r from-[#ff8912] to-orange-500 h-9 md:h-10 lg:h-14 max-w-96 px-3 md:px-8 lg:!max-w-[45rem] intersect:motion-preset-rebound-left delay-700">

            <h2 class="text-lg md:text-xl lg:text-3xl font-bold text-white intersect:motion-preset-pop delay-1000">
                LAYANAN KAMI
            </h2>
        </div>

        <div class="relative w-full flex items-center justify-center mt-3 md:mt-6">
            <div class="grid grid-cols-2 md:max-w-5xl lg:max-w-6xl lg:grid-cols-3 gap-6 md:gap-6 lg:gap-8 w-max">
                @foreach ($layanans as $ly)
                    <div @click="openModal({ name: '{{ $ly->name }}', img: '{{ asset($ly->img) }}', desc: @js($ly->desc) })"
                        class="group relative border-[3px] border-orange-500 transition-shadow duration-300">
                        <div class="overflow-hidden relative z-10">
                            <img src="{{ asset($ly->img) }}" alt="{{ $ly->name }}"
                                class="w-full object-cover h-[86px] md:h-52 group-hover:scale-105 transition-transform duration-300">
                        </div>
                        <div class="my-2 text-center text-xs md:text-sm font-semibold text-black z-10 relative">
                            {{ $ly->name }}
                        </div>
                        <div
                            class="absolute top-2 left-3 w-full h-full border-r-[12px] border-b-[6px] border-orange-500 pointer-events-none z-0 group-hover:border-r-[8px] group-hover:border-b-[8px] transition-all duration-300">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Modal Detail -->
        <div x-cloak x-show="modalOpen" x-transition.opacity
            class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center px-4"
            @click.self="modalOpen = false">
            <div class="bg-slate-100 rounded shadow-xl max-w-lg w-full p-2 md:p-3 relative">
                <button
                    class="absolute rounded-full justify-center items-center flex bg-slate-100 w-5 h-5 top-2 right-2 text-gray-500 hover:text-black"
                    @click="modalOpen = false">
                    ✕
                </button>
                <div class="mb-4">
                    <img :src="modalData.img" class="w-full object-cover rounded-sm" alt="">
                </div>
                <h3 class="text-lg font-bold mb-2" x-text="modalData.name"></h3>
                <p class="text-sm text-gray-700 whitespace-pre-line" x-text="modalData.desc"></p>
            </div>
        </div>

    </section>

    <section id="galeri"
        class=" bg-slate-50 text-white h-full flex flex-col items-center justify-center md:h-screen pt-4 relative max-w-screen overflow-hidden"
        x-data="{ showImage: false, selectedImage: '' }">
        <div
            class="flex items-center justify-center relative mb-4 md:mb-6 parallelogram-left-sm bg-gradient-to-r from-[#ff8912] to-orange-500 h-9 md:h-10 lg:h-14 max-w-96 px-3 md:px-8 lg:!max-w-[45rem] intersect:motion-preset-rebound-left delay-700">

            <h2 class="text-lg md:text-xl lg:text-3xl font-bold text-white intersect:motion-preset-pop delay-1000">
                GALERI PENGERJAAN
            </h2>
        </div>

        <!-- Swiper -->
        <div class="swiper w-full relative mySwiper my-8 md:my-0 md:pt-8">
            <div class="swiper-wrapper">
                @foreach ($galeri as $item)
                    <div class="swiper-slide !w-96 !h-52 md:!w-[700px] md:!h-[350px] lg:!w-[900px] lg:!h-[450px]  relative"
                        @click="showImage = true; selectedImage = '{{ asset($item->image) }}'">
                        <div
                            class="info absolute top-0 left-0 w-96 md:w-full h-auto lg:h-full transition-transform ease-in-out duration-500 ">
                            <img src="{{ asset($item->image) }}" alt=""
                                class="block h-auto lg:h-full w-full object-cover" />
                        </div>
                    </div>
                @endforeach

            </div>

            <div class="flex justify-between h-full w-full items-center px-2 md:px-8 absolute left-0 top-0">
                <button
                    class="button-prev h-8 w-8 flex items-center justify-center rounded-full md:w-12 md:h-12 bg-[#ff8912]  z-40">&#9664;</button>
                <button class="button-next h-8 w-8 rounded-full md:w-12 md:h-12 bg-[#ff8912]  z-40">&#9654;</button>
            </div>

            <div class="swiper-pagination"></div>
        </div>

        <!-- Modal Image Viewer -->
        <div x-show="showImage" x-cloak
            class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-75 z-50"
            @click.self="showImage = false">
            <div class="relative max-h-screen" x-data="{ scale: 1 }">
                <button
                    class="btn btn-sm btn-circle border-0 shadow-none absolute end-2 top-2 md:end-4 md:top-4 lg:end-6 lg:top-6 font-bold text-xl z-[999] bg-[#ff8912] text-white"
                    @click="showImage= false">✕</button>

                <div class="overflow-hidden">
                    <img :src="selectedImage"
                        class="rounded-lg shadow-lg transform origin-center max-h-screen w-auto"
                        :style="'transform: scale(' + scale + ');'"
                        @wheel.prevent="scale = Math.min(Math.max(scale + $event.deltaY * -0.001, 1), 3)">
                </div>
            </div>
        </div>
    </section>

    <section id="testimoni"
        class="bg-slate-200 h-full relative py-12 overflow-hidden flex flex-col items-center justify-center gap-4 md:gap-8">

        <div
            class="flex items-center justify-center relative mb-4 md:mb-6 parallelogram-left bg-gradient-to-r from-[#ff8912] to-orange-500 h-9 md:h-10 lg:h-14 max-w-96 px-3 md:px-8 lg:!max-w-[45rem] intersect:motion-preset-rebound-left delay-700">

            <h2 class="text-lg md:text-xl lg:text-3xl font-bold text-white intersect:motion-preset-pop delay-1000">
                TESTIMONI
            </h2>
        </div>

        {{-- <div class="w-full max-w-6xl mb-3 md:mb-4">
            <a href="{{ $dataMaps['url'] }}" target="_blank"
                class="max-w-md rounded-sm shadow-lg p-4 flex gap-2 hover:shadow-yellow-600 transition-all duration-300 cursor-pointer">
                <img src="{{ asset('Icon 4.png') }}" alt="Logo Tempat" class="h-10 md:h-14">
                <div>
                    <h2 class="text-lg md:text-xl font-semibold text-gray-700">{{ $dataMaps['name'] }}</h2>
                    <h2 class="">
                        {{ $dataMaps['total'] }} Ulasan • Rating:
                        <span class="text-yellow-600 font-bold">
                            {{ number_format($dataMaps['rating'], 1) }} / 5
                        </span>
                    </h2>
                </div>
            </a>

        </div> --}}


        <!-- Swiper -->
        <div class="relative w-full flex justify-center px-6 md:px-16">
            <div class="swiper max-w-6xl pb-12" id="swiper-testimoni">
                <div class="swiper-wrapper">
                    @foreach ($dataMaps['reviews'] as $item)
                        <div class="swiper-slide flex justify-center">
                            <div
                                class="bg-white p-5 md:p-6 rounded-xl shadow-md flex flex-col items-center justify-center gap-4 w-full h-72">

                                {{-- Foto Profil --}}
                                <img src="{{ $item['profile_photo_url'] ?? 'https://via.placeholder.com/48' }}"
                                    class="w-12 h-12 rounded-full border shadow object-cover"
                                    alt="foto {{ $item['author_name'] ?? 'Pengguna' }}">

                                {{-- Rating --}}
                                <x-rating value="{{ $item['rating'] ?? 0 }}" disabled class="bg-warning"
                                    total="5" />

                                {{-- Isi Review --}}
                                <p class="font-semibold text-center text-sm overflow-hidden text-ellipsis"
                                    style="-webkit-line-clamp: 6; display: -webkit-box; -webkit-box-orient: vertical;">
                                    {{ $item['text'] ?? '' }}
                                </p>

                                {{-- Nama Pengguna --}}
                                <p class="text-sm text-gray-700 text-center">
                                    -
                                    <a href="{{ $item['author_url'] ?? '#' }}" target="_blank"
                                        class="hover:underline">
                                        {{ $item['author_name'] ?? 'Anonim' }}
                                    </a>
                                    -
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div
                    class="swiper-pagination absolute left-1/2 transform -translate-x-1/2 translate-y-full !bottom-0 mt-4">
                </div>
            </div>

            {{-- Tombol Navigasi --}}
            <div class="absolute left-0 top-1/2 -translate-y-1/2 z-10">
                <div class="swiper-button-prev !text-gray-800 !w-6 !h-6 !rounded-full px-1 md:px-4"></div>
            </div>
            <div class="absolute right-0 top-1/2 -translate-y-1/2 z-10">
                <div class="swiper-button-next !text-gray-800 md:!w-6 md:!h-6 !rounded-full px-1 md:px-4"></div>
            </div>
        </div>

    </section>


    <section id="harga"
        class=" bg-slate-50 h-full flex flex-col items-center justify-center pt-4 relative overflow-hidden pb-8 md:pb-10">
        <div
            class="flex items-center justify-center relative my-4 md:my-10 parallelogram-left-sm bg-gradient-to-r from-[#ff8912] to-orange-500 h-9 md:h-10 lg:h-14 px-3 md:px-8 lg:!max-w-[45rem] intersect:motion-preset-rebound-left delay-700">

            <h2 class="text-lg md:text-xl lg:text-3xl font-bold text-white intersect:motion-preset-pop delay-1000">
                PAKET BUNDLING - ESTIMASI BIAYA
            </h2>
        </div>


        <div class="w-full  grid grod-cols-1 md:grid-cols-12 max-w-5xl gap-y-2 md:gap-y-4 px-2 md:px-0">
            {{-- Paket Basic --}}
            @foreach ($kategori_harga as $key => $item)
                @if ($key == 0)
                    <div class="md:col-span-2 hidden md:block"></div>
                    <div class="md:col-span-10 hidden md:block">
                        <div class="grid grid-cols-12 items-center">
                            <div class="col-span-7 text-center font-bold">
                                KELENGKAPAN
                            </div>
                            <div class="col-span-5 text-center font-bold">
                                HARGA MULAI
                            </div>
                        </div>
                    </div>
                @endif
                <div
                    class="md:col-span-2 parallelogram-left bg-gradient-to-r text-white italic text-xl font-extrabold flex items-center justify-center h-8 md:h-12 max-w-32 md:max-w-44 intersect:motion-preset-rebound-down delay-700 uppercase
                    {{ $item->id == 1 ? 'from-gray-400 to-gray-600' : 'from-red-500 to-red-700 motion-preset-flomoji-👍' }}
                    ">
                    {{ $item->name }}
                </div>

                @foreach ($item->harga as $i => $data)
                    @if ($i != 0)
                        <div class="hidden md:block col-span-2"></div>
                    @else
                        <div class="md:col-span-10 md:hidden">
                            <div class="grid grid-cols-12 items-center">
                                <div class="col-span-7 text-center font-bold">
                                    KELENGKAPAN
                                </div>
                                <div class="col-span-5 text-center font-bold">
                                    HARGA MULAI
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="md:col-span-10 grid grid-cols-12 items-center parallelogram-left-sm bg-gradient-to-r py-1 px-4 md:px-8 {{ $item->id == 1 ? 'from-gray-200 to-gray-300' : 'from-red-100 to-red-200' }}"
                        data-theme="light">

                        <div class="col-span-7">
                            <div class="text-sm md:text-base font-bold text-gray-800">{{ $data->name }}</div>
                            <div class="text-xs md:text-sm font-semibold italic text-orange-600">
                                {{ $data->keterangan }}
                            </div>
                        </div>
                        <div class="text-right col-span-5">
                            <div class="text-sm line-through text-red-600">
                                {{ number_format($data->harga_awal, 0, ',', '.') }}
                            </div>
                            <div class="text-sm md:text-base font-bold text-gray-800">
                                {{ 'Rp ' . number_format($data->harga_akhir, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforeach

            {{-- Paket Custom --}}
            <div
                class="md:col-span-2 md:row-span-3 parallelogram-left bg-gradient-to-r from-orange-400 to-orange-600 text-white italic text-xl font-extrabold flex items-center justify-center h-8 md:h-12 max-w-40 md:max-w-44 intersect:motion-preset-rebound-down delay-1000">
                CUSTOM
            </div>

            <div class="md:col-span-10 grid grid-cols-2 parallelogram-left-sm bg-gradient-to-r from-orange-300 to-orange-400 py-1 px-4 md:px-8 md:min-h-12"
                data-theme="light">
                <div class="flex flex-row items-center">
                    <div class="md:text-xl text-sm font-bold text-gray-800">Sesuai Permintaan</div>
                    <div class="text-xs italic text-gray-800"></div>
                </div>
                <div class="text-right flex flex-row items-center justify-end">
                    <div class="text-sm line-through text-red-600"></div>
                    <div class="md:text-xl font-bold text-gray-800 text-sm">Kosultasi GRATIS</div>
                </div>
            </div>
        </div>
    </section>

    <section id="lokasi" class="bg-slate-200 min-h-screen relative overflow-hidden py-8 md:py-12">
        <div class="flex justify-center">
            <div
                class="flex items-center justify-center relative mb-4 md:mb-10 parallelogram-left bg-gradient-to-r from-[#ff8912] to-orange-500 h-9 md:h-10 lg:h-14 px-6 md:px-16 lg:!max-w-[45rem] intersect:motion-preset-rebound-left delay-700">

                <h2 class="text-lg md:text-xl lg:text-3xl font-bold text-white intersect:motion-preset-pop delay-1000">
                    LOKASI & BOOKING
                </h2>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-16 lg:gap-20">
            <div class="">
                <div class="text-xs md:text-sm ml-3 md:ml-6 lg:ml-12 mt-3 md:mt-6">
                    <ul class="mt-3 md:mt-6 flex flex-col gap-2 md:gap-3">
                        <li class="flex gap-2">

                            <img src="{{ asset('Icon 6.png') }}" class="h-8 w-8" alt="">

                            <div>
                                <div class="text-orange-500 md:text-lg font-semibold md:font-bold">
                                    YOONG MOTOR JAKARTA SELATAN
                                </div>
                                <a href="https://maps.app.goo.gl/MG2vc9iiPsPLWkBbA" target="_blank"
                                    class="hover:text-[#e9933e] hover:tracking-wide transition-all duration-300">
                                    Jl. Terogong Raya No.10, RT.10/RW.10, Cilandak Bar., Kec. Cilandak, Kota Jakarta
                                    Selatan, Daerah Khusus Ibukota Jakarta 12430
                                </a>
                            </div>
                        </li>

                        <li class="flex gap-2">
                            <div>
                                <img src="{{ asset('Icon 7.png') }}" class="h-6 w-6" alt="">
                            </div>
                            <div>
                                <div class="text-orange-500 md:text-lg font-semibold md:font-bold">
                                    JAM OPERASIONAL
                                </div>
                                <p class="text-xs md:text-sm">
                                    Senin – Jumat pukul 09.00 – 17.00 WIB <br>
                                    Sabtu pukul 09.00 – 15.00 WIB <br>
                                    Minggu & Tanggal merah libur <br>
                                </p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="mx-3 md:ml-6 lg:ml-14 mt-2 md:mt-6">
                    <div style="max-width:100%;overflow:hidden;color:red;" class="w-full h-96 md:h-[350px]">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31727.572556632316!2d106.75466550566992!3d-6.27075714794028!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x868fbff0cb3a0d5b%3A0x48a6937c3bd15cf7!2sYoong%20Motor%20Jakarta%20Selatan!5e0!3m2!1sen!2sid!4v1751258272328!5m2!1sen!2sid"
                            style="border:0;" allowfullscreen="" loading="lazy" class="w-full h-full"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>

            </div>

            <div class="">
                <div class="flex items-center mt-4 md:mt-0">
                    <h2 class="text-xl md:text-2xl font-bold">
                        Form Booking/Konsultasi :
                    </h2>
                </div>
                <div class="text-xs md:text-sm mt-3 md:mt-6 lg:mt-10 pr-3 pl-3 lg:pl-0 lg:pr-8">
                    <x-form wire:submit="send">
                        <div class="flex gap-3 md:gap-4 flex-row mb-3">
                            <div class="basis-1/2">
                                <x-input label="Nama" wire:model="name" class="" />
                            </div>
                            <div class="basis-1/2">
                                <x-input label="No Whatsapp" wire:model="phone" type="number" class="" />
                            </div>
                        </div>

                        <x-input label="Merk dan Tipe Mobil" class="" wire:model="tipe_kendaraan" />

                        <div class="flex gap-3 md:gap-4 flex-row mb-3">
                            <div class="basis-1/2">
                                <x-input label="Tanggal" class="" wire:model="tanggal" type="date" />
                            </div>
                            <div class="basis-1/2">
                                <x-input label="Kota Asal" wire:model="kota" class="" />
                            </div>
                        </div>


                        <div class="mb-3">
                            <x-textarea rows="3" label="Pesan" wire:model="pesan" />
                        </div>

                        <div class="mt-3">
                            <x-button label="Kirim" type="submit" icon="o-paper-airplane"
                                class="bg-[#ff8912] text-white float-end hover:bg-[#ff8912] lg:gap-4 hover:gap-6 transition-all duration-500 !border-[#ff8912]"
                                spinner="send" />
                        </div>
                    </x-form>
                </div>
            </div>
        </div>
    </section>

    <section id="faq"
        class=" bg-slate-50 text-white h-full flex flex-col items-center justify-center py-6 md:py-12 relative max-w-screen overflow-hidden"
        data-theme="light">
        <div
            class="flex items-center justify-center relative mb-4 md:mb-6 parallelogram-left bg-gradient-to-r from-[#ff8912] to-orange-500 h-9 md:h-10 lg:h-12 max-w-96 px-6 md:px-12 lg:!max-w-[45rem] intersect:motion-preset-rebound-left delay-700">

            <h2 class="text-lg md:text-xl lg:text-3xl font-bold text-white intersect:motion-preset-pop delay-1000">
                FAQ
            </h2>
        </div>

        <div class="max-w-4xl w-full">
            <x-accordion wire:model="group" data-theme="light">
                @foreach ($faqs as $item)
                    <x-collapse name="{{ $item->urutan }}">
                        <x-slot:heading>
                            <span
                                class="text-orange-600 font-semibold text-sm md:text-base">{{ $item->pertanyaan }}</span>
                        </x-slot:heading>
                        <x-slot:content>
                            <div class="text-sm">
                                {{ $item->jawaban }}
                            </div>
                        </x-slot:content>
                    </x-collapse>
                @endforeach
            </x-accordion>
        </div>

        <div class="bg-slate-300 px-2 lg:px-6 py-2 lg:py-8 w-full my-4 lg:my-10">
            <p class="text-slate-600 text-sm">
                Yoong Motor adalah bengkel lampu mobil terpercaya di Jakarta Selatan yang spesialis dalam custom
                headlamp mobil dan modif headlamp mobil sesuai gaya dan kebutuhan Anda. Dengan peralatan handal dan
                teknisi berpengalaman, kami siap mengubah pencahayaan mobil Anda jadi lebih terang, estetik, dan
                fungsional. Cari bengkel lampu Jakarta? Yoong Motor jawabannya!
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-10 px-2 lg:px-6 py-2 lg:py-8 w-full">
            <div class="text-sm">
                <h2 class="font-semibold text-slate-900">Ahlinya Custom Lampu Mobil dan Modifikasi Headlamp Sesuai Gaya
                    Yang
                    Diinginkan</h2>

                <p class="text-slate-600 mt-3 lg:mt-4">
                    Percayakan kebutuhan custom lampu mobil dan modifikasi lampu mobil Anda kepada tim ahli Yoong Motor.
                    Kami melayani custom lampu BiLED, modif lampu mobil, hingga upgrade pencahayaan dengan teknologi
                    terbaru untuk tampilan yang lebih modern, terang, dan stylish. Tersedia berbagai opsi desain sesuai
                    selera dan karakter mobil Anda.
                </p>
            </div>

            <div class="text-sm">
                <h2 class="font-semibold text-slate-900">Spesialis Service Lampu Mobil - Dari Kalibrasi Hingga Upgrade
                </h2>
                <p class="text-slate-600 mt-3 lg:mt-4">
                    Yoong Motor hadir sebagai spesialis service lampu mobil dengan layanan lengkap mulai dari
                    pengecekan, kalibrasi, hingga upgrade headlamp. Didukung alat profesional dan teknisi berpengalaman,
                    kami memastikan hasil service headlamp mobil yang presisi, terang optimal, dan aman untuk berkendara
                    siang maupun malam.
                </p>
            </div>
        </div>

    </section>

    <section class="w-screen h-full py-6 md:py-12 flex flex-col gap-6 items-center md:gap-10" data-theme="dark">
        <img src="{{ asset('Logo YMJS.png') }}" alt="Logo Yoong Motor Jakart Selatan" class="h-12 md:h-20"
            alt="" lazy>

        <h2 class="text-center font-bold md:font-extrabold text-lg text-white md:text-3xl">"Pantang Pulang Sebelum
            Terang, Bright
            Your
            Lights”
        </h2>

        <div class="flex gap-3 md:gap-5 flex-wrap items-center justify-center">
            <img src="{{ asset('Iso.png') }}" class="h-6 md:h-10" alt="" lazy>
            <img src="{{ asset('Logo_KAN.png') }}" class="h-5 md:h-7" alt="" lazy>
            <img src="{{ asset('LOGO RSI.png') }}" class="h-5 md:h-7" alt="" lazy>
            <img src="{{ asset('logo-spd.webp') }}" class="h-5 md:h-7" alt="" lazy>
            <img src="{{ asset('power-plus.webp') }}" class="h-5 md:h-7" alt="" lazy>
        </div>

        <div class="flex gap-2 md:gap-4 flex-wrap items-centet justify-center">
            <a href="https://wa.me/6282119993133" target="_blank">
                <svg fill="#ff8912" class="w-5 h-5 md:w-6 md:h-6" viewBox="0 0 32 32" version="1.1"
                    xmlns="http://www.w3.org/2000/svg">
                    <title>whatsapp</title>
                    <path
                        d="M26.576 5.363c-2.69-2.69-6.406-4.354-10.511-4.354-8.209 0-14.865 6.655-14.865 14.865 0 2.732 0.737 5.291 2.022 7.491l-0.038-0.070-2.109 7.702 7.879-2.067c2.051 1.139 4.498 1.809 7.102 1.809h0.006c8.209-0.003 14.862-6.659 14.862-14.868 0-4.103-1.662-7.817-4.349-10.507l0 0zM16.062 28.228h-0.005c-0 0-0.001 0-0.001 0-2.319 0-4.489-0.64-6.342-1.753l0.056 0.031-0.451-0.267-4.675 1.227 1.247-4.559-0.294-0.467c-1.185-1.862-1.889-4.131-1.889-6.565 0-6.822 5.531-12.353 12.353-12.353s12.353 5.531 12.353 12.353c0 6.822-5.53 12.353-12.353 12.353h-0zM22.838 18.977c-0.371-0.186-2.197-1.083-2.537-1.208-0.341-0.124-0.589-0.185-0.837 0.187-0.246 0.371-0.958 1.207-1.175 1.455-0.216 0.249-0.434 0.279-0.805 0.094-1.15-0.466-2.138-1.087-2.997-1.852l0.010 0.009c-0.799-0.74-1.484-1.587-2.037-2.521l-0.028-0.052c-0.216-0.371-0.023-0.572 0.162-0.757 0.167-0.166 0.372-0.434 0.557-0.65 0.146-0.179 0.271-0.384 0.366-0.604l0.006-0.017c0.043-0.087 0.068-0.188 0.068-0.296 0-0.131-0.037-0.253-0.101-0.357l0.002 0.003c-0.094-0.186-0.836-2.014-1.145-2.758-0.302-0.724-0.609-0.625-0.836-0.637-0.216-0.010-0.464-0.012-0.712-0.012-0.395 0.010-0.746 0.188-0.988 0.463l-0.001 0.002c-0.802 0.761-1.3 1.834-1.3 3.023 0 0.026 0 0.053 0.001 0.079l-0-0.004c0.131 1.467 0.681 2.784 1.527 3.857l-0.012-0.015c1.604 2.379 3.742 4.282 6.251 5.564l0.094 0.043c0.548 0.248 1.25 0.513 1.968 0.74l0.149 0.041c0.442 0.14 0.951 0.221 1.479 0.221 0.303 0 0.601-0.027 0.889-0.078l-0.031 0.004c1.069-0.223 1.956-0.868 2.497-1.749l0.009-0.017c0.165-0.366 0.261-0.793 0.261-1.242 0-0.185-0.016-0.366-0.047-0.542l0.003 0.019c-0.092-0.155-0.34-0.247-0.712-0.434z">
                    </path>
                </svg>
            </a>

            <a href="https://www.tiktok.com/@yoongmotorjaksel" target="_blank">
                <svg fill="#ff8912" class="w-5 h-5 md:w-6 md:h-6" viewBox="0 0 32 32" version="1.1"
                    xmlns="http://www.w3.org/2000/svg">
                    <title>tiktok</title>
                    <path
                        d="M16.656 1.029c1.637-0.025 3.262-0.012 4.886-0.025 0.054 2.031 0.878 3.859 2.189 5.213l-0.002-0.002c1.411 1.271 3.247 2.095 5.271 2.235l0.028 0.002v5.036c-1.912-0.048-3.71-0.489-5.331-1.247l0.082 0.034c-0.784-0.377-1.447-0.764-2.077-1.196l0.052 0.034c-0.012 3.649 0.012 7.298-0.025 10.934-0.103 1.853-0.719 3.543-1.707 4.954l0.020-0.031c-1.652 2.366-4.328 3.919-7.371 4.011l-0.014 0c-0.123 0.006-0.268 0.009-0.414 0.009-1.73 0-3.347-0.482-4.725-1.319l0.040 0.023c-2.508-1.509-4.238-4.091-4.558-7.094l-0.004-0.041c-0.025-0.625-0.037-1.25-0.012-1.862 0.49-4.779 4.494-8.476 9.361-8.476 0.547 0 1.083 0.047 1.604 0.136l-0.056-0.008c0.025 1.849-0.050 3.699-0.050 5.548-0.423-0.153-0.911-0.242-1.42-0.242-1.868 0-3.457 1.194-4.045 2.861l-0.009 0.030c-0.133 0.427-0.21 0.918-0.21 1.426 0 0.206 0.013 0.41 0.037 0.61l-0.002-0.024c0.332 2.046 2.086 3.59 4.201 3.59 0.061 0 0.121-0.001 0.181-0.004l-0.009 0c1.463-0.044 2.733-0.831 3.451-1.994l0.010-0.018c0.267-0.372 0.45-0.822 0.511-1.311l0.001-0.014c0.125-2.237 0.075-4.461 0.087-6.698 0.012-5.036-0.012-10.060 0.025-15.083z">
                    </path>
                </svg>
            </a>

            <a href="https://www.facebook.com/yoongmotorjaksel" target="_blank">
                <svg fill="#ff8912" class="w-7 h-7 md:w-8 md:h-8" viewBox="0 0 32 32"
                    xmlns="http://www.w3.org/2000/svg">
                    <title>Facebook</title>
                    <path
                        d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z" />
                </svg>
            </a>
        </div>

        <p class="text-center text-xs md:text-sm">@2025 Yoong Motor Jakarta Selatan. All rights reserved.</p>
    </section>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        new Swiper(".swipperMitra", {
            slidesPerView: 2,
            spaceBetween: 10,
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                640: {
                    slidesPerView: 3
                },
                1024: {
                    slidesPerView: 4
                },
                1280: {
                    slidesPerView: 4
                },
            },
        });
    });
</script>

<script>
    let lastScrollTop = 0;
    const navbar = document.getElementById("navbar");

    window.addEventListener("scroll", function() {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        if (scrollTop > lastScrollTop) {
            navbar.style.transform = "translateY(-100%)";
        } else {
            navbar.style.transform = "translateY(0)";
        }
        lastScrollTop = scrollTop;
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const toggleButton = document.getElementById("toggleNavbar");
        const mobileNavbar = document.getElementById("mobileNavbar");
        const menuItems = document.querySelectorAll(".menu-item");

        // Toggle navbar saat tombol ditekan
        toggleButton.addEventListener("click", function() {
            mobileNavbar.classList.toggle("hidden");
        });

        // Animasi smooth scroll & auto-close navbar saat menu diklik
        menuItems.forEach(item => {
            item.addEventListener("click", function(event) {
                event.preventDefault(); // Mencegah default behavior

                const targetId = this.getAttribute("href").substring(1);
                const targetElement = document.getElementById(targetId);

                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop -
                            60, // Sesuaikan dengan tinggi navbar
                        behavior: "smooth"
                    });
                }

                // Tutup navbar setelah klik (hanya untuk mode mobile)
                mobileNavbar.classList.add("hidden");

                // Perbarui menu yang aktif
                updateActiveMenu(targetId);
            });
        });

        // Menandai menu yang sedang aktif berdasarkan scroll posisi
        function highlightMenu() {
            let scrollPosition = window.scrollY;

            menuItems.forEach(item => {
                const sectionId = item.getAttribute("href").substring(1);
                const section = document.getElementById(sectionId);

                if (section) {
                    const sectionTop = section.offsetTop - 100;
                    const sectionHeight = section.offsetHeight;

                    if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                        updateActiveMenu(sectionId);
                    }
                }
            });
        }

        function updateActiveMenu(activeId) {
            menuItems.forEach(item => {
                if (item.getAttribute("href").substring(1) === activeId) {
                    item.classList.add("active");
                } else {
                    item.classList.remove("active");
                }
            });
        }

        // Update menu aktif saat scroll
        window.addEventListener("scroll", highlightMenu);

        // Tutup navbar saat klik di luar menu
        document.addEventListener("click", function(event) {
            if (!mobileNavbar.contains(event.target) && !toggleButton.contains(event.target)) {
                mobileNavbar.classList.add("hidden");
            }
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        new Swiper(".mySwiper", {
            effect: "coverflow",
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: "auto",
            loop: true,
            autoplay: {
                delay: 2000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            speed: 600,
            coverflowEffect: {
                rotate: 0,
                stretch: 400,
                scale: 0.7,
                depth: 100,
                modifier: 1,
                slideShadows: true,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
                dynamicBullets: true,
            },
            navigation: {
                nextEl: ".button-next",
                prevEl: ".button-prev",
            },
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        new Swiper('#swiper-testimoni', {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 4
                },
            },
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        new Swiper('#swiper-logo', {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            speed: 3000, // kecepatan transisi antar slide (ms)
            autoplay: {
                delay: 0, // tanpa jeda
                disableOnInteraction: false,
                reverseDirection: true,
            },
            allowTouchMove: false, // supaya tidak bisa diswipe manual
            breakpoints: {
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 4
                },
            },
        });
    });
</script>
