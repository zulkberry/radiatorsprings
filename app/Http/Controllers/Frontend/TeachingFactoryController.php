<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AjukanTeachingFactory;

class TeachingFactoryController extends Controller
{
    /**
     * Form pengajuan Teaching Factory
     */
    public function create()
    {
        return view('frontend.form-teaching-factory');
    }

    /**
     * Simpan data pengajuan Teaching Factory
     */
    public function store(Request $request)
    {
        // ✅ Validasi sesuai migration terbaru
        $validated = $request->validate([
            'nama_instansi'           => 'required|string|max:255',
            'nama_penanggung_jawab'   => 'required|string|max:255',
            'jabatan_penanggung_jawab'=> 'required|string|max:255',
            'email'                   => 'required|email|max:255',
            'whatsapp'                => 'required|string|max:20',
            'alamat_instansi'         => 'required|string|max:500',
            'jumlah_peserta'          => 'required|integer',
            'deskripsi_kolaborasi'    => 'nullable|string',
        ]);

        // ✅ Simpan ke database
        AjukanTeachingFactory::create([
            'nama_instansi'            => $validated['nama_instansi'],
            'nama_penanggung_jawab'    => $validated['nama_penanggung_jawab'],
            'jabatan_penanggung_jawab' => $validated['jabatan_penanggung_jawab'],
            'email'                    => $validated['email'],
            'whatsapp'                 => $validated['whatsapp'],
            'alamat_instansi'          => $validated['alamat_instansi'],
            'jumlah_peserta'           => $validated['jumlah_peserta'],
            'deskripsi_kolaborasi'     => $validated['deskripsi_kolaborasi'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Pengajuan Teaching Factory berhasil dikirim!');
    }
}
