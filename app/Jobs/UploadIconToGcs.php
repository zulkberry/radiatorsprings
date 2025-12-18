<?php

namespace App\Jobs;

use App\Models\Icon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Log;

class UploadIconToGcs implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $iconId;

    public function __construct(int $iconId)
    {
        $this->iconId = $iconId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $icon = Icon::find($this->iconId);

        if (!$icon->temp_path) { return; }

        $tempPath   = $icon->temp_path;
        $nodeDir    = dirname($tempPath);
        $oldName    = $icon->name;
        $oldUrl     = $icon->url;
        $oldThumb   = $icon->thumb_url;

        $localDisk  = Storage::disk('local');
        $gcsDisk    = Storage::disk('gcs');

        if (!$localDisk->exists($tempPath)) {
            return; 
        }

        $baseName   = pathinfo($oldName, PATHINFO_FILENAME);
        $extension  = pathinfo($tempPath, PATHINFO_EXTENSION);
        $folder     = "icons/{$icon->node_id}";

        $gcsOriginalPath = "{$folder}/{$baseName}.{$extension}";
        $gcsThumbPath    = "{$folder}/{$baseName}.webp";

        // 1) Upload file asli ke GCS
        $fileContents  = $localDisk->get($tempPath);

        $gcsDisk->put($gcsOriginalPath, $fileContents);

        // 2) Buat thumbnail WebP dan upload ke GCS
        $fullLocalPath = $localDisk->path($tempPath);
        $manager       = new ImageManager(new Driver());
        $image         = $manager->read($fullLocalPath);
        $thumbImage    = $image->toWebp(quality: 70);

        $gcsDisk->put($gcsThumbPath, (string) $thumbImage, ['visibility' => 'public']);

        // 3) Ambil URL publik dari GCS
        $originalUrl = $gcsDisk->url($gcsOriginalPath);
        $thumbUrl    = $gcsDisk->url($gcsThumbPath);

        // 4) Update record DB: simpan URL GCS, kosongkan temp_path
        $icon->update([
            'url'       => $originalUrl,
            'thumb_url' => $thumbUrl,
            'temp_path' => null,
        ]);

        // 5) Hapus file lokal dan di gcs
        if ($localDisk->exists($tempPath)) {
            $localDisk->delete($tempPath);
            $localDisk->deleteDirectory($nodeDir);
        }

        $this->deleteOldGcsObjectByUrl($oldUrl);
        $this->deleteOldGcsObjectByUrl($oldThumb);
    }

    protected function deleteOldGcsObjectByUrl(?string $url): void
    {
        if (! $url) {
            return;
        }

        $parts = parse_url($url);
        if (! $parts || empty($parts['host']) || empty($parts['path'])) {
            return;
        }

        if ($parts['host'] !== 'storage.googleapis.com') {
            // Kalau kamu pakai custom domain untuk GCS,
            // cek & sesuaikan di sini.
            return;
        }

        $bucket = config('filesystems.disks.gcs.bucket');
        $path   = ltrim($parts['path'], '/');

        $prefix = $bucket . '/';
        if (str_starts_with($path, $prefix)) {
            $objectPath = substr($path, strlen($prefix));
        } else {
            $objectPath = $path;
        }

        $disk = Storage::disk('gcs');

        try {
            $disk->delete($objectPath);
        } catch (\Throwable $e) {
            Log::warning('Gagal menghapus object lama di GCS', [
                'url'        => $url,
                'objectPath' => $objectPath,
                'error'      => $e->getMessage(),
            ]);
        }
    }
}
