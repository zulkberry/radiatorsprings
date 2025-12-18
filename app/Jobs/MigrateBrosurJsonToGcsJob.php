<?php

namespace App\Jobs;

use App\Models\File;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MigrateBrosurJsonToGcsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $fileId;
    public bool $dryRun;

    /**
     * @param int  $fileId ID baris di tabel files yang menyimpan JSON brosur
     * @param bool $dryRun jika true: hanya cek & log, tidak upload dan tidak update DB
     */
    public function __construct(int $fileId, bool $dryRun = false)
    {
        $this->fileId = $fileId;
        $this->dryRun = $dryRun;
    }

    public function handle(): void
    {
        /** @var \App\Models\File|null $metaFile */
        $metaFile = File::find($this->fileId);

        if (! $metaFile) {
            Log::warning("MigrateBrosurJsonToGcsJob: files.id {$this->fileId} tidak ditemukan.");
            return;
        }

        if (! $metaFile->storage_path) {
            Log::warning("MigrateBrosurJsonToGcsJob: files.id {$metaFile->id} storage_path kosong, skip.");
            return;
        }

        $jsonPath = $metaFile->storage_path;

        // JSON DISIMPAN DI DISK PUBLIC → storage/app/public/brosur/{id}/{id}.json
        if (! Storage::disk('public')->exists($jsonPath)) {
            Log::warning("MigrateBrosurJsonToGcsJob: JSON {$jsonPath} tidak ditemukan di disk public (files.id {$metaFile->id}), skip.");
            return;
        }

        $json = Storage::disk('public')->get($jsonPath);
        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($data)) {
            $msg = json_last_error_msg();
            Log::error("MigrateBrosurJsonToGcsJob: JSON tidak valid (files.id {$metaFile->id}): {$msg}");
            return;
        }

        // node_id ambil dari JSON, fallback ke kolom file
        $nodeId = $data['node_id'] ?? $metaFile->node_id;

        if (! $nodeId) {
            Log::warning("MigrateBrosurJsonToGcsJob: node_id tidak ada di JSON maupun files.id {$metaFile->id}, skip.");
            return;
        }

        $brosurList = $data['brosur'] ?? [];

        if (! is_array($brosurList) || empty($brosurList)) {
            Log::info("MigrateBrosurJsonToGcsJob: tidak ada item brosur[] (files.id {$metaFile->id}), skip.");
            return;
        }

        foreach ($brosurList as $index => $item) {
            $sequence = $index + 1; // 1,2,3...
            $this->processSingleBrosurItem($metaFile, $nodeId, $item, $sequence);
        }
    }

    /**
     * Proses satu item brosur di dalam JSON.
     */
    protected function processSingleBrosurItem(
        File $metaFile,
        int $nodeId,
        array $item,
        int $sequence
    ): void {
        if (! isset($item['path'])) {
            Log::warning("MigrateBrosurJsonToGcsJob: item brosur tanpa path (files.id {$metaFile->id}), skip.");
            return;
        }

        $localPath = $item['path']; // contoh: brosur/942/assets/xxx.jpg
        $name      = $item['name'] ?? basename($localPath);
        $mime      = $item['mime'] ?? null;
        $size      = $item['size'] ?? null;

        // File brosur fisik ada di disk 'public'
        if (! Storage::disk('public')->exists($localPath)) {
            Log::warning("MigrateBrosurJsonToGcsJob: file public {$localPath} tidak ditemukan (files.id {$metaFile->id}), skip.");
            return;
        }

        Log::info("MigrateBrosurJsonToGcsJob: proses brosur {$localPath} untuk files.id {$metaFile->id} (node_id {$nodeId})");

        if ($this->dryRun) {
            Log::info("MigrateBrosurJsonToGcsJob: DRY RUN → tidak upload dan tidak update DB.");
            return;
        }

        // === Upload ke GCS ===
        $stream = Storage::disk('public')->readStream($localPath);

        if (! $stream) {
            Log::error("MigrateBrosurJsonToGcsJob: gagal open stream untuk {$localPath}, skip.");
            return;
        }

        // Tentukan extension dari file asli
        $extension = pathinfo($localPath, PATHINFO_EXTENSION);
        if (! $extension) {
            // fallback sangat sederhana
            $extension = $mime === 'image/png' ? 'png' : 'jpg';
        }

        // Biar rapi: brosur/{nodeId}/brosur_01.jpg, brosur_02.jpg, dst.
        $seqPadded = str_pad((string) $sequence, 2, '0', STR_PAD_LEFT);
        $gcsPath   = "brosur/{$nodeId}/brosur_{$seqPadded}.{$extension}";

        Storage::disk('gcs')->put($gcsPath, $stream, 'public');

        if (is_resource($stream)) {
            fclose($stream);
        }

        $gcsUrl = Storage::disk('gcs')->url($gcsPath);

        // Pastikan size terisi
        if ($size === null) {
            try {
                $size = Storage::disk('public')->size($localPath);
            } catch (\Throwable $e) {
                $size = null;
            }
        }

        // === Simpan / update baris files untuk brosur ini ===
        $fileRecord = File::updateOrCreate(
            [
                'node_id'      => $nodeId,
                'storage_path' => $localPath,
            ],
            [
                'name'        => $name,
                'url'         => $gcsUrl,
                'mime'        => $mime,
                'size_bytes'  => $size,
                'uploaded_by' => $metaFile->uploaded_by,
            ]
        );

        Log::info("MigrateBrosurJsonToGcsJob: tersimpan di files.id {$fileRecord->id}, url: {$gcsUrl}");
    }
}
