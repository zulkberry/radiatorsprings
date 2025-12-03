<?php $__env->startSection('content'); ?>
<section class="bg-white min-h-screen flex items-center justify-center py-12 px-4">
    <div class="bg-gray-800 p-8 rounded-2xl shadow-2xl w-full max-w-3xl">
        
        <h2 class="text-3xl font-bold text-center text-white mb-4">
            Formulir Pendaftaran Tes Psikologi Karier
        </h2>
        <p class="text-gray-300 text-center mb-6">
            Lengkapi data di bawah ini untuk mengikuti tes psikologi karier gratis
        </p>

        
        <?php if(session('success')): ?>
            <div class="bg-green-700 text-green-100 p-4 rounded mb-4 text-center">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        
        <?php if(session('error')): ?>
            <div class="bg-red-700 text-red-100 p-4 rounded mb-4 text-center">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('program.form.psikologi.store')); ?>" method="POST" class="space-y-6">
            <?php echo csrf_field(); ?>

            <!-- Nama Lengkap -->
            <div>
                <label class="block text-gray-200 mb-2">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="w-full p-3 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:border-blue-500" placeholder="Masukkan nama lengkap" required>
            </div>

            <!-- Jenis Kelamin -->
            <div>
                <label class="block text-gray-200 mb-2">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="w-full p-3 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:border-blue-500" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <!-- Tanggal Lahir -->
            <div>
                <label class="block text-gray-200 mb-2">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="w-full p-3 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:border-blue-500" required>
            </div>

            <!-- Asal Sekolah -->
            <div>
                <label class="block text-gray-200 mb-2">Asal Sekolah / Universitas</label>
                <input type="text" name="asal_sekolah" class="w-full p-3 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:border-blue-500" placeholder="Masukkan asal sekolah atau universitas" required>
            </div>

            <!-- Program Studi / Jurusan -->
            <div>
                <label class="block text-gray-200 mb-2">Program Studi / Jurusan</label>
                <input type="text" name="jurusan" class="w-full p-3 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:border-blue-500" placeholder="Masukkan jurusan" required>
            </div>

            <!-- Nomor WhatsApp -->
            <div>
                <label class="block text-gray-200 mb-2">Nomor WhatsApp Aktif</label>
                <input type="text" name="whatsapp" class="w-full p-3 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:border-blue-500" placeholder="Contoh: 0812xxxxxxx" required>
            </div>

            <!-- Email -->
            <div>
                <label class="block text-gray-200 mb-2">Email Aktif</label>
                <input type="email" name="email" class="w-full p-3 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:border-blue-500" placeholder="Masukkan email" required>
            </div>

            <!-- Jenis Tes -->
            <div>
                <label class="block text-gray-200 mb-2">Jenis Tes yang Diikuti</label>
                <select id="jenis_tes" name="jenis_tes" 
                    class="w-full p-3 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:border-blue-500" 
                    required>
                    <option value="">-- Pilih Jenis Tes --</option>
                    <option value="Tes Minat & Bakat">Tes Minat & Bakat</option>
                    <option value="Tes Kesiapan Kerja">Tes Kesiapan Kerja</option>
                    <option value="Lainnya">Lainnya...</option>
                </select>

                <!-- Tabel custom lainnya -->
                <div id="table_lainnya" class="hidden mt-4">
                    <table class="w-full text-sm text-gray-200 border border-gray-600 rounded-lg">
                        <thead class="bg-gray-700 text-gray-300">
                            <tr>
                                <th class="p-2 text-left">Custom Jenis Tes</th>
                                <th class="p-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="table_body">
                            <tr>
                                <td class="p-2">
                                    <input type="text" name="jenis_tes_lainnya[]" 
                                        class="w-full p-2 rounded bg-gray-800 border border-gray-600 text-white"
                                        placeholder="Tuliskan jenis tes lainnya...">
                                </td>
                                <td class="p-2 text-center">
                                    <button type="button" onclick="hapusRow(this)" 
                                        class="px-3 py-1 bg-red-600 text-white rounded">Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <button type="button" onclick="tambahRow()" 
                        class="mt-3 px-4 py-2 bg-blue-600 text-white rounded">+ Tambah Baris</button>
                </div>
            </div>

            <!-- Skema Tes -->
            <div>
                <label class="block text-gray-200 mb-2">Skema Tes yang Diinginkan</label>
                <select name="skema_tes" class="w-full p-3 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:border-blue-500" required>
                    <option value="">-- Pilih Skema Tes --</option>
                    <option value="Online (CBT)">Online (CBT)</option>
                    <option value="Offline (dengan janji temu)">Offline (dengan janji temu)</option>
                </select>
            </div>

            <!-- Tujuan -->
            <div>
                <label class="block text-gray-200 mb-2">Tujuan Mengikuti Tes Psikologi Karier</label>
                <textarea name="tujuan" rows="4" class="w-full p-3 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:border-blue-500" placeholder="Tuliskan alasan Anda mengikuti tes ini..." required></textarea>
            </div>

            <!-- Submit + Catatan -->
