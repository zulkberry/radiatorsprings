<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Magang extends Model
{
    use HasFactory;

    protected $table = 'magang'; // optional jika nama tabel sesuai konvensi

    protected $fillable = [
        'nama_sekolah',
        'nama_peserta',
        'nis_nim',
        'jurusan',
        'jenis_program',
        'lama_magang',
        'divisi',
        'email',
        'whatsapp',
        'motivasi',
        'cv',
        'surat_rekomendasi',
        'transkrip',
        'portofolio',
    ];
}
