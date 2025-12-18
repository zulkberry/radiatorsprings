<?php

namespace App\Jobs;

use App\Models\Icon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class MigrateOldIconToGcs implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $iconId;

    public function __construct(int $iconId)
    {
        $this->iconId = $iconId;
    }

    public function handle(): void
    {
        $icon = Icon::find($this->iconId);

        if (! $icon) {
            return;
        }

        // Kalau sudah punya url, anggap sudah dimigrasi
        if ($icon->url) {
            return;
        }

        // Icon lama: tidak punya temp_path, tapi punya storage_path (disk public)
        if ($icon->temp_path || ! $icon->storage_path) {
            return;
        }

        $publicDisk = Storage::disk('public');
        $gcsDisk    = Storage::disk('gcs');

        if (! $publicDisk->exists($icon->storage_path)) {
            // File lokal hilang, skip saja (kalau mau bisa di-log)
            return;
        }

        // Ambil isi file dari disk public
        $fileContents = $publicDisk->get($icon->storage_path);

        // Tentukan nama & extension dari storage_path lama
        $extension = pathinfo($icon->storage_path, PATHINFO_EXTENSION) ?: 'png';
        $filename  = pathinfo($icon->storage_path, PATHINFO_FILENAME) ?: ('icon_'.$icon->id);

        // Path di dalam bucket GCS (samakan pola dengan job barumu)
        $baseName = 'data_' . $icon->node_id . '_' . now()->format('Ymd') . '_' . Str::random(4);
        $folder   = "icons/{$icon->node_id}";

        $gcsOriginalPath = "{$folder}/{$baseName}.{$extension}";
        $gcsThumbPath    = "{$folder}/{$baseName}.webp";

        // 1) Upload file asli ke GCS
        $gcsDisk->put($gcsOriginalPath, $fileContents);

        // 2) Coba buat thumbnail WebP
        $thumbUrl = null;

        try {
            $manager = new ImageManager(new Driver());

            // Bisa baca langsung dari string contents
            $image = $manager->read($fileContents);

            $thumbImage = $image->toWebp(quality: 70);

            $gcsDisk->put($gcsThumbPath, (string) $thumbImage, ['visibility' => 'public']);

            $thumbUrl = $gcsDisk->url($gcsThumbPath);
        } catch (\Throwable $e) {
            // Kalau bukan image valid, kita tetap lanjut tanpa thumbnail
            $thumbUrl = null;
        }

        // 3) Ambil URL publik dari GCS
        $originalUrl = $gcsDisk->url($gcsOriginalPath);

        // 4) Tentukan nilai kolom name
        //    - kalau sudah ada, pakai yang ada
        //    - kalau null, pakai nama file lama (tanpa extension)
        $displayName = $baseName . '.' . $extension;

        // 5) Update record DB
        $icon->update([
            'name'      => $displayName,
            'url'       => $originalUrl,
            'thumb_url' => $thumbUrl,
            // 'storage+path' => null,
        ]);

        // OPTIONAL: kalau mau sekalian bersih-bersih file lama di storage public:
        // $publicDisk->delete($icon->storage_path);
    }
}
