<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin | SPDVC</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 flex items-center justify-center min-h-screen">

    <div class="bg-gray-800 p-8 rounded-2xl shadow-xl w-full max-w-md">
        <div class="text-center mb-6">
            <img src="/img/logo-spdvc.png" alt="Logo" class="mx-auto w-24">
            <h2 class="text-2xl font-bold text-white mt-4">Login Admin</h2>
        </div>

        {{-- FORM LOGIN ADMIN --}}
        <form method="POST" action="{{ route('admins.login.submit') }}">
            @csrf

            {{-- EMAIL --}}
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Email</label>
                <input type="email" name="email" required
                       class="w-full p-3 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-orange-500 outline-none">
            </div>

            {{-- PASSWORD --}}
            <div class="mb-6">
                <label class="block text-gray-300 mb-2">Password</label>
                <input type="password" name="password" required
                       class="w-full p-3 rounded-lg bg-gray-700 text-white focus:ring-2 focus:ring-orange-500 outline-none">
            </div>

            {{-- BUTTON --}}
            <button type="submit"
                class="w-full bg-orange-500 hover:bg-orange-600 text-white p-3 rounded-lg font-semibold transition">
                Login
            </button>
        </form>

        {{-- ERRORS --}}
        @if ($errors->any())
            <div class="mt-4 text-red-400 text-sm text-center">
                {{ $errors->first() }}
            </div>
        @endif

    </div>

</body>
</html>
