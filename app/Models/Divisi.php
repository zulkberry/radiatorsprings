<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Divisi extends Model
{
    use HasFactory;

    protected $table = 'divisi';

    protected $fillable = ['id_cabang', 'name', 'slug', 'singkatan'];

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }

    public function karyawan()
    {
        return $this->belongsToMany(divisi::class, 'karyawan_divisi', 'id_divisi', 'id_karyawan');
    }

    public function subDivisi()
    {
        return $this->hasMany(SubDivisi::class, 'id_divisi')->orderBy('level', 'asc');
    }

    public function task()
    {
        return $this->belongsToMany(Task::class, 'task_divisi', 'id_divisi', 'id_task');
    }
}