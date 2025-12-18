<?php

namespace App\Services;

use App\Models\MerkPriceItem;
use App\Models\Node;
use App\Models\PriceItem;
use Illuminate\Support\Str;

class PriceItemService
{
    public function __construct(
        protected NodeService $nodes
    ) {}

    public function create(int $listNodeId, array $attrs, array $meta): Node
    {
        // attrs: name, slug?, sort_order?
        // meta:  sku?, label, price, unit?, is_active?
        $list = Node::findOrFail($listNodeId);
        if ($list->type !== 'price_list') {
            throw new \InvalidArgumentException('Parent must be price_list.');
        }

        $name = $attrs['name'] ?? ($meta['label'] ?? null);
        if (!$name) throw new \InvalidArgumentException('name or label is required');

        $itemNode = $this->nodes->createNode([
            'parent_id'  => $listNodeId,
            'type'       => 'price_item',
            'name'       => $name,
            'slug'       => $attrs['slug'] ?? Str::slug($name),
            'sort_order' => $attrs['sort_order'] ?? 0,
            'created_by' => $attrs['created_by'] ?? 0,
        ]);

        PriceItem::create([
            'node_id'   => $itemNode->id,
            'sku'       => $meta['sku']       ?? null,
            'label'     => $meta['label']     ?? $name,
            'price_konsumen'     => $meta['price_konsumen'],
            'price_distributor'  => $meta['price_distributor'],
            'price_reseller'     => $meta['price_reseller'],
            'price_grosir_satu'  => $meta['price_grosir_satu'],
            'price_grosir_dua'   => $meta['price_grosir_dua'],
            'price_marketplace'  => $meta['price_marketplace'],
            'price_bottom'       => $meta['price_bottom'],
            'promo_konsumen'     => $meta['promo_konsumen'],
            'promo_distributor'  => $meta['promo_distributor'],
            'promo_reseller'     => $meta['promo_reseller'],
            'promo_grosir_satu'  => $meta['promo_grosir_satu'],
            'promo_grosir_dua'   => $meta['promo_grosir_dua'],
            'promo_marketplace'  => $meta['promo_marketplace'],
            'promo_bottom'       => $meta['promo_bottom'],
            'keterangan'         => $meta['keterangan'], 
            'unit'               => $meta['unit'] ?? null,
            'pemasangan' 	     => $meta['pemasangan'] ?? null, 
            'is_active' => $meta['is_active'] ?? true,
            'id_kategori'        => $meta['id_kategori'] ?? null, 
        ]);

        return $itemNode->load('priceItem');
    }

    public function createB(int $listNodeId, array $attrs, array $meta, array $beta): Node
    {
        $list = Node::findOrFail($listNodeId);
        if ($list->type !== 'price_list') {
            throw new \InvalidArgumentException('Parent must be price_list.');
        }

        $name = $attrs['name'] ?? ($meta['label'] ?? null);
        if (!$name) throw new \InvalidArgumentException('name or label is required');

        $itemNode = $this->nodes->createNode([
            'parent_id'  => $listNodeId,
            'type'       => 'price_item',
            'name'       => $name,
            'slug'       => $attrs['slug'] ?? Str::slug($name),
            'sort_order' => $attrs['sort_order'] ?? 0,
            'created_by' => $attrs['created_by'] ?? 0,
        ]);

        $priceItem = PriceItem::create([
            'node_id'   => $itemNode->id,
            'sku'       => $meta['sku']       ?? null,
            'label'     => $meta['label']     ?? $name,
            'price_konsumen'     => $meta['price_konsumen'],
            'price_distributor'  => $meta['price_distributor'],
            'price_reseller'     => $meta['price_reseller'],
            'price_grosir_satu'  => $meta['price_grosir_satu'],
            'price_grosir_dua'   => $meta['price_grosir_dua'],
            'price_marketplace'  => $meta['price_marketplace'],
            'price_bottom'       => $meta['price_bottom'],
            'promo_konsumen'     => $meta['promo_konsumen'],
            'promo_distributor'  => $meta['promo_distributor'],
            'promo_reseller'     => $meta['promo_reseller'],
            'promo_grosir_satu'  => $meta['promo_grosir_satu'],
            'promo_grosir_dua'   => $meta['promo_grosir_dua'],
            'promo_marketplace'  => $meta['promo_marketplace'],
            'promo_bottom'       => $meta['promo_bottom'],
            'keterangan'         => $meta['keterangan'], 
            'unit'               => $meta['unit'] ?? null,
            'pemasangan' 	     => $meta['pemasangan'] ?? null, 
            'is_active' => $meta['is_active'] ?? true,
            'id_kategori'        => $meta['id_kategori'] ?? null,
        ]);

        $merkIds = collect($beta['merk_kendaraan'] ?? [])
            ->filter(fn($v) => $v !== null && $v !== '')
            ->map(fn($v) => (int) $v)
            ->unique()
            ->values()
            ->all();

        if (!empty($merkIds)) {
            $priceItem->merkKendaraan()->sync($merkIds);
        }

        return $itemNode->load('priceItem');
    }

    public function update(Node $itemNode, array $attrs = [], array $meta = []): Node
    {
        if ($itemNode->type !== 'price_item') {
            throw new \InvalidArgumentException('Node must be price_item.');
        }

        $update = [];
        if (isset($attrs['name'])) {
            $update['name'] = $attrs['name'];
            if (empty($attrs['slug'])) $update['slug'] = Str::slug($attrs['name']);
        }
        if (isset($attrs['slug'])) $update['slug'] = $attrs['slug'];
        if (array_key_exists('sort_order', $attrs)) $update['sort_order'] = (int) $attrs['sort_order'];
        if ($update) $itemNode->update($update);

        if ($meta) {
            $fields = [];
            foreach (['sku','label','price','unit','is_active'] as $f) {
                if (array_key_exists($f, $meta)) $fields[$f] = $meta[$f];
            }
            if ($fields) $itemNode->priceItem()->update($fields);
        }

        return $itemNode->refresh()->load('priceItem');
    }

    public function delete(Node $itemNode): void
    {
        if ($itemNode->type !== 'price_item') {
            throw new \InvalidArgumentException('Node must be price_item.');
        }
        $itemNode->delete(); // cascade akan hapus price_items & node_paths record
    }

    public function items(int $listNodeId)
    {
        return Node::where('type','price_item')
            ->where('parent_id',$listNodeId)
            ->with('priceItem')
            ->orderBy('sort_order')->orderBy('name')
            ->get();
    }

    public function findBySlugUnderList(int $listNodeId, string $slug): ?Node
    {
        return Node::with('priceItem')
            ->where('type','price_item')
            ->where('parent_id',$listNodeId)
            ->where('slug',$slug)
            ->first();
    }
}
