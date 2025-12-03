@extends('layouts.app')

@section('title', $title ?? 'Teaching Factory | SPDVC')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md mt-10">
    <h2 class="text-2xl font-bold mb-6 text-center">{{ $title }}</h2>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ $action }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="nama_sekolah" class="block font-semibold">Nama Sekolah/Universitas</label>
            <input type="text" name="nama_sekolah" id="nama_sekolah" value="{{ old('nama_sekolah') }}" class="w-full p-2 border rounded ">
            @error('nama_sekolah') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="nama_pic" class="block font-semibold">Nama Penanggung Jawab</label>
            <input type="text" name="nama_pic" id="nama_pic" value="{{ old('nama_pic') }}" class="w-full border border-gray-300 p-2 rounded">
            @error('nama_pic') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="jabatan_pic" class="block font-semibold">Jabatan</label>
            <input type="text" name="jabatan_pic" id="jabatan_pic" value="{{ old('jabatan_pic') }}" class="w-full border border-gray-300 p-2 rounded">
            @error('jabatan_pic') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email_kontak" class="block font-semibold">Email</label>
            <input type="email" name="email_kontak" id="email_kontak" value="{{ old('email_kontak') }}" class="w-full border border-gray-300 p-2 rounded">
            @error('email_kontak') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="nomor_wa" class="block font-semibold">Nomor WA</label>
            <input type="text" name="nomor_wa" id="nomor_wa" value="{{ old('nomor_wa') }}" class="w-full border border-gray-300 p-2 rounded">
            @error('nomor_wa') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="alamat_instansi" class="block font-semibold">Alamat Instansi</label>
            <textarea name="alamat_instansi" id="alamat_instansi" class="w-full border border-gray-300 p-2 rounded">{{ old('alamat_instansi') }}</textarea>
            @error('alamat_instansi') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="jumlah_siswa" class="block font-semibold">Jumlah Siswa</label>
            <input type="number" name="jumlah_siswa" id="jumlah_siswa" value="{{ old('jumlah_siswa') }}" class="w-full border border-gray-300 p-2 rounded">
            @error('jumlah_siswa') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="rencana_kolaborasi" class="block font-semibold">Rencana Kolaborasi</label>
            <textarea name="rencana_kolaborasi" id="rencana_kolaborasi" class="w-full border border-gray-300 p-2 rounded">{{ old('rencana_kolaborasi') }}</textarea>
            @error('rencana_kolaborasi') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="text-center pt-4">
            <button type="submit" class="bg-orange-500 text-white font-semibold px-6 py-2 rounded hover:bg-orange-600">
                {{ $buttonLabel ?? 'Kirim Pengajuan' }}
            </button>
            
            <!-- Tombol Konsultasi ke WhatsApp -->
<a href="https://wa.me/6289630731281?text=Halo%20SPDVC,%20saya%20ingin%20konsultasi%20tentang%20program%20Teaching%20Factory."
   target="_blank"
   class="mt-3 inline-block bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600 transition">
    💬 Konsultasi via WhatsApp
</a>
            
    {{-- Tombol Kembali --}}
    <div class="text-center mt-6">
        <a href="{{ route('program.teaching-factory') }}" class="text-sm text-gray-600 hover:text-orange-600 underline">
            &larr; Kembali ke Halaman Teaching Factory
        </a>
    </div>
</div>
@endsection
