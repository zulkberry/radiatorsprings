<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class WhatsAppClient
{
    // === Config GOWA ===
    private const BASE_URL = 'https://gowa.radiatorsprings.id';
    private const USERNAME = 'itdevrsi';
    private const PASSWORD = '@Spdgearsecond123';

    public function sendText(string $to, string $text): void
    {
        if (! app()->isProduction()) {
            Log::info('[WA Gowa] (SKIPPED non-prod) '.$to.' -> '.$text);
            return;
        }

        $jid = $this->normalizeToJid($to);
        if (! $jid) {
            Log::warning('[WA Gowa] Nomor tidak valid (kosong/setelah normalisasi).', [
                'raw' => $to,
            ]);
            return;
        }

        try {
            $resp = Http::timeout(20)
                ->withBasicAuth(self::USERNAME, self::PASSWORD)
                ->post(self::BASE_URL . '/send/message', [
                    'phone'            => $jid,
                    'message'          => $text,
                    'reply_message_id' => '',
                    'is_forwarded'     => false,
                    'duration'         => 0,
                ]);

            if (! $resp->successful()) {
                Log::warning('[WA Gowa] Gagal kirim pesan (non-2xx)', [
                    'jid'    => $jid,
                    'status' => $resp->status(),
                    'body'   => $resp->body(),
                ]);

                throw new \RuntimeException(
                    'Gagal kirim WA via Gowa: '.$resp->status()
                );
            }

            Log::info('[WA Gowa] Pesan terkirim', [
                'jid'    => $jid,
                'status' => $resp->status(),
            ]);

        } catch (\Throwable $e) {
            Log::warning('[WA Gowa] Exception saat kirim WA (text)', [
                'jid'   => $jid ?? null,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Kirim gambar dari URL (GCS) + caption via Gowa (/send/image).
     */
    public function sendImageFromUrl(
        string $to,
        string $imageUrl,
        string $caption,
        bool $viewOnce   = false,
        bool $compress   = false,
        int $duration    = 0,
        bool $isForwarded = false,
    ): void {
        
        $jid = $this->normalizeToJid($to);
        if (! $jid) {
            Log::warning('[WA Gowa] Nomor tidak valid (kosong/setelah normalisasi) untuk image.', [
                'raw' => $to,
            ]);
            return;
        }

        try {
            $resp = Http::timeout(30)
                ->withBasicAuth(self::USERNAME, self::PASSWORD)
                // Gowa spesifikasinya: multipart/form-data dengan field phone, caption, image_url, dll
                // tapi Http client Laravel juga bisa kirim JSON, Gowa biasanya handle keduanya.
                ->post(self::BASE_URL . '/send/image', [
                    'phone'        => $jid,
                    'caption'      => $caption,
                    'view_once'    => $viewOnce,
                    'image_url'    => $imageUrl,   // kita pakai URL dari GCS
                    'compress'     => $compress,
                    'duration'     => $duration,
                    'is_forwarded' => $isForwarded,
                ]);

            if (! $resp->successful()) {
                Log::warning('[WA Gowa] Gagal kirim IMAGE (non-2xx)', [
                    'jid'    => $jid,
                    'status' => $resp->status(),
                    'body'   => $resp->body(),
                ]);

                throw new \RuntimeException(
                    'Gagal kirim WA IMAGE via Gowa: '.$resp->status()
                );
            }

            Log::info('[WA Gowa] IMAGE terkirim', [
                'jid'    => $jid,
                'status' => $resp->status(),
            ]);

        } catch (\Throwable $e) {
            Log::warning('[WA Gowa] Exception saat kirim WA IMAGE', [
                'jid'   => $jid ?? null,
                'url'   => $imageUrl,
                'error' => $e->getMessage(),
            ]);

            // Optional: fallback kirim text kalau image gagal
            // $this->sendText($to, "📄 Ada brosur baru:\n{$imageUrl}");

            throw $e;
        }
    }
    
    public function sendImageToGroup(
        string $groupJid,
        string $imageUrl,
        string $caption,
        bool $viewOnce   = false,
        bool $compress   = false,
        int $duration    = 0,
        bool $isForwarded = false,
    ): bool {
        // di lokal/staging: skip kirim
        if (! app()->isProduction()) {
            Log::info('[WA Gowa] (SKIPPED non-prod IMAGE GROUP) '.$groupJid.' -> '.$imageUrl);
            return false;
        }

        if (! str_ends_with($groupJid, '@g.us')) {
            Log::warning('[WA Gowa] groupJid tidak valid (bukan @g.us)', [
                'groupJid' => $groupJid,
            ]);
            return false;
        }

        try {
            $resp = Http::timeout(30)
                ->withBasicAuth(self::USERNAME, self::PASSWORD)
                ->post(self::BASE_URL . '/send/image', [
                    'phone'        => $groupJid,
                    'caption'      => $caption,
                    'view_once'    => $viewOnce,
                    'image_url'    => $imageUrl,
                    'compress'     => $compress,
                    'duration'     => $duration,
                    'is_forwarded' => $isForwarded,
                ]);

            if (! $resp->successful()) {
                Log::warning('[WA Gowa] Gagal kirim IMAGE ke GRUP (non-2xx)', [
                    'groupJid' => $groupJid,
                    'status'   => $resp->status(),
                    'body'     => $resp->body(),
                ]);

                if ($resp->status() === 401 && str_contains($resp->body(), 'AUTHENTICATION_ERROR')) {
                    Log::error('[WA Gowa] Device WA Gowa tidak connect. Silakan login / reconnect di dashboard Gowa.');
                }

                return false;
            }

            Log::info('[WA Gowa] IMAGE ke GRUP terkirim', [
                'groupJid' => $groupJid,
                'status'   => $resp->status(),
            ]);

            return true;

        } catch (\Throwable $e) {
            Log::warning('[WA Gowa] Exception saat kirim WA IMAGE GRUP', [
                'groupJid' => $groupJid ?? null,
                'url'      => $imageUrl,
                'error'    => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function normalizeToJid(?string $raw): ?string
    {
        $msisdn = $this->normalizeMsisdn($raw);
        if (! $msisdn) {
            return null;
        }

        if (str_contains($msisdn, '@')) {
            return $msisdn;
        }

        return $msisdn.'@s.whatsapp.net';
    }

    private function normalizeMsisdn(?string $raw): ?string
    {
        if (! $raw) return null;

        $digits = preg_replace('/\D+/', '', $raw);
        if ($digits === '') return null;

        if (Str::startsWith($digits, '0'))  return '62'.substr($digits, 1);
        if (Str::startsWith($digits, '62')) return $digits;
        if (Str::startsWith($digits, '8'))  return '62'.$digits;

        return $digits;
    }

    /**
     * Resolve invite link → dapat JID + nama grup
     * dan (opsional) join grup jika belum tergabung.
     *
     * @param  string  $inviteLink
     * @param  bool    $autoJoin   jika true → panggil /group/join-with-link
     * @return array{id: string, subject: string}|null
     */
    public function resolveAndMaybeJoinGroup(string $inviteLink, bool $autoJoin = false): ?array
    {
        // 1. Ambil info grup dari link
        $info = $this->resolveGroupFromInvite($inviteLink);

        if (! $info || empty($info['id'])) {
            return null;
        }

        if ($autoJoin) {
            $joined = $this->joinGroupByInviteLink($inviteLink);

            if (! $joined) {
                Log::warning('[WA Gowa] resolveAndMaybeJoinGroup: gagal join grup, tapi JID tetap dikembalikan.', [
                    'jid' => $info['id'],
                ]);
            }
        }

        return $info;
    }

    /**
     * Resolve invite link WhatsApp → dapatkan JID grup dari Gowa (tanpa join)
     *
     * @return array{id: string, subject: string}|null
     */
    public function resolveGroupFromInvite(string $inviteLink): ?array
    {
        $inviteLink = trim($inviteLink);

        if ($inviteLink === '') {
            Log::warning('[WA Gowa] resolveGroupFromInvite: inviteLink kosong');
            return null;
        }

        // Kalau user sudah isi JID langsung
        if (str_ends_with($inviteLink, '@g.us') && ! str_contains($inviteLink, ' ')) {
            return [
                'id'      => $inviteLink,
                'subject' => null,
            ];
        }

        try {
            Log::info('[WA Gowa] Request → /group/info-from-link', [
                'link' => $inviteLink,
            ]);

            $resp = Http::timeout(30)
                ->withBasicAuth(self::USERNAME, self::PASSWORD)
                ->get(self::BASE_URL . '/group/info-from-link', [
                    'link' => $inviteLink,
                ]);

            if (! $resp->successful()) {
                Log::warning('[WA Gowa] gagal get group info-from-link', [
                    'status' => $resp->status(),
                    'body'   => $resp->body(),
                ]);
                return null;
            }

            $json    = $resp->json();
            $results = $json['results'] ?? [];

            $jid  = $results['group_id'] ?? null;
            $name = $results['name']     ?? null;

            if (! $jid || ! str_ends_with($jid, '@g.us')) {
                Log::warning('[WA Gowa] JID tidak valid pada info-from-link', [
                    'results' => $results,
                ]);
                return null;
            }

            return [
                'id'      => $jid,
                'subject' => $name ?: $jid,
            ];

        } catch (\Throwable $e) {
            Log::error('[WA Gowa] Exception saat panggil /group/info-from-link', [
                'inviteLink' => $inviteLink,
                'error'      => $e->getMessage(),
            ]);
            return null;
        }
    }

    public function joinGroupByInviteLink(string $inviteLink): bool
    {
        $inviteLink = trim($inviteLink);

        if ($inviteLink === '') {
            Log::warning('[WA Gowa] joinGroupByInviteLink: inviteLink kosong');
            return false;
        }

        // Kita coba 2 skenario:
        // 1) payload: { link: "..." }
        // 2) payload: { invite_link: "..." }
        // supaya fleksibel dengan variasi Gowa / versi API.

        try {
            Log::info('[WA Gowa] Join group (varian 1) → /group/join-with-link', [
                'link' => $inviteLink,
            ]);

            $resp = Http::timeout(30)
                ->withBasicAuth(self::USERNAME, self::PASSWORD)
                ->post(self::BASE_URL . '/group/join-with-link', [
                    'link' => $inviteLink,
                ]);

            if ($resp->successful()) {
                Log::info('[WA Gowa] join-with-link (varian 1) sukses', [
                    'status' => $resp->status(),
                    'body'   => $resp->body(),
                ]);
                return true;
            }

            Log::warning('[WA Gowa] join-with-link (varian 1) gagal, coba varian 2', [
                'status' => $resp->status(),
                'body'   => $resp->body(),
            ]);

            // ====== VARIAN 2: pakai invite_link ======
            $resp2 = Http::timeout(30)
                ->withBasicAuth(self::USERNAME, self::PASSWORD)
                ->post(self::BASE_URL . '/group/join-with-link', [
                    'invite_link' => $inviteLink,
                ]);

            if ($resp2->successful()) {
                Log::info('[WA Gowa] join-with-link (varian 2) sukses', [
                    'status' => $resp2->status(),
                    'body'   => $resp2->body(),
                ]);
                return true;
            }

            Log::warning('[WA Gowa] join-with-link (varian 2) juga gagal', [
                'status' => $resp2->status(),
                'body'   => $resp2->body(),
            ]);

            return false;

        } catch (\Throwable $e) {
            Log::error('[WA Gowa] Exception saat join-with-link', [
                'inviteLink' => $inviteLink,
                'error'      => $e->getMessage(),
            ]);
            return false;
        }
    }

}
