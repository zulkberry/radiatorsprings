<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class SubDivisi extends Model
{
    use HasFactory;

    protected $table = 'sub_divisi';

    protected $fillable = ['id_divisi', 'name', 'slug', 'level', 'singkatan', 'parent_id'];

    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'id_divisi');
    }

    public function parent()
    {
        return $this->belongsTo(SubDivisi::class, 'parent_id');
    }

    public function getAllParents()
    {
        $parents = collect();
        $current = $this->parent;

        while ($current) {
            $parents->push($current);
            $current = $current->parent;
        }

        return $parents;
    }

    public function getAllParentsOrdered()
    {
        return $this->getAllParents()->reverse()->values();
    }

    public function children()
    {
        return $this->hasMany(SubDivisi::class, 'parent_id');
    }

    public function childrenRecursive()
    {
        return $this->children()->with(['childrenRecursive', 'karyawan']);
    }

    public function karyawan()
    {
        return $this->belongsToMany(Karyawan::class, 'sub_divisi_karyawan', 'id_sub_divisi', 'id_karyawan');
    }

    public function task()
    {
        return $this->belongsToMany(Task::class, 'task_sub_divisi', 'id_sub_divisi', 'id_task');
    }

    public function ancestors(bool $rootFirst = false, bool $includeSelf = false): Collection
    {
        $nodes = collect();
        $node = $includeSelf ? $this : $this->parent;

        // parent terdekat → ke akar
        while ($node) {
            $nodes->push($node);
            $node = $node->parent;
        }

        return $rootFirst ? $nodes->reverse()->values() : $nodes->values();
    }

    public function ancestorsIds(bool $rootFirst = false, bool $includeSelf = false): array
    {
        return $this->ancestors($rootFirst, $includeSelf)->pluck('id')->all();
    }
}