<?php $__env->startSection('content'); ?>
<div class="py-12 bg-white">
    <div class="max-w-3xl mx-auto bg-gray-900 p-8 rounded-lg shadow-lg">
        
        <h2 class="text-3xl font-bold text-center mb-6 text-white">
            Formulir Pengajuan Program Teaching Factory | SPDVC
        </h2>

        
        <?php if(session('success')): ?>
            <div class="mb-4 p-4 bg-green-600 text-white rounded-lg">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        
        <?php if($errors->any()): ?>
            <div class="mb-4 p-4 bg-red-600 text-white rounded-lg">
                <ul class="list-disc pl-5">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        
        <form action="<?php echo e(route('program.teaching-factory.store')); ?>" method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>

            
            <div>
                <label class="block text-white">Nama Sekolah / Universitas</label>
                <input type="text" name="nama_instansi" value="<?php echo e(old('nama_instansi')); ?>"
                    class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none" required>
            </div>

            
            <div>
                <label class="block text-white">Nama Penanggung Jawab (PIC)</label>
                <input type="text" name="nama_penanggung_jawab" value="<?php echo e(old('nama_penanggung_jawab')); ?>"
                    class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none" required>
            </div>

            
<div>
    <label class="block text-white">Jabatan Penanggung Jawab</label>
    <input type="text" name="jabatan_penanggung_jawab" value="<?php echo e(old('jabatan_penanggung_jawab')); ?>"
        class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none" required>
</div>


            
            <div>
                <label class="block text-white">Email Kontak Resmi</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>"
                    class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none" required>
            </div>

           
<div>
    <label class="block text-white">Nomor WhatsApp Aktif</label>
    <input 
        type="tel" 
        name="whatsapp" 
        value="<?php echo e(old('whatsapp')); ?>"
        pattern="[0-9]{10,15}" 
        maxlength="15"
        inputmode="numeric"
        class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none" 
        placeholder="Contoh: 081234567890"
        required
    >
    <small class="text-gray-400">Hanya angka, 10–15 digit.</small>
</div>


            
            <div>
                <label class="block text-white">Alamat Lengkap Instansi</label>
                <textarea name="alamat_instansi" rows="3"
                    class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none" required><?php echo e(old('alamat_instansi')); ?></textarea>
            </div>

            
            <div>
                <label class="block text-white">Jumlah Siswa/Mahasiswa yang Akan Terlibat</label>
                <input type="number" name="jumlah_peserta" value="<?php echo e(old('jumlah_peserta')); ?>"
                    class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none" required>
            </div>

            
            <div>
                <label class="block text-white">Rencana Kolaborasi Teaching Factory</label>
                <textarea name="deskripsi_kolaborasi" rows="4"
                    class="w-full p-2 rounded bg-gray-800 text-white focus:outline-none"
                    placeholder="Silakan jelaskan jenis kolaborasi, bidang keahlian, atau bentuk keterlibatan yang diharapkan"><?php echo e(old('deskripsi_kolaborasi')); ?></textarea>
            </div>

            
<div class="flex flex-col items-center gap-3 mt-6">
    <button type="submit"
        class="bg-orange-500 hover:bg-orange-600 text-white font-bold px-6 py-2 rounded-lg">
        Ajukan Teaching Factory
    </button>
    
    <!-- Tombol Konsultasi ke WhatsApp -->
<a href="https://wa.me/6289630731281?text=Halo%20SPDVC,%20saya%20ingin%20konsultasi%20tentang%20program%20Teaching%20Factory."
   target="_blank"
   class="mt-3 inline-block bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600 transition">
    💬 Konsultasi via WhatsApp
</a>


    <a href="<?php echo e(route('program.teaching-factory')); ?>" 
       class="bg-gray-600 hover:bg-gray-700 text-white font-bold px-6 py-2 rounded-lg">
        Kembali
    </a>
</div>


        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/spdvc.radiatorsprings.id/resources/views/frontend/form-teaching-factory.blade.php ENDPATH**/ ?>