<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class MerkHelper
{
    public static function getMerk()
    {
        if (Cache::has('merk_list')) {
            return Cache::get('merk_list');
        }

        $response = Http::get(env('KONTEN_URL').'/merk');

        if ($response->successful()) {
            $data = $response->json();
            Cache::forever('merk_list', $data);

            return $data;
        }

        return [];
    }

    public static function refreshMerk()
    {
        Cache::forget('merk_list');
    }

    public static function findMerkById($merkId)
    {
        return collect(self::getMerk())
            ->first(fn ($merk) => $merk['id'] == $merkId);
    }

}