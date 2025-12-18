<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Facades\Socialite;
use Livewire\Volt\Volt;
use App\Models\User;

Volt::route('/',                 'public_view.beranda')          ->name('beranda');
Volt::route('/tentang',          'public_view.tentang')          ->name('tentang');
Volt::route('/program',          'public_view.program')          ->name('program');
Volt::route('/program.teaching', 'public_view.program.teaching') ->name('program.teaching');
Volt::route('/program.magang',   'public_view.program.magang')   ->name('program.magang');
Volt::route('/program.karir',    'public_view.program.karir')    ->name('program.karir');
Volt::route('/program.training', 'public_view.program.training') ->name('program.training');
Volt::route('/berita',           'public_view.berita' )          ->name('berita');
Volt::route('/kontak',           'public_view.kontak' )          ->name('kontak');
Volt::route('/login',            'public_view.login'  )          ->name('login');

Route::middleware(['authJWT'])->group(function () {
    Volt::route('/tefa.dashboard', 'user.tefa.dashboard')->name('dashboard');
    Volt::route('/tefa.laporan', 'user.tefa.dashboard')->name('dashboard.tefa');
    Volt::route('/tefa.progres', 'user.tefa.dashboard')->name('dashboard.tefa');
    Volt::route('/tefa.jadwal', 'user.tefa.dashboard')->name('dashboard.tefa');
    Volt::route('/tefa.data', 'user.tefa.dashboard')->name('dashboard.tefa');
    Volt::route('/tefa.sertifikat', 'user.tefa.dashboard')->name('dashboard.tefa');
    Volt::route('/tefa.pembayaran', 'user.tefa.dashboard')->name('dashboard.tefa');

    Volt::route('/magang.dashboard', 'user.magang.dashboard')->name('dashboard.magang');
    Volt::route('/magang.logbook', 'user.magang.dashboard')->name('dashboard.magang');
    Volt::route('/magang.tes', 'user.magang.dashboard')->name('dashboard.magang');
    Volt::route('/magang.jadwal', 'user.magang.dashboard')->name('dashboard.magang');
    Volt::route('/magang.sertifikat', 'user.magang.dashboard')->name('dashboard.magang');
    Volt::route('/magang.pembayaran', 'user.magang.dashboard')->name('dashboard.magang');

    Volt::route('/karir.dashboard', 'user.karir.dashboard')->name('dashboard.karir');
    Volt::route('/karir.tes', 'user.karir.dashboard')->name('dashboard.karir');
    Volt::route('/karir.jadwal', 'user.karir.dashboard')->name('dashboard.karir');
    Volt::route('/karir.sertifikat', 'user.karir.dashboard')->name('dashboard.karir');
    Volt::route('/karir.pembayaran', 'user.karir.dashboard')->name('dashboard.karir');

    Volt::route('/training.dashboard', 'user.training.dashboard')->name('dashboard.training');
    Volt::route('/training.laporan', 'user.training.dashboard')->name('dashboard.training');
    Volt::route('/training.jadwal', 'user.training.dashboard')->name('dashboard.training');
    Volt::route('/training.sertifikat', 'user.training.dashboard')->name('dashboard.training');
    Volt::route('/training.pembayaran', 'user.training.dashboard')->name('dashboard.training');

    Route::get('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/login');
    })->name('logout');
});

// ======================
//  GOOGLE OAUTH
// ======================
Route::get('/auth/google', function () {
    return Socialite::driver('google')->stateless()->redirect();
})->name('google.login');

Route::get('/auth/google/callback', function () {
    try {
        $googleUser = Socialite::driver('google')->stateless()->user();

        // Cari user lokal berdasarkan email
        $user = User::where('email', $googleUser->getEmail())->first();

        if (! $user) {
            // OPSI A: kalau mau auto-create user, uncomment ini:
            /*
            $user = User::create([
                'name'       => $googleUser->getName(),
                'email'      => $googleUser->getEmail(),
                'password'   => bcrypt(str()->random(32)), // random password
                'google_id'  => $googleUser->getId(),      // kalau ada kolom ini
                // tambahin field lain sesuai kolom di tabel users
            ]);
            */

            // OPSI B: tolak login kalau user belum terdaftar
            return redirect()->route('login')->with('error', 'User belum terdaftar di sistem.');
        }

        // Optional: update info user dari Google
        $user->update([
            'name'      => $googleUser->getName() ?? $user->name,
            // 'google_id' => $googleUser->getId(), // kalau ada kolom ini
        ]);

        // Login lewat Laravel Auth biasa
        Auth::login($user, remember: true);

        // Kalau middleware authJWT kamu masih pakai session('jwt_token') & session('user'),
        // kita isi di sini (token bisa random saja karena sudah tidak dicek ke SSO)
        session([
            'jwt_token' => bin2hex(random_bytes(32)), // sekadar penanda sesi
            'user'      => $user->only(['id', 'name', 'email', 'role']),
        ]);

        $redirectUrl = session()->pull('url.intended', route('dashboard'));

        return redirect()->to($redirectUrl)->with('success', 'Login Google berhasil!');
    } catch (\Throwable $th) {
        return redirect()->route('login')->with('error', 'Login Google gagal. '.$th->getMessage());
    }
});

// ======================
//  SET SESSION VIA AJAX
// ======================
Route::post('/set-session', function (Request $request) {
    $request->validate([
        'key'   => 'required|string',
        'value' => 'required|array',
    ]);

    Session::put($request->key, $request->value);

    return response()->json(['message' => 'Session saved successfully']);
});

// ======================
//  TOGGLE SIDEBAR
// ======================
Route::middleware('web')->get('/toggle-sidebar', function (Request $request) {
    if ($request->collapsed) {
        session(['sidebar-collapsed' => $request->collapsed]);
    }

    return response()->json(['status' => 'success']);
})->name('toggle-sidebar');

// ======================
//  MARY UPLOAD
// ======================
Route::middleware(['web'])->post('/mary/upload', function (Request $request) {
    $disk   = $request->disk ?? 'public';
    $folder = $request->folder ?? 'editor';

    $file = Storage::disk($disk)->put($folder, $request->file('file'), 'public');
    $url  = Storage::disk($disk)->url($file);

    return ['location' => $url];
})->name('upload');
