<?php

namespace App\Console\Commands;

use App\Models\File;
use App\Models\WhatsappGroup;
use App\Services\WhatsAppClient;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ResendWaBrosurCommand extends Command
{
    /**
     * Contoh:
     *  php artisan brosur:resend-wa
     *  php artisan brosur:resend-wa --limit=100
     */
    protected $signature = 'brosur:resend-wa {--limit=50}';

    protected $description = 'Kirim ulang notifikasi WhatsApp untuk brosur yang belum terkirim (wa_notified = 0).';

    public function handle(): int
    {
        $limit = (int) $this->option('limit') ?: 50;

        /** @var WhatsAppClient $wa */
        $wa = app(WhatsAppClient::class);

        $groups = WhatsappGroup::where('is_active', 1)->get();
        if ($groups->isEmpty()) {
            $this->warn('Tidak ada WhatsApp group aktif. Keluar.');
            return self::SUCCESS;
        }

        $files = File::query()
            ->where('wa_notified', 0)
            ->whereNotNull('url')
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->limit($limit)
            ->get();

        if ($files->isEmpty()) {
            $this->info('Tidak ada brosur pending (wa_notified = 0).');
            return self::SUCCESS;
        }

        $this->info('Ditemukan '.$files->count().' brosur pending. Mulai kirim ulang...');

        foreach ($files as $file) {
            $this->line("→ Proses files.id={$file->id} ({$file->url})");
            Log::info("ResendWaBrosurCommand: mulai kirim ulang WA untuk files.id {$file->id}");

            // load relasi node + parent untuk caption
            $file->loadMissing('node.parent');

            $leafNode      = $file->node;
            $brandName     = '-';
            $modelName     = '-';
            $rootName      = '-';

            if ($leafNode) {
                // metode lineageFromRoot() sama seperti yang kamu pakai di Job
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
            $namaBrosur = $file->name ?? basename(parse_url($file->url, PHP_URL_PATH) ?: 'Brosur');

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
                    Log::warning("ResendWaBrosurCommand: WhatsappGroup id={$group->id} tidak punya group_jid, skip.");
                    continue;
                }

                $this->line("   • Kirim ke grup '{$group->name}' ({$groupJid}) ...");
                Log::info("ResendWaBrosurCommand: kirim brosur files.id {$file->id} ke grup '{$group->name}' ({$groupJid})");

                // 1️⃣ Coba kirim langsung
                $ok = $wa->sendImageToGroup($groupJid, $file->url, $caption);

                // 2️⃣ Kalau gagal, coba join grup dulu pakai invite link (disimpan di kolom description)
                if (! $ok) {
                    $inviteLink = trim((string) $group->description);

                    if ($inviteLink !== '') {
                        $this->warn("   ! Gagal kirim ke '{$group->name}', coba join grup via invite link...");
                        Log::warning("ResendWaBrosurCommand: gagal kirim ke {$groupJid}, coba join dengan invite link.", [
                            'group_id'   => $group->id,
                            'inviteLink' => $inviteLink,
                        ]);

                        $joined = $wa->joinGroupByInviteLink($inviteLink);

                        if ($joined) {
                            $this->info("   ✔ Berhasil join grup '{$group->name}', coba kirim ulang...");
                            Log::info("ResendWaBrosurCommand: berhasil join grup '{$group->name}', retry kirim WA.", [
                                'group_id' => $group->id,
                            ]);

                            // kasih jeda sebentar biar sesi join beres
                            sleep(2);

                            // 3️⃣ Retry kirim sekali lagi
                            $ok = $wa->sendImageToGroup($groupJid, $file->url, $caption);
                        } else {
                            $this->warn("   ✖ Gagal join grup '{$group->name}'.");
                            Log::warning("ResendWaBrosurCommand: gagal join grup '{$group->name}'.", [
                                'group_id' => $group->id,
                            ]);
                        }
                    } else {
                        $this->warn("   ! Gagal kirim dan tidak ada invite link di grup '{$group->name}' (description kosong).");
                        Log::warning("ResendWaBrosurCommand: gagal kirim ke {$groupJid} dan description kosong, tidak bisa join otomotis.", [
                            'group_id' => $group->id,
                        ]);
                    }
                }

                if (! $ok) {
                    Log::warning("ResendWaBrosurCommand: kirim ke grup '{$group->name}' ({$groupJid}) tetap gagal setelah percobaan join/retry.");
                    continue;
                }

                $anySuccess = true;
            }

            if ($anySuccess) {
                $file->wa_notified = 1;
                $file->save();

                $this->info("   ✔ Berhasil minimal ke 1 grup. Tandai wa_notified=1 untuk files.id {$file->id}.");
                Log::info("ResendWaBrosurCommand: files.id {$file->id} ditandai wa_notified=1.");
            } else {
                $this->warn("   ✖ Semua percobaan kirim WA gagal untuk files.id {$file->id}. wa_notified tetap 0.");
                Log::warning("ResendWaBrosurCommand: semua percobaan kirim WA gagal untuk files.id {$file->id}.");
            }
        }

        $this->info('Selesai proses resend. Cek log untuk detail per file & grup.');
        return self::SUCCESS;
    }
}