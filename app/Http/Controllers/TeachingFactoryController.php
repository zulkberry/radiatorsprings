<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AjukanTeachingFactory;

class TeachingFactoryController extends Controller
{
    /**
     * Tampilkan form pengajuan Teaching Factory
     */
    public function create()
    {
        return view('frontend.program-form', [
            'title' => 'Teaching Factory | SPDVC',
            'action' => route('program.tefa.store'), // ✅ pakai nama route lengkap
            'buttonLabel' => 'Ajukan Sekarang',
        ]);
    }

    /**
     * Simpan data pengajuan Teaching Factory
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'nama_pic' => 'required|string|max:255',
            'jabatan_pic' => 'required|string|max:255',
            'email_kontak' => 'required|email|max:255',
            'nomor_wa' => 'required|string|max:20',
            'alamat_instansi' => 'required|string',
            'jumlah_siswa' => 'required|integer|min:1',
            'rencana_kolaborasi' => 'required|string',
        ]);
        

       // ✅ Kirim feedback sukses ke view
    return redirect()->back()->with('success', 'Pengajuan Teaching Factory berhasil dikirim.');
}
}
