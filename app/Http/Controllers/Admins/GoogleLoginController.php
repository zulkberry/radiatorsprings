<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;

class GoogleLoginController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
    
            $user = User::where('email', $googleUser->getEmail())->first();
    
            if (!$user) {
                $user = User::create([
                    'name'      => $googleUser->getName(), // <- sesuaikan dengan field di DB
                    'email'     => $googleUser->getEmail(),
                    'password'  => bcrypt(str()->random(16)),
                    'google_id' => $googleUser->getId(),
                    'role'      => 'user',
                ]);
            }
    
            Auth::login($user);
    
            return $user->role === 'admin'
                ? redirect('/admins/dashboard')
                : redirect('/home');
    
        } catch (\Exception $e) {
            \Log::error('Google Login Error: '.$e->getMessage());
            return redirect('/login')->with('error', 'Google login gagal, coba lagi.');
        }
    }
}