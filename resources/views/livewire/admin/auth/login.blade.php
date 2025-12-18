<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Http;
use App\Traits\Toast;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Karyawan;

new
#[Layout('components.layouts.blank')]
class extends Component {
    use Toast;
    public $email, $password;

    public function mount()
    {
        $this->token = session('jwt_token');

        if (!$this->token) {
            // Simpan URL yang diminta user sebelum diarahkan ke login
            if (!session()->has('url.intended') && url()->previous() !== url()->current()) {
                session(['url.intended' => url()->previous()]);
            }
            return;
        }

        $response = Http::withToken($this->token)->get(env('SSO_URL') . '/api/cek-token');

        if ($response->failed()) {
            session()->forget('jwt_token');
            return redirect()->route('login')->with('error', 'Sesi habis, silakan login ulang');
        }

        return redirect()->route('dashboard');
    }

    public function attempLogin()
    {
        $response = Http::post(env('SSO_URL') . '/api/login', [
            'email' => $this->email,
            'password' => $this->password,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $karyawan = Karyawan::with('divisi')->where('id_sso', $data['user']['id'])->first();

            session([
                'jwt_token' => $data['access_token'],
                'karyawan' =>  $karyawan->only(['id', 'name', 'id_sso', 'id_cabang', 'id_jabatan']),
                'jabatan' => $karyawan->jabatan,
            ]);

            $this->success('Login Berhasil, Harap Tunggu...');

            $redirectUrl = session()->pull('url.intended', route('dashboard'));

            return redirect()->to($redirectUrl);
        }

        $this->error('Login Gagal, ' . ($response->json()['message'] ?? 'Terjadi kesalahan'));
    }

};

 ?>

@section('title', 'Web Pricelist | Login')
<div class="h-screen w-screen flex items-center justify-center mx-auto px-3 bg-base-200">
    <x-card class="bg-base-300 w-full rounded-md max-w-md p-4">
      <div class="mb-3">
        <div class="mb-3">
            <h1 class="text-center font-extrabold text-2xl md:text-3xl">
                <span class="text-primary">Web Pricelist</span>
                 App
            </h1>
        </div>

        <img src="{{ asset('logo/LOGO RSI.png') }}" lazy class="flex px-4 md:px-8 mx-auto max-w-80 lg:max-w-[30rem] w-full mb-5" alt="">

      </div>

      <div class=" w-full shrink-0">

        @if (session()->has('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
                {{ session("error") }}
            </div>
        @endif

        <x-form wire:submit="attempLogin">
            <x-input label="E-mail" wire:model="email" icon="o-envelope" />
            <x-input label="Password" wire:model="password" type="password" icon="o-key" />

            <div class="mt-4 lg:mt-6">
                <x-button label="Login" type="submit" icon="o-paper-airplane" class="bg-[#ff8912] text-white w-full hover:bg-[#ff8912] lg:gap-4 hover:gap-6 transition-all duration-500 !border-[#ff8912]" spinner="attempLogin" />
            </div>
        </x-form>

        <div class="divider text-sm">OR</div>

        <a href="{{ route('google.login') }}" class="btn w-full bg-white text-black border-[#e5e5e5]">
            <svg aria-label="Google logo" width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><g><path d="m0 0H512V512H0" fill="#fff"></path><path fill="#34a853" d="M153 292c30 82 118 95 171 60h62v48A192 192 0 0190 341"></path><path fill="#4285f4" d="m386 400a140 175 0 0053-179H260v74h102q-7 37-38 57"></path><path fill="#fbbc02" d="m90 341a208 200 0 010-171l63 49q-12 37 0 73"></path><path fill="#ea4335" d="m153 219c22-69 116-109 179-50l55-54c-78-75-230-72-297 55"></path></g></svg>
            Login with Google
        </a>
      </div>
    </x-card>
</div>