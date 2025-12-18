<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NodePath extends Model
{
    public $timestamps = false;
    protected $table = 'node_paths';
    protected $fillable = ['ancestor_id','descendant_id','depth'];
}
