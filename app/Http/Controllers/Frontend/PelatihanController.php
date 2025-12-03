<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AjukanPelatihan;

class PelatihanController extends Controller
{
    public function create()
    {
        // Menampilkan form
        return view('frontend.form-pelatihan');
    }

    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'asal_institusi' => 'required|string|max:255',
            'program_studi' => 'nullable|string|max:255',
            'jenis_pelatihan' => 'required|string',
            'jenis_sertifikasi' => 'required|string|max:255',
            'skema_pelatihan' => 'required|string|max:255',
            'alasan' => 'nullable|string',
            'whatsapp' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:2048',
            'surat_pengantar' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // Upload file CV
        $cvPath = $request->file('cv')->store('pelatihan/cv', 'public');

        // Upload surat (opsional)
        $suratPath = $request->hasFile('surat_pengantar')
            ? $request->file('surat_pengantar')->store('pelatihan/surat', 'public')
            : null;

        // Simpan ke database
        AjukanPelatihan::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'asal_institusi' => $validated['asal_institusi'],
            'program_studi' => $validated['program_studi'] ?? null,
            'jenis_pelatihan' => $validated['jenis_pelatihan'],
            'jenis_sertifikasi' => $validated['jenis_sertifikasi'],
            'skema_pelatihan' => $validated['skema_pelatihan'],
            'alasan' => $validated['alasan'] ?? null,
            'whatsapp' => $validated['whatsapp'],
            'email' => $validated['email'],
            'cv_path' => $cvPath,
            'surat_pengantar_path' => $suratPath,
        ]);

        // Redirect ke halaman form dengan pesan sukses
        return redirect()->route('program.form.pelatihan')
            ->with('success', 'Pengajuan pelatihan berhasil dikirim!');
    }
}
