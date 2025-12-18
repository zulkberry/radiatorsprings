<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class UserSsoHelper
{
    public static function getUser()
    {
        if (Cache::has('user_list')) {
            return Cache::get('user_list');
        }

        $response = Http::withToken(session('jwt_token'))->get(env('SSO_URL').'/api/all-users');

        if ($response->successful()) {
            $data = $response->json();
            Cache::forever('user_list', $data);

            return $data;
        }

        return [];
    }

    public static function refreshUser()
    {
        Cache::forget('user_list');
    }

    public static function findUserById($userId)
    {
        return collect(self::getUser())
            ->first(fn ($user) => $user['id'] == $userId);
    }

    public static function findUserByEmail($email)
    {
        return collect(self::getUser())
            ->first(fn ($user) => isset($user['email']) && strtolower($user['email']) === strtolower($email));
    }

    public static function searchUser($keyword)
    {
        return collect(self::getUser())->filter(function ($user) use ($keyword) {
            return stripos($user['name'], $keyword) !== false ||
                   stripos($user['email'], $keyword) !== false;
        })->values()->all(); // optional: reset key index
    }
}