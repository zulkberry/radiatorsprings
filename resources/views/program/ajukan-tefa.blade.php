@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Ajukan Teaching Factory</h1>

    <form action="{{ route('program.teaching-factory.store') }}" method="POST" class="space-y-6">
        @csrf

        <div>
            <label for="nama_sekolah" class="block text-sm font-medium text-gray-700">Nama Sekolah</label>
            <input type="text" name="nama_sekolah" id="nama_sekolah" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" required>
        </div>

        <div>
            <label for="nama_penanggung_jawab" class="block text-sm font-medium text-gray-700">Nama Penanggung Jawab</label>
            <input type="text" name="nama_penanggung_jawab" id="nama_penanggung_jawab" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" required>
        </div>

        <div>
            <label for="jabatan" class="block text-sm font-medium text-gray-700">Jabatan</label>
            <input type="text" name="jabatan" id="jabatan" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" id="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm" required>
        </div>

        <div>
            <label for="no_whatsapp" class="block text-sm font-medium text-gray-700">No. WhatsApp</label>
            <input type="text" name="no_whatsapp" id="no_whatsapp" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
        </div>

        <div>
            <label for="alamat_instansi" class="block text-sm font-medium text-gray-700">Alamat Instansi</label>
            <textarea name="alamat_instansi" id="alamat_instansi" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm"></textarea>
        </div>

        <div>
            <label for="jumlah_peserta" class="block text-sm font-medium text-gray-700">Jumlah Peserta</label>
            <input type="number" name="jumlah_peserta" id="jumlah_peserta" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
        </div>

        <div>
            <label for="deskripsi_kolaborasi" class="block text-sm font-medium text-gray-700">Deskripsi Kolaborasi</label>
            <textarea name="deskripsi_kolaborasi" id="deskripsi_kolaborasi" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm"></textarea>
        </div>

        <div class="text-center">
            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md shadow">
                Kirim Pengajuan
            </button>
        </div>
    </form>

    <div class="text-center mt-6">
        <a href="{{ route('program.teaching-factory') }}" class="text-sm text-gray-600 hover:text-orange-600 underline">
            &larr; Kembali ke Halaman Teaching Factory
        </a>
    </div>
</div>
@endsection
