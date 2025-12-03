<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?php echo $__env->yieldContent('title', 'Admin - SPDVC'); ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'spd-orange': '#F97316'
          },
          fontFamily: {
            montserrat: ['Montserrat', 'sans-serif']
          }
        }
      }
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="bg-white font-montserrat">

<!-- TOPBAR -->
<header class="fixed top-0 left-0 w-full bg-[#121212] text-white shadow-md z-50">
  <div class="max-w-screen-2xl mx-auto flex items-center justify-between px-4 h-16">
    
    <!-- Toggle Sidebar Mobile -->
    <button id="sidebarToggle" class="md:hidden p-2 rounded focus:outline-none focus:ring-2 focus:ring-orange-400">
      ☰
    </button>

    <!-- Logo -->
    <div class="flex items-center space-x-2">
      <a href="/">
      <img src="<?php echo e(asset('images/Logo SPDVC.webp')); ?>" alt="SPDVC" class="h-8">
      </a>
    </div>

    <!-- Menu Desktop -->
    <nav class="hidden md:flex space-x-6 text-sm md:text-base font-medium items-center">
      <a href="/" class="hover:text-spd-orange">BERANDA</a>
      <a href="/tentang-kami" class="hover:text-spd-orange">TENTANG KAMI</a>
      <a href="/program" class="hover:text-spd-orange">PROGRAM</a>
      <a href="/berita" class="hover:text-spd-orange">BERITA</a>
      <a href="/kontak" class="hover:text-spd-orange">KONTAK</a>
      <a href="/login" class="hover:text-spd-orange">LOGIN</a>
    </nav>
  </div>
</header>

<!-- LAYOUT -->
<div class="pt-16 flex bg-[#f9f9f9] min-h-screen">

  <!-- SIDEBAR -->
  <aside id="sidebar"
         class="bg-[#f3f3f3] w-64 fixed md:static inset-y-0 left-0 z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out p-6 md:pt-8">
    <ul class="space-y-6 font-bold text-gray-800 text-lg">
      <li>
        <a href="<?php echo e(route('admins.laporan')); ?>"
           class="flex items-center gap-3 <?php echo e(request()->routeIs('admins.laporan') ? 'text-spd-orange' : 'hover:text-spd-black'); ?>">
          <img src="<?php echo e(asset('images/Icon 12.webp')); ?>" alt="SPDVC" class="h-5">
          LAPORAN
        </a>
      </li>
      <li>
        <a href="<?php echo e(route('admins.progres')); ?>"
           class="flex items-center gap-3 <?php echo e(request()->routeIs('admins.progres') ? 'text-spd-orange' : 'hover:text-spd-black'); ?>">
          <img src="<?php echo e(asset('images/Icon 13.webp')); ?>" alt="SPDVC" class="h-5">
          PROGRES
        </a>
      </li>
      <li>
        <a href="<?php echo e(route('admins.jadwal')); ?>"
           class="flex items-center gap-3 <?php echo e(request()->routeIs('admins.jadwal') ? 'text-spd-orange' : 'hover:text-spd-black'); ?>">
          <img src="<?php echo e(asset('images/Icon 14.webp')); ?>" alt="SPDVC" class="h-5">
          JADWAL
        </a>
      </li>
      <li>
        <a href="<?php echo e(route('admins.data')); ?>"
           class="flex items-center gap-3 <?php echo e(request()->routeIs('admins.data') ? 'text-spd-orange' : 'hover:text-spd-black'); ?>">
          <img src="<?php echo e(asset('images/Icon 15.webp')); ?>" alt="SPDVC" class="h-5">
          DATA
        </a>
      </li>
    </ul>
  </aside>

  <!-- Overlay Mobile -->
  <div id="sidebarOverlay"
       class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden"></div>

  <!-- MAIN -->
  <main class="flex-1 min-h-screen px-4 py-8 md:px-6">
    <div class="bg-white rounded-xl shadow-md p-6 md:p-10">
      <?php echo $__env->yieldContent('content'); ?>
    </div>
  </main>
</div>

<!-- FOOTER -->
<footer class="bg-[#121212] text-white text-center py-4">
  <p>&copy; 2025 SPD Vocational Centre. All rights reserved.</p>
</footer>

<!-- SIDEBAR SCRIPT -->
<script>
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.getElementById('sidebarToggle');
  const overlay = document.getElementById('sidebarOverlay');

  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
  });

  overlay.addEventListener('click', () => {
    sidebar.classList.add('-translate-x-full');
    overlay.classList.add('hidden');
  });
</script>

</body>
</html>
<?php /**PATH /www/wwwroot/spdvc.radiatorsprings.id/resources/views/layouts/admin.blade.php ENDPATH**/ ?>