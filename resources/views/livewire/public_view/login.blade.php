<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Traits\Toast;
use Illuminate\Support\Facades\Auth;

new #[Layout('components.layouts.public')] class extends Component {
    use Toast;

    public $email, $password;

    public function mount()
    {
        if (session()->has('jwt_token')) {
            return redirect()->route('dashboard');
        }
    }

    public function attempLogin()
    {
        $this->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt([
            'email' => $this->email,
            'password' => $this->password,
        ], true)) {
            $this->error('Login gagal, email atau password salah.');
            return;
        }

        $user = Auth::user();

        session([
            'jwt_token' => bin2hex(random_bytes(32)),
            'user'      => $user->only(['id', 'name', 'email', 'role']),
        ]);

        $this->success('Login berhasil, harap tunggu...');

        return redirect()->route('dashboard');
    }
};
?>

<div class="min-h-screen bg-[#2d2f33] flex items-center justify-center">
    <div class="bg-[#202124] rounded-xl shadow-xl w-full max-w-2xl flex overflow-hidden">

        <div class="hidden md:flex w-1/2 items-center justify-center p-6">
            <img src="{{ asset('images/Logo SPDVC.webp') }}" class="h-24">
        </div>

        <div class="w-full md:w-1/2 p-8">
            <h2 class="text-2xl font-bold mb-6 text-white text-center">Login</h2>

            <form wire:submit.prevent="attempLogin">

                <div class="mb-4">
                    <label class="block mb-1 text-sm text-white">Email</label>
                    <input type="email"
                           wire:model.defer="email"
                           class="w-full px-4 py-2 rounded-md bg-[#1e1e1e] border border-gray-600 text-white"
                           placeholder="Ketik email Anda...">
                </div>

                <div class="mb-4">
                    <label class="block mb-1 text-sm text-white">Password</label>
                    <input type="password"
                           wire:model.defer="password"
                           class="w-full px-4 py-2 rounded-md bg-[#1e1e1e] border border-gray-600 text-white"
                           placeholder="Ketik password Anda...">
                </div>

                <div class="flex justify-center mb-4">
                    <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-6 rounded-md shadow">
                        Login
                    </button>
                </div>

                <div class="text-center text-sm text-gray-400">
                    Lupa password?
                    <a href="#" class="text-orange-400 hover:underline">Klik di sini</a>
                </div>
            </form>
        </div>
    </div>
</div>
