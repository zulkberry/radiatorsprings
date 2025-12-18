<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/icon S.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('script')
</head>

<body class="min-h-screen font-sans antialiased bg-base-200/50 dark:bg-base-200">

    {{-- NAVBAR mobile only --}}
    {{-- <x-nav sticky class="lg:hidden">
        <x-slot:brand>
            <span>Logo</span>
        </x-slot:brand>
        <x-slot:actions>
            <label for="main-drawer" class="lg:hidden me-3">
                <x-heroicon-o-bars-3 class="w-5 h-5" />
            </label>
        </x-slot:actions>
    </x-nav> --}}

    {{-- <nav class="bg-base-100 shadow-xl hidden lg:block fixed top-0 left-0 w-full z-50" style="">
        <div class="flex items-center md:justify-between justify-center py-5 px-4">
          <div class="flex flex-shrink-0 items-center">
            <a href="/">
              Logo
            </a>
          </div>
          <ul
            id="navbar-default"
            class="mt-4 md:flex h-screen max-h-0 w-full flex-col items-start text-sm opacity-0 md:mt-0 md:h-auto md:max-h-screen md:w-auto md:flex-row lg:space-x-1 md:border-0 md:opacity-100"
          >
            <li>
                <x-theme-toggle />
            </li>
          </ul>
        </div>
    </nav> --}}

    {{-- MAIN --}}

    {{ $slot }}


    {{--  TOAST area --}}
    <x-toast />
</body>

</html>
