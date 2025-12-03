<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AjukanPelatihan;

class FormPelatihanController extends Controller
{
    public function create()
    {
        return view('frontend.form-pelatihan');
    }

    public function store(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'nama_lengkap'      => 'required|string|max:255',
            'asal_institusi'    => 'required|string|max:255',
            'program_studi'     => 'nullable|string|max:255',
            'jenis_pelatihan'   => 'required|array',   // harus array
            'jenis_pelatihan.*' => 'string|max:255',   // tiap item string
            'jenis_sertifikasi' => 'required|string|max:255',
            'skema_pelatihan'   => 'nullable|string|max:255',
            'alasan'            => 'nullable|string',
            'whatsapp'          => 'required|string|max:20',
            'email'             => 'required|email|max:255',
            'cv'                => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'surat_pengantar'   => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // Ubah array jadi string untuk disimpan
        $validated['jenis_pelatihan'] = implode(', ', $validated['jenis_pelatihan']);

        // Upload file
        if ($request->hasFile('cv')) {
            $validated['cv'] = $request->file('cv')->store('cv', 'public');
        }
        if ($request->hasFile('surat_pengantar')) {
            $validated['surat_pengantar'] = $request->file('surat_pengantar')->store('surat_pengantar', 'public');
        }

        // Simpan ke database
        AjukanPelatihan::create($validated);

        return redirect()->back()->with('success', 'Pengajuan berhasil dikirim!');
    }
}
