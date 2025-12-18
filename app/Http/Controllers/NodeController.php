<?php

namespace App\Http\Controllers;

use App\Models\Node;
use App\Services\NodeService;
use Illuminate\Http\Request;

class NodeController extends Controller
{
    public function storeFolder(NodeService $svc)
    {
        $folder = $svc->createNode([
            'parent_id' => request('parent_id'), // null untuk root
            'type' => 'folder',
            'name' => request('name'),
            'slug' => request('slug'),
            'sort_order' => request('sort_order', 0),
        ]);

        return response()->json($folder);
    }

    public function storeFile(NodeService $svc)
    {
        $node = $svc->createNode([
            'parent_id' => request('parent_id'),
            'type' => 'file',
            'name' => request('name'),
            'slug' => request('slug'),
        ]);

        $node->file()->create([
            'storage_path' => request('storage_path'),
            'mime' => request('mime'),
            'size_bytes' => request('size_bytes'),
            'uploaded_by' => auth()->id(),
        ]);

        return response()->json($node->load('file'));
    }

    public function move(NodeService $svc, Node $node)
    {
        $svc->moveSubtree($node, request('new_parent_id')); // boleh null
        return response()->json(['ok' => true]);
    }
}
