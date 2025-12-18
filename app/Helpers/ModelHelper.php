<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ModelHelper
{
    public static function getModel()
    {
        if (Cache::has('model_list')) {
            return Cache::get('model_list');
        }

        $response = Http::get(env('KONTEN_URL').'/model');

        if ($response->successful()) {
            $data = $response->json();
            Cache::forever('model_list', $data);

            return $data;
        }

        return [];
    }

    public static function refreshModel()
    {
        Cache::forget('model_list');
    }

    public static function findModelById($modelId)
    {
        return collect(self::getModel())
            ->first(fn ($model) => $model['id'] == $modelId);
    }

}