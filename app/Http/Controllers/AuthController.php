<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function logout()
    {
        $token = session('jwt_token');
        Http::withToken($token)->post(env('SSO_URL') . '/api/logout');
        session()->flush();
        
        return redirect()->route('login');
    }
}
