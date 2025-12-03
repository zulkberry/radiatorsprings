@extends('layouts.app')

@section('content')
<div class="py-12 bg-white">
    <div class="max-w-3xl mx-auto bg-gray-900 p-8 rounded-lg shadow-lg text-white">
        <h2 class="text-3xl font-bold text-center mb-6">Formulir Pengajuan Pelatihan & Sertifikasi</h2>

        <form action="{{ route('program.form.pelatihan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Nama Lengkap --}}
            <div>
                <label class="block mb-2 font-semibold">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="w-full p-3 rounded bg-gray-800 border border-gray-700" required>
            </div>

            {{-- Asal Sekolah / Universitas --}}
            <div>
                <label class="block mb-2 font-semibold">Asal Sekolah / Universitas</label>
                <input type="text" name="asal_institusi" class="w-full p-3 rounded bg-gray-800 border border-gray-700" required>
            </div>

            {{-- Jurusan --}}
            <div>
                <label class="block mb-2 font-semibold">Program Studi / Jurusan (jika relevan)</label>
                <input type="text" name="jurusan" class="w-full p-3 rounded bg-gray-800 border border-gray-700">
            </div>

            {{-- Jenis Pelatihan --}}
            <div>
                <label class="block mb-2 font-semibold">Jenis Pelatihan yang Diajukan</label>
                <div class="space-y-2">
                    @foreach (['Otomotif','Elektronika','Komunikasi','Marketing & Branding'] as $pelatihan)
                        <label class="flex items-center space-x-2">
                            <input type="radio" name="jenis_pelatihan" value="{{ $pelatihan }}" class="text-orange-500">
                            <span>{{ $pelatihan }}</span>
                        </label>
                    @endforeach

                    {{-- Lainnya --}}
                    <label class="flex items-center space-x-2">
                        <input type="radio" name="jenis_pelatihan" value="Lainnya" class="text-orange-500" onclick="toggleInput('pelatihan_lainnya', this)">
                        <span>Lainnya</span>
                    </label>
                    <input type="text" name="pelatihan_lainnya" id="pelatihan_lainnya" placeholder="Tuliskan jenis pelatihan lainnya"
                        class="w-full mt-2 p-2 rounded bg-gray-800 border border-gray-700 hidden">
                </div>
            </div>

            {{-- Jenis Sertifikasi --}}
            <div>
                <label class="block mb-2 font-semibold">Jenis Sertifikasi yang Diikuti</label>
                <div class="space-y-2">
                    @foreach (['Sertifikasi BNSP','Pelatihan Pra-sertifikasi BNSP','Belum memilih'] as $sertif)
                        <label class="flex items-center space-x-2">
                            <input type="radio" name="jenis_sertifikasi" value="{{ $sertif }}" class="text-orange-500">
                            <span>{{ $sertif }}</span>
                        </label>
                    @endforeach

                    {{-- Lainnya --}}
                    <label class="flex items-center space-x-2">
                        <input type="radio" name="jenis_sertifikasi" value="Lainnya" class="text-orange-500" onclick="toggleInput('sertifikasi_lainnya', this)">
                        <span>Lainnya</span>
                    </label>
                    <input type="text" name="sertifikasi_lainnya" id="sertifikasi_lainnya" placeholder="Tuliskan jenis sertifikasi lainnya"
                        class="w-full mt-2 p-2 rounded bg-gray-800 border border-gray-700 hidden">
                </div>
            </div>

            {{-- Skema Pelatihan --}}
            <div>
                <label class="block mb-2 font-semibold">Skema Pelatihan yang Diinginkan</label>
                <div class="space-y-2">
                    @foreach (['Reguler (Jadwal yang telah ditentukan)','On-Demand (Pelatihan sesuai kebutuhan)'] as $skema)
                        <label class="flex items-center space-x-2">
                            <input type="radio" name="skema_pelatihan" value="{{ $skema }}" class="text-orange-500">
                            <span>{{ $skema }}</span>
                        </label>
                    @endforeach

                    {{-- Lainnya --}}
                    <label class="flex items-center space-x-2">
                        <input type="radio" name="skema_pelatihan" value="Lainnya" class="text-orange-500" onclick="toggleInput('skema_lainnya', this)">
                        <span>Lainnya</span>
                    </label>
                    <input type="text" name="skema_lainnya" id="skema_lainnya" placeholder="Tuliskan skema pelatihan lainnya"
                        class="w-full mt-2 p-2 rounded bg-gray-800 border border-gray-700 hidden">
                </div>
            </div>

            {{-- Alasan (Opsional) --}}
            <div>
                <label class="block mb-2 font-semibold">Alasan Mengikuti Pelatihan (opsional)</label>
                <textarea name="alasan" rows="3" class="w-full p-3 rounded bg-gray-800 border border-gray-700"></textarea>
            </div>

            {{-- Kontak --}}
            <div>
                <label class="block mb-2 font-semibold">WhatsApp Admin</label>
                <input type="text" name="whatsapp" value="+62 812-3456-7890"
                    class="w-full p-3 rounded bg-gray-800 border border-gray-700 text-gray-400 cursor-not-allowed"
                    readonly>
                <p class="text-sm text-gray-400 mt-1">Nomor ini digunakan untuk pengiriman hasil & komunikasi resmi.</p>
            </div>
            <div>
                <label class="block mb-2 font-semibold">Email</label>
                <input type="email" name="email" class="w-full p-3 rounded bg-gray-800 border border-gray-700" required>
            </div>

            {{-- Lampiran --}}
            <div>
                <label class="block mb-2 font-semibold">Lampiran</label>
                <input type="file" name="lampiran[]" multiple class="w-full p-2 rounded bg-gray-800 border border-gray-700">
                <p class="text-sm text-gray-400 mt-1">
                    Unggah <b>CV</b> dan <b>Surat Pengantar</b> (PDF/Word, max 2MB).  
                    File tambahan opsional: transkrip nilai, portofolio.
                </p>
            </div>

           {{-- Submit + Kembali --}}
<div class="flex flex-col items-center gap-3">
    <button type="submit"
        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg font-bold">
        Kirim Pengajuan
    </button>

 <!-- Tombol Konsultasi ke WhatsApp -->
<a href="https://wa.me/6289630731281?text=Halo%20SPDVC,%20saya%20ingin%20konsultasi%20tentang%20program%20Teaching%20Factory."
   target="_blank"
   class="mt-3 inline-block bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600 transition">
    💬 Konsultasi via WhatsApp
</a>

    <a href="{{ route('program.training') }}"
       class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-5 rounded-lg">
        Kembali
    </a>
</div>

        </form>
    </div>
</div>

{{-- Script untuk toggle input Lainnya --}}
<script>
    function toggleInput(inputId, radioBtn) {
        let input = document.getElementById(inputId);
        let radios = document.querySelectorAll(`input[name="${radioBtn.name}"]`);

        // reset semua input terkait
        input.classList.add('hidden');
        input.value = '';

        if (radioBtn.value === "Lainnya" && radioBtn.checked) {
            input.classList.remove('hidden');
        }
    }
</script>
@endsection
