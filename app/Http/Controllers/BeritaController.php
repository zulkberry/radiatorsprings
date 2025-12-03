<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    /**
     * Halaman daftar berita (liputan, showcase, info)
     */
    public function index()
    {
        // Ambil data berdasarkan kategori
        $liputan  = Berita::where('kategori_id', 1)->latest()->get();
        $showcase = Berita::where('kategori_id', 2)->latest()->get();
        $info     = Berita::where('kategori_id', 3)->latest()->get();

        return view('berita.index', compact('liputan', 'showcase', 'info'));
    }

    /**
     * Form tambah berita
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('berita.create', compact('kategoris'));
    }

    /**
     * Simpan berita baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'isi'          => 'required|string',
            'konten'       => 'required|string',
            'kategori_id'  => 'required|exists:kategoris,id',
            'gambar'       => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Simpan file ke storage/app/public/berita
        $path = $request->file('gambar')->store('berita', 'public');

        // Simpan ke database dengan prefix "storage/"
        Berita::create([
            'judul'        => $request->judul,
            'isi'          => $request->isi,
            'konten'       => $request->konten,
            'kategori_id'  => $request->kategori_id,
            'gambar'       => $path, // simpan path siap pakai
        ]);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    /**
     * Detail berita
     */
    public function show(Berita $berita)
    {
        return view('berita.show', compact('berita'));
    }
}
