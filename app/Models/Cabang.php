<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cabang extends Model
{
    use HasFactory;

    protected $table = 'cabang';

    protected $fillable = ['name', 'slug', 'dewan_komisaris', 'direktur_utama', 'wakil_direktur', 'kepala_cabang', 'kepala_teknisi', 'singkatan'];

    public function divisi()
    {
        return $this->hasMany(Divisi::class, 'id_cabang')->orderBy('name', 'asc');
    }

    public function dewanKomisaris()
    {
        return $this->belongsTo(Karyawan::class, 'dewan_komisaris');
    }

    public function direkturUtama()
    {
        return $this->belongsTo(Karyawan::class, 'direktur_utama');
    }

    public function wakilDirektur()
    {
        return $this->belongsTo(Karyawan::class, 'wakil_direktur');
    }

    public function kepalaCabang()
    {
        return $this->belongsTo(Karyawan::class, 'kepala_cabang');
    }

    public function kepalaTeknisi()
    {
        return $this->belongsTo(Karyawan::class, 'kepala_teknisi');
    }

    public function dewanDireksi()
    {
        return $this->belongsToMany(Karyawan::class, 'dewan_direksi', 'id_cabang', 'id_karyawan');
    }

    public function task()
    {
        return $this->belongsToMany(Task::class, 'task_cabang', 'id_cabang', 'id_task');
    }
}