<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class UserSSO extends Controller
{
    public function index()
    {
        $response = Http::withToken(session('jwt_token'))->get(env('SSO_URL').'/api/all-users');

        if (! $response->successful()) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mengambil data dari SSO.',
            ], $response->status());
        }

        $data = $response->json();

        foreach ($data as $item) {
            if (isset($item['email']) && isset($item['name']) && isset($item['id'])) {
                Karyawan::updateOrCreate([
                    'id_sso' => $item['id'],
                ], [
                    'name' => $item['name'],
                ]);
            }
        }

        // Simpan ke cache, overwrite user_list
        Cache::forever('user_list', $data);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil di-sync dan disimpan ke cache.',
            'count' => count($data),
        ]);
    }
}