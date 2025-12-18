<?php

namespace App\Jobs;

use App\Models\Diskon;
use App\Models\Karyawan;
use App\Services\WhatsAppClient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SendNewDiskonNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $diskonId;
    public ?string $onlyTo;      // jika diisi → kirim ke 1 nomor (uji coba)
    public int $timeout = 120;
    public int $tries   = 3;

    public function __construct(int $diskonId, ?string $onlyTo = null)
    {
        $this->diskonId = $diskonId;
        $this->onlyTo   = $onlyTo;
    }

    public function handle(WhatsAppClient $wa): void
    {
        $diskon = Diskon::find($this->diskonId);
        if (!$diskon) return;

        // Build pesan
        $judul = 'Diskon Baru SPD Speedometer 🎉';
        $nilai = $diskon->jenis === 'persen'
            ? $diskon->nilai.'%'
            : 'Rp '.number_format($diskon->nilai, 0, ',', '.');

        $start = filled($diskon->tanggal_awal)  ? Carbon::parse($diskon->tanggal_awal)  : null;
        $end   = filled($diskon->tanggal_akhir) ? Carbon::parse($diskon->tanggal_akhir) : null;

        $periode = [];
        if ($start) $periode[] = $start->format('d M Y');
        if ($end)   $periode[] = $end->format('d M Y');
        $periodeText = $periode ? 'Periode: '.implode(' – ', $periode) : 'Periode: Berlaku saat ini';

        $message = implode("\n", [
            $judul,
            "Nama: {$diskon->name}",
            "Tipe: ".Str::title($diskon->jenis),
            "Nilai: {$nilai}",
            $periodeText,
        ]);

        // Mode uji → kirim ke satu nomor
        if ($this->onlyTo) {
            $wa->sendText($this->onlyTo, $message);
            Log::info("[WA] Test diskon #{$diskon->id} ke {$this->onlyTo}");
            return;
        }

        // Broadcast → ke semua karyawan (chunked)
        Karyawan::query()
            ->whereNotNull('no_hp')
            ->select('id','no_hp')
            ->chunkById(500, function ($rows) use ($wa, $message) {
                foreach ($rows as $row) {
                    try {
                        $wa->sendText($row->no_hp, $message);
                    } catch (\Throwable $e) {
                        Log::debug("[WA] gagal ke {$row->no_hp}: ".$e->getMessage());
                    }
                }
            });
    }
}
