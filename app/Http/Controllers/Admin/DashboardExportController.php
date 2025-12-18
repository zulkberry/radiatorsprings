<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Node;
use App\Models\Diskon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Carbon;

class DashboardExportController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        $type = $request->query('type', 'latest'); // latest|discounted|campaign

        $filename = match ($type) {
            'discounted' => 'dashboard_item_sedang_diskon.csv',
            'campaign'   => 'dashboard_diskon_aktif.csv',
            default      => 'harga_terbaru_dalam_7_hari_terakhir.csv',
        };

        return response()->streamDownload(function () use ($type) {
            $out = fopen('php://output', 'w');

            if ($type === 'campaign') {
                // == Campaign diskon aktif ==
                fputcsv($out, ['ID','Nama','Jenis','Nilai','Mulai','Selesai']);
                $now = now();
                Diskon::query()
                    ->where('is_hidden', false)
                    ->where(function ($q) use ($now) {
                        $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
                    })
                    ->where(function ($q) use ($now) {
                        $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
                    })
                    ->orderByDesc('starts_at')
                    ->take(10)
                    ->chunk(200, function ($rows) use ($out) {
                        foreach ($rows as $d) {
                            fputcsv($out, [
                                $d->id,
                                $d->name,
                                $d->jenis,                // persen|potongan
                                $d->nilai,
                                optional($d->starts_at)->toDateTimeString(),
                                optional($d->ends_at)->toDateTimeString(),
                            ]);
                        }
                    });

            } elseif ($type === 'discounted') {
                // == 10 item sedang diskon ==
                fputcsv($out, [
                    'No','SKU','Nama','Unit',
                    'Harga Konsumen','Harga Reseller','Harga Grosir (4-6)',
                    'Harga Grosir (7-10)','Harga Distributor','Harga Marketplace','Harga Bottom',
                    'Diupdate'
                ]);

                $no = 1;

                Node::query()
                    ->where('type', 'price_item')
                    ->whereHas('priceItem', function ($q) {
                        $q->where(function ($w) {
                            $w->where('diskon_konsumen', '>', 0)
                              ->orWhere('diskon_reseller', '>', 0)
                              ->orWhere('diskon_distributor', '>', 0);
                        });
                    })
                    ->with('priceItem')
                    ->whereNull('deleted_at')
                    ->where('created_at', '>=', Carbon::now()->subDays(7))
                    ->with('parent', 'priceList')
                    ->orderByDesc('updated_at')
                    ->take(100)
                    ->chunk(200, function ($rows) use ($out, &$no) {
                        foreach ($rows as $n) {
                            $pi = $n->priceItem;
                            fputcsv($out, [
                                $no++,
                                $pi->sku ?? null,
                                $pi->label ?? $n->name,
                                $pi->unit ?? 'pcs',
                                (float) ($pi->price_konsumen ?? 0),
                                (float) ($pi->price_reseller ?? 0),
                                (float) ($pi->price_grosir_satu ?? 0),
                                (float) ($pi->price_grosir_dua ?? 0),
                                (float) ($pi->price_distributor ?? 0),
                                (float) ($pi->price_marketplace ?? 0),
                                (float) ($pi->price_bottom ?? 0),
                                optional($n->updated_at)->toDateTimeString(),
                            ]);
                        }
                    });

            } else {
                // == 10 harga terbaru ==
                fputcsv($out, [
                    'No','SKU','Nama','Unit',
                    'Harga Konsumen','Harga Reseller','Harga Grosir (4-6)',
                    'Harga Grosir (7-10)','Harga Distributor','Harga Marketplace','Harga Bottom',
                    'Dibuat'
                ]);

                $no = 1;

                Node::query()
                    ->where('type', 'price_item')
                    ->with('priceItem')
                    ->whereNull('deleted_at')
                    ->where('created_at', '>=', Carbon::now()->subDays(7))
                    ->with('parent', 'priceList')
                    ->orderByDesc('updated_at')
                    ->take(100)
                    ->chunk(200, function ($rows) use ($out, &$no) {
                        foreach ($rows as $n) {
                            $pi = $n->priceItem;
                            fputcsv($out, [
                                $no++, 
                                $pi->sku ?? null,
                                $pi->label ?? $n->name,
                                $pi->unit ?? 'pcs',
                                (float) ($pi->price_konsumen ?? 0),
                                (float) ($pi->price_reseller ?? 0),
                                (float) ($pi->price_grosir_satu ?? 0),
                                (float) ($pi->price_grosir_dua ?? 0),
                                (float) ($pi->price_distributor ?? 0),
                                (float) ($pi->price_marketplace ?? 0),
                                (float) ($pi->price_bottom ?? 0),
                                optional($n->created_at)->toDateTimeString(),
                            ]);
                        }
                    });
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
