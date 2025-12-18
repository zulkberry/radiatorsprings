<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Node extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'parent_id','type','name','slug','sort_order','is_hidden','created_by'
    ];

    protected $appends = [
        'is_blacklisted',
    ];

    public function getIsBlacklistedAttribute(): bool
    {
        // default: kalau belum ada record blacklist → dianggap AKTIF (tidak di-blacklist)
        $bl = $this->blacklist;

        if (! $bl) {
            return false;
        }

        // is_active = false → di-blacklist
        return $bl->is_active === false;
    }

    /* Relations */
    public function parent()    { return $this->belongsTo(Node::class, 'parent_id'); }
    public function children()  { return $this->hasMany(Node::class, 'parent_id')->orderBy('sort_order'); }

    public function parentt()   { return $this->hasOne(Node::class, 'parent_id'); }
    public function file()      { return $this->hasOne(File::class, 'node_id'); }
    public function priceList() { return $this->hasOne(PriceList::class, 'node_id'); }
    public function priceItem() { return $this->hasOne(PriceItem::class, 'node_id'); }
    public function icon()      { return $this->hasOne(Icon::class, 'node_id'); }
    public function approval()  { return $this->hasOne(Approval::class, 'node_id'); }
    public function karyawan()  { return $this->hasOne(Karyawan::class, 'id'); }
    public function blacklist() { return $this->hasOne(NodeBlacklists::class); }

    public function ancestors()
    {
        return $this->belongsToMany(Node::class, 'node_paths', 'descendant_id', 'ancestor_id')->withPivot('depth');
    }
    public function descendants()
    {
        return $this->belongsToMany(Node::class, 'node_paths', 'ancestor_id', 'descendant_id')->withPivot('depth');
    }

    // Semua parent dari yang terdekat → sampai root (koleksi, urut depth ASC)
    public function parents()
    {
        // depth: 1 = parent langsung, makin besar = makin jauh
        return $this->ancestors()->orderBy('node_paths.depth', 'asc');
    }

    // Versi siap-pakai: langsung get koleksi semua parent (nearest → root)
    public function getAllParentsAttribute()
    {
        return $this->parents()->get();
    }

    // Untuk breadcrumb: root → ... → parent terdekat (urut depth DESC)
    public function parentsForBreadcrumb()
    {
        return $this->ancestors()->orderBy('node_paths.depth', 'desc');
    }

    public function aliases()
    {
        return $this->hasMany(NodeAliase::class, 'node_id');
    }

    public function rootAncestor(): self
    {
        $current = $this;
        $safety  = 0;

        while ($current->parent_id && $safety < 20) {
            $current->loadMissing('parent');

            if (! $current->parent) {
                break;
            }

            $current = $current->parent;
            $safety++;
        }

        return $current;
    }

    public function lineageFromRoot(): array
    {
        $chain  = [];
        $current = $this;
        $safety  = 0;

        // kumpulkan dari leaf ke atas
        while ($current && $safety < 20) {
            $chain[] = $current;

            if (! $current->parent_id) {
                break; // sudah sampai root
            }

            $current->loadMissing('parent');

            if (! $current->parent) {
                break;
            }

            $current = $current->parent;
            $safety++;
        }

        // balik urutan: sekarang [root, ..., leaf]
        return array_reverse($chain);
    }


}
