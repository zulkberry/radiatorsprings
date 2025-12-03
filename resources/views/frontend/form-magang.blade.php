@extends('layouts.app')

@section('content')
<div class="py-12 bg-white">
    <div class="max-w-3xl mx-auto bg-gray-900 p-8 rounded-lg shadow-lg">
        {{-- Judul --}}
        <h2 class="text-3xl font-bold text-center mb-4 text-white">Formulir Pendaftaran Program Magang | SPDVC</h2>
        
        {{-- Form --}}
        <form action="{{ route('program.form.magang.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Nama Sekolah / Universitas --}}
            <div>
                <label class="block mb-2 text-sm font-medium text-white">Nama Sekolah / Universitas:</label>
                <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah') }}"
                       class="w-full p-3 rounded bg-gray-800 text-white border border-gray-700 focus:border-orange-500">
            </div>

            {{-- Nama Lengkap Peserta --}}
            <div>
                <label class="block mb-2 text-sm font-medium text-white">Nama Lengkap Peserta:</label>
                <input type="text" name="nama_peserta" value="{{ old('nama_peserta') }}"
                       class="w-full p-3 rounded bg-gray-800 text-white border border-gray-700 focus:border-orange-500">
            </div>

            {{-- NIS / NIM Peserta --}}
            <div>
                <label class="block mb-2 text-sm font-medium text-white">NIS / NIM Peserta:</label>
                <input type="text" name="nis_nim" value="{{ old('nis_nim') }}"
                       class="w-full p-3 rounded bg-gray-800 text-white border border-gray-700 focus:border-orange-500">
            </div>

            {{-- Program Studi / Jurusan --}}
            <div>
                <label class="block mb-2 text-sm font-medium text-white">Program Studi / Jurusan:</label>
                <input type="text" name="jurusan" value="{{ old('jurusan') }}"
                       class="w-full p-3 rounded bg-gray-800 text-white border border-gray-700 focus:border-orange-500">
            </div>

            {{-- Jenis Program Magang --}}
            <div>
                <label class="block mb-2 text-sm font-medium text-white">Jenis Program Magang:</label>
                <select name="jenis_program" class="w-full p-3 rounded bg-gray-800 text-white border border-gray-700 focus:border-orange-500">
                    <option value="">-- Pilih --</option>
                    <option value="Full Time" {{ old('jenis_program') == 'Full Time' ? 'selected' : '' }}>Full Time</option>
                    <option value="Part Time" {{ old('jenis_program') == 'Part Time' ? 'selected' : '' }}>Part Time</option>
                </select>
            </div>

            {{-- Lama Magang --}}
            <div>
                <label class="block mb-2 text-sm font-medium text-white">Lama Magang:</label>
                <select name="lama_magang" class="w-full p-3 rounded bg-gray-800 text-white border border-gray-700 focus:border-orange-500">
                    <option value="">-- Pilih --</option>
                    <option value="1 Bulan" {{ old('lama_magang') == '1 Bulan' ? 'selected' : '' }}>1 Bulan</option>
                    <option value="2 Bulan" {{ old('lama_magang') == '2 Bulan' ? 'selected' : '' }}>2 Bulan</option>
                    <option value="3 Bulan" {{ old('lama_magang') == '3 Bulan' ? 'selected' : '' }}>3 Bulan</option>
                    <option value="6 Bulan" {{ old('lama_magang') == '6 Bulan' ? 'selected' : '' }}>6 Bulan</option>
                </select>
            </div>

            {{-- Divisi --}}
            <div>
                <label class="block mb-2 text-sm font-medium text-white">Divisi / Sub Divisi yang Diminati:</label>
                <div class="flex flex-wrap gap-3 text-white">
                    @foreach(['Produksi','Operasional','Marketing','Konten Kreatif','Human Resources','Finance & Accounting','IT','Research & Development'] as $div)
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="divisi[]" value="{{ $div }}" class="mr-2"
                                {{ is_array(old('divisi')) && in_array($div, old('divisi')) ? 'checked' : '' }}>
                            {{ $div }}
                        </label>
                    @endforeach

                    {{-- Tambahan opsi Lainnya --}}
                    <label class="inline-flex items-center">
                        <input type="checkbox" id="divisi_lainnya_checkbox" class="mr-2" value="Lainnya">
                        Lainnya
                    </label>
                </div>

                {{-- Input tambahan muncul kalau pilih Lainnya --}}
                <div id="divisi_lainnya_input" class="mt-3 hidden">
                    <input type="text" name="divisi_lainnya" value="{{ old('divisi_lainnya') }}"
                        class="w-full p-3 rounded bg-gray-800 text-white border border-gray-700 focus:border-orange-500"
                        placeholder="Tuliskan divisi lainnya (opsional)">
                </div>
            </div>

            {{-- Email --}}
            <div>
                <label class="block mb-2 text-sm font-medium text-white">Email:</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full p-3 rounded bg-gray-800 text-white border border-gray-700 focus:border-orange-500">
            </div>

            {{-- WhatsApp --}}
            <div>
                <label class="block mb-2 text-sm font-medium text-white">No. WhatsApp:</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp') }}"
                       class="w-full p-3 rounded bg-gray-800 text-white border border-gray-700 focus:border-orange-500">
            </div>

            {{-- Motivasi --}}
            <div>
                <label class="block mb-2 text-sm font-medium text-white">Motivasi Mengikuti Magang:</label>
                <textarea name="motivasi" rows="4"
                          class="w-full p-3 rounded bg-gray-800 text-white border border-gray-700 focus:border-orange-500">{{ old('motivasi') }}</textarea>
            </div>

            {{-- Lampiran --}}
<div>
    <label class="block mb-2 text-sm font-medium text-white">Lampiran Dokumen:</label>
    <input type="file" name="lampiran[]" multiple
           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip"
           class="w-full text-white">
    <p class="text-gray-400 text-sm mt-1">
        Upload CV, surat rekomendasi, transkrip (opsional), portofolio (opsional).
        <br>Format file: PDF, DOC, DOCX, JPG, PNG, ZIP.
    </p>
</div>


           {{-- Tombol Submit + Kembali --}}
<div class="flex flex-col items-center gap-3 mt-6">
    <button type="submit"
        class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition">
        Ajukan Magang
    </button>

<!-- Tombol Konsultasi ke WhatsApp -->
<a href="https://wa.me/6289630731281?text=Halo%20SPDVC,%20saya%20ingin%20konsultasi%20tentang%20program%20Teaching%20Factory."
   target="_blank"
   class="mt-3 inline-block bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600 transition">
    💬 Konsultasi via WhatsApp
</a>

    <a href="{{ route('program.magang-bersertifikat') }}"
       class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-5 rounded-lg">
        Kembali
    </a>
</div>

        </form>
    </div>
</div>

{{-- Script toggle divisi lainnya --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const checkbox = document.getElementById("divisi_lainnya_checkbox");
        const inputDiv = document.getElementById("divisi_lainnya_input");

        checkbox.addEventListener("change", function () {
            if (this.checked) {
                inputDiv.classList.remove("hidden");
            } else {
                inputDiv.classList.add("hidden");
                inputDiv.querySelector("input").value = "";
            }
        });
    });
</script>
@endsection
