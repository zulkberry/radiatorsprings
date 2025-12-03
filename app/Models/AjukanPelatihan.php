<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AjukanPelatihan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap',
        'asal_institusi',
        'program_studi',
        'jenis_pelatihan',
        'jenis_sertifikasi',
        'skema_pelatihan',
        'alasan',
        'whatsapp',
        'email',
        'cv_path',
        'surat_pengantar_path',
    ];
}
