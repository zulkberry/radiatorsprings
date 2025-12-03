<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    // Nama tabel (opsional jika nama tabel == 'beritas')
    protected $table = 'beritas';

    // Field yang bisa diisi massal
    protected $fillable = [
        'judul',
        'isi',
        'konten',       // bisa untuk isi panjang
        'kategori_id',  // foreign key ke tabel kategoris
        'gambar',       // kalau pakai upload gambar
        //'slug',         // kalau pakai route SEO-friendly
    ];

    // Relasi ke model Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
        // (Opsional) Scope untuk ambil hanya berita yang dipublish
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
