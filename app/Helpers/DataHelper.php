<?php

namespace App\Helpers;

use App\Models\Cabang;
use App\Models\Divisi;
use App\Models\Karyawan;
use App\Models\SubDivisi;
use Illuminate\Support\Facades\Cache;

class DataHelper
{
    public static function getCabang()
    {
        return Cache::rememberForever('cabang_list', function () {
            return Cabang::get(['id', 'name', 'slug']);
        });
    }

    public static function refreshCabang()
    {
        Cache::forget('cabang_list');

        return self::getCabang();
    }

    public static function getDivisi()
    {
        return Cache::rememberForever('divisi_list', function () {
            return Divisi::orderBy('name', 'asc')->get();
        });
    }

    public static function refreshDivisi()
    {
        Cache::forget('divisi_list');

        return self::getDivisi();
    }

    public static function getDivisiCabang($id)
    {
        return Cache::rememberForever('divisi_cabang_'.$id, function () use ($id) {
            return Divisi::orderBy('name', 'asc')->where('id_cabang', $id)->get();
        });
    }

    public static function refreshDivisiCabang($id)
    {
        Cache::forget('divisi_cabang_'.$id);

        return self::getDivisiCabang($id);
    }

    public static function getSubDivisi()
    {
        return Cache::rememberForever('subdivisi_list', function () {
            return SubDivisi::orderBy('name', 'asc')->get();
        });
    }

    public static function refreshSubDivisi()
    {
        Cache::forget('subdivisi_list');

        return self::getSubDivisi();
    }

    public static function getSubDivisiByDivisi(array $divisiIds)
    {
        $key = 'subdivisi_divisi_'.implode('_', $divisiIds);

        return Cache::rememberForever($key, function () use ($divisiIds) {
            return SubDivisi::whereIn('id_divisi', $divisiIds)->orderBy('name')->get();
        });
    }

    public static function refreshSubDivisiByDivisi(array $divisiIds)
    {
        $key = 'subdivisi_divisi_'.implode('_', $divisiIds);
        Cache::forget($key);

        return self::getSubDivisiByDivisi($divisiIds);
    }

    public static function getKaryawanBySubDivisi(array $subDivisiIds)
    {
        $key = 'karyawan_subdivisi_'.implode('_', $subDivisiIds);

        return Cache::remember($key, 3600, function () use ($subDivisiIds) {
            return Karyawan::whereHas('subDivisi', fn ($q) => $q->whereIn('id_sub_divisi', $subDivisiIds)
            )->orderBy('name')->get();
        });
    }

    public static function refreshKaryawanBySubDivisi(array $subDivisiIds)
    {
        $key = 'karyawan_subdivisi_'.implode('_', $subDivisiIds);
        Cache::forget($key);

        return self::getKaryawanBySubDivisi($subDivisiIds);
    }

    public static function clearAll()
    {
        Cache::forget('cabang_list');
        Cache::forget('divisi_list');
        Cache::forget('subdivisi_list');
        // Untuk dynamic cache seperti per divisi/cabang/sub, tidak bisa di-clear semua secara spesifik tanpa menyimpan daftar key
        // Solusi lebih baik: gunakan cache tag jika pakai Redis atau memcached.
    }

    public static function getKaryawan()
    {
        return Cache::rememberForever('karyawan_list', function () {
            return Karyawan::orderBy('name', 'asc')->get();
        });
    }

    public static function refreshKaryawan()
    {
        Cache::forget('karyawan_list');

        return self::getKaryawan();
    }
}