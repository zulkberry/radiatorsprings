<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    // Nama tabel (opsional, default: 'kategoris')
    protected $table = 'kategoris';

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'nama', // misalnya: Kegiatan, Pengumuman, Kerja Sama
    ];

    // Relasi ke berita-berita dalam kategori ini
    public function beritas()
    {
        return $this->hasMany(Berita::class);
    }
}
