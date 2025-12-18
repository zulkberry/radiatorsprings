<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NodeAliase extends Model
{
    protected $fillable = ['node_id','alias','slug','locale','parent_id'];
    
    public function node() { return $this->belongsTo(Node::class); }
}
