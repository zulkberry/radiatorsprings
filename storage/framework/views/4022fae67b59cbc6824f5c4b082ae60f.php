<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin | SPDVC</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 flex justify-center items-center h-screen">
    <div class="bg-gray-800 p-8 rounded-2xl shadow-xl w-full max-w-md">
        <h2 class="text-2xl font-bold text-white text-center mb-6">Login Admin SPDVC</h2>

        <?php if($errors->any()): ?>
            <div class="bg-red-600 text-white p-3 rounded mb-4">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('admins.login.submit')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-4">
                <label class="block text-gray-300 mb-1">Email</label>
                <input type="email" name="email" required
                    class="w-full px-3 py-2 rounded bg-gray-700 text-white border border-gray-600 focus:outline-none focus:border-orange-500">
            </div>

            <div class="mb-6">
                <label class="block text-gray-300 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full px-3 py-2 rounded bg-gray-700 text-white border border-gray-600 focus:outline-none focus:border-orange-500">
            </div>

            <button type="submit"
                class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2 rounded font-semibold transition">
                Login
            </button>
        </form>
    </div>
</body>
</html>
<?php /**PATH /www/wwwroot/spdvc.radiatorsprings.id/resources/views/admin/login.blade.php ENDPATH**/ ?>