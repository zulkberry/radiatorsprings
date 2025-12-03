<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TesPsikologi extends Model
{
    protected $table = 'tes_psikologi';

    protected $fillable = [
        'nama_lengkap',
        'jenis_kelamin',
        'tanggal_lahir',
        'asal_sekolah',
        'jurusan',
        'whatsapp',
        'email',
        'jenis_tes',
        'skema_tes',
        'tujuan_tes'
    ];
}
