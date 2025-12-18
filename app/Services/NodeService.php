<?php

namespace App\Services;

use App\Models\File;
use App\Models\Icon;
use App\Models\Karyawan;
use App\Models\Node;
use App\Models\NodeAliase;
use App\Models\NodePath;
use App\Models\PriceItem;
use App\Models\PriceList;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NodeService
{
    /**
     * Buat node baru & update closure table.
     * @param array $attrs ['parent_id'=>?, 'type'=>..., 'name'=>..., 'slug'=>..., 'sort_order'=>...]
     */
    public function createNode(array $attrs): Node
    {
        return DB::transaction(function() use ($attrs) {
            /** @var Node $node */
            // dd($attrs);
            $node = Node::create($attrs);

            // 1) Self path
            NodePath::create([
                'ancestor_id' => $node->id,
                'descendant_id' => $node->id,
                'depth' => 0,
            ]);

            // 2) Ambil semua ancestor parent lalu copy ke node baru
            if (!empty($node->parent_id)) {
                $ancestors = NodePath::where('descendant_id', $node->parent_id)->get(['ancestor_id','depth']);
                $rows = [];
                foreach ($ancestors as $a) {
                    $rows[] = [
                        'ancestor_id' => $a->ancestor_id,
                        'descendant_id' => $node->id,
                        'depth' => $a->depth + 1,
                    ];
                }
                if (!empty($rows)) {
                    NodePath::insert($rows);
                }
            }

            return $node;
        });
    }

    /**
     * Pindahkan satu subtree (node dan semua keturunan) ke parent baru.
     */
    public function moveSubtree(Node $node, ?int $newParentId): void
    {
        DB::transaction(function() use ($node, $newParentId) {
            // Cegah loop: parent baru tidak boleh keturunan dari node
            if ($newParentId) {
                $isDescendant = NodePath::where('ancestor_id', $node->id)
                    ->where('descendant_id', $newParentId)
                    ->exists();
                if ($isDescendant) {
                    throw new \RuntimeException('Invalid move: target parent is inside subtree.');
                }
            }

            // Descendants (subtree) termasuk node itu sendiri
            $descendants = NodePath::where('ancestor_id', $node->id)->pluck('descendant_id');

            // 1) Hapus semua path yang menghubungkan ANCESTORS lama -> DESCENDANTS subtree
            NodePath::whereIn('descendant_id', $descendants)
                ->whereIn('ancestor_id', function($q) use ($node) {
                    $q->select('ancestor_id')
                      ->from('node_paths')
                      ->where('descendant_id', $node->id)
                      ->where('depth', '>=', 1); // hanya ancestors "di atas" node
                })
                ->delete();

            // 2) Update parent_id node utama
            $node->update(['parent_id' => $newParentId]);

            // 3) Tambahkan path baru: ANCESTORS dari parent baru -> DESCENDANTS subtree
            // Ambil ancestors dari parent baru (termasuk dirinya sendiri)
            $newAncestors = [];
            if ($newParentId) {
                $newAncestors = NodePath::where('descendant_id', $newParentId)->get(['ancestor_id','depth'])->toArray();
            }
            // Jika root (null), berarti tidak ada ancestors selain self (yang sudah ada).
            // Untuk setiap descendant di subtree, hitung depth baru relatif ke new parent ancestors
            foreach ($descendants as $descId) {
                // depth dari node -> descendant
                $depthFromNode = NodePath::where('ancestor_id', $node->id)
                    ->where('descendant_id', $descId)->value('depth');

                foreach ($newAncestors as $na) {
                    NodePath::updateOrCreate(
                        ['ancestor_id' => $na['ancestor_id'], 'descendant_id' => $descId],
                        ['depth' => $na['depth'] + 1 + $depthFromNode]
                    );
                }
            }
        });
    }

    /**
     * Hapus node beserta subtree (FK cascade akan bereskan node_paths).
     */
    public function deleteSubtree(Node $node): void
    {
        // Soft delete? Jika mau hard delete subtree: lakukan delete pada keturunan dulu.
        DB::transaction(function() use ($node) {
            // contoh hard delete:
            $descendantIds = DB::table('node_paths')
                ->where('ancestor_id', $node->id)
                ->pluck('descendant_id');

            // Hapus mulai dari daun ke atas (atau cukup Node::whereIn()->delete(); karena FK cascade)
            Node::whereIn('id', $descendantIds)->delete();
        });
    }

    public function updateSubtreeWithAssets(Node $node): void
    {
        DB::transaction(function () use ($node) {
            // Ambil semua id descendant (termasuk root)
            $ids = DB::table('node_paths')
                ->where('ancestor_id', $node->id)
                ->pluck('descendant_id')
                ->all();

            if (empty($ids)) {
                return;
            }

            // --- Hapus ICONS (file + row) ---
            $icons = Icon::whereIn('node_id', $ids)->get(['id','storage_path']);
            foreach ($icons as $ic) {
                try {
                    if (!empty($ic->storage_path)) {
                        Storage::disk('public')->delete($ic->storage_path);
                    }
                } catch (\Throwable $e) {
                    // sengaja diabaikan agar tidak menggagalkan transaksi data
                }
            }

            Icon::whereIn('node_id', $ids)->delete();

            PriceList::whereIn('node_id', $ids)->delete();

            File::whereIn('node_id', $ids)->delete();

            Node::whereIn('id', $ids)->delete();
        });
    }

    public function deleteSubtreeWithAssets(Node $node): void
    {
        DB::transaction(function () use ($node) {
            // Ambil semua id descendant (termasuk root)
            $ids = DB::table('node_paths')
                ->where('ancestor_id', $node->id)
                ->pluck('descendant_id')
                ->all();

            if (empty($ids)) {
                return;
            }

            // --- Hapus ICONS (file + row) ---
            $icons = Icon::whereIn('node_id', $ids)->get(['id','storage_path']);
            foreach ($icons as $ic) {
                try {
                    if (!empty($ic->storage_path)) {
                        Storage::disk('public')->delete($ic->storage_path);
                    }
                } catch (\Throwable $e) {
                    // sengaja diabaikan agar tidak menggagalkan transaksi data
                }
            }

            Icon::whereIn('node_id', $ids)->delete();

            PriceItem::whereIn('node_id', $ids)->delete();

            PriceList::whereIn('node_id', $ids)->delete();

            File::whereIn('node_id', $ids)->delete();

            // TODO: jika ada aset lain (mis. brosur, RAB, lampiran), hapus di sini juga
            // Contoh:
            // Brochure::whereIn('node_id', $ids)->each(fn($b) => Storage::disk('public')->delete($b->path));
            // Brochure::whereIn('node_id', $ids)->delete();

            // --- Hapus NODES ---
            Node::whereIn('id', $ids)->delete();
            // Catatan: relasi closure table 'node_paths' harus FK ON DELETE CASCADE.
        });
    }

    public function addAlias(Node $node, string $alias, ?string $slug = null, ?string $locale = null): NodeAliase
    {
        $alias = trim($alias);
        if ($alias === '') {
            throw new \InvalidArgumentException('Alias kosong.');
        }

        $slug = $slug ? Str::slug($slug) : Str::slug($alias);
        $parentId = $node->parent_id;

        // Cek bentrok slug dengan node lain pada parent yang sama
        $existsNode = Node::where('parent_id',$parentId)->where('slug',$slug)->exists();
        $existsAlias =NodeAliase::where('parent_id',$parentId)->where('slug',$slug)->exists();
        if ($existsNode || $existsAlias) {
            // bikin slug unik dengan suffix
            $base = $slug; $i=2;
            while (
                Node::where('parent_id',$parentId)->where('slug',$slug)->exists() ||
                NodeAliase::where('parent_id',$parentId)->where('slug',$slug)->exists()
            ) {
                $slug = $base.'-'.$i++;
            }
        }

        return NodeAliase::create([
            'node_id'   => $node->id,
            'alias'     => $alias,
            'slug'      => $slug,
            'locale'    => $locale,
            'parent_id' => $parentId,
        ]);
    }

    public function removeAlias(NodeAliase $alias): void
    {
        $alias->delete();
    }

    /** Panggil setelah memindahkan node: update parent_id semua alias */
    public function syncAliasParent(Node $node): void
    {
        NodeAliase::where('node_id',$node->id)->update(['parent_id' => $node->parent_id]);
    }

    public static function generate(Node $node, string $table = 'nodes', string $skuColumn = 'sku'): string
    {
        $prefix = $node->code ?: 'UNK';

        // cari SKU terbesar utk prefix ini
        $last = DB::table($table)
            ->where($skuColumn, 'like', $prefix.'-%')
            ->orderBy($skuColumn, 'desc')
            ->value($skuColumn);

        if (!$last) {
            $num = '0000000000';
        } else {
            [, $number] = explode('-', $last);
            $num = str_pad(((int)$number) + 1, 10, '0', STR_PAD_LEFT);
        }

        return $prefix.'-'.$num;
    }

    public static function nextSkuNumber(string $prefix, string $table = 'price_items', string $column = 'sku', int $pad = 8): string
    {
        $last = DB::table($table)
            ->where($column, 'like', $prefix.'-%')
            ->orderBy($column, 'desc')
            ->value($column);

        if (!$last) {
            return str_pad('1', $pad, '0', STR_PAD_LEFT);
        }

        [$p, $num] = explode('-', $last, 2) + [null, '0'];
        $n = (int) ltrim($num, '0');
        $n++;

        return str_pad((string) $n, $pad, '0', STR_PAD_LEFT);
    }

}