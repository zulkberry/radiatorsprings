<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthenticateJWT
{
    public function handle(Request $request, Closure $next)
    {
        // Kecualikan route login & Livewire internal
        if ($request->routeIs('login') || $request->is('livewire/message/*')) {
            return $next($request);
        }

        $token = session('jwt_token');

        // Kalau tidak ada token sama sekali → paksa login
        if (! $token) {
            if (! $request->is('login')) {
                return redirect()->route('login')->with('error', 'Silakan login dulu');
            }

            return $next($request);
        }

        // Ambil data user langsung dari session (di-set saat login, baik SSO ataupun Google)
        $userData = session('user');

        // Kalau userData nggak ada, anggap sesi habis / tidak valid
        if (! $userData) {
            session()->flush();

            return redirect()->route('dashboard')->with('error', 'Sesi habis, silakan login ulang');
        }

        // Pastikan tersedia di session untuk request ini (optional, sebenarnya sudah ada)
        session(['user' => $userData]);

        return $next($request);
    }
}
