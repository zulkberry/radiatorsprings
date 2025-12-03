<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Berita;

class BeritasController extends Controller
{
    public function index()
    {
        $liputan = Berita::whereHas('kategori', fn($q) =>
            $q->where('nama', 'Liputan Kegiatan SMK/Universitas Mitra')
        )->latest()->get();

        $showcase = Berita::whereHas('kategori', fn($q) =>
            $q->where('nama', 'Showcase Hasil Projek Magang')
        )->latest()->get();

        $info = Berita::whereHas('kategori', fn($q) =>
            $q->where('nama', 'Info Event & Seminar Vokasi')
        )->latest()->get();

        return view('berita', compact('liputan', 'showcase', 'info'));
    }
    
    public function show($id)
    {
        $berita = \App\Models\Berita::findOrFail($id);
    
        return view('frontend.berita.index', compact('berita'));
    }

}
