<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceList extends Model
{
    protected $fillable = ['node_id','currency','note'];
    public function node(){ return $this->belongsTo(Node::class); }
}
