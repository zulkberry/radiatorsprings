<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <title><?php echo $__env->yieldContent('title', 'SPD Vocational Centre'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-[#2d2f33] text-white font-sans">

    <!-- Navbar -->
    <header class="bg-[#121212] text-white">
        <div id="navbarScroll" class="max-w-9xl mx-auto flex items-center justify-between px-4 py-3">
            <!-- Logo kiri -->
            <div class="mr-6"> 
                <img src="<?php echo e(asset('images/Logo SPDVC.webp')); ?>" alt="SPDVC" class="h-8 md:h-10 scale-x-[1.15]">
            </div>

            <!-- Menu kanan -->
            <nav class="flex overflow-x-auto gap-4 md:gap-6 text-sm md:text-base font-medium scrollbar-hide">
                <a href="/" class="shrink-0 hover:text-[var(--spd-orange)]">BERANDA</a>
                <a href="/tentang-kami" class="shrink-0 hover:text-[var(--spd-orange)]">TENTANG KAMI</a>
                <a href="/program" class="shrink-0 hover:text-[var(--spd-orange)]">PROGRAM</a>
                <a href="/berita" class="shrink-0 hover:text-[var(--spd-orange)]">BERITA</a>
                <a href="/kontak" class="shrink-0 hover:text-[var(--spd-orange)]">KONTAK</a>
                <a href="/login" class="shrink-0 hover:text-[var(--spd-orange)]">LOGIN</a>
            </nav>
        </div>
    </header>
    
    <main class="flex items-center justify-center flex-1 py-12 px-4">
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    
    <footer class="bg-[#121212] text-white text-center py-4">
        <p>@2025 SPD Vocational Centre. All rights reserved.</p>
    </footer>
    
    <script>
        const navbar = document.getElementById("navbarScroll");

        window.addEventListener("load", () => {
            const savedScroll = localStorage.getItem("navbarScroll");
            if (savedScroll) {
                navbar.scrollLeft = parseInt(savedScroll, 10);
            }
        });

        window.addEventListener("beforeunload", () => {
            localStorage.setItem("navbarScroll", navbar.scrollLeft);
        });
    </script>
    
</body>
</html>
<?php /**PATH /www/wwwroot/spdvc.radiatorsprings.id/resources/views/layouts/auth.blade.php ENDPATH**/ ?>