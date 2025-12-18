<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diskon extends Model
{
    protected $fillable = ['name','jenis','nilai','tanggal_awal','tanggal_akhir','is_hidden'];

    public function getFormattedNilaiAttribute(): string
    {
        // Jenis yang pakai persen
        $asPercent = in_array(strtolower($this->jenis), ['persen', 'percent', 'percentage']);

        if ($asPercent) {
            // 18 => "18%" ; 18.5 => "18,5%"
            $n = rtrim(rtrim(number_format((float)$this->nilai, 2, ',', '.'), '0'), ',');
            return $n . '%';
        }

        // Default anggap nominal (contoh jenis = 'potongan')
        return 'Rp ' . number_format((float)$this->nilai, 0, ',', '.');
    }

    public function getLabelAttribute(): string
    {
        // "Diskon Kemerdekaan (18%)" atau "Diskon HUT RI (Rp 20.000)"
        return "{$this->name} ({$this->formatted_nilai})";
    }

    public function scopeAktif($query)
    {
        $todayStart = now()->startOfDay();

        return $query
            ->where('is_hidden', 0)
            ->where(function ($q) use ($todayStart) {
                $q->whereNull('tanggal_akhir')
                ->orWhere('tanggal_akhir', '>=', $todayStart);
            });
    }

}
