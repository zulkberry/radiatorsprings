@extends('layouts.app')

@section('content')
    <a href="{{ route('berita.index') }}" 
       class="inline-block px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">
        ← 
    </a>
<section class="pt-24 pb-28 bg-white text-black">
    <div class="max-w-7xl mx-auto px-4 md:px-8">
        <h1 class="text-2xl font-bold mb-4">{{ $berita->judul }}</h1>
        <p class="text-sm text-gray-500 mb-6">{{ \Carbon\Carbon::parse($berita->created_at)->format('d M Y') }}</p>
        
        
        <div class="md:flex md:items-start gap-6">
            @if($berita->konten)
                <img src="{{ asset('storage/' . $berita->konten) }}" 
                     alt="{{ $berita->judul }}" 
                     class="text-center rounded-lg mb-6 w-[480px]">
            @endif

            <div class="flex-1 leading-relaxed text-[15px]">
                {!! $berita->isi !!}
            </div>
        </div>

        <!-- Tombol Share -->
        <div class="mt-8 border-t pt-4">
            <h3 class="font-semibold mb-3">Bagikan Berita:</h3>
            <div class="flex gap-3 mb-6">
                <!-- WhatsApp -->
                <a href="https://api.whatsapp.com/send?text={{ urlencode($berita->judul . ' - ' . url()->current()) }}"
                   target="_blank"
                   class="px-3 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">
                    WhatsApp
                </a>

                <!-- Facebook -->
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                   target="_blank"
                   class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Facebook
                </a>

                <!-- Twitter/X -->
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($berita->judul) }}"
                   target="_blank"
                   class="px-3 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600">
                    Twitter
                </a>

                <!-- Copy Link -->
                <button onclick="navigator.clipboard.writeText('{{ url()->current() }}'); alert('Link berhasil disalin!')"
                   class="px-3 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800">
                    Copy Link
                </button>
            </div>
        </div>
    </div>
</section>
@endsection
