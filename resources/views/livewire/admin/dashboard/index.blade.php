<?php

use Livewire\Volt\Component;
use App\Models\Node;
use App\Models\Diskon;
use App\Models\Karyawan;
use Illuminate\Support\Carbon;
use App\Models\File as FileEntry;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

new class extends Component {
    public $karyawan;
    public string $search = '';
    public ?string $slug = null;
    public $brandTab = null;
    public $brands = [];
    public $latestItems = [];
    public $latestHarga = [];
    public array $brandNewCounts = [];

    public $diskonTab = null;
    public $diskons = [];
    public $diskonItems = [];
    public array $diskonNewCounts = [];
    public $discountedItems;
    public int $totalItems = 0;
    public int $discountedCount = 0;
    public int $activeDiskonCount = 0;
    public $activeDiskon;
    public array $editBrosur = [];
    public array $brosur = [];
    public bool $has_brosur = false;

    public function updatedBrandTab($id)
    {
        $this->brandTab = $id;
        $this->loadLatestItems();
    }
    public function updatedDiskonTab($id)
    {
        $this->diskonTab = $id;
        $this->loadDiskonItems();
    }
    public function loadLatestHarga()
    {
        $nodes = Node::query()
            ->where('type', 'price_item')
            ->whereNull('deleted_at')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->with('parent', 'priceList')
            ->orderByDesc('created_at')
            ->take(100)
            ->get();

        $processed = $nodes->map(function ($n) {
            $parents = [];
            $current = $n;
            while ($current && $current->parent) {
                $parents[] = $current->parent->id;
                $current = $current->parent;
            }

            return [
                'created_at'        => optional($n->created_at)->toDateTimeString(),
                'id'                => $n->id,
                'sku'               => $n->priceItem->sku ?? null,
                'label'             => $n->priceItem->label ?? $n->name,
                'slug'              => $n->slug,
                'name'              => $n->name,
                'price_konsumen'    => $n->priceItem->price_konsumen ?? 0,
                'price_distributor' => $n->priceItem->price_distributor ?? 0,
                'price_reseller'    => $n->priceItem->price_reseller ?? 0,
                'promo_konsumen'    => $n->priceItem->promo_konsumen ?? 0,
                'promo_distributor' => $n->priceItem->promo_distributor ?? 0,
                'promo_reseller'    => $n->priceItem->promo_reseller ?? 0,
                'diskon_konsumen'   => $n->priceItem->diskon_konsumen ?? 0,
                'diskon_distributor'=> $n->priceItem->diskon_distributor ?? 0,
                'diskon_reseller'   => $n->priceItem->diskon_reseller ?? 0,
                'keterangan'        => $n->priceItem->keterangan ?? null,
                'pemasangan'        => $n->priceItem->pemasangan ?? 0,
                'unit'              => $n->priceItem->unit ?? null,
                'parents_names'     => [
                    $n->parent->name ?? null,
                    $n->parent->parent->name ?? null,
                    $n->parent->parent->parent->name ?? null,
                ],
                'parents_slugs'     => [
                    $n->parent->slug ?? null,
                    $n->parent->parent->slug ?? null,
                    $n->parent->parent->parent->slug ?? null,
                ],
                'parent_ids'        => $parents,
                '1'                 => $n->parent->name ?? null,
                '2'                 => $n->parent->parent->name ?? null,
                '3'                 => $n->parent->parent->parent->name ?? null,
                '4'                 => $n->parent->parent->parent->parent->name ?? null,
                '5'                 => $n->parent->parent->parent->parent->parent->name ?? null,
                '6'                 => $n->parent->parent->parent->parent->parent->parent->name ?? null,
                '7'                 => $n->parent->parent->parent->parent->parent->parent->parent->name ?? null,
                '8'                 => $n->parent->parent->parent->parent->parent->parent->parent->parent->name ?? null,
                '9'                 => $n->parent->parent->parent->parent->parent->parent->parent->parent->parent->name ?? null,
                '10'                => $n->parent->parent->parent->parent->parent->parent->parent->parent->parent->parent->name ?? null,
                '11'                => $n->parent->slug ?? null,
                '12'                => $n->parent->parent->slug ?? null,
                '13'                => $n->parent->parent->parent->slug ?? null,
                '14'                => $n->parent->parent->parent->parent->slug ?? null,
                '15'                => $n->parent->parent->parent->parent->parent->slug ?? null,
                '16'                => $n->parent->parent->parent->parent->parent->parent->slug ?? null,
                '17'                => $n->parent->parent->parent->parent->parent->parent->parent->slug ?? null,
                '18'                => $n->parent->parent->parent->parent->parent->parent->parent->parent->slug ?? null,
                '19'                => $n->parent->parent->parent->parent->parent->parent->parent->parent->parent->slug ?? null,
                '20'                => $n->parent->parent->parent->parent->parent->parent->parent->parent->parent->parent->slug ?? null,
            ];
        });
        $counts = [];
        foreach ($processed as $item) {
            $uniqueParents = array_unique($item['parent_ids'] ?? []);
            foreach ($uniqueParents as $pid) {
                if ($pid === null) continue;
                if (! isset($counts[$pid])) $counts[$pid] = 0;
                $counts[$pid]++;
            }
        }

        $this->brandNewCounts = $counts;
        $this->latestHarga = $processed->values();
    }
    public function loadLatestItems()
    {
        $nodes = Node::query()
            ->where('type', 'price_item')
            ->whereNull('deleted_at')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->with('parent', 'priceList')
            ->orderByDesc('created_at')
            ->take(100)
            ->get();

        $processed = $nodes->map(function ($n) {
            $parents = [];
            $current = $n;
            while ($current && $current->parent) {
                $parents[] = $current->parent->id;
                $current = $current->parent;
            }

            return [
                'created_at'        => optional($n->created_at)->toDateTimeString(),
                'id'                => $n->id,
                'sku'               => $n->priceItem->sku ?? null,
                'label'             => $n->priceItem->label ?? $n->name,
                'slug'              => $n->slug,
                'name'              => $n->name,
                'price_konsumen'    => $n->priceItem->price_konsumen ?? 0,
                'price_distributor' => $n->priceItem->price_distributor ?? 0,
                'price_reseller'    => $n->priceItem->price_reseller ?? 0,
                'promo_konsumen'    => $n->priceItem->promo_konsumen ?? 0,
                'promo_distributor' => $n->priceItem->promo_distributor ?? 0,
                'promo_reseller'    => $n->priceItem->promo_reseller ?? 0,
                'diskon_konsumen'   => $n->priceItem->diskon_konsumen ?? 0,
                'diskon_distributor'=> $n->priceItem->diskon_distributor ?? 0,
                'diskon_reseller'   => $n->priceItem->diskon_reseller ?? 0,
                'keterangan'        => $n->priceItem->keterangan ?? null,
                'pemasangan'        => $n->priceItem->pemasangan ?? 0,
                'unit'              => $n->priceItem->unit ?? null,
                'parents_names'     => [
                    $n->parent->name ?? null,
                    $n->parent->parent->name ?? null,
                    $n->parent->parent->parent->name ?? null,
                ],
                'parents_slugs'     => [
                    $n->parent->slug ?? null,
                    $n->parent->parent->slug ?? null,
                    $n->parent->parent->parent->slug ?? null,
                ],
                'parent_ids'        => $parents,
                '1'                 => $n->parent->name ?? null,
                '2'                 => $n->parent->parent->name ?? null,
                '3'                 => $n->parent->parent->parent->name ?? null,
                '4'                 => $n->parent->parent->parent->parent->name ?? null,
                '5'                 => $n->parent->parent->parent->parent->parent->name ?? null,
                '6'                 => $n->parent->parent->parent->parent->parent->parent->name ?? null,
                '7'                 => $n->parent->parent->parent->parent->parent->parent->parent->name ?? null,
                '8'                 => $n->parent->parent->parent->parent->parent->parent->parent->parent->name ?? null,
                '9'                 => $n->parent->parent->parent->parent->parent->parent->parent->parent->parent->name ?? null,
                '10'                => $n->parent->parent->parent->parent->parent->parent->parent->parent->parent->parent->name ?? null,
                '11'                => $n->parent->slug ?? null,
                '12'                => $n->parent->parent->slug ?? null,
                '13'                => $n->parent->parent->parent->slug ?? null,
                '14'                => $n->parent->parent->parent->parent->slug ?? null,
                '15'                => $n->parent->parent->parent->parent->parent->slug ?? null,
                '16'                => $n->parent->parent->parent->parent->parent->parent->slug ?? null,
                '17'                => $n->parent->parent->parent->parent->parent->parent->parent->slug ?? null,
                '18'                => $n->parent->parent->parent->parent->parent->parent->parent->parent->slug ?? null,
                '19'                => $n->parent->parent->parent->parent->parent->parent->parent->parent->parent->slug ?? null,
                '20'                => $n->parent->parent->parent->parent->parent->parent->parent->parent->parent->parent->slug ?? null,
            ];
        });
        $counts = [];
        foreach ($processed as $item) {
            $uniqueParents = array_unique($item['parent_ids'] ?? []);
            foreach ($uniqueParents as $pid) {
                if ($pid === null) continue;
                if (! isset($counts[$pid])) $counts[$pid] = 0;
                $counts[$pid]++;
            }
        }

        $this->brandNewCounts = $counts;
        $this->latestItems = $processed
            ->filter(function ($it) {
                if (empty($this->brandTab)) return true;
                return in_array((string)$this->brandTab, array_map('strval', $it['parent_ids'] ?? []), true)
                    || in_array((int)$this->brandTab, $it['parent_ids'] ?? [], true);
            })
            ->values();
    }
    public function loadDiskonItems()
    {
        $nodes = Node::query()
            ->where('type', 'price_item')
            ->whereNull('deleted_at')
            ->whereHas('priceItem', function ($q) {
                $q->where(function ($w) {
                    $w->where('diskon_konsumen', '>', 0)
                      ->orWhere('diskon_reseller', '>', 0)
                      ->orWhere('diskon_grosir_satu', '>', 0)
                      ->orWhere('diskon_grosir_dua', '>', 0)
                      ->orWhere('diskon_distributor', '>', 0)
                      ->orWhere('diskon_marketplace', '>', 0);
                });
            })
            ->with('priceItem','parent','priceList')
            ->orderByDesc('updated_at')
            ->get();
        
        $this->discountedCount = $nodes->count();

        $processed = $nodes->map(function ($n) {
            $parents = [];
            $current = $n;
            while ($current && $current->parent) {
                $parents[] = $current->parent->id;
                $current = $current->parent;
            }
            return [
                'created_at'        => optional($n->created_at)->toDateTimeString(),
                'id'                => $n->id,
                'sku'               => $n->priceItem->sku ?? null,
                'label'             => $n->priceItem->label ?? $n->name,
                'slug'              => $n->slug,
                'name'              => $n->name,
                'price_konsumen'    => $n->priceItem->price_konsumen ?? 0,
                'price_distributor' => $n->priceItem->price_distributor ?? 0,
                'price_reseller'    => $n->priceItem->price_reseller ?? 0,
                'price_grosir_satu' => $n->priceItem->price_grosir_satu ?? 0,
                'price_grosir_dua'  => $n->priceItem->price_grosir_dua ?? 0,
                'price_marketplace' => $n->priceItem->price_marketplace ?? 0,
                'price_bottom'      => $n->priceItem->price_bottom ?? 0,
                'diskon_konsumen'   => $n->priceItem->diskon_konsumen ?? 0,
                'diskon_konsumen_enabled'   => $n->priceItem->diskon_konsumen_enabled ?? 0,
                'diskon_konsumen_id'   => $n->priceItem->diskon_konsumen_id ?? 0,
                'diskon_distributor'=> $n->priceItem->diskon_distributor ?? 0,
                'diskon_distributor_enabled'=> $n->priceItem->diskon_distributor_enabled ?? 0,
                'diskon_distributor_id'=> $n->priceItem->diskon_distributor_id ?? 0,
                'diskon_reseller'   => $n->priceItem->diskon_reseller ?? 0,
                'diskon_reseller_enabled'   => $n->priceItem->diskon_reseller_enabled ?? 0,
                'diskon_reseller_id'   => $n->priceItem->diskon_reseller_id ?? 0,
                'diskon_grosir_satu'=> $n->priceItem->diskon_grosir_satu ?? 0,
                'diskon_grosir_satu_enabled'=> $n->priceItem->diskon_grosir_satu_enabled ?? 0,
                'diskon_grosir_satu_id'=> $n->priceItem->diskon_grosir_satu_id ?? 0,
                'diskon_grosir_dua' => $n->priceItem->diskon_grosir_dua ?? 0,
                'diskon_grosir_dua_enabled' => $n->priceItem->diskon_grosir_dua_enabled ?? 0,
                'diskon_grosir_dua_id' => $n->priceItem->diskon_grosir_dua_id ?? 0,
                'diskon_marketplace'=> $n->priceItem->diskon_marketplace ?? 0,
                'diskon_marketplace_enabled'=> $n->priceItem->diskon_marketplace_enabled ?? 0,
                'diskon_marketplace_id'=> $n->priceItem->diskon_marketplace_id ?? 0,
                'diskon_bottom'     => $n->priceItem->diskon_bottom ?? 0,
                'keterangan'        => $n->priceItem->keterangan ?? null,
                'pemasangan'        => $n->priceItem->pemasangan ?? 0,
                'unit'              => $n->priceItem->unit ?? null,
                'parents_names'     => [
                    $n->parent->name ?? null,
                    $n->parent->parent->name ?? null,
                    $n->parent->parent->parent->name ?? null,
                ],
                'parents_slugs'     => [
                    $n->parent->slug ?? null,
                    $n->parent->parent->slug ?? null,
                    $n->parent->parent->parent->slug ?? null,
                ],
                'parent_ids'        => $parents,
                '1'                 => $n->parent->name ?? null,
                '2'                 => $n->parent->parent->name ?? null,
                '3'                 => $n->parent->parent->parent->name ?? null,
                '4'                 => $n->parent->parent->parent->parent->name ?? null,
                '5'                 => $n->parent->parent->parent->parent->parent->name ?? null,
                '6'                 => $n->parent->parent->parent->parent->parent->parent->name ?? null,
                '7'                 => $n->parent->parent->parent->parent->parent->parent->parent->name ?? null,
                '8'                 => $n->parent->parent->parent->parent->parent->parent->parent->parent->name ?? null,
                '9'                 => $n->parent->parent->parent->parent->parent->parent->parent->parent->parent->name ?? null,
                '10'                => $n->parent->parent->parent->parent->parent->parent->parent->parent->parent->parent->name ?? null,
                '11'                => $n->parent->slug ?? null,
                '12'                => $n->parent->parent->slug ?? null,
                '13'                => $n->parent->parent->parent->slug ?? null,
                '14'                => $n->parent->parent->parent->parent->slug ?? null,
                '15'                => $n->parent->parent->parent->parent->parent->slug ?? null,
                '16'                => $n->parent->parent->parent->parent->parent->parent->slug ?? null,
                '17'                => $n->parent->parent->parent->parent->parent->parent->parent->slug ?? null,
                '18'                => $n->parent->parent->parent->parent->parent->parent->parent->parent->slug ?? null,
                '19'                => $n->parent->parent->parent->parent->parent->parent->parent->parent->parent->slug ?? null,
                '20'                => $n->parent->parent->parent->parent->parent->parent->parent->parent->parent->parent->slug ?? null,
            ];
        });

        // hitung counts berdasarkan diskon_*_id (ganti blok lama)
        $counts = [];

        // gunakan each() agar aman walau processed empty
        $processed->each(function ($item) use (&$counts) {
            // ambil semua kolom diskon_id yang relevan (sesuaikan bila ada/kurang)
            $ids = [
                $item['diskon_konsumen_id'] ?? null,
                $item['diskon_reseller_id'] ?? null,
                $item['diskon_grosir_satu_id'] ?? null,
                $item['diskon_grosir_dua_id'] ?? null,
                $item['diskon_marketplace_id'] ?? null,
                $item['diskon_distributor_id'] ?? null,
            ];

            // bersihkan nilai falsy (null, '', 0)
            $ids = array_filter($ids, function ($v) {
                return !is_null($v) && (string)$v !== '' && (int)$v !== 0;
            });

            if (empty($ids)) return;

            // pastikan unik per item supaya tidak dihitung ganda
            $unique = array_unique($ids);

            foreach ($unique as $did) {
                $key = (string) $did;
                if (! isset($counts[$key])) $counts[$key] = 0;
                $counts[$key]++;
            }
        });

        $this->diskonNewCounts = $counts;

        // filter diskonItems berdasarkan diskonTab (diskonTab adalah id diskon)
        $this->diskonItems = $processed
            ->filter(function ($it) {
                if (empty($this->diskonTab)) return true;

                $diskonTab = (string) $this->diskonTab;

                $ids = [
                    $it['diskon_konsumen_id'] ?? null,
                    $it['diskon_reseller_id'] ?? null,
                    $it['diskon_grosir_satu_id'] ?? null,
                    $it['diskon_grosir_dua_id'] ?? null,
                    $it['diskon_marketplace_id'] ?? null,
                    $it['diskon_distributor_id'] ?? null,
                ];

                $ids = array_filter($ids, function ($v) {
                    return !is_null($v) && (string)$v !== '' && (int)$v !== 0;
                });

                $ids = array_map('strval', $ids);

                return in_array($diskonTab, $ids, true);
            })
            ->values();
    }
    protected function loadExisting(): void
    {
        // 1️⃣ Ambil semua data brosur dari tabel `files`
        $brosurFiles = FileEntry::query()
            ->whereNotNull('url') // pastikan sudah punya URL GCS
            ->orderByDesc('id')   // paling baru dulu
            ->get(['id', 'node_id', 'name', 'url', 'mime', 'size_bytes', 'created_at']);

        // 2️⃣ Ubah menjadi array item brosur
        $items = $brosurFiles->map(function ($file) {
            return [
                'id'          => $file->id,
                'name'        => $file->name,
                'url'         => $file->url, // URL langsung ke GCS
                'mime'        => $file->mime,
                'size'        => $file->size_bytes,
                'source_id'   => $file->node_id,
                'created_at'  => $file->created_at,
            ];
        });

        // 3️⃣ Deduplikasi: jika name + size sama → ambil satu (yang paling baru, karena orderByDesc)
        $unique = $items
            ->unique(function ($item) {
                $name = trim(strtolower($item['name'] ?? ''));
                $size = $item['size'] ?? 0;
                return "{$name}|{$size}";
            })
            ->values();

        // 4️⃣ Simpan hasil akhir & flag
        $this->brosur     = $unique->all();
        $this->has_brosur = $unique->isNotEmpty();
    }
    public function mount()
    {
        $this->karyawan = Karyawan::find(session('karyawan.id'));
        $this->brands = Node::where('parent_id', null)
            ->where('is_hidden', 0)
            ->get()
            ->map(function ($n) {
                return [
                    'id'        => $n->id,
                    'parent_id' => $n->parent_id,
                    'type'      => $n->type,
                    'name'      => $n->name,
                    'code'      => $n->code,
                ];
            });
        if (empty($this->brandTab) && $this->brands->isNotEmpty()) {
            $this->brandTab = (string) $this->brands->first()['id'];
        }
        $this->diskons = Diskon::get()
            ->where('is_hidden', 0)
            ->map(function ($n) {
                return [
                    'id'             => $n->id,
                    'name'           => $n->name,
                    'jenis'          => $n->jenis,
                    'nilai'          => $n->nilai,
                    'tanggal_awal'   => $n->tanggal_awal,
                    'tanggal_akhir'  => $n->tanggal_akhir,
                    'is_hidden'      => (bool) ($n->is_hidden ?? false),
                ];
            });
        $this->loadLatestItems();
        $this->loadDiskonItems();
        $this->loadExisting();
    }

    public function with()
    {
        $this->totalItems = Node::where('type', 'price_item')->count();
        $now = now();
        $activeDiskon = Diskon::aktif()->get();

        $this->activeDiskon = $activeDiskon;
        $this->activeDiskonCount = $activeDiskon->count();

        return [
            'stats' => [
                'totalItems'        => $this->totalItems,
                'discountedCount'   => $this->discountedCount,
                'activeDiskonCount' => $this->activeDiskonCount,
            ],
            'activeDiskon'    => $this->activeDiskon,
            'discountedItems' => $this->discountedItems,
            'karyawan'        => $this->karyawan,
            'brandNewCounts'  => $this->brandNewCounts,
            'latestItems'     => $this->latestItems,
            'diskonNewCounts' => $this->diskonNewCounts,
            'diskonItems'     => $this->diskonItems,
            'has_brosur'      => $this->has_brosur,
            'brosur'          => $this->brosur,
            'data'            => $this->latestHarga,
        ];
    }
}; ?>

