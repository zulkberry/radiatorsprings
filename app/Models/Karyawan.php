<?php

namespace App\Models;

use App\Helpers\UserSsoHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawan';

    protected $fillable = ['id_sso', 'name', 'id_cabang', 'id_jabatan', 'email', 'no_hp'];

    public function getUserAttribute()
    {
        return UserSsoHelper::findUserById($this->id_sso);
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }

    public function divisi()
    {
        return $this->belongsToMany(Divisi::class, 'karyawan_divisi', 'id_karyawan', 'id_divisi');
    }

    public function subDivisi()
    {
        return $this->belongsToMany(SubDivisi::class, 'sub_divisi_karyawan', 'id_karyawan', 'id_sub_divisi');
    }
}