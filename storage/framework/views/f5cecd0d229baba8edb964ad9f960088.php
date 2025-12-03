<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-[#2d2f33] flex flex-col">

    
    <div class="flex flex-1 items-center justify-center">
        <div class="bg-[#202124] rounded-xl shadow-xl p-0 md:p-0 w-full max-w-2xl overflow-hidden flex">

            <div class="bg-[#202124] hidden md:flex items-center justify-center w-1/2 p-6">
                <img src="<?php echo e(asset('images/Logo SPDVC.webp')); ?>" alt="Logo" class="h-20 md:h-24">
            </div>

            <div class="w-full md:w-1/2 p-8">
                <h2 class="text-2xl font-bold mb-6 text-white text-center">Login</h2>

                <form method="POST" action="<?php echo e(route('login.process')); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="mb-4">
                        <label for="email" class="block mb-1 text-sm text-white">Email</label>
                        <input type="email" name="email" id="email" required
                            class="w-full px-4 py-2 rounded-md bg-[#1e1e1e] border border-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500 text-white"
                            placeholder="Ketik email Anda...">
                    </div>

                    <div class="mb-4">
                        <label for="password" class="block mb-1 text-sm text-white">Password</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" required
                                class="w-full px-4 py-2 rounded-md bg-[#1e1e1e] border border-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500 text-white"
                                placeholder="Ketik password Anda...">
                            <span onclick="togglePassword()" class="absolute right-3 top-2.5 text-gray-400 cursor-pointer">👁</span>
                        </div>
                    </div>

                    <div class="flex justify-center mb-4 space-x-2">
                        <button type="submit"
                            class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-6 rounded-md shadow">
                            Login
                        </button>

                        
                    </div>

                    <div class="text-center text-sm mt-4 text-gray-400">
                        Lupa password? <a href="#" class="text-orange-400 hover:underline">Klik di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    function togglePassword() {
        const pwd = document.getElementById('password');
        pwd.type = pwd.type === 'password' ? 'text' : 'password';
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/spdvc.radiatorsprings.id/resources/views/login.blade.php ENDPATH**/ ?>