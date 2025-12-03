<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// FRONTEND CONTROLLERS
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\Frontend\BeritasController;
use App\Http\Controllers\Frontend\TeachingFactoryController;
use App\Http\Controllers\Frontend\FormMagangController;
use App\Http\Controllers\Frontend\TesPsikologiController;
use App\Http\Controllers\Frontend\PelatihanController;
use App\Http\Controllers\Frontend\ProgresFrontendController;

// ADMIN CONTROLLERS
use App\Http\Controllers\Admins\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admins\ProgresController as AdminProgresController;
use App\Http\Controllers\Admins\LaporanController;
use App\Http\Controllers\Admins\JadwalController;
use App\Http\Controllers\Admins\DataController;
use App\Http\Controllers\Admins\AdminAuthController;

use App\Http\Controllers\GoogleController;

use App\Models\Laporan;
use App\Models\Review;


/*
|--------------------------------------------------------------------------
| ADMIN LOGIN + DASHBOARD
|--------------------------------------------------------------------------
*/

Route::prefix('admins')->name('admins.')->group(function () {

    // Login Admin (GET)
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])
        ->name('login');

    // Login Admin (POST) — WAJIB ADA BIAR TIDAK 405
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->name('login.submit');

    // Logout
    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('logout');

    // Dashboard & Menu Admin (harus login)
    Route::middleware('auth')->group(function () {
        Route::redirect('/', '/admins/dashboard');

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/progres', [AdminProgresController::class, 'index'])
            ->name('progres');

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan');

        Route::get('/jadwal', [JadwalController::class, 'index'])
            ->name('jadwal');

        Route::get('/data', [DataController::class, 'index'])
            ->name('data');
    });
});


/*
|--------------------------------------------------------------------------
| LOGIN USER BIASA (Bukan Admin)
|--------------------------------------------------------------------------
*/

Route::get('/login', fn () => view('login'))->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('admins.dashboard');
    }

    return back()->withErrors(['email' => 'Email atau password salah.']);
})->name('login.process');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');


/*
|--------------------------------------------------------------------------
| FRONTEND
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $reviews = Review::latest()->get();
    return view('welcome', compact('reviews'));
})->name('home');

Route::view('/tentang-kami', 'tentang-kami')->name('tentang-kami');
Route::view('/kontak', 'kontak')->name('kontak');

Route::view('/company-profile', 'frontend.company-profile')->name('company.profile');

/*
|--------------------------------------------------------------------------
| PROGRAM
|--------------------------------------------------------------------------
*/

Route::prefix('program')->name('program.')->group(function () {
    Route::get('/', [ProgramController::class, 'index'])->name('index');
    Route::get('/teaching-factory', [ProgramController::class, 'teachingFactory'])->name('teaching-factory');
    Route::get('/magang-bersertifikat', [ProgramController::class, 'magangBersertifikat'])->name('magang-bersertifikat');
    Route::get('/career-development', [ProgramController::class, 'careerDevelopment'])->name('career-development');
    Route::get('/training', [ProgramController::class, 'training'])->name('training');

    // FORMS
    Route::get('/teaching-factory/ajukan', [TeachingFactoryController::class, 'create'])->name('teaching-factory.create');
    Route::post('/teaching-factory/ajukan', [TeachingFactoryController::class, 'store'])->name('teaching-factory.store');

    Route::get('/form-pelatihan', [PelatihanController::class, 'create'])->name('form.pelatihan');
    Route::post('/form-pelatihan', [PelatihanController::class, 'store'])->name('form.pelatihan.store');

    Route::get('/form-magang', [FormMagangController::class, 'index'])->name('form.magang');
    Route::post('/form-magang', [FormMagangController::class, 'store'])->name('form.magang.store');

    Route::get('/form-tes-psikologi', [TesPsikologiController::class, 'create'])->name('form.psikologi');
    Route::post('/form-tes-psikologi', [TesPsikologiController::class, 'store'])->name('form.psikologi.store');
});


/*
|--------------------------------------------------------------------------
| GOOGLE LOGIN
|--------------------------------------------------------------------------
*/

Route::get('google/login', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('google/callback', [GoogleController::class, 'handleGoogleCallback']);


/*
|--------------------------------------------------------------------------
| BERITA
|--------------------------------------------------------------------------
*/

Route::get('/berita', [BeritasController::class, 'index'])->name('berita.index');
Route::get('/berita/{id}', [BeritasController::class, 'show'])->name('berita.show');


/*
|--------------------------------------------------------------------------
| LAPORAN & PROGRES SISWA
|--------------------------------------------------------------------------
*/

Route::get('/laporan-siswa', function () {
    $laporans = Laporan::latest()->get();
    return view('frontend.laporan', compact('laporans'));
})->name('laporan.front');

Route::get('/progres-siswa', [ProgresFrontendController::class, 'index'])->name('progres.front');
