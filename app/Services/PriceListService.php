<?php

namespace App\Services;

use App\Models\Node;
use App\Models\PriceList;
use Illuminate\Support\Str;

class PriceListService
{
    public function __construct(
        protected NodeService $nodes
    ) {}

    public function create(array $attrs, array $meta = []): Node
    {
        // attrs: parent_id?, name, slug?, sort_order?
        // meta:  currency?, note?
        $name = $attrs['name'] ?? throw new \InvalidArgumentException('name is required');

        $listNode = $this->nodes->createNode([
            'parent_id'  => $attrs['parent_id'] ?? null,
            'type'       => 'price_list',
            'name'       => $name,
            'slug'       => $attrs['slug'] ?? Str::slug($name),
            'sort_order' => $attrs['sort_order'] ?? 0,
            'created_by' => $attrs['created_by'] ?? 0,
        ]);

        PriceList::create([
            'node_id'  => $listNode->id,
            'currency' => $meta['currency'] ?? 'IDR',
            'note'     => $meta['note'] ?? null,
        ]);

        return $listNode->load('priceList');
    }

    public function update(Node $listNode, array $attrs = [], array $meta = []): Node
    {
        if ($listNode->type !== 'price_list') {
            throw new \InvalidArgumentException('Node must be price_list.');
        }

        $update = [];
        if (isset($attrs['name'])) {
            $update['name'] = $attrs['name'];
            if (empty($attrs['slug'])) {
                $update['slug'] = Str::slug($attrs['name']);
            }
        }
        if (isset($attrs['slug'])) $update['slug'] = $attrs['slug'];
        if (array_key_exists('sort_order', $attrs)) $update['sort_order'] = (int) $attrs['sort_order'];

        if ($update) $listNode->update($update);

        if ($meta) {
            $listNode->priceList()->update([
                'currency' => $meta['currency'] ?? $listNode->priceList->currency,
                'note'     => $meta['note']     ?? $listNode->priceList->note,
            ]);
        }

        return $listNode->refresh()->load('priceList');
    }

    public function delete(Node $listNode): void
    {
        if ($listNode->type !== 'price_list') {
            throw new \InvalidArgumentException('Node must be price_list.');
        }
        // Hapus seluruh subtree (akan cascade ke price_items & node_paths karena FK)
        $this->nodes->deleteSubtree($listNode);
    }

    public function lists(?int $parentId = null)
    {
        return Node::where('type', 'price_list')
            ->where('parent_id', $parentId)
            ->with('priceList')
            ->orderBy('sort_order')->orderBy('name')
            ->get();
    }

    public function findBySlug(string $slug): ?Node
    {
        return Node::with('priceList')->where('type','price_list')->where('slug',$slug)->first();
    }
}