<div class="text-center space-y-6">

    <!-- Box Catatan -->
    <div class="bg-gray-800 text-gray-200 text-sm p-4 rounded-lg shadow-md max-w-lg mx-auto">
        <p class="font-semibold text-white mb-2">Catatan:</p>
        <ul class="list-disc list-inside text-gray-300 text-left mb-2">
            <li>Hasil tes akan dikirimkan dalam bentuk laporan dan rekomendasi jalur karier pribadi.</li>
            <li>Waktu pelaksanaan akan dijadwalkan oleh tim SPDVC melalui WhatsApp/email Anda.</li>
        </ul>
        <p class="text-gray-200 mt-2">
            📞 Info lebih lanjut: <span class="text-orange-400 font-semibold">0812-XXXX-XXXX</span>
        </p>
    </div>

    <!-- Tombol Submit -->
    <button type="submit" 
        class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition duration-300 ease-in-out">
        Kirim Pendaftaran
    </button>
    
     <!-- Tombol Konsultasi ke WhatsApp -->
<a href="https://wa.me/62899630731281?text=Halo%20SPDVC,%20saya%20ingin%20konsultasi%20tentang%20program%20Teaching%20Factory."
   target="_blank"
   class="mt-3 inline-block bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600 transition">
    💬 Konsultasi via WhatsApp
</a>

    
<div class="text-center mt-4">
    <a href="<?php echo e(route('program.magang-bersertifikat')); ?>"
       class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-5 rounded-lg">
        ← Kembali
    </a>
</div>

</div>

            </div>
        </form>
    </div>
</section>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const jenisTes = document.getElementById("jenis_tes");
        const tableLainnya = document.getElementById("table_lainnya");

        jenisTes.addEventListener("change", function () {
            if (this.value === "Lainnya") {
                tableLainnya.classList.remove("hidden");
            } else {
                tableLainnya.classList.add("hidden");
                document.querySelectorAll("input[name='jenis_tes_lainnya[]']").forEach(i => i.value = "");
            }
        });
    });

    function tambahRow() {
        const tbody = document.getElementById("table_body");
        const row = document.createElement("tr");
        row.innerHTML = `
            <td class="p-2">
                <input type="text" name="jenis_tes_lainnya[]" 
                    class="w-full p-2 rounded bg-gray-800 border border-gray-600 text-white"
                    placeholder="Tuliskan jenis tes lainnya...">
            </td>
            <td class="p-2 text-center">
                <button type="button" onclick="hapusRow(this)" 
                    class="px-3 py-1 bg-red-600 text-white rounded">Hapus</button>
            </td>
        `;
        tbody.appendChild(row);
    }

    function hapusRow(btn) {
        btn.closest("tr").remove();
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/spdvc.radiatorsprings.id/resources/views/frontend/form-tes-psikologi.blade.php ENDPATH**/ ?>