<div>
    <x-header title="Dashboard" separator progress-indicator size="text-3xl"></x-header>

    {{-- === CARDS === --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
        @if ($karyawan->jabatan->level <= 3)
        <div class="rounded-xl bg-slate-800 p-5 px-7 shadow-sm flex items-center">
            <div class="flex items-center gap-7">
                <div class="w-15 h-15 rounded-lg flex items-center justify-center shrink-0">
                    <x-heroicon-s-archive-box class="w-15 h-15 text-blue-400" />
                </div>
                <div class="min-w-0">
                    <div class="text-slate-500 text-sm">Total Produk</div>
                    <div class="mt-2 text-2xl font-extrabold">{{ number_format($stats['totalItems'] ?? 0) }}</div>
                </div>
            </div>
        </div>
        @endif

        <div class="rounded-xl bg-slate-800 p-5 px-7 shadow-sm flex items-center">
            <div class="flex items-center gap-7">
                <div class="w-15 h-15 rounded-lg flex items-center justify-center shrink-0">
                    <x-heroicon-m-percent-badge class="w-15 h-15 text-emerald-600" />
                </div>
                <div class="min-w-0">
                    <div class="text-slate-500 text-sm">Produk Diskon</div>
                    <div class="mt-2 text-2xl font-extrabold text-emerald-600">{{ number_format($stats['discountedCount'] ?? 0) }}</div>
                </div>
            </div>
        </div>
        <a href="/admin/diskon" class="block">
            <div class="rounded-xl bg-slate-800 p-5 px-7 shadow-sm flex items-center">
                <div class="flex items-center gap-7">
                    <div class="w-15 h-15 rounded-lg flex items-center justify-center shrink-0">
                        <x-heroicon-m-receipt-percent class="w-15 h-15 text-yellow-400" />
                    </div>
                    <div class="min-w-0">
                        <div class="text-slate-500 text-sm">Diskon Aktif</div>
                        <div class="mt-2 text-2xl font-extrabold text-yellow-600">{{ number_format($stats['activeDiskonCount'] ?? 0) }}</div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- === HARGA TERBARU === --}}
    <div class="mt-8 rounded-xl border border-slate-600 overflow-hidden shadow-sm">
        <div class="flex items-center justify-between px-4 py-3 bg-orange-400 text-black">
            <div class="font-semibold">Harga Terbaru dalam 7 Hari Terakhir</div>
            <a href="{{ url('/search') }}" wire:navigate class="text-sm text-black hover:underline">Lihat semua</a>
        </div>
        <div class="py-3">
            <x-tabs wire:model.live="brandTab">
                <x-tab name="Semua" class="!px-0">
                    <x-slot:label> 
                        Semua 
                    </x-slot:label>
                    <div class="items-start gap-3 md:gap-6">
                        <div class="overflow-x-auto px-2">
                            <table class="min-w-full text-xs md:text-sm">
                                <thead class="bg-slate-50 text-slate-600">
                                    <tr>
                                        <th class="px-4 py-3 text-left font-semibold whitespace-nowrap">SKU</th>
                                        <th class="px-4 py-3 text-left font-semibold whitespace-nowrap">Nama</th>
                                        <th class="px-4 py-3 text-left font-semibold whitespace-nowrap">Unit</th>
                                        <th class="px-4 py-3 text-left font-semibold whitespace-nowrap">End User</th>
                                        <th class="px-4 py-3 text-left font-semibold whitespace-nowrap">Reseller</th>
                                        <th class="px-4 py-3 text-left font-semibold whitespace-nowrap">Distributor</th>
                                        <th class="px-4 py-3 text-right font-semibold whitespace-nowrap">Dibuat</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @forelse ($data as $row)
                                        @php
                                            $segments = collect([
                                                $row['20'] ?? null,
                                                $row['19'] ?? null,
                                                $row['18'] ?? null,
                                                $row['17'] ?? null,
                                                $row['16'] ?? null,
                                                $row['15'] ?? null,
                                                $row['14'] ?? null,
                                                $row['13'] ?? null,
                                                $row['12'] ?? null,
                                                $row['11'] ?? null,
                                            ])
                                            ->filter(fn($v) => !is_null($v) && $v !== '')
                                            ->map(fn($v) => is_string($v) ? trim($v) : (string) $v);

                                            $href = $segments->isNotEmpty()
                                                ? url('/admin/' . $segments->implode('/'))
                                                : null;
                                        @endphp
                                        <tr class="hover:bg-slate-50 hover:text-black"
                                            @if($href) style="cursor:pointer" x-data @click="window.location.href='{{ $href }}'" @endif>
                                            <td class="whitespace-nowrap px-4 py-3">
                                                {{ $row['sku'] ?? '—' }}
                                            </td>

                                            @php
                                                $last = 0;
                                                for ($i = 10; $i >= 1; $i--) {
                                                    $v = $row[(string)$i] ?? null;
                                                    if (!is_null($v) && trim((string)$v) !== '') { $last = $i; break; }
                                                }
                                                $idx1 = $last - 1;
                                                $idx2 = $last - 2;
                                                $name1 = $idx1 >= 1 ? trim((string)($row[(string)$idx1] ?? '')) : '';
                                                $name2 = $idx2 >= 1 ? trim((string)($row[(string)$idx2] ?? '')) : '';
                                                $slug1 = $last >= 1 ? trim((string)($row[(string)($last + 10)] ?? '')) : '';
                                                $nameLast = $last >= 1 ? trim((string)($row[(string)$last] ?? '')) : '';
                                                if ($slug1 === '' && $nameLast !== '') {
                                                    $slug1 = Str::slug($nameLast, '-', 'id');
                                                }
                                                $slug1 = strtolower($slug1);
                                            @endphp

                                            <td class="px-4 py-3">
                                                @if (in_array($slug1, ['speedometer', 'gearsecond'], true))
                                                    @if ($last >= 2 && ($name1 !== '' || $name2 !== ''))
                                                        <div class="text-xs text-orange-400 italic">
                                                            {{ $name1 !== '' ? ucwords(strtolower($name1)) : '' }}
                                                            {{ $name2 !== '' ? ' '.ucwords(strtolower($name2)) : '' }}
                                                        </div>
                                                    @endif
                                                @endif
                                                <div class="font-semibold">{{ $row['name'] }}</div>
                                                @php
                                                    $val = $row['pemasangan'] ?? null;
                                                    $label = match((string)($val === null ? '' : $val)) {
                                                        '1' => 'Free Pemasangan . ',
                                                        '2' => 'Tanpa Pemasangan . ',
                                                        default => null,
                                                    };
                                                @endphp
                                                <div class="text-xs text-slate-500">
                                                    @if($label) {{ $label }} @endif
                                                    {{ $row['keterangan'] ?: '' }}
                                                </div>
                                            </td>

                                            <td class="whitespace-nowrap px-4 py-3">
                                                {{ $row['unit'] }}
                                            </td>

                                            @php
                                                $fmt = fn($n) => 'Rp. '.number_format((float) $n, 0, ',', '.');
                                                $tdSatuHarga = function ($price, $promo, $diskon) use ($fmt) {
                                                    $price  = (float) ($price  ?? 0);
                                                    $promo  = (float) ($promo  ?? 0);
                                                    $diskon = (float) ($diskon ?? 0);
                                                    if ($diskon > 0) { 
                                                        $val = $diskon; $cls = 'text-yellow-500';
                                                    } elseif ($promo > 0) {
                                                        $val = $promo;  $cls = 'text-red-500';
                                                    } else { 
                                                        $val = $price;  $cls = '';
                                                    }
                                                    return '<td class="whitespace-nowrap px-4 py-3 text-left">
                                                                <div class="font-semibold '.$cls.'">'.$fmt($val).'</div>
                                                            </td>';
                                                };
                                            @endphp

                                            {!! $tdSatuHarga($row['price_konsumen'] ?? 0,    $row['promo_konsumen'] ?? 0,    $row['diskon_konsumen'] ?? 0) !!}
                                            {!! $tdSatuHarga($row['price_reseller'] ?? 0,    $row['promo_reseller'] ?? 0,    $row['diskon_reseller'] ?? 0) !!}
                                            {!! $tdSatuHarga($row['price_distributor'] ?? 0, $row['promo_distributor'] ?? 0, $row['diskon_distributor'] ?? 0) !!}

                                            <td class="px-4 py-3 text-right text-slate-500 whitespace-nowrap">
                                                {{ \Illuminate\Support\Str::of($row['created_at'])->replace(' ', ' · ') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-4 py-6 text-center text-slate-500">
                                                Belum ada data.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </x-tab>
                @foreach ($brands as $brand)
                    <x-tab name="{{ $brand['id'] }}" class="!px-0">
                        <x-slot:label>  
                            {{ $brand['name'] }}
                            @if( ($brandNewCounts[$brand['id']] ?? 0) > 0 )
                            <x-badge :value="$brandNewCounts[$brand['id']] ?? 0" class="badge-primary badge-sm ml-1" />
                            @endif
                        </x-slot:label>
                        @if($brandTab == $brand['id'] )
                            <div class="items-start gap-3 md:gap-6">
                                <div class="overflow-x-auto px-2">
                                    <table class="min-w-full text-xs md:text-sm">
                                        <thead class="bg-slate-50 text-slate-600">
                                            <tr>
                                                <th class="px-4 py-3 text-left font-semibold whitespace-nowrap">SKU</th>
                                                <th class="px-4 py-3 text-left font-semibold whitespace-nowrap">Nama</th>
                                                <th class="px-4 py-3 text-left font-semibold whitespace-nowrap">Unit</th>
                                                <th class="px-4 py-3 text-left font-semibold whitespace-nowrap">End User</th>
                                                <th class="px-4 py-3 text-left font-semibold whitespace-nowrap">Reseller</th>
                                                <th class="px-4 py-3 text-left font-semibold whitespace-nowrap">Distributor</th>
                                                <th class="px-4 py-3 text-right font-semibold whitespace-nowrap">Dibuat</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y">
                                            @forelse ($latestItems as $row)
                                                @php
                                                    $segments = collect([
                                                        $row['20'] ?? null,
                                                        $row['19'] ?? null,
                                                        $row['18'] ?? null,
                                                        $row['17'] ?? null,
                                                        $row['16'] ?? null,
                                                        $row['15'] ?? null,
                                                        $row['14'] ?? null,
                                                        $row['13'] ?? null,
                                                        $row['12'] ?? null,
                                                        $row['11'] ?? null,
                                                    ])
                                                    ->filter(fn($v) => !is_null($v) && $v !== '')
                                                    ->map(fn($v) => is_string($v) ? trim($v) : (string) $v);

                                                    $href = $segments->isNotEmpty()
                                                        ? url('/admin/' . $segments->implode('/'))
                                                        : null;
                                                @endphp
                                                <tr class="hover:bg-slate-50 hover:text-black" 
                                                    @if($href) cursor-pointer @endif"
                                                    @if($href) x-data @click="window.location.href='{{ $href }}'" @endif>
                                                    <td class="whitespace-nowrap px-4 py-3">
                                                        {{ $row['sku'] ?? '—' }}
                                                    </td>
                                                    @php
                                                        $last = 0;
                                                        for ($i = 10; $i >= 1; $i--) {
                                                            $v = $row[(string)$i] ?? null;
                                                            if (!is_null($v) && trim((string)$v) !== '') { $last = $i; break; }
                                                        }
                                                        $idx1 = $last - 1; // contoh: last=8 -> 7
                                                        $idx2 = $last - 2; // contoh: last=8 -> 6
                                                        $name1 = $idx1 >= 1 ? trim((string)($row[(string)$idx1] ?? '')) : '';
                                                        $name2 = $idx2 >= 1 ? trim((string)($row[(string)$idx2] ?? '')) : '';
                                                        $slug1 = $last >= 1 ? trim((string)($row[(string)($last + 10)] ?? '')) : '';
                                                        $nameLast = $last >= 1 ? trim((string)($row[(string)$last] ?? '')) : '';
                                                        if ($slug1 === '' && $nameLast !== '') {
                                                            $slug1 = Str::slug($nameLast, '-', 'id');
                                                        }
                                                        $slug1 = strtolower($slug1);
                                                    @endphp

                                                    <td class="px-4 py-3">
                                                        @if (in_array($slug1, ['speedometer', 'gearsecond'], true))
                                                            @if ($last >= 2 && ($name1 !== '' || $name2 !== ''))
                                                                <div class="text-xs text-orange-400 italic">
                                                                    {{ $name1 !== '' ? ucwords(strtolower($name1)) : '' }}
                                                                    {{ $name2 !== '' ? ' '.ucwords(strtolower($name2)) : '' }}
                                                                </div>
                                                            @endif
                                                        @endif
                                                        <div class="font-semibold">{{ $row['name'] }}</div>
                                                        @php
                                                                $val = $row['pemasangan'] ?? null;
                                                                $label = match((string)($val === null ? '' : $val)) {
                                                                    '1' => 'Free Pemasangan . ',
                                                                    '2' => 'Tanpa Pemasangan . ',
                                                                    default => null,
                                                                };
                                                            @endphp
                                                            <div class="text-xs text-slate-500"> @if($label) {{ $label }} @endif {{ $row['keterangan'] ?: '' }}</div>
                                                    </td>
                                                    <td class="whitespace-nowrap px-4 py-3">
                                                        {{ $row['unit'] }}
                                                    </td>
                                                    @php
                                                        $fmt = fn($n) => 'Rp. '.number_format((float) $n, 0, ',', '.');
                                                        $tdSatuHarga = function ($price, $promo, $diskon) use ($fmt) {
                                                            $price  = (float) ($price  ?? 0);
                                                            $promo  = (float) ($promo  ?? 0);
                                                            $diskon = (float) ($diskon ?? 0);
                                                            if ($diskon > 0) { 
                                                                $val = $diskon; $cls = 'text-yellow-500';
                                                            } elseif ($promo > 0) {
                                                                $val = $promo;  $cls = 'text-red-500';
                                                            } else { 
                                                                $val = $price;  $cls = '';
                                                            }
                                                            return '<td class="whitespace-nowrap px-4 py-3 text-left">
                                                                        <div class="font-semibold '.$cls.'">'.$fmt($val).'</div>
                                                                    </td>';
                                                        };
                                                    @endphp
                                                    {!! $tdSatuHarga($row['price_konsumen'] ?? 0,    $row['promo_konsumen'] ?? 0,    $row['diskon_konsumen'] ?? 0) !!}
                                                    {!! $tdSatuHarga($row['price_reseller'] ?? 0,    $row['promo_reseller'] ?? 0,    $row['diskon_reseller'] ?? 0) !!}
                                                    {!! $tdSatuHarga($row['price_distributor'] ?? 0, $row['promo_distributor'] ?? 0, $row['diskon_distributor'] ?? 0) !!}
                                                    <td class="px-4 py-3 text-right text-slate-500 whitespace-nowrap">{{ \Illuminate\Support\Str::of($row['created_at'])->replace(' ', ' · ') }}</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="7" class="px-4 py-6 text-center text-slate-500">Belum ada data.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </x-tab>
                @endforeach
            </x-tabs>
        </div>
    </div>

    {{-- === PRODUK SEDANG DISKON === --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="col-span-2 mt-8 rounded-xl border border-slate-600 overflow-hidden shadow-sm">
            <div class="flex items-center justify-between px-4 py-3 bg-orange-400 text-black">
                <div class="font-semibold">Produk yang Sedang Diskon</div>
            </div>
            <div class="py-3 px-3">
                <x-tabs wire:model.live="diskonTab">
                    @foreach ($diskons as $diskon)
                        <x-tab name="{{ $diskon['id'] }}" class="!px-0">
                            <x-slot:label>  
                                {{ $diskon['name'] }}
                            </x-slot:label>
                            <div class="items-start gap-3 md:gap-6">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-xs md:text-sm">
                                        <thead class="bg-slate-50 text-slate-600">
                                            <tr>
                                                <th class="px-4 py-3 text-left font-semibold">SKU</th>
                                                <th class="px-4 py-3 text-left font-semibold">Nama</th>
                                                <th class="px-4 py-3 text-left font-semibold">End User</th>
                                                <th class="px-4 py-3 text-left font-semibold">Reseller</th>
                                                <th class="px-4 py-3 text-left font-semibold">Distributor</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y">
                                            @foreach ($diskonItems as $row)
                                                @php
                                                    $segments = collect([
                                                        $row['20'] ?? null,
                                                        $row['19'] ?? null,
                                                        $row['18'] ?? null,
                                                        $row['17'] ?? null,
                                                        $row['16'] ?? null,
                                                        $row['15'] ?? null,
                                                        $row['14'] ?? null,
                                                        $row['13'] ?? null,
                                                        $row['12'] ?? null,
                                                        $row['11'] ?? null,
                                                    ])
                                                    ->filter(fn($v) => !is_null($v) && $v !== '')
                                                    ->map(fn($v) => is_string($v) ? trim($v) : (string) $v);

                                                    $href = $segments->isNotEmpty()
                                                        ? url('/admin/' . $segments->implode('/'))
                                                        : null;
                                                @endphp
                                                <tr class="hover:bg-slate-50 hover:text-black" 
                                                    @if($href) cursor-pointer @endif"
                                                    @if($href) x-data @click="window.location.href='{{ $href }}'" @endif>
                                                    <td class="whitespace-nowrap px-4 py-3">
                                                        {{ $row['sku'] ?? '—' }}
                                                    </td>
                                                    @php
                                                        $last = 0;
                                                        for ($i = 10; $i >= 1; $i--) {
                                                            $v = $row[(string)$i] ?? null;
                                                            if (!is_null($v) && trim((string)$v) !== '') { $last = $i; break; }
                                                        }
                                                        $idx1 = $last - 1; // contoh: last=8 -> 7
                                                        $idx2 = $last - 2; // contoh: last=8 -> 6
                                                        $name1 = $idx1 >= 1 ? trim((string)($row[(string)$idx1] ?? '')) : '';
                                                        $name2 = $idx2 >= 1 ? trim((string)($row[(string)$idx2] ?? '')) : '';
                                                        $slug1 = $last >= 1 ? trim((string)($row[(string)($last + 10)] ?? '')) : '';
                                                        $nameLast = $last >= 1 ? trim((string)($row[(string)$last] ?? '')) : '';
                                                        if ($slug1 === '' && $nameLast !== '') {
                                                            $slug1 = Str::slug($nameLast, '-', 'id');
                                                        }
                                                        $slug1 = strtolower($slug1);
                                                    @endphp

                                                    <td class="px-4 py-3">
                                                        @if (in_array($slug1, ['speedometer', 'gearsecond'], true))
                                                            @if ($last >= 2 && ($name1 !== '' || $name2 !== ''))
                                                                <div class="text-xs text-orange-400 italic">
                                                                    {{ $name1 !== '' ? ucwords(strtolower($name1)) : '' }}
                                                                    {{ $name2 !== '' ? ' '.ucwords(strtolower($name2)) : '' }}
                                                                </div>
                                                            @endif
                                                        @endif
                                                        <div class="font-semibold">{{ $row['name'] }}</div>
                                                        @php
                                                                $val = $row['pemasangan'] ?? null;
                                                                $label = match((string)($val === null ? '' : $val)) {
                                                                    '1' => 'Free Pemasangan . ',
                                                                    '2' => 'Tanpa Pemasangan . ',
                                                                    default => null,
                                                                };
                                                            @endphp
                                                            <div class="text-xs text-slate-500"> @if($label) {{ $label }} @endif {{ $row['keterangan'] ?: '' }}</div>
                                                    </td>
                                                    @php
                                                        $fmt = fn($n) => 'Rp. '.number_format((float) $n, 0, ',', '.');

                                                        // helper sederhana untuk memilih nilai & class berdasarkan diskonTab
                                                        $pickPriceFor = function(array $row, string $priceKey, string $promoKey, string $diskonValueKey, string $diskonIdKey, string $defaultLabel = '') use ($diskonTab, $fmt) {
                                                            $selected = (string) ($diskonTab ?? '');
                                                            $val = (float) ($row[$priceKey] ?? 0);
                                                            $cls = '';
                                                            $label = null;

                                                            // cek apakah diskon type ini terikat ke diskonTab
                                                            if ($selected !== '' && isset($row[$diskonIdKey]) && (string)($row[$diskonIdKey] ?? '') === $selected && (float)($row[$diskonValueKey] ?? 0) > 0) {
                                                                $val = (float) ($row[$diskonValueKey] ?? 0);
                                                                $cls = 'text-yellow-500';
                                                                // label singkat untuk tipe diskon
                                                                $label = $defaultLabel ?: 'Diskon';
                                                            }
                                                            // jika tidak diskon yang match, fallback ke promo jika ada
                                                            elseif ((float) ($row[$promoKey] ?? 0) > 0) {
                                                                $val = (float) ($row[$promoKey] ?? 0);
                                                                $cls = 'text-red-500';
                                                                $label = 'Promo';
                                                            }

                                                            // return array agar blade bisa render lebih rapi
                                                            return [
                                                                'value' => $val,
                                                                'class' => $cls,
                                                                'label' => $label,
                                                                'html'  => '<div class="font-semibold '.$cls.'">'.$fmt($val).'</div>',
                                                            ];
                                                        };
                                                    @endphp

                                                    @php
                                                        // End User column: cek diskon_konsumen_id / diskon_konsumen
                                                        $endUser = $pickPriceFor(
                                                            $row,
                                                            'price_konsumen',
                                                            'promo_konsumen',
                                                            'diskon_konsumen',
                                                            'diskon_konsumen_id',
                                                            'Konsumen'
                                                        );
                                                    @endphp
                                                    <td class="whitespace-nowrap px-4 py-3 text-left">
                                                        {!! $endUser['html'] !!}
                                                    </td>

                                                    @php
                                                        // Reseller column: cek diskon_reseller_id / diskon_reseller
                                                        $reseller = $pickPriceFor(
                                                            $row,
                                                            'price_reseller',
                                                            'promo_reseller',
                                                            'diskon_reseller',
                                                            'diskon_reseller_id',
                                                            'Reseller'
                                                        );
                                                    @endphp
                                                    <td class="whitespace-nowrap px-4 py-3 text-left hidden sm:table-cell">
                                                        {!! $reseller['html'] !!}
                                                    </td>

                                                    @php
                                                        // Distributor column: cek diskon_distributor_id / diskon_distributor
                                                        $distributor = $pickPriceFor(
                                                            $row,
                                                            'price_distributor',
                                                            'promo_distributor',
                                                            'diskon_distributor',
                                                            'diskon_distributor_id',
                                                            'Distributor'
                                                        );
                                                    @endphp
                                                    <td class="whitespace-nowrap px-4 py-3 text-left hidden lg:table-cell">
                                                        {!! $distributor['html'] !!}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </x-tab>
                    @endforeach
                </x-tabs>
            </div>
        </div>
        <div class="col-span-1 mt-8 rounded-xl border border-slate-600 overflow-hidden shadow-sm">
            <div class="flex items-center justify-between px-4 py-3 bg-orange-400 text-black">
                <div class="font-semibold">Diskon yang Berjalan</div>
            </div>
            <div class="p-4">
                <div class="space-y-4 h-72 overflow-y-auto" style="-webkit-overflow-scrolling: touch;">
                    @forelse ($activeDiskon as $d)
                        <div class="border border-slate-600 hover:border-amber-400 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="font-semibold">{{ $d->name }}</div>
                                <span class="text-xs px-2 py-1 rounded-full
                                    {{ $d->jenis === 'persen' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }}">
                                    {{ strtoupper($d->jenis) }}
                                </span>
                            </div>
                            <div class="mt-2 text-2xl font-extrabold">
                                @if($d->jenis === 'persen')
                                    {{ rtrim(rtrim(number_format($d->nilai, 2, ',', '.'), '0'), ',') }}%
                                @else
                                    Rp. {{ number_format($d->nilai, 0, ',', '.') }}
                                @endif
                            </div>
                            <div class="mt-2 text-xs text-slate-500">
                                {{ $d->tanggal_awal ? \Carbon\Carbon::parse($d->tanggal_awal)->translatedFormat('d M Y') : 'Tanpa awal' }}
                                —
                                {{ $d->tanggal_akhir ? \Carbon\Carbon::parse($d->tanggal_akhir)->translatedFormat('d M Y') : 'Tanpa akhir' }}
                            </div>
                        </div>
                    @empty
                        <div class="text-slate-500 text-sm">Belum ada campaign diskon aktif.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- === LIST BROSUR === --}}
    <div class="mt-8 rounded-xl border border-slate-600 overflow-hidden shadow-sm">
        <div class="flex items-center justify-center px-4 py-3 bg-orange-400 text-black">
            <div class="font-semibold">Brosur Terbaru</div>
        </div>
        <div class="ml-2 mr-2 mt-5 mb-3">
            <div x-data="{
                idx: 0,
                next() {
                    const track = this.$refs.track;
                    const items = track.querySelectorAll('.brosur-item');
                    if (!items.length) return;
                    this.idx = Math.min(this.idx + 1, items.length - 1);
                    this.scrollToIdx();
                },
                prev() {
                    this.idx = Math.max(this.idx - 1, 0);
                    this.scrollToIdx();
                },
                scrollToIdx() {
                    const track = this.$refs.track;
                    const first = track.querySelector('.brosur-item');
                    if (!first) return;
                    const gap = 12; // gap-3
                    const w = first.getBoundingClientRect().width + gap;
                    track.scrollTo({ left: this.idx * w, behavior: 'smooth' });
                }
            }" class="relative">

            <!-- Tombol kiri/kanan -->
            <button type="button" class="btn btn-ghost border border-slate-700 hover:btn-primary rounded-full btn-sm absolute -left-2 top-1/2 z-10"
                    @click="prev()"><</button>
            <button type="button" class="btn btn-ghost border border-slate-700 hover:btn-primary rounded-full btn-sm absolute -right-2 top-1/2 z-10"
                    @click="next()">></button>

            <!-- Track -->
            <div class="flex gap-3 overflow-x-auto scroll-smooth snap-x snap-mandatory no-scrollbar" x-ref="track">
                @foreach ($brosur as $b)
                @php
                    $name = $b['name'] ?? '—';
                    $url  = $b['url']  ?? '';
                    $path = $b['path'] ?? '';
                    $mime = $b['mime'] ?? '';

                    $isPdf = Str::of($mime)->contains('pdf') || Str::of($url)->lower()->endsWith('.pdf');
                    $isImg = Str::of($mime)->contains('image')
                            || preg_match('/\.(png|jpe?g|webp|gif|svg)$/i', parse_url($url, PHP_URL_PATH) ?? '');

                    $ext          = pathinfo(parse_url($url ?? '', PHP_URL_PATH) ?? '', PATHINFO_EXTENSION);
                    $downloadName = Str::slug($name) . ($ext ? '.' . $ext : '');
                    $itemId = 'brosur_'.$loop->index;

                    $u = urlencode($url);
                    $t = urlencode($name);
                @endphp

                <div class="brosur-item snap-center shrink-0 w-[80vw] sm:w-[48%] md:w-[32%] lg:w-[24%] xl:w-[19%]">
                <div class="h-full rounded-md border border-slate-600 p-3 hover:border-amber-400 flex flex-col relative">
                    <div class="rounded bg-base-200/60 overflow-hidden">
                        @if ($isPdf)
                            <iframe src="{{ $url }}" class="w-full h-72 md:h-80" loading="lazy" onclick="window.open(@js($url), '_blank', 'noopener')"></iframe>
                        @elseif ($isImg)
                            <img src="{{ $url }}" alt="{{ $name }}" class="w-full h-72 md:h-80 object-contain bg-slate-800" loading="lazy" onclick="window.open(@js($url), '_blank', 'noopener')">
                        @else
                            <div class="w-full h-72 md:h-80 grid place-items-center text-sm text-slate-500">
                                Tidak bisa preview. <br> <span class="text-xs">{{ $mime ?: 'Unknown' }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="mt-3 flex items-start gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="font-medium text-sm line-clamp-2">{{ $name }}</div>
                        </div>
                        
                        <x-dropdown>
                            <x-menu-item title="Download" icon="s-arrow-down-tray" download="{{ $downloadName }}" href="{{ $url }}" /> 
                            <x-menu-item title="Bagikan" icon="m-share" onclick="webShare('{{ $itemId }}')">
                                <button onclick="toggleShare('{{ $itemId }}')"></button>
                            </x-menu-item>
                            <x-menu-item title="Salin Link" icon="m-link" onclick="copyLink('{{ $url }}')" >
                                <button onclick="copyLink('{{ addslashes($url) }}')"></button>
                            </x-menu-item>
                        </x-dropdown>
                    </div>

                    <div id="share-{{ $itemId }}"
                        class="hidden absolute right-3 top-14 z-20 w-56 rounded-md border border-slate-700 bg-base-200 shadow-lg p-2"
                        data-url="{{ $url }}" data-title="{{ $name }}">
                        <button type="button"
                                class="w-full text-left px-2 py-2 rounded hover:bg-base-300 text-sm flex items-center gap-2"
                                onclick="webShare('{{ $itemId }}')">
                            <span aria-hidden="true">📤</span><span>Share…</span>
                        </button>

                        <div id="social-{{ $itemId }}" class="hidden mt-1">
                            <div class="border-t border-slate-700 my-1"></div>
                            <a href="https://wa.me/?text={{ $t }}%20{{ $u }}" target="_blank" rel="noopener"
                            class="block px-2 py-2 rounded hover:bg-base-300 text-sm">WhatsApp</a>
                            <a href="https://t.me/share/url?url={{ $u }}&text={{ $t }}" target="_blank" rel="noopener"
                            class="block px-2 py-2 rounded hover:bg-base-300 text-sm">Telegram</a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $u }}" target="_blank" rel="noopener"
                            class="block px-2 py-2 rounded hover:bg-base-300 text-sm">Facebook</a>
                            <a href="https://twitter.com/intent/tweet?url={{ $u }}&text={{ $t }}" target="_blank" rel="noopener"
                            class="block px-2 py-2 rounded hover:bg-base-300 text-sm">X (Twitter)</a>
                        </div>
                    </div>

                    <div id="toast" class="toast toast-top toast-right hidden">
                        <div class="alert alert-success text-white">
                            <span id="toast-text">Link berhasil disalin</span>
                        </div>
                    </div>
                </div>
                </div>
                @endforeach
            </div>
            </div>
        </div>
    </div>

    <script>
        (function(){
        const openClass = 'block';
        const hiddenClass = 'hidden';
        const open = (el) => { el.classList.remove('hidden'); el.classList.add('block'); };
        const close = (el) => { el.classList.add('hidden'); el.classList.remove('block'); };

        function closeAllShare(exceptId){
            document.querySelectorAll('[id^="share-brosur_"], [id^="share-brosur"]').forEach(el=>{
            if (!exceptId || el.id !== 'share-'+exceptId) {
                el.classList.add(hiddenClass);
                el.classList.remove(openClass);
                const btn = el.previousElementSibling?.querySelector('[aria-haspopup]');
                if (btn) btn.setAttribute('aria-expanded','false');
            }
            });
        }

        window.toggleShare = function(id){
            const pop = document.getElementById('share-'+id);
            if (!pop) return;
            const isHidden = pop.classList.contains(hiddenClass);
            closeAllShare(id);
            if (isHidden) {
            pop.classList.remove(hiddenClass);
            pop.classList.add(openClass);
            const btn = pop.previousElementSibling?.querySelector('[aria-haspopup]');
            if (btn) btn.setAttribute('aria-expanded','true');
            } else {
            pop.classList.add(hiddenClass);
            pop.classList.remove(openClass);
            const btn = pop.previousElementSibling?.querySelector('[aria-haspopup]');
            if (btn) btn.setAttribute('aria-expanded','false');
            }
        };

        window.webShare = async function(id){
            const pop = document.getElementById('share-'+id);
            if (!pop) return;
            const url = pop.dataset.url || location.href;
            const title = pop.dataset.title || document.title;

            try {
            if (navigator.share) {
                await navigator.share({ title, text: title, url });
            } else {
                await navigator.clipboard.writeText(url);
                toast('Link disalin.');
            }
            } catch (e) { /* user cancel / ignore */ }
            closeAllShare();
        };

        window.copyLink = async function(url){
            try {
            await navigator.clipboard.writeText(url);
            toast('Link disalin.');
            } catch (e) { /* ignore */ }
            closeAllShare();
        };

        function toast(msg){
            // jika punya snackbar sendiri, trigger event; fallback alert
            if (window.dispatchEvent) {
            window.dispatchEvent(new CustomEvent('toast', { detail: { text: msg }}));
            } else {
            alert(msg);
            }
        }

        // close saat klik di luar popover
        document.addEventListener('click', function(e){
            const isShareBtn = e.target.closest('[aria-haspopup="true"]');
            const isPopover  = e.target.closest('[id^="share-brosur_"], [id^="share-brosur"]');
            if (!isShareBtn && !isPopover) closeAllShare();
        });

        window.webShare = async function(id){
            const pop = document.getElementById('share-'+id);
            const social = document.getElementById('social-'+id);
            const url = pop?.dataset.url || location.href;
            const title = pop?.dataset.title || document.title;

            // 1) Tampilkan blok sosial lebih dulu
            if (social) open(social);

            // 2) Coba Web Share; kalau tidak tersedia/ditolak, biarkan blok sosial tetap tampil
            try {
            if (navigator.share) {
                await navigator.share({ title, text: title, url });
            }
            } catch (e) {
            // user cancel / ignore → biarkan link sosial tetap terlihat
            }
        };

        const showToast = (msg) => {
            const toast = document.getElementById('toast');
            const text = document.getElementById('toast-text');
            text.textContent = msg;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 2000);
        };

        window.copyLink = async function (url) {
            try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(url);
            } else {
                const ta = document.createElement('textarea');
                ta.value = url;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
            }
            showToast('Link berhasil disalin!');
            } catch (e) {
            showToast('Gagal menyalin link.');
            }
        };

        })();
    </script>

</div>

