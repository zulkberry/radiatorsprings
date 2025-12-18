<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- ✅ SEO Meta Tags -->
    <title>@yield('title', Cache::get('meta_title', config('app.name')))</title>
    <meta name="description" content="@yield('description', Cache::get('meta_description'))">
    <meta name="keywords" content="@yield('keywords', Cache::get('meta_keywords'))">
    <meta name="author" content="@yield('author', 'PT Radiator Springs Indonesia')">

    <!-- ✅ Open Graph (Facebook, WhatsApp, LinkedIn) -->
    <meta property="og:title" content="{{ Cache::get('meta_title', config('app.name')) }}">
    <meta property="og:description" content="{{ Cache::get('meta_description') }}">

    <meta property="og:image" content="{{ asset('assets/icon S.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <link rel="canonical" href="{{ url()->current() }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/icon S.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    @stack('css')

    <style>
        .parallelogram-left {
            clip-path: polygon(10% 0, 100% 0, 90% 100%, 0 100%);
        }

        .parallelogram-left-sm {
            clip-path: polygon(2% 0, 100% 0, 98% 100%, 0 100%);
        }

        .parallelogram-right {
            clip-path: polygon(0 0, 92% 0, 100% 100%, 8% 100%);
        }

        @keyframes marquee-left {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .marquee-group {
            position: relative;
        }

        .marquee-track {
            animation: marquee-left 30s linear infinite;
            will-change: transform;
        }

        .marquee-group:hover .marquee-track,
        .marquee-group:active .marquee-track {
            animation-play-state: paused;
            cursor: pointer;
        }
    </style>

    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-5QNNTJZP');
    </script>
    <!-- End Google Tag Manager -->

</head>

<body class="min-h-screen font-sans antialiased bg-base-200/50 dark:bg-base-200 scroll-smooth" style=" scroll-behavior: smooth;">

    <livewire:components.navbar-public />

    {{-- MAIN --}}
    <x-main full-width>
        {{-- SIDEBAR --}}

        {{-- The `$slot` goes here --}}
        <x-slot:content>
            {{ $slot }}
        </x-slot:content>
    </x-main>

    <footer class="relative bg-[#121212] text-white text-center py-6">
        <div class="absolute top-0 left-0 w-full h-1 bg-orange-500"></div>
    
        <p class="mb-6 text-gray-300">
            Diselenggarakan oleh 
            <span class="font-semibold text-orange-500">SPD Speedometer</span>
        </p>
    
        <p class="text-sm text-gray-400">
            ©2025 SPD Vocational Centre. All rights reserved.
        </p>
    </footer>

    {{--  TOAST area --}}
    <x-toast />

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5QNNTJZP" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    @stack('script')
</body>

</html>
