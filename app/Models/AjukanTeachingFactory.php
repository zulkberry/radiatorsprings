<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AjukanTeachingFactory extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_instansi',
        'nama_penanggung_jawab',
        'jabatan_penanggung_jawab',
        'email',
        'whatsapp',
        'alamat_instansi',
        'jumlah_peserta',
        'deskripsi_kolaborasi',
    ];
}
