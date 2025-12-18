<?php

namespace App\Console\Commands;

use App\Models\Diskon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ArchiveExpiredDiskon extends Command
{
    protected $signature = 'diskon:archive-expired';

    protected $description = 'Sembunyikan (arsipkan) diskon yang sudah lewat dari tanggal akhir';

    public function handle(): int
    {
        // Hari ini jam 00:00
        $todayStart = Carbon::today(); // sama dengan now()->startOfDay()

        /**
         * LOGIKA:
         * - tanggal_akhir = 10 → masih aktif sampai 10 jam 23:59
         * - mulai tanggal 11 00:00 → dianggap kadaluarsa
         * 
         * Jadi ambil semua yang:
         * - tanggal_akhir < todayStart
         * - is_hidden = 0 (belum diarsip)
         */
        $query = Diskon::query()
            ->whereNotNull('tanggal_akhir')
            ->where('tanggal_akhir', '<', $todayStart)
            ->where('is_hidden', 0);

        $count = $query->count();

        if ($count === 0) {
            $this->info('Tidak ada diskon yang kadaluarsa untuk diarsipkan.');
            return self::SUCCESS;
        }

        $query->update([
            'is_hidden'  => 1,
            'updated_at' => now(),
        ]);

        $this->info("Berhasil mengarsipkan {$count} diskon yang sudah lewat tanggal.");
        Log::info("[DISKON] Arsip otomatis {$count} diskon kadaluarsa.");

        return self::SUCCESS;
    }
}
