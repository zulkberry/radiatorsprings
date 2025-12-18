<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class KontenHelper
{
    public static function getKonten()
    {
        if (Cache::has('konten_list')) {
            return Cache::get('konten_list');
        }

        $response = Http::get(env('KONTEN_URL').'/konten');

        if ($response->successful()) {
            $data = $response->json();
            Cache::forever('konten_list', $data);

            return $data;
        }

        return [];
    }

    public static function refreshKonten()
    {
        Cache::forget('konten_list');
    }

    public static function findKontenById($kontenId)
    {
        return collect(self::getKonten())
            ->first(fn ($konten) => $konten['id'] == $kontenId);
    }

}