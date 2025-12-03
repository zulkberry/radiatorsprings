<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Magang;
use Illuminate\Support\Facades\Log;

class FormMagangController extends Controller
{
    public function index()
    {
        return view('frontend.form-magang');
    }

    public function store(Request $request)
    {
        // Log isi request (cek di storage/logs/laravel.log)
        Log::info('Form Magang diterima:', $request->all());

        // Validasi input
        $validated = $request->validate([
            'nama_sekolah'       => 'required|string|max:255',
            'nama_peserta'       => 'required|string|max:255',
            'nis_nim'            => 'required|string|max:50',
            'jurusan'            => 'required|string|max:255',
            'jenis_program'      => 'required|string',
            'lama_magang'        => 'required|string',
            'divisi'             => 'required|array',
            'email'              => 'required|email',
            'whatsapp'           => 'required|string|max:20',
            'motivasi'           => 'required|string|max:150',
            'cv'                 => 'required|file|mimes:pdf,doc,docx|max:2048',
            'surat_rekomendasi'  => 'required|file|mimes:pdf,doc,docx|max:2048',
            'transkrip'          => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'portofolio'         => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        try {
            // Simpan file upload
            $validated['cv'] = $request->file('cv')->store('magang/cv', 'public');
            $validated['surat_rekomendasi'] = $request->file('surat_rekomendasi')->store('magang/rekomendasi', 'public');
            $validated['transkrip'] = $request->hasFile('transkrip')
                ? $request->file('transkrip')->store('magang/transkrip', 'public')
                : null;
            $validated['portofolio'] = $request->hasFile('portofolio')
                ? $request->file('portofolio')->store('magang/portofolio', 'public')
                : null;

            // Divisi array -> string
            $validated['divisi'] = implode(', ', $validated['divisi']);

            // Simpan ke database
            Magang::create($validated);

            // Redirect sukses
            return redirect()
                ->back()
                ->with('success', 'Formulir berhasil dikirim!');
        } catch (\Throwable $e) {
            // Catat error di log
            Log::error('Gagal simpan data magang: ' . $e->getMessage());

            // Kirim balik error
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal mengirim form. Detail: ' . $e->getMessage());
        }
    }
}
