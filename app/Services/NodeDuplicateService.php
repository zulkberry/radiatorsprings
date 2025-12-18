<?php

namespace App\Services;

use App\Models\Node;
use App\Models\Icon;
use App\Models\PriceItem;
use App\Models\PriceList;
use App\Models\File; // sesuaikan jika nama model berbeda
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NodeDuplicateService
{
    /**
     * Duplikasi subtree dari $source ke parent $targetParent (opsional),
     * dan (opsional) override nama root hasil duplikasi.
     *
     * @param  Node        $source
     * @param  Node|null   $targetParent   - jika null, root baru jadi top-level (parent_id = null)
     * @param  string|null $newRootName    - jika null, pakai nama source
     * @return Node  root node baru (hasil duplikasi)
     */

    public function duplicateSubtree(Node $source, ?Node $targetParent = null, ?string $newRootName = null): Node
    {
        return DB::transaction(function () use ($source, $targetParent, $newRootName) {

            // Ambil subtree (dengan depth)
            $rows = DB::table('node_paths')
                ->where('ancestor_id', $source->id)
                ->get(['descendant_id', 'depth']);

            if ($rows->isEmpty()) {
                $rows = collect([(object)['descendant_id' => $source->id, 'depth' => 0]]);
            }

            $ids   = $rows->pluck('descendant_id')->all();
            $nodes = Node::whereIn('id', $ids)->get()->keyBy('id');

            // Urutkan root -> daun
            $ordered = $rows->sortBy('depth')->values();

            // Fase non-price_item dulu, lalu price_item
            $phase1 = [];
            $phase2 = [];
            foreach ($ordered as $row) {
                /** @var Node|null $n */
                $n = $nodes->get($row->descendant_id);
                if (!$n) {
                    continue;
                }
                
                if ($n->type === 'price_item') $phase2[] = $row; else $phase1[] = $row;
            }

            $idMap       = [];
            $oldRootId   = $source->id;
            $newRootNode = null;

            $createOrReuse = function ($row) use (
                &$idMap, $nodes, $oldRootId, $targetParent, $newRootName, &$newRootNode
            ) {
                $oldId = $row->descendant_id;
                /** @var Node $old */
                $old = $nodes[$oldId];

                // Tentukan parent baru untuk node yang diproses
                if ($oldId === $oldRootId) {
                    $newParentId = $targetParent?->id;
                } else {
                    $oldParentId = $old->parent_id;
                    $newParentId = $oldParentId ? ($idMap[$oldParentId] ?? null) : null;
                }

                // Tentukan nama yang akan dipakai untuk pencocokan/duplikasi
                $desiredName = ($oldId === $oldRootId && $newRootName)
                    ? $newRootName
                    : $old->name;

                // ====== 1) Coba REUSE jika sudah ada node dengan NAMA SAMA di parent tujuan ======
                $existing = $this->findByParentAndName($newParentId, $desiredName);
                if ($existing) {
                    // Pakai existing tanpa membuat clone
                    $idMap[$oldId] = $existing->id;

                    if ($oldId === $oldRootId) {
                        $newRootNode = $existing;
                    }

                    // Tidak clone relasi/path karena node sudah ada.
                    return;
                }

                // ====== 2) Kalau belum ada → buat CLONE baru ======
                // Nama dipertahankan persis $desiredName (tidak diberi suffix),
                // karena kita hanya create saat yakin belum ada duplikat nama.
                $attrs = [
                    'parent_id'  => $newParentId,
                    'name'       => $desiredName,
                    'type'       => $old->type,
                    'is_hidden'  => $old->is_hidden,
                    'sort_order' => $old->sort_order,
                    'created_by' => $old->created_by,
                ];

                // Slug unik di parent tujuan
                if ($old->type === 'price_item') {
                    $attrs['slug'] = $this->generateSlugForPriceItem($newParentId);
                } else {
                    $baseSlug      = Str::slug($attrs['name']);
                    $attrs['slug'] = $this->generateUniqueSlug($baseSlug, $newParentId);
                }

                /** @var Node $new */
                $new = Node::create($attrs);

                // Map & root
                $idMap[$oldId] = $new->id;
                if ($oldId === $oldRootId) {
                    $newRootNode = $new;
                }

                // Clone relasi (aman bila kosong)
                // $this->cloneIcon($oldId, $new->id);
                $this->clonePriceItem($oldId, $new->id);
                $this->clonePriceList($oldId, $new->id);
                // $this->cloneFiles($oldId, $new->id);

                // Rebuild closure paths
                $this->insertClosurePaths($new->id, $new->parent_id);
            };

            // FASE 1: root/folder/kategori (non-price_item)
            foreach ($phase1 as $row) {
                $createOrReuse($row);
            }

            // FASE 2: price_item
            foreach ($phase2 as $row) {
                $createOrReuse($row);
            }

            return $newRootNode;
        });
    }

    /**
     * Cari node berdasarkan parent_id (boleh null untuk root) dan name.
     * Matching by name saja sesuai kebutuhan "samakan isi by name".
     */
    protected function findByParentAndName(?int $parentId, string $name): ?Node
    {
        return Node::query()
            ->when(is_null($parentId),
                fn($q) => $q->whereNull('parent_id'),
                fn($q) => $q->where('parent_id', $parentId)
            )
            ->where('name', $name)
            ->first();
    }
    
    /**
     * Copy path file (jika ada) ke lokasi baru dan kembalikan path barunya.
     * Disini pakai prefix folder "duplikat/" agar rapi. Silakan sesuaikan.
     */
    protected function copyStorageFile(?string $oldPath): ?string
    {
        if (empty($oldPath)) return null;

        $disk = Storage::disk('public');
        if (!$disk->exists($oldPath)) return null;

        $filename = basename($oldPath);
        $newPath  = 'duplikat/'.date('Y/m/').Str::random(6).'_'.$filename; // struktur folder baru
        // pastikan dir ada (Laravel akan buat otomatis saat copy jika parent ada)
        $disk->makeDirectory(dirname($newPath));
        $disk->copy($oldPath, $newPath);

        return $newPath;
    }

    /**
     * Duplikasi ICON (1:1 per node). Jika ada file, ikut dicopy.
     */
    protected function cloneIcon(int $oldNodeId, int $newNodeId): void
    {
        $old = Icon::query()->where('node_id', $oldNodeId)->first();
        if (!$old) return;

        $newPath = $this->copyStorageFile($old->storage_path);

        Icon::create([
            'node_id'      => $newNodeId,
            'storage_path' => $newPath,
            // tambahkan kolom lain yang diperlukan
        ]);
    }

    /**
     * Duplikasi PriceItem (bisa banyak) + generate SKU unik per prefix 3 huruf.
     */
    protected function clonePriceItem(int $oldNodeId, int $newNodeId): void
    {
        $items = PriceItem::query()->where('node_id', $oldNodeId)->get();

        // cache counter per prefix selama proses 1 subtree agar hemat query
        $counters = []; // [ 'SPD' => 13, 'ABC' => 42, ... ]

        foreach ($items as $it) {
            $data = $it->toArray();

            unset($data['id'], $data['created_at'], $data['updated_at']);
            $data['node_id'] = $newNodeId;

            // Tentukan prefix dari SKU lama (3 karakter pertama alnum)
            $prefix = $this->prefixFromSku($it->sku ?? null);

            // Generate SKU baru yang unik
            $data['sku'] = $this->nextSkuForPrefix($prefix, $counters);

            PriceItem::create($data);
        }
    }


    /**
     * Duplikasi PriceList (bisa banyak).
     */
    protected function clonePriceList(int $oldNodeId, int $newNodeId): void
    {
        $lists = PriceList::query()->where('node_id', $oldNodeId)->get();
        foreach ($lists as $pl) {
            $data = $pl->toArray();
            unset($data['id'], $data['created_at'], $data['updated_at']);
            $data['node_id'] = $newNodeId;
            PriceList::create($data);
        }
    }

    /**
     * Duplikasi File (bisa banyak). Jika ada storage_path, file fisik ikut dicopy.
     */
    protected function cloneFiles(int $oldNodeId, int $newNodeId): void
    {
        $files = File::query()->where('node_id', $oldNodeId)->get();
        foreach ($files as $f) {
            $data = $f->toArray();
            unset($data['id'], $data['created_at'], $data['updated_at']);
            $data['node_id'] = $newNodeId;

            // jika ada kolom storage_path, copy file
            if (array_key_exists('storage_path', $data)) {
                $data['storage_path'] = $this->copyStorageFile($f->storage_path ?? null);
            }

            File::create($data);
        }
    }

    /**
     * Insert baris-baris closure table untuk node baru.
     * Rumus: untuk node N dengan parent P,
     *   - untuk setiap (A -> P, depth = d) masukkan (A -> N, depth = d+1)
     *   - masukkan (N -> N, depth = 0)
     *
     * Jika parent null, cukup (N -> N, 0).
     */
    protected function insertClosurePaths(int $newId, ?int $newParentId): void
    {
        $rows = [];

        if ($newParentId) {
            $parentAncestors = DB::table('node_paths')
                ->where('descendant_id', $newParentId)
                ->get(['ancestor_id', 'depth']);

            foreach ($parentAncestors as $pa) {
                $rows[] = [
                    'ancestor_id'   => $pa->ancestor_id,
                    'descendant_id' => $newId,
                    'depth'         => $pa->depth + 1,
                ];
            }
        }

        // self-path
        $rows[] = [
            'ancestor_id'   => $newId,
            'descendant_id' => $newId,
            'depth'         => 0,
        ];

        DB::table('node_paths')->insert($rows);
    }

    /**
     * Ambil prefix 3 karakter alnum dari SKU lama. Default: 'SPD'
     */
    protected function prefixFromSku(?string $sku): string
    {
        if (empty($sku)) return 'SPD';
        $alnum = preg_replace('/[^A-Za-z0-9]/', '', $sku);
        $prefix = strtoupper(substr($alnum ?? '', 0, 3));
        return $prefix !== '' ? $prefix : 'SPD';
    }

    /**
     * Ambil nomor maksimum saat ini untuk prefix tertentu (mis. SPD-########).
     * Diasumsikan format: PREFIX-<angka>
     */
    protected function getMaxNumberForPrefix(string $prefix): int
    {
        // numeric part mulai setelah "XXX-": posisi 5 (karena prefix 3 + 1 dash)
        $max = PriceItem::query()
            ->where('sku', 'like', $prefix . '-%')
            ->orderByRaw('CAST(SUBSTRING(sku, 5) AS UNSIGNED) DESC')
            ->value(DB::raw('CAST(SUBSTRING(sku, 5) AS UNSIGNED)'));

        return (int) ($max ?? 0);
    }

    /**
     * Hasilkan SKU baru yang unik untuk prefix. Cache counter di array agar hemat query saat loop.
     * Format: PREFIX-00000001 (8 digit)
     *
     * @param string $prefix
     * @param array<string,int> $counters  // prefix => lastNumber
     */
    protected function nextSkuForPrefix(string $prefix, array &$counters): string
    {
        if (!isset($counters[$prefix])) {
            $counters[$prefix] = $this->getMaxNumberForPrefix($prefix);
        }

        // increment sampai benar2 unik (antisipasi unique index atau balapan)
        do {
            $counters[$prefix]++;
            $candidate = sprintf('%s-%08d', $prefix, $counters[$prefix]);
        } while (PriceItem::where('sku', $candidate)->exists());

        return $candidate;
    }

    protected function slugChainFromParentHierarchy(?int $parentId): string
    {
        if (!$parentId) return 'item';

        $parts = [];
        $visited = [];
        $currId = $parentId;

        while ($currId) {
            if (isset($visited[$currId])) break;
            $visited[$currId] = true;

            $row = DB::table('nodes')->where('id', $currId)->first(['id','parent_id','slug']);
            if (!$row) break;

            $slug = trim($row->slug ?? '', '-');
            if ($slug !== '') $parts[] = $slug;

            $currId = $row->parent_id;
        }

        return empty($parts) ? 'item' : implode('-', array_reverse($parts));
    }

    /**
     * Ambil rantai NAME ancestor (root -> parent) lalu jadikan slug base.
     * Contoh NAME chain: "SPD Speedometer BMW Seri 2 Servis Perbaikan"
     * Hasil slug base:  "spd-speedometer-bmw-seri-2-servis-perbaikan"
     */
    protected function slugBaseFromParentNames(?int $parentId): string
    {
        if (!$parentId) return 'item';

        $names = [];
        $visited = [];
        $currId = $parentId;

        while ($currId) {
            if (isset($visited[$currId])) break; // cegah loop
            $visited[$currId] = true;

            $row = DB::table('nodes')->where('id', $currId)->first(['id','parent_id','name']);
            if (!$row) break;

            $name = trim((string)($row->name ?? ''));
            if ($name !== '') {
                $names[] = $name;
            }
            $currId = $row->parent_id; // naik
        }

        if (empty($names)) return 'item';

        // Urutkan root -> parent langsung
        $names = array_reverse($names);

        // Gabungkan dulu dengan spasi agar Str::slug memproses keseluruhan frasa
        $joined = implode(' ', $names);

        // Jadikan slug base
        return Str::slug($joined);
    }

    /** Potong base agar total (base + suffix) <= $max (default 255). */
    protected function truncateSlugBase(string $base, string $suffix, int $max = 255): string
    {
        $limit = $max - strlen($suffix);
        if ($limit <= 0) return substr($suffix, 0, $max);
        if (strlen($base) <= $limit) return $base;

        $cut = substr($base, 0, $limit);
        $lastDash = strrpos($cut, '-');
        if ($lastDash !== false && $lastDash >= ($limit - 40)) {
            $cut = substr($cut, 0, $lastDash);
        }
        return rtrim($cut, '-');
    }

    /**
     * Slug untuk node type 'price_item':
     * format: {slug(Str::slug(chain_of_parent_NAMES))}-{Random6}
     * Unik per parent.
     */
    protected function generateSlugForPriceItem(?int $parentId): string
    {
        $baseChain = $this->slugBaseFromParentNames($parentId);
        if ($baseChain === '') $baseChain = 'item';

        $suffix = '-' . Str::random(6); // case-mixed
        $base   = $this->truncateSlugBase($baseChain, $suffix, 255);

        do {
            $slug  = $base . $suffix;
            $query = Node::query()->where('slug', $slug);

            // Unik per parent (konsisten dengan pola yang sudah dipakai)
            if (is_null($parentId)) {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $parentId);
            }
        } while ($query->exists());

        return $slug;
    }

    protected function generateUniqueSlug(string $base, ?int $parentId): string
    {
        $base = $base !== '' ? $base : 'node';
        do {
            $slug = $base . '-' . strtolower(Str::random(6));
            $query = Node::query()->where('slug', $slug);
            if (is_null($parentId)) { $query->whereNull('parent_id'); } else { $query->where('parent_id', $parentId); }
        } while ($query->exists());
        return $slug;
    }

}
