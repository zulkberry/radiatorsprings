@extends('layouts.app')

@section('content')
<div class="py-12 bg-white">
    <div class="max-w-3xl mx-auto bg-gray-900 p-8 rounded-lg shadow-lg">
        {{-- Judul --}}
        <h2 class="text-3xl font-bold text-center mb-6 text-white">
            Formulir Pengajuan Program Teaching Factory | SPDVC
        </h2>

        {{-- Alert Success --}}
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-600 text-white rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        {{-- Alert Error --}}
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-600 text-white rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form --}}
        <form action="{{ route('program.teaching-factory.store') }}" method="POST" class="space-y-4">
            @csrf

            {{-- 1. Nama Sekolah/Universitas --}}
            <div>
                <label class="block text-white">Nama Sekolah / Universitas</label>
                <input type="text" name="nama_instansi" value="{{ old('nama_instansi') }}"
                    class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none" required>
            </div>

            {{-- 2. Nama Penanggung Jawab (PIC) --}}
            <div>
                <label class="block text-white">Nama Penanggung Jawab (PIC)</label>
                <input type="text" name="nama_penanggung_jawab" value="{{ old('nama_penanggung_jawab') }}"
                    class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none" required>
            </div>

            {{-- 3. Jabatan Penanggung Jawab --}}
<div>
    <label class="block text-white">Jabatan Penanggung Jawab</label>
    <input type="text" name="jabatan_penanggung_jawab" value="{{ old('jabatan_penanggung_jawab') }}"
        class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none" required>
</div>


            {{-- 4. Email Kontak Resmi --}}
            <div>
                <label class="block text-white">Email Kontak Resmi</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none" required>
            </div>

           {{-- 5. Nomor WhatsApp Aktif --}}
<div>
    <label class="block text-white">Nomor WhatsApp Aktif</label>
    <input 
        type="tel" 
        name="whatsapp" 
        value="{{ old('whatsapp') }}"
        pattern="[0-9]{10,15}" 
        maxlength="15"
        inputmode="numeric"
        class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none" 
        placeholder="Contoh: 081234567890"
        required
    >
    <small class="text-gray-400">Hanya angka, 10–15 digit.</small>
</div>


            {{-- 6. Alamat Lengkap Instansi --}}
            <div>
                <label class="block text-white">Alamat Lengkap Instansi</label>
                <textarea name="alamat_instansi" rows="3"
                    class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none" required>{{ old('alamat_instansi') }}</textarea>
            </div>

            {{-- 7. Jumlah Peserta --}}
            <div>
                <label class="block text-white">Jumlah Siswa/Mahasiswa yang Akan Terlibat</label>
                <input type="number" name="jumlah_peserta" value="{{ old('jumlah_peserta') }}"
                    class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none" required>
            </div>

            {{-- 8. Rencana Kolaborasi --}}
            <div>
                <label class="block text-white">Rencana Kolaborasi Teaching Factory</label>
                <textarea name="deskripsi_kolaborasi" rows="4"
                    class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none"
                    placeholder="Silakan jelaskan jenis kolaborasi, bidang keahlian, atau bentuk keterlibatan yang diharapkan">{{ old('deskripsi_kolaborasi') }}</textarea>
            </div>

            {{-- Tombol --}}
<div class="flex flex-col items-center gap-3 mt-6">
    <button type="submit"
        class="bg-orange-500 hover:bg-orange-600 text-white font-bold px-6 py-2 rounded-lg">
        Ajukan Teaching Factory
    </button>
    
    <!-- Tombol Konsultasi ke WhatsApp -->
<a href="https://wa.me/6289630731281?text=Halo%20SPDVC,%20saya%20ingin%20konsultasi%20tentang%20program%20Teaching%20Factory."
   target="_blank"
   class="mt-3 inline-block bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600 transition">
    💬 Konsultasi via WhatsApp
</a>


    <a href="{{ route('program.teaching-factory') }}" 
       class="bg-gray-600 hover:bg-gray-700 text-white font-bold px-6 py-2 rounded-lg">
        Kembali
    </a>
</div>


        </form>
    </div>
</div>
@endsection
