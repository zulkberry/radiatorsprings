<?php

namespace App\Console\Commands;

use App\Models\File;
use Illuminate\Console\Command;
use App\Jobs\MigrateBrosurJsonToGcsJob;

class MigrateBrosurJsonToGcs extends Command
{
    /**
     * Contoh:
     *  php artisan files:migrate-brosur-json --id=314
     *  php artisan files:migrate-brosur-json --path-like="brosur/%"
     */
    protected $signature = 'files:migrate-brosur-json
        {--id= : Hanya proses files.id tertentu}
        {--dry-run : Jalankan Job secara sync tanpa upload/update (mode simulasi)}
        {--path-like=brosur/% : Filter storage_path LIKE ini untuk mode bulk}';

    protected $description = 'Dispatch job untuk baca JSON meta brosur dari tabel files.storage_path dan upload brosur ke GCS.';

    public function handle(): int
    {
        $id       = $this->option('id');
        $dryRun   = (bool) $this->option('dry-run');
        $pathLike = $this->option('path-like') ?? 'brosur/%';

        // Mode satu file (by id)
        if ($id) {
            $file = File::find($id);

            if (! $file) {
                $this->error("File dengan id {$id} tidak ditemukan.");
                return self::FAILURE;
            }

            if ($dryRun) {
                $this->info("DRY RUN: menjalankan job secara sinkron untuk files.id {$id}");
                // langsung jalan di proses sekarang
                (new MigrateBrosurJsonToGcsJob($file->id, true))->handle();
            } else {
                $this->info("Dispatch job ke queue untuk files.id {$id}");
                MigrateBrosurJsonToGcsJob::dispatch($file->id, false);
            }

            $this->info('Selesai.');
            return self::SUCCESS;
        }

        // Mode bulk (by path-like)
        $this->info("Memproses semua file meta dengan storage_path LIKE '{$pathLike}'" . ($dryRun ? ' (DRY RUN)' : '') . ' ...');

        File::whereNotNull('storage_path')
            ->where('storage_path', 'like', $pathLike)
            // ->where('mime', 'application/json') // optional filter
            ->orderBy('id')
            ->chunkById(50, function ($files) use ($dryRun) {
                foreach ($files as $file) {
                    if ($dryRun) {
                        $this->info("DRY RUN: sync job untuk files.id {$file->id}");
                        (new MigrateBrosurJsonToGcsJob($file->id, true))->handle();
                    } else {
                        $this->info("Dispatch job untuk files.id {$file->id}");
                        MigrateBrosurJsonToGcsJob::dispatch($file->id, false);
                    }
                }
            });

        $this->info('Dispatch semua job selesai.');
        $this->info('Jalankan queue worker kalau belum: php artisan queue:work');

        return self::SUCCESS;
    }
}
