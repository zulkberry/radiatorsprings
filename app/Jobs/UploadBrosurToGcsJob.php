<?php

namespace App\Jobs;

use App\Models\File;
use App\Models\WhatsappGroup;
use App\Services\WhatsAppClient;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class UploadBrosurToGcsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $fileId;

    /**
     * @param  int  $fileId      ID di tabel files (File) untuk brosur
     */
    public function __construct(int $fileId)
    {
        $this->fileId      = $fileId;
    }

    public function handle(): void
    {
        $wa = app(WhatsAppClient::class);
        /** @var \App\Models\File|null $file */
        $file = File::with('node')->find($this->fileId);

        if (! $file) {
            Log::warning("UploadBrosurToGcsJob: files.id {$this->fileId} tidak ditemukan.");
            return;
        }

        // Kalau sudah punya URL, anggap sudah ter-upload → jangan apa-apakan lokal
        if (! empty($file->url)) {
            Log::info("UploadBrosurToGcsJob: files.id {$file->id} sudah punya url, skip.");
            return;
        }

        if (! $file->storage_path) {
            Log::warning("UploadBrosurToGcsJob: files.id {$file->id} storage_path kosong, skip.");
            return;
        }

        if (! $file->node_id) {
            Log::warning("UploadBrosurToGcsJob: files.id {$file->id} tidak punya node_id, skip.");
            return;
        }

        $localPath = $file->storage_path;

        if (! Storage::disk('public')->exists($localPath)) {
            Log::error("UploadBrosurToGcsJob: file lokal {$localPath} tidak ditemukan (files.id {$file->id}).");
            return;
        }

        Log::info("UploadBrosurToGcsJob: mulai upload brosur {$localPath} (files.id {$file->id})...");

        // === Upload ke GCS ===
        $stream = Storage::disk('public')->readStream($localPath);

        if (! $stream) {
            Log::error("UploadBrosurToGcsJob: gagal open stream untuk {$localPath}.");
            return;
        }

        // extension dan node_id untuk penamaan rapi di GCS
        $extension = pathinfo($localPath, PATHINFO_EXTENSION) ?: 'jpg';
        $nodeId    = $file->node_id;

        // ====== HITUNG SEQUENCE BERDASARKAN BROSUR YANG SUDAH ADA ======
        $maxSeq = 0;

        $existing = File::query()
            ->where('node_id', $nodeId)
            ->whereNotNull('url')
            ->get();

        foreach ($existing as $f) {
            if (! $f->url) {
                continue;
            }

            // Ambil nama file dari URL, contoh: .../brosur_02.jpg
            $pathFromUrl = parse_url($f->url, PHP_URL_PATH) ?: '';
            $basename    = basename($pathFromUrl); // brosur_02.jpg

            if (preg_match('/^brosur_(\d+)\./', $basename, $m)) {
                $seq = (int) $m[1];
                if ($seq > $maxSeq) {
                    $maxSeq = $seq;
                }
            }
        }

        $nextSeq   = $maxSeq + 1;                                      // mulai dari 1
        $seqPadded = str_pad((string) $nextSeq, 2, '0', STR_PAD_LEFT); // 01, 02, 03, ...

        // Nama pendek & rapi: brosur/{nodeId}/brosur_01.ext
        $gcsPath = "brosur/{$nodeId}/brosur_{$seqPadded}.{$extension}";

        Storage::disk('gcs')->put($gcsPath, $stream, 'public');

        if (is_resource($stream)) {
            fclose($stream);
        }

        $gcsUrl = Storage::disk('gcs')->url($gcsPath);

        // Pastikan size terisi
        $size = $file->size_bytes;
        if (! $size) {
            try {
                $size = Storage::disk('public')->size($localPath);
            } catch (\Throwable $e) {
                $size = null;
            }
        }

        // === Update row di DB: ini menandakan SUDAH TERUPLOAD ke GCS ===
        $file->url        = $gcsUrl;
        $file->size_bytes = $size;
        $file->save();

        Log::info("UploadBrosurToGcsJob: upload sukses → {$gcsUrl}");

        // === Kirim notifikasi WhatsApp (gambar + caption) ===
        // try {
        //     $this->sendWhatsAppNotification($wa, $file, $gcsUrl);
        // } catch (\Throwable $e) {
        //     Log::warning("UploadBrosurToGcsJob: gagal kirim WA notif untuk files.id {$file->id}: {$e->getMessage()}");
        // }

        // === Hapus file lokal + folder kosong, dan kosongkan storage_path ===
        if (! empty($file->url)) {
            $this->deleteLocalFileAndEmptyDirs($file);
        }
    }

    /**
     * Hapus file lokal dan bersihkan folder kosong sampai root 'brosur/',
     * lalu set storage_path = null di DB.
     */
    protected function deleteLocalFileAndEmptyDirs(File $file): void
    {
        $disk      = Storage::disk('public');
        $localPath = $file->storage_path;

        if (! $localPath) {
            return;
        }

        // Hapus file dulu
        if ($disk->exists($localPath)) {
            $disk->delete($localPath);
            Log::info("UploadBrosurToGcsJob: file lokal {$localPath} dihapus.");
        }

        // Bersihkan folder kosong dari bawah ke atas
        $dir = trim(dirname($localPath), '/'); // contoh: brosur/942/assets

        // Kita tidak mau menghapus root 'brosur'
        while ($dir !== '' && $dir !== '.' && $dir !== 'brosur') {
            $files = $disk->files($dir);
            $dirs  = $disk->directories($dir);

            if (empty($files) && empty($dirs)) {
                $disk->deleteDirectory($dir);
                Log::info("UploadBrosurToGcsJob: direktori kosong '{$dir}' dihapus.");
                $dir = trim(dirname($dir), '/'); // naik satu level
            } else {
                // Begitu ketemu dir yang masih terisi, stop
                break;
            }
        }

        // Terakhir, kosongkan storage_path di DB karena file lokal sudah tidak ada
        $file->storage_path = null;
        $file->save();

        Log::info("UploadBrosurToGcsJob: storage_path untuk files.id {$file->id} diset null.");
    }

    protected function sendWhatsAppNotification(WhatsAppClient $wa, File $file, string $gcsUrl): void
    {
        $file->loadMissing('node.parent');
        $groups = WhatsappGroup::where('is_active', 1)->get();

        if ($groups->isEmpty()) {
            Log::warning('Tidak ada WhatsApp group aktif untuk notifikasi brosur.');
            return;
        }

        // === hitung root/brand/model (kode kamu sendiri) ===
        $leafNode      = $file->node;
        $brandName     = '-';
        $modelName     = '-';
        $rootName      = '-';

        if ($leafNode) {
            $lineage = $leafNode->lineageFromRoot();

            $root  = $lineage[0] ?? null;
            $brand = $lineage[1] ?? null;
            $model = $lineage[2] ?? null;
            $leaf  = end($lineage) ?: null;

            $rootName  = $root ? strtolower($root->slug) : '-';
            $brandName = $brand ? ucwords(strtolower($brand->name)) : '-';
            $modelName = $model
                ? ucwords(strtolower($model->name))
                : ($leaf ? ucwords(strtolower($leaf->name)) : '-');
        }

        $nodeName2  = ucwords(strtolower(optional($file->node)->name ?? '-'));
        $namaBrosur = $file->name ?? basename(parse_url($gcsUrl, PHP_URL_PATH) ?: 'Brosur');

        $hour = now('Asia/Jakarta')->format('H');
        if ($hour < 10) {
            $greeting = "Selamat pagi 🌤️";
        } elseif ($hour < 15) {
            $greeting = "Selamat siang ☀️";
        } elseif ($hour < 18) {
            $greeting = "Selamat sore 🌆";
        } else {
            $greeting = "Selamat malam 🌙";
        }

        if ($rootName === 'speedometer' || $rootName === 'gearsecond') {
            $caption =
                "{$greeting}, rekan-rekan. Ada brosur kendaraan terbaru *{$brandName} {$modelName}* nih! 🚀\n\n"
                . "*{$namaBrosur}*\n\n"
                . "Mohon bantuannya untuk:\n"
                . "💬 Share di sosial media\n"
                . "🧾 Rekan-rekan CS bisa follow up customer yang tertarik/order.\n\n"
                . "Semoga bisa bantu tingkatkan penjualan kita bareng-bareng. Yukk gasspoll 🔥";
        } else {
            $caption =
                "{$greeting}, rekan-rekan. Ada brosur terbaru *{$nodeName2}* nih! 🚀\n\n"
                . "*{$namaBrosur}*\n\n"
                . "Mohon bantuannya untuk:\n"
                . "💬 Share di sosial media\n"
                . "🧾 Rekan-rekan CS bisa follow up customer yang tertarik/order.\n\n"
                . "Semoga bisa bantu tingkatkan penjualan kita bareng-bareng. Yukk gasspoll 🔥";
        }

        $anySuccess = false;

        foreach ($groups as $group) {
            $groupJid = $group->group_jid;

            if (! $groupJid) {
                Log::warning("WhatsappGroup id={$group->id} tidak punya group_jid, skip.");
                continue;
            }

            Log::info("UploadBrosurToGcsJob: kirim notifikasi brosur ke grup '{$group->name}' ({$groupJid})");

            $ok = $wa->sendImageToGroup($groupJid, $gcsUrl, $caption);

            if (! $ok) {
                Log::warning("UploadBrosurToGcsJob: kirim ke grup '{$group->name}' ({$groupJid}) gagal.");
                continue;
            }

            $anySuccess = true;
        }

        if ($anySuccess) {
            $file->wa_notified = 1;
            $file->save();
            Log::info("UploadBrosurToGcsJob: files.id {$file->id} ditandai wa_notified=1 (minimal 1 grup sukses).");
        } else {
            Log::warning("UploadBrosurToGcsJob: semua percobaan kirim WA gagal untuk files.id {$file->id}, wa_notified tetap 0.");
        }
    }

    // protected function sendWhatsAppNotification(WhatsAppClient $wa, File $file, string $gcsUrl): void
    // {
    //     // kirim ke grup, bukan ke nomor personal
    //     $groupJid = '120363404674196121@g.us';

    //     $namaBrosur = $file->name ?? basename(parse_url($gcsUrl, PHP_URL_PATH) ?: 'Brosur');
    //     $caption    = "📄 Ada brosur baru (GRUP).\n\n"
    //         . "Nama brosur : {$namaBrosur}\n"
    //         . "Node ID     : {$file->node_id}\n"
    //         . "Ukuran      : " . $this->formatSize($file->size_bytes);

    //     $wa->sendImageToGroup($groupJid, $gcsUrl, $caption);
    // }

    // protected function sendWhatsAppNotification(WhatsAppClient $wa, File $file, string $gcsUrl): void
    // {
    //     // 0895... -> 62895...
    //     $targetNumber = '0895422781232'; // bisa 0895..., biar dinormalisasi di service

    //     $file->loadMissing('node.parent');
        
    //     $leafNode      = $file->node; 
    //     $brandName     = '-';
    //     $modelName     = '-';
    //     if ($leafNode) {
    //         $lineage = $leafNode->lineageFromRoot(); // [root, brand, model, ...leaf]

    //         // biasanya:
    //         // index 0 = SPD Speedometer (atau root lain)
    //         // index 1 = brand (Toyota, Honda, Suzuki, ...)
    //         // index 2 = model (Avanza, Yaris, Brio, ...)
    //         $root      = $lineage[0] ?? null;
    //         $brand     = $lineage[1] ?? null;
    //         $model     = $lineage[2] ?? null;
    //         $leaf      = end($lineage) ?: null;

    //         $brandName = $brand ? ucwords(strtolower($brand->name)) : '-';
    //         $modelName = $model
    //             ? ucwords(strtolower($model->name))
    //             // fallback: kalau nggak ada level 2, pakai leaf aja
    //             : ($leaf ? ucwords(strtolower($leaf->name)) : '-');
    //     }                     

    //     $rootNode      = $leafNode?->rootAncestor();     
    //     $rootName      = $rootNode->slug;

    //     $nodeName2     = ucwords(strtolower(optional($file->node)->name ?? '-'));
    //     $namaBrosur    = $file->name ?? basename(parse_url($gcsUrl, PHP_URL_PATH) ?: 'Brosur');

    //     $hour = now('Asia/Jakarta')->format('H');
    //     if ($hour < 10) {
    //         $greeting = "Selamat pagi 🌤️";
    //     } elseif ($hour < 15) {
    //         $greeting = "Selamat siang ☀️";
    //     } elseif ($hour < 18) {
    //         $greeting = "Selamat sore 🌆";
    //     } else {
    //         $greeting = "Selamat malam 🌙";
    //     }

    //     if ($rootName === 'speedometer' || $rootName === 'gearsecond') {
    //         $caption = 
    //         "{$greeting}, rekan-rekan. Ada brosur kendaraan terbaru *{$brandName} {$modelName}* nih! 🚀\n\n"
    //         . "*{$namaBrosur}*\n\n"
    //         . "Mohon bantuannya untuk:\n"
    //         . "💬 Share di sosial media\n"
    //         . "🧾 Rekan-rekan CS bisa follow up customer yang tertarik/order.\n\n"
    //         . "Semoga bisa bantu tingkatkan penjualan kita bareng-bareng. Yukk gasspoll 🔥";
    //     } else {
    //         $caption = 
    //         "{$greeting}, rekan-rekan. Ada brosur terbaru *{$nodeName2}* nih! 🚀\n\n" 
    //         . "*{$namaBrosur}*\n\n" 
    //         . "Mohon bantuannya untuk:\n" 
    //         . "💬 Share di sosial media\n" 
    //         . "🧾 Rekan-rekan CS bisa follow up customer yang tertarik/order.\n\n" 
    //         . "Semoga bisa bantu tingkatkan penjualan kita bareng-bareng. Yukk gasspoll 🔥";
    //     }

    //     $wa->sendImageFromUrl($targetNumber, $gcsUrl, $caption);
    // }

    /**
     * Helper kecil untuk format size.
     */
    protected function formatSize(?int $bytes): string
    {
        if (! $bytes) {
            return '-';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i     = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return sprintf('%.2f %s', $bytes, $units[$i]);
    }
}